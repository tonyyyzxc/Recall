# Decisions

Key product and technical choices behind Recall, with their current status. This file records what is implemented and what is deliberately deferred.

## AI provider and usage

| Decision | Status | Details |
| --- | --- | --- |
| Use Groq server-side as the AI provider | Implemented | `GroqClient` calls Groq's OpenAI-compatible API from the server only. `GROQ_MODEL` defaults to `openai/gpt-oss-120b`, with optional `GROQ_BASE_URL` and `GROQ_TIMEOUT` (default 45 seconds). The browser never sees the key. |
| Treat missing AI configuration as disabled, not broken | Implemented | With no `GROQ_API_KEY`, AI endpoints return a 422 response with `Add GROQ_API_KEY to enable Ask Recall.` and the UI shows that message without calling Groq. |
| Keep AI output grounded in the student's material | Implemented | Ask Recall, note actions, and topic explanations request claims tied to numbered source excerpts. Claims with unknown sources are dropped. Quiz JSON is strictly validated against the requested count, types, options, topic ids, and source excerpts before saving. |
| Plan for Groq free-tier limits | Active constraint | At planning time the free tier was roughly 10 requests per minute, 100 requests per day, 8K tokens per minute, and 200K tokens per day per model, shared org-wide at planning time. Provider limits can change and are not stored or enforced in the repo. Initial expectations are around 20 users. |
| Defer quotas, retries, and caching | Planned | No usage table, per-user daily limits, queued/throttled jobs, automatic 429 retry, response caching, or token accounting exists yet. A rate-limited request currently returns a friendly error to the user. These belong with the paid-plan work. |
| Keep AI access behind a service boundary | Partial | All AI features go through `StudyAssistant` and `GroqClient`, so UI code does not call Groq directly. A multi-provider interface is planned but not built; adding another provider would require extending the service layer. |
| Run AI synchronously for now | Current state | Requests use the sync queue (`QUEUE_CONNECTION=sync`) and one in-request call per action. Asynchronous document processing, retries, and throttling are planned for production hardening. |

## Files and extraction

| Decision | Status | Details |
| --- | --- | --- |
| Store study files privately | Implemented | Uploads are validated (PDF, PPTX, DOCX, TXT, MD; up to 20 files, 50 MB each) and stored on the private local disk under `notes/{userId}` with generated filenames. No public URLs expose student files. |
| Limit extraction to TXT and MD for now | Implemented | `NoteExtractor` splits TXT and MD notes on Markdown `#` headings into ordered sections. PDF, PPTX, and DOCX files are accepted and stored but produce no sections, and the UI states that extraction is available for TXT and MD right now. |
| Add page-aware extraction later | Planned | Extracted sections currently use page range 1–1. PDF/PPTX/DOCX text extraction with page references comes first; a visual PDF viewer with overlays is a later step. |
| Derive activity from quiz attempts until a session model exists | Current state | Streak, study minutes, and activity charts come from completed quiz attempts (`duration_seconds`, `completed_at`). There is no separate `study_sessions` table across reviews, quizzes, and focus sessions yet. |

## Data and platform

| Decision | Status | Details |
| --- | --- | --- |
| Target PostgreSQL as the app database | Implemented | `config/database.php` defaults to PostgreSQL and `.env.example` uses `DATABASE_URL=pgsql://...` plus `DB_CONNECTION=pgsql`. Tests use SQLite in memory (`phpunit.xml`) and do not touch PostgreSQL. |
| Keep migrations and the raw SQL schema in sync | Implemented process | Schema changes must be applied both to the Laravel migrations and to the raw PostgreSQL SQL schema used for the ER diagram in pgAdmin. Migration guards allow running against databases created outside Laravel. |
| Custom authentication and legacy user schema | Implemented | No Breeze or Jetstream starter kit. `AuthController` handles session auth; `users` keeps `user_id` as its primary key, `password_hash` as the password column, and no timestamps. |
| Enforce ownership at the controller boundary | Implemented | Controllers return 404 when a record belongs to another user. Validation restricts related topics to the same subject, and generated questions keep topic and source-note references within the user's material. |
| Stay on sync/file infrastructure until hardening | Current state | Queues are sync, cache and sessions are file-based, and uploads are on local private disk. Redis, workers, and object storage are planned for production hardening. |

## Brand, naming, and workflow

| Decision | Status | Details |
| --- | --- | --- |
| Use Recall and the current blue identity as the user-facing brand | Implemented | Pages, legal text, and docs use Recall. The identity uses `#2563EB` as the primary blue, the italic blue wordmark `public/assets/brand/recall-wordmark-italic-blue.svg`, and light and dark themes stored under `recall-theme`. |
| Keep legacy internal package identifiers for now | Open | `composer.json` still uses `recallio/recallio` and `package.json` uses `quiz-app`. These internal names have not been renamed to Recall. |
| Document the product as project docs in-app | Implemented | `docs/` holds overview, architecture, roadmap, decisions, and workflow, rendered at `/docs` through `DocsController`. Keep the docs and roadmap status updated when behavior changes. |
| Work through `integration` before `main` | Implemented process | Feature branches merge into `integration`; `main` only receives stable merges from `integration`. Commit and push only when explicitly requested. See [Workflow](workflow.md). |
