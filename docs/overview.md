# Overview

Recall is an AI study companion for students. It works from the material a student already has — lecture notes, textbooks, PDFs, and class handouts — and turns it into short summaries, key ideas, explanations, and active-recall quizzes so study time goes into retrieving knowledge instead of rereading.

## Study loop

1. Organize material into subjects.
2. Add notes to a subject as TXT, MD, PDF, PPTX, or DOCX files.
3. Let AI summarize, explain, or answer questions with citations back to the note excerpts (text extraction currently works for TXT and MD).
4. Generate a quiz from the material and answer multiple-choice or identification questions with feedback and explanations.
5. Track accuracy, study time, streaks, per-topic mastery, and due topics to decide what to review next.

## Audience

The first version is for individual learners who study from their own notes and documents. Later versions can support teachers, study groups, and educational organizations.

## Current experience

- **Public pages:** landing page, project docs, privacy policy, and terms.
- **Accounts:** email and password registration and sign-in through a custom `AuthController` on Laravel's session guard.
- **Dashboard:** real study stats, due topics, subject progress, subject creation, and Ask Recall.
- **Subjects and topics:** create and update subjects, add topics, and generate saved, cited topic explanations.
- **Notes:** upload files to a subject; extract sections from TXT and MD notes; run summarize, key ideas, explain simpler, and ask actions with citations.
- **Ask Recall:** ask questions across all notes, within a subject, or from a single note, with answers cited to excerpts.
- **Quizzes:** generate multiple-choice and identification quizzes from note excerpts; check answers with feedback; finish attempts with scores and explanations; see how many attempts a quiz has.
- **Progress and review:** totals, accuracy, study minutes, streak, seven-day activity, a 35-day consistency heatmap, milestones, subject mastery, and a due-topic review queue.

Known limits today: PDF, PPTX, and DOCX files are stored but not text-extracted; AI requires `GROQ_API_KEY`; requests run synchronously with no quota manager or paid plan yet. See [Decisions](decisions.md) and [Roadmap](roadmap.md).

## Brand

- **Name:** Recall — the ability to retrieve knowledge from memory. The user-facing product is called Recall.
- **Current identity:** a blue primary palette (`#2563EB`, with `#1D4ED8` hover and `#1E40AF` active states), the italic blue wordmark at `public/assets/brand/recall-wordmark-italic-blue.svg`, and a calm, focused study workspace.
- **Voice:** the landing page frames recall as proof of learning: “Reading feels like learning. Recall proves it,” with the page title and social title “Recall: AI study companion for students” and the meta description “Recall turns your notes into short summaries, key ideas, and active-recall quizzes for students.”
- **Themes:** light and dark themes follow the user across the landing page, public docs and legal pages, and the authenticated app through `data-theme` and `localStorage` key `recall-theme`, with `?theme=dark` or `?theme=light` overriding for a page load.
- **Internal naming:** package and composer metadata still use legacy `recallio` and `quiz-app` identifiers and have not been renamed; see [Decisions](decisions.md).

## Product principles

- Keep the original study material visible. AI output should support understanding rather than replace the source, and claims should cite the excerpts they came from.
- Favor short, useful summaries over walls of generated text.
- Make active recall easy to start, moving from material to a quiz with little setup.
- Reward consistency without creating pressure.
- Keep data handling production-minded even while the feature set is still growing: validate AI output, store uploads privately, and enforce ownership on every record.
