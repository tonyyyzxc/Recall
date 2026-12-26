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
Service layer (StudyAssistant, NoteRetriever, NoteExtractor, NoteUploader, StudyStats, MasteryUpdater)
        ↓
PostgreSQL / private local disk / Groq API (server-side only)
```

- Public routes serve the landing page, `/docs`, `/privacy`, and `/terms`.
- Guest routes handle login and registration; authenticated routes cover the dashboard, subjects, topics, notes, quizzes, review, progress, individual and bulk delete actions, and AI endpoints.
- Page actions validate input, check ownership, and redirect with session status or errors. JSON endpoints return AI answers, note actions, and answer checks.
- Subject creation accepts optional note files: all subject and file validation runs before the subject is created, then `SubjectController@store` delegates to `NoteUploader`, the same service used by later note uploads. The Add subject modal reuses the note dropzone/file validation and redirects to the new subject page with a combined status message.
- Controllers scope records to the signed-in user and return 404 for other users' records (`abort_if($model->user_id !== $request->user()->user_id, 404)` or equivalent).

## Application layout

| Path | Role |
| --- | --- |
| `routes/web.php` | All web and AI routes |
| `app/Http/Controllers/` | Auth, dashboard, subject, topic, note, quiz, review, progress, AI, and docs controllers |
| `app/Models/` | `User`, `Subject`, `Topic`, `Note`, `NoteSection`, `Quiz`, `Question`, `Attempt`, `Mastery` |
| `app/Services/` | AI orchestration, retrieval, extraction, upload processing, stats, and mastery updates |
| `app/Exceptions/` | `GroqException` with a `missingKey` flag for AI failures |
| `resources/views/` | Landing, auth, study pages, legal pages, docs page, app layout, partials |
| `resources/css/`, `resources/js/` | Tailwind entry, landing and app styles, UI and study behaviors |
| `database/migrations/` | Users, cache/jobs, and the study schema |
| `tests/` | Feature and unit tests |

## Authentication and data ownership

Authentication is a custom `AuthController` with session auth. The `users` table uses `user_id` as its primary key, `password_hash` as its password column (`User::getAuthPasswordName()`), and has no timestamps. Registration validates name, unique email, and a confirmed 8–72 character password containing a letter and a digit; login regenerates the session and logout invalidates it.

Ownership is enforced in controllers: subjects, topics, notes, quizzes, attempts, and delete actions belonging to another user return 404. Uploaded files are stored on the private local disk under a per-user `notes/{userId}` path and are never exposed through public URLs.

## Data model

- `users` — account record with `user_id` primary key.
- `subjects` — owned by a user; unique name per user.
- `topics` — belong to a subject; store `status`, an `explanation` JSON value, and `explained_at`.
- `notes` — belong to a user and subject; store original file metadata, stored path, `status`, and optional `summary` JSON (structured study notes from upload analysis, with legacy claim lists still rendered). `note_topic` links notes to topics, and `note_sections` holds ordered extracted text chunks with optional topic assignment, heading, content, and page range.
- `quizzes` — belong to a user and subject. `questions` belong to a quiz and store `type` (`multiple_choice` or `identification`), options JSON, `correct_answer`, `hint`, `explanation`, optional `topic_id`, optional `source_note_id` with page range, and ordering.
- `attempts` — completed quiz sessions per user, quiz, and subject, storing totals, answers JSON, `duration_seconds`, and `completed_at`.
- `mastery` — one row per `(user_id, subject_id, topic_id)` with `attempts_count`, `correct_count`, `score`, `last_reviewed_at`, and `next_review_at`.
- `chat_turns` — global Ask Recall history per user; one row per successful turn storing `question` and the AI `response` JSON, keeping the latest 10 turns per user. Clearing deletes the user's rows.

Deletion cascades: deleting a subject removes its topics, notes, note-topic links, sections, quizzes, questions, attempts, and mastery, and `SubjectController@destroy` deletes all stored note files; deleting a topic sets `note_sections.topic_id` and `questions.topic_id` to null and cascades note-topic links and mastery; deleting a note cascades its sections and note-topic links, nulls `questions.source_note_id`, and deletes its stored file; deleting a quiz cascades its questions and attempts and leaves mastery rows. Individual delete controls live in danger zones on item detail pages (including quiz results). The quizzes index offers per-page selection with select-all and a bulk Delete selected action; `DELETE /quizzes` validates an `ids` array scoped to the signed-in user, returns 404 if any id is not owned, and applies the same cascades. A shared confirmation modal handles single deletes and carries hidden `ids[]` fields before submitting a bulk `DELETE`.

Schema changes must be applied to both the Laravel migrations and the raw PostgreSQL SQL schema used for the ER diagram in pgAdmin.

## AI flow

- `StudyAssistant` orchestrates every AI feature through `GroqClient`; the browser only calls Recall endpoints, so the Groq key never reaches the client.
- `NoteRetriever` loads ownership-scoped `note_sections`, optionally ranks sections by keyword overlap with the question, and builds numbered source blocks (`[S1] file: ... | pages: ... | heading: ...`; heading is optional).
- Note actions, topic explanations, and quiz generation request JSON claims tied to numbered source excerpts. The response is parsed defensively; claims with empty text or unknown sources are dropped, and kept claims are returned with note and page metadata. Topic explanations reject unsourced output, while note actions fall back to a top-level `answer` attributed to the first retrieved section when no sourced claims are returned.
- Uploads with extracted text run `StudyAssistant::analyzeNote` when Groq is configured: one JSON call returns structured, cited study notes and 3–5 topic names. The model chooses the organization the source calls for: an overview, headings, paragraphs, bulleted or ordered lists, key terms, and a table block only when the excerpts contain a real table or comparison grid. When a table is present it must first describe the table in a paragraph and then reproduce the source headers and rows faithfully without inventing or reordering cells. Every content item cites source ids; unknown sources and malformed table rows/headers are dropped, and lengths/counts are capped. Structured summaries are stored in `notes.summary` with `version: 2`; the earlier flat claim-list summaries still render on the note page. New topic names are created as `suggested` and attached to the note without an approval step while existing subject topics are reused case-insensitively. Input excerpts are capped per section and in total for the free-tier token budget. AI failures never block the upload; the flash message reports how many notes could not be analyzed.
- Global Ask Recall chat (`POST /ai/ask`) answers from note excerpts when relevant (`{"mode":"notes","reply":"...","claims":[...]}`), leading with a 1–3 sentence natural reply grounded only in the cited claims, and otherwise uses a general-knowledge fallback (`{"mode":"general","answer":"..."}`), including greetings and small talk. It prompts a warm, casual study-buddy tone that calls the student “dawg” in greetings and casual replies and answers the student's idol question with “Sir raul”. General answers never receive citations, and a notes reply without a valid cited claim is rejected. The latest 10 turns are stored per user in `chat_turns` (older turns are pruned) and rendered on reload; the last 4 turns are sent as model context using the natural reply when present (falling back to claim text or the general answer), and `POST /ai/chat/clear` deletes the user's saved turns. The chat UI shows an animated typing indicator while waiting and slides new bubbles in smoothly, with reduced-motion fallbacks.
- Quiz generation requests an exact question count and validates the type, four unique options, correct answer, and allowed topics. Out-of-range topic ids and unknown source ids are dropped to null rather than failing the quiz. Invalid AI output raises `GroqException`; valid questions are saved with the quiz in a transaction.
- Answer checking uses normalized matching. Identification answers that miss exactly can be judged as near misses using a similarity heuristic and, when configured, an AI judge.
- When `GROQ_API_KEY` is missing, endpoints return a 422 JSON response with the exact message `Add GROQ_API_KEY to enable Ask Recall.` and the UI displays it instead of calling Groq.

## Text extraction

`NoteExtractor` persists ordered `note_sections` with page or slide references where available. TXT and MD split on Markdown `#` headings (page 1). PDF pages are extracted with `smalot/pdfparser` into one section per non-empty page using the page number. DOCX paragraphs and Heading/Title styles are read from `word/document.xml` with `ZipArchive` and DOM (page 1). PPTX slides are read from `ppt/slides/slideN.xml` in numeric order, one section per non-empty slide using the slide number. There is no dedicated table extractor; tables are reproduced by AI only when the extracted text clearly exposes their headers and rows. Unsupported, corrupt, or scanned files without a text layer produce no sections; the UI says no readable text was found, and AI actions return a no-extracted-text message instead of guessing.

## Study tracking

- `MasteryUpdater` runs after a completed quiz attempt, updating per-topic counts and percentage score, setting `last_reviewed_at`, and scheduling `next_review_at` three days out when the topic score is at least 80, otherwise one day.
- `StudyStats` derives total questions, correct answers, accuracy, study minutes, streak, due counts and items, subject mastery, last studied time, a seven-day activity series, and a 35-day heatmap from completed quiz attempts.
- There is no separate `study_sessions` table; streak, study time, and activity are based on completed quiz attempts today.

## Frontend and theming

- The landing page (`resources/views/landing.blade.php`) is standalone with its own meta tags and `landing.css`. Its head restores the saved theme inline before Vite assets load.
- Legal pages and `/docs` share `layouts/legal.blade.php`, which restores the theme inline and includes a theme toggle in the header.
- Authenticated pages use `layouts/app.blade.php` with the sidebar shell, inline theme restore, and Ask Recall access, styled by `recall.css` (imports ordered partials under `resources/css/recall/`) and driven by `recall.js`.
- Vite entries are `resources/css/app.css` and `resources/js/app.js`.
- The theme lives in `data-theme="dark|light"` on `<html>` and `localStorage` key `recall-theme`; `?theme=dark` or `?theme=light` overrides it for a page load. Tailwind's `dark:` variant is bound to `[data-theme=dark]`.

## Current limits

- AI requests run inside the web request with no retry, queue, caching, usage accounting, or per-user quota. See [Decisions](decisions.md).
- Scanned PDFs without a text layer produce no sections (no OCR); DOCX citations use page 1 and PPTX uses slide numbers. Upload AI analysis is synchronous with one call per extracted note.
- Production hardening items — queue workers, Redis rate limiting, object storage, monitoring, backups, and deployment automation — are not implemented. See [Roadmap](roadmap.md).
