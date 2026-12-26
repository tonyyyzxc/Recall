# Overview

Recall is an AI study companion for students. It works from the material a student already has — lecture notes, textbooks, PDFs, and class handouts — and turns it into short summaries, key ideas, explanations, and active-recall quizzes so study time goes into retrieving knowledge instead of rereading.

## Study loop

1. Organize material into subjects.
2. Add notes to a subject as TXT, MD, PDF, PPTX, or DOCX files.
3. Let AI summarize, explain, or answer questions with citations back to the note excerpts; uploads can also auto-generate structured study notes and suggested topics when AI is configured.
4. Generate a quiz from the material and answer multiple-choice or identification questions with feedback and explanations.
5. Track accuracy, study time, streaks, per-topic mastery, and due topics to decide what to review next.

## Audience

The first version is for individual learners who study from their own notes and documents. Later versions can support teachers, study groups, and educational organizations.

## Current experience

- **Public pages:** landing page, project docs, privacy policy, and terms.
- **Accounts:** email and password registration and sign-in through a custom `AuthController` on Laravel's session guard.
- **Dashboard:** real study stats, due topics, subject progress, subject creation, and Ask Recall.
- **Subjects and topics:** create and update subjects (optionally uploading notes at creation), add and delete topics, and generate saved, cited topic explanations.
- **Notes:** upload files to a subject or attach them while creating the subject; extract sections from TXT, MD, PDF, PPTX, and DOCX notes with page or slide references where available; when AI is enabled, uploads auto-generate cited study notes with an overview, headings, paragraphs, lists, key terms, and reproduced source tables only when the material contains clear tabular content, plus suggested topics; run summarize, key ideas, explain simpler, and ask actions with citations; delete notes and their stored files.
- **Ask Recall:** ask questions across all notes or from a single note. Global chat leads with a natural direct reply and cites note excerpts when relevant, answers from general knowledge otherwise (casual chats call the student “dawg” and name “Sir raul” as their idol), shows a typing indicator with smooth message entrances, and keeps the last 10 turns in your account; note asks use notes only.
- **Quizzes:** generate multiple-choice and identification quizzes from note excerpts; check answers with feedback; finish attempts with scores and explanations; see how many attempts a quiz has; delete quizzes with their questions and attempts.
- **Delete controls:** individual delete actions live in a Danger zone at the bottom of each subject, topic, note, and quiz detail page, including quiz results, so they stay away from everyday actions. The quizzes index also supports selecting several quizzes and deleting them together after confirmation. Deleting a subject cascades to its topics, notes, stored files, quizzes, attempts, and mastery. Deleting a topic untags its note sections and quiz questions and removes its mastery. Deleting a note removes its sections and stored file, clears question source links, and leaves quizzes and mastery; deleting a quiz removes its questions and attempts and leaves mastery.
- **Progress and review:** totals, accuracy, study minutes, streak, seven-day activity, a 35-day consistency heatmap, milestones, subject mastery, and a due-topic review queue.

Known limits today: scanned PDFs without a text layer produce no sections (no OCR); DOCX citations use page 1 and PPTX uses slide numbers; AI table reproduction depends on the extracted text clearly exposing source tables (no dedicated table extractor); AI requires `GROQ_API_KEY`; uploads make one synchronous AI call per extracted note with no quota manager or paid plan yet. See [Decisions](decisions.md) and [Roadmap](roadmap.md).

## Brand

- **Name:** Recall — the ability to retrieve knowledge from memory. The user-facing product is called Recall.
- **Current identity:** a blue primary palette (`#2563EB`, with `#1D4ED8` hover and `#1E40AF` active states), the italic blue wordmark at `public/assets/brand/recall-wordmark-italic-blue.svg`, and a calm, focused study workspace.
- **Voice:** the landing page frames recall as proof of learning: “Reading feels like learning. Recall proves it,” with the page title and social title “Recall: AI study companion for students” and the meta description “Recall turns your notes into short summaries, key ideas, and active-recall quizzes for students.”
- **Themes:** light and dark themes follow the user across the landing page, public docs and legal pages, and the authenticated app through `data-theme` and `localStorage` key `recall-theme`, with `?theme=dark` or `?theme=light` overriding for a page load.
- **Internal naming:** package and composer metadata still use legacy `recallio` and `quiz-app` identifiers and have not been renamed; see [Decisions](decisions.md).

## Product principles

- Keep the original study material visible. AI output should support understanding rather than replace the source: note-based claims cite the excerpts they came from, while general answers carry no citations.
- Favor short, useful summaries over walls of generated text.
- Make active recall easy to start, moving from material to a quiz with little setup.
- Reward consistency without creating pressure.
- Keep data handling production-minded even while the feature set is still growing: validate AI output, store uploads privately, and enforce ownership on every record.
