# Decisions

Key product and technical choices behind Recall, with their current status. This file records what is implemented and what is deliberately deferred.

## AI provider and usage

| Decision | Status | Details |
| --- | --- | --- |
| Use Groq server-side as the AI provider | Implemented | `GroqClient` calls Groq's OpenAI-compatible API from the server only. `GROQ_MODEL` defaults to `openai/gpt-oss-120b`, with optional `GROQ_BASE_URL` and `GROQ_TIMEOUT` (default 45 seconds). The browser never sees the key. |
| Treat missing AI configuration as disabled, not broken | Implemented | With no `GROQ_API_KEY`, AI endpoints return a 422 response with `Add GROQ_API_KEY to enable Ask Recall.` and the UI shows that message without calling Groq. |
| Keep AI output grounded in notes where it matters | Implemented | Note actions, topic explanations, quiz generation, and answer judging stay tied to note excerpts, and claims with unknown sources are dropped. Global Ask Recall answers from note excerpts when relevant and otherwise returns a general answer with no citations; quiz JSON is strictly validated against the requested count, types, options, topic ids, and source excerpts before saving. |
| Make Ask Recall sound natural without losing citations | Implemented | Global chat notes replies lead with a 1–3 sentence natural reply limited to the ideas in the cited claims, shown above those citations; a notes reply without a valid citation is rejected. General replies stay concise and conversational. New chat bubbles animate in, an animated typing indicator shows while waiting, and reduced-motion preferences disable those animations. |
| Persist global Ask Recall chat history per user | Implemented | Each successful `POST /ai/ask` turn is saved in `chat_turns` with its question and JSON response, keeping the latest 10 turns per user. History is loaded from the database, so it survives sign-out and session expiry, and `POST /ai/chat/clear` deletes the user's saved rows. Session-only history from before this change is not migrated. |
| Plan for Groq free-tier limits | Active constraint | At planning time the free tier was roughly 10 requests per minute, 100 requests per day, 8K tokens per minute, and 200K tokens per day per model, shared org-wide at planning time. Provider limits can change and are not stored or enforced in the repo. Initial expectations are around 20 users. |
| Defer quotas, retries, and caching | Planned | No usage table, per-user daily limits, queued/throttled jobs, automatic 429 retry, response caching, or token accounting exists yet. A rate-limited request currently returns a friendly error to the user. These belong with the paid-plan work. |
| Keep AI access behind a service boundary | Partial | All AI features go through `StudyAssistant` and `GroqClient`, so UI code does not call Groq directly. A multi-provider interface is planned but not built; adding another provider would require extending the service layer. |
| Run AI synchronously for now | Current state | Requests use the sync queue (`QUEUE_CONNECTION=sync`) and one in-request call per action or uploaded note (upload analysis). Asynchronous document processing, retries, and throttling are planned for production hardening. |
| Auto-analyze uploads when AI is available | Implemented | Each uploaded note with extracted text gets one Groq call for structured, cited study notes and 3–5 topic suggestions. AI chooses paragraphs, headings, lists, key terms, and tables only when the source excerpts contain clear tabular content; table blocks are preceded by a description and reproduce source headers/rows with per-row citations. Invalid citations and malformed table rows are dropped and counts are capped. The summary is stored on `notes.summary` and rendered with subtle inline source tags; legacy claim-list summaries still render. New topic names are created as suggested and attached without an approval step, existing names match case-insensitively, and AI failures never block uploads. |

## Files and extraction

| Decision | Status | Details |
| --- | --- | --- |
| Store study files privately | Implemented | Uploads are validated (PDF, PPTX, DOCX, TXT, MD; up to 20 files, 50 MB each) and stored on the private local disk under `notes/{userId}` with generated filenames. No public URLs expose student files. |
| Extract PDF, PPTX, and DOCX text | Implemented | `NoteExtractor` splits TXT/MD on Markdown `#` headings, extracts PDF pages with `smalot/pdfparser`, DOCX paragraphs/headings from `word/document.xml`, and PPTX slides from `ppt/slides` using `ZipArchive` and DOM. PDF sections store page numbers and PPTX sections store slide numbers; DOCX uses page 1. Scanned PDFs without a text layer yield no sections (no OCR). |
| Add a visual PDF viewer later | Planned | Extracted sections now carry PDF page and PPTX slide references; a visual PDF viewer with overlays is a later step. |
| Derive activity from quiz attempts until a session model exists | Current state | Streak, study minutes, and activity charts come from completed quiz attempts (`duration_seconds`, `completed_at`). There is no separate `study_sessions` table across reviews, quizzes, and focus sessions yet. |

## Data and platform

| Decision | Status | Details |
| --- | --- | --- |
| Target PostgreSQL as the app database | Implemented | `config/database.php` defaults to PostgreSQL and `.env.example` uses `DATABASE_URL=pgsql://...` plus `DB_CONNECTION=pgsql`. Tests use SQLite in memory (`phpunit.xml`) and do not touch PostgreSQL. |
| Keep migrations and the raw SQL schema in sync | Implemented process | Schema changes must be applied both to the Laravel migrations and to the raw PostgreSQL SQL schema used for the ER diagram in pgAdmin. Migration guards allow running against databases created outside Laravel. |
| Custom authentication and legacy user schema | Implemented | No Breeze or Jetstream starter kit. `AuthController` handles session auth; `users` keeps `user_id` as its primary key, `password_hash` as the password column, and no timestamps. |
| Offer confirmed delete controls for study data | Implemented | Individual deletes live in bottom Danger zones on subject, topic, note, and quiz detail pages, including quiz results. The quizzes index adds per-page selection with select-all and a bulk Delete selected action. A shared confirmation modal handles single and bulk deletes. Controllers enforce ownership, bulk quiz requests return 404 if any id is unowned, stored note files are removed, and database cascades remove dependent rows while topic and quiz deletion leave unrelated quiz or mastery rows intact and note/topic deletion nulls dependent references. |
| Enforce ownership at the controller boundary | Implemented | Controllers return 404 when a record belongs to another user. Validation restricts related topics to the same subject, and generated questions keep topic and source-note references within the user's material. |
| Stay on sync/file infrastructure until hardening | Current state | Queues are sync, cache and sessions are file-based, and uploads are on local private disk. Redis, workers, and object storage are planned for production hardening. |

## Brand, naming, and workflow

| Decision | Status | Details |
| --- | --- | --- |
| Use Recall and the current blue identity as the user-facing brand | Implemented | Pages, legal text, and docs use Recall. The identity uses `#2563EB` as the primary blue, the italic blue wordmark `public/assets/brand/recall-wordmark-italic-blue.svg`, and light and dark themes stored under `recall-theme`. |
| Keep legacy internal package identifiers for now | Open | `composer.json` still uses `recallio/recallio` and `package.json` uses `quiz-app`. These internal names have not been renamed to Recall. |
| Document the product as project docs in-app | Implemented | `docs/` holds overview, architecture, roadmap, decisions, and workflow, rendered at `/docs` through `DocsController`. Keep the docs and roadmap status updated when behavior changes. |
| Work through `integration` before `main` | Implemented process | Feature branches merge into `integration`; `main` only receives stable merges from `integration`. Commit and push only when explicitly requested. See [Workflow](workflow.md). |
