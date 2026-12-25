# Roadmap

The product plan defines seven development phases. This roadmap records what is present in the repository today and what remains. Status labels are **Done** (working and covered by tests), **Partial** (some items work, others remain), and **Planned** (not implemented).

| Phase | Focus | Status |
| --- | --- | --- |
| 1 | Static product design | Done |
| 2 | Laravel and database foundation | Done |
| 3 | Real document management | Partial |
| 4 | AI study features | Partial |
| 5 | Quiz experience | Partial |
| 6 | Progress and insights | Partial |
| 7 | Production hardening | Planned |

## Phase 1: Static product design — Done

Implemented:

- Recall branding, blue wordmark, standalone landing page, public/auth/legal/docs layouts, and responsive styling.
- Authenticated app shell with sidebar, dashboard, subject, quiz, and progress navigation.
- Light and dark themes with persisted `recall-theme` and `?theme=` override.
- The main product areas are built with live data rather than mock data.

## Phase 2: Laravel and database foundation — Done

Implemented:

- Laravel 12 project with PostgreSQL configuration, Vite 8, and Tailwind CSS 4.
- Environment template, migrations for users and the study schema, and PostgreSQL defaults.
- Custom session authentication (login, registration, logout) using the `user_id`/`password_hash` user schema.
- Subject create and update, topic creation, note upload and metadata, and ownership checks across study records.

## Phase 3: Real document management — Partial

Implemented:

- Private local file storage under per-user note paths.
- Upload validation for PDF, PPTX, DOCX, TXT, and MD files (up to 20 files, 50 MB each).
- Note metadata, processing status, and topic assignment.
- Text extraction for TXT and MD notes, split into ordered sections.

Remaining:

- Text and page-reference extraction for PDF, PPTX, and DOCX files.
- Real page ranges instead of the current 1–1 section range.
- A document review workspace with page navigation, zoom, highlighting, and a later PDF viewer.
- File library features such as search, filtering, delete, and archive.

## Phase 4: AI study features — Partial

Implemented:

- Server-side Groq integration through `GroqClient` and `StudyAssistant`.
- Sourced Ask Recall across notes, including dashboard/global, subject, and note contexts.
- Note actions: summarize, key ideas, explain simpler, and ask, with claims cited to note excerpts.
- Topic explanations generated from a subject's notes and persisted on the topic.
- Structured-output validation for AI claims and generated quizzes: quiz JSON is strict, while invalid claims are dropped.
- AI quiz generation with source excerpt tracking.

Remaining:

- Stored document insight models for summaries and highlights with page references.
- A dedicated highlights/passage library and document-level processing status workflow.
- A provider interface so another AI provider can be added without changing feature code.
- Asynchronous AI processing for larger documents.
- Usage/quota management: usage tracking, queued or throttled jobs, per-user daily limits, automatic retry on 429, and response caching.

## Phase 5: Quiz experience — Partial

Implemented:

- AI quiz generation with subject, optional note/topics, question count, difficulty, and question types.
- Multiple-choice and identification questions with hints, explanations, and source note/page metadata.
- Answer checking with normalized matching, identification near-miss handling, and an optional AI judge.
- Completed attempts with scores, saved answers, duration, and per-topic mastery updates.
- Result review with correct answers and explanations, and an attempt count per quiz.
- Ownership checks on quizzes and attempts.

Remaining:

- True/false questions and short-answer questions (the original plan lists short answer for a later release).
- A previous-attempt history that can be reopened from a quiz (only the attempt count is shown today).

## Phase 6: Progress and insights — Partial

Implemented:

- Total questions, accuracy, and study minutes from completed attempts.
- Current study streak from consecutive days with completed attempts.
- Seven-day activity chart and 35-day consistency heatmap on the progress page.
- Milestones for first quiz, seven-day streak, 100 questions, and 80% accuracy.
- Per-subject and per-topic mastery, last studied time, due-topic counts, and a review queue (global and per subject).

Remaining:

- Longest streak and personal study goals.
- A study-session model that records non-quiz review and focus activity.
- Broader insights such as most studied subjects, best study times, frequently missed topics, and weekly/monthly trends.
- Recommendations beyond the due-topic review queue.

## Phase 7: Production hardening — Planned

Not implemented yet:

- Queue workers and background jobs for document processing and AI work.
- Redis-backed rate limiting and caching.
- Private object storage and backups for uploaded files.
- Monitoring, structured logs, error tracking, and database backups.
- SEO pages, sitemap, and robots file.
- Deployment automation and Docker environments.
- Security and performance testing.
- Paid plan and billing.

## First usable release criteria

| Criterion | Status | Notes |
| --- | --- | --- |
| Create a subject | Done | Subjects can be created and updated. |
| Upload a private PDF | Partial | Private upload works; PDF text extraction does not. |
| Wait for processing | Planned | Processing is synchronous and only TXT/MD extract text. |
| Read a generated summary | Partial | Works for TXT/MD notes with citations. |
| View important highlighted passages | Partial | Cited claims and key ideas exist; there is no dedicated highlight/passage view yet. |
| Generate a quiz with a chosen number of questions | Done | Multiple-choice and identification questions. |
| Answer multiple-choice and identification questions | Done | Checking with feedback and near-miss handling. |
| Review score and explanations | Done | Result view and previous attempts. |
| See study session in streak view | Partial | Streak and minutes come from completed quiz attempts only. |
