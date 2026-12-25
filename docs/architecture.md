# Architecture

Recall is a server-rendered Laravel application with lightweight vanilla JavaScript, backed by PostgreSQL and a server-side Groq integration. The current runtime is deliberately simple: requests are handled synchronously with no Redis, queue workers, or object storage yet.

## Stack

| Layer | Current implementation |
| --- | --- |
| Backend | Laravel 12, PHP 8.2+, Blade, custom session authentication (no Breeze or Jetstream) |
| Database | PostgreSQL in the app default (`config/database.php`); SQLite in memory for tests |
| Frontend | Tailwind CSS 4 via Vite 8, vanilla JavaScript, no SPA framework |
| AI | Groq OpenAI-compatible API, called server-side only through `GroqClient` |
| Storage | Private local filesystem disk for uploaded notes |
| Runtime | Sync queue, file cache, and file sessions from `.env.example` |

## System flow

```text
Browser (Blade pages + vanilla JS)
        ↓
routes/web.php (public, guest auth, authenticated app)
        ↓
Controllers + FormRequest validation + ownership checks
        ↓
Service layer (StudyAssistant, NoteRetriever, NoteExtractor, StudyStats, MasteryUpdater)
        ↓
PostgreSQL / private local disk / Groq API (server-side only)
```

- Public routes serve the landing page, `/docs`, `/privacy`, and `/terms`.
- Guest routes handle login and registration; authenticated routes cover the dashboard, subjects, topics, notes, quizzes, review, progress, and AI endpoints.
- Page actions validate input, check ownership, and redirect with session status or errors. JSON endpoints return AI answers, note actions, and answer checks.
- Controllers scope records to the signed-in user and return 404 for other users' records (`abort_if($model->user_id !== $request->user()->user_id, 404)` or equivalent).

## Application layout

| Path | Role |
| --- | --- |
| `routes/web.php` | All web and AI routes |
| `app/Http/Controllers/` | Auth, dashboard, subject, topic, note, quiz, review, progress, AI, and docs controllers |
| `app/Models/` | `User`, `Subject`, `Topic`, `Note`, `NoteSection`, `Quiz`, `Question`, `Attempt`, `Mastery` |
| `app/Services/` | AI orchestration, retrieval, extraction, stats, and mastery updates |
| `app/Exceptions/` | `GroqException` with a `missingKey` flag for AI failures |
| `resources/views/` | Landing, auth, study pages, legal pages, docs page, app layout, partials |
| `resources/css/`, `resources/js/` | Tailwind entry, landing and app styles, UI and study behaviors |
| `database/migrations/` | Users, cache/jobs, and the study schema |
| `tests/` | Feature and unit tests |

## Authentication and data ownership

Authentication is a custom `AuthController` with session auth. The `users` table uses `user_id` as its primary key, `password_hash` as its password column (`User::getAuthPasswordName()`), and has no timestamps. Registration validates name, unique email, and a confirmed 8–72 character password containing a letter and a digit; login regenerates the session and logout invalidates it.

Ownership is enforced in controllers: subjects, topics, notes, quizzes, and attempts belonging to another user return 404. Uploaded files are stored on the private local disk under a per-user `notes/{userId}` path and are never exposed through public URLs.

## Data model

- `users` — account record with `user_id` primary key.
- `subjects` — owned by a user; unique name per user.
- `topics` — belong to a subject; store `status`, an `explanation` JSON value, and `explained_at`.
- `notes` — belong to a user and subject; store original file metadata, stored path, and `status`. `note_topic` links notes to topics, and `note_sections` holds ordered extracted text chunks with optional topic assignment, heading, content, and page range.
- `quizzes` — belong to a user and subject. `questions` belong to a quiz and store `type` (`multiple_choice` or `identification`), options JSON, `correct_answer`, `hint`, `explanation`, optional `topic_id`, optional `source_note_id` with page range, and ordering.
- `attempts` — completed quiz sessions per user, quiz, and subject, storing totals, answers JSON, `duration_seconds`, and `completed_at`.
- `mastery` — one row per `(user_id, subject_id, topic_id)` with `attempts_count`, `correct_count`, `score`, `last_reviewed_at`, and `next_review_at`.

Schema changes must be applied to both the Laravel migrations and the raw PostgreSQL SQL schema used for the ER diagram in pgAdmin.

## AI flow

- `StudyAssistant` orchestrates every AI feature through `GroqClient`; the browser only calls Recall endpoints, so the Groq key never reaches the client.
- `NoteRetriever` loads ownership-scoped `note_sections`, optionally ranks sections by keyword overlap with the question, and builds numbered source blocks (`[S1] file: ... | pages: ... | heading: ...`; heading is optional).
- Ask Recall, note actions, and topic explanations request JSON claims with a source id. The response is parsed defensively; claims with empty text or unknown sources are dropped, and kept claims are returned with note and page metadata. Topic explanations reject unsourced output, while Ask Recall and note actions fall back to a top-level `answer` attributed to the first retrieved section when no sourced claims are returned.
- Quiz generation requests an exact question count and validates the type, four unique options, correct answer, and allowed topics. Out-of-range topic ids and unknown source ids are dropped to null rather than failing the quiz. Invalid AI output raises `GroqException`; valid questions are saved with the quiz in a transaction.
- Answer checking uses normalized matching. Identification answers that miss exactly can be judged as near misses using a similarity heuristic and, when configured, an AI judge.
- When `GROQ_API_KEY` is missing, endpoints return a 422 JSON response with the exact message `Add GROQ_API_KEY to enable Ask Recall.` and the UI displays it instead of calling Groq.

## Text extraction

`NoteExtractor` currently extracts text only from TXT and MD files, splitting on Markdown `#` headings and persisting ordered `note_sections`. Uploads currently store sections with page range 1–1. PDF, PPTX, and DOCX uploads are accepted and stored privately but have no sections, so the UI notes that extraction is available for TXT and MD files and AI actions return a no-extracted-text message instead of guessing.

## Study tracking

- `MasteryUpdater` runs after a completed quiz attempt, updating per-topic counts and percentage score, setting `last_reviewed_at`, and scheduling `next_review_at` three days out when the topic score is at least 80, otherwise one day.
- `StudyStats` derives total questions, correct answers, accuracy, study minutes, streak, due counts and items, subject mastery, last studied time, a seven-day activity series, and a 35-day heatmap from completed quiz attempts.
- There is no separate `study_sessions` table; streak, study time, and activity are based on completed quiz attempts today.

## Frontend and theming

- The landing page (`resources/views/landing.blade.php`) is standalone with its own meta tags and `landing.css`. Its head restores the saved theme inline before Vite assets load.
- Legal pages and `/docs` share `layouts/legal.blade.php`, which restores the theme inline and includes a theme toggle in the header.
- Authenticated pages use `layouts/app.blade.php` with the sidebar shell, inline theme restore, and Ask Recall access, styled by `recall.css` and driven by `recall.js`.
- Vite entries are `resources/css/app.css` and `resources/js/app.js`.
- The theme lives in `data-theme="dark|light"` on `<html>` and `localStorage` key `recall-theme`; `?theme=dark` or `?theme=light` overrides it for a page load. Tailwind's `dark:` variant is bound to `[data-theme=dark]`.

## Current limits

- AI requests run inside the web request with no retry, queue, caching, usage accounting, or per-user quota. See [Decisions](decisions.md).
- Only TXT and MD notes produce extracted text and source page references.
- Production hardening items — queue workers, Redis rate limiting, object storage, monitoring, backups, and deployment automation — are not implemented. See [Roadmap](roadmap.md).
