<p align="center">
  <img src="public/assets/brand/recall-wordmark-italic-blue.svg" alt="Recall" width="220">
</p>

## What is Recall?

Recall is an AI study companion for students. It turns lecture notes, textbooks, PDFs, and class handouts into short summaries, highlighted key ideas, and active-recall quizzes so you spend less time rereading and more time testing what you actually remember.

## Why I Built It

Reading feels like learning, but rereading notes is passive and easy to forget. I built Recall around a simple belief: an investment in knowledge pays the best interest, and the way to make it stick is active recall, one question at a time. Instead of another flashcard app you have to fill in yourself, Recall works from the material you already have and turns it into practice.

## Features

- **Organize by subject** — group study files and quizzes by course so every topic has a clear home.
- **Summarize and highlight** — get short summaries, key terms, and important passages beside the original document.
- **Practice active recall** — turn your own material into multiple-choice and identification quizzes.
- **Track progress** — review study sessions, streaks, and quiz accuracy to decide what to revisit.
- **Student accounts** — create an account, sign in, and track your study activity from a personal dashboard.

## Tech Stack

<p align="center">
  <img alt="Laravel 12" src="public/assets/tech-stack/laravel.svg" height="56">
  <img alt="PHP 8.2+" src="public/assets/tech-stack/php.svg" height="56">
  <img alt="Blade" src="public/assets/tech-stack/blade.svg" height="56">
  <img alt="Tailwind CSS 4" src="public/assets/tech-stack/tailwindcss.svg" height="56">
  <img alt="Vite 8" src="public/assets/tech-stack/vite.svg" height="56">
  <img alt="JavaScript" src="public/assets/tech-stack/javascript.svg" height="56">
  <img alt="PostgreSQL" src="public/assets/tech-stack/postgresql.svg" height="56">
  <img alt="Groq API" src="public/assets/tech-stack/groq.svg" height="56">
</p>

## Status

Recall is in early development, with the core study loop working end to end. The landing page, authentication, dashboard stats, subjects, topics, notes, quizzes, progress, review, persistent Ask Recall chat, and delete controls for subjects, topics, notes, and quizzes are in place. Groq AI powers Ask Recall, topic explanations, note actions (summarize, key ideas, explain simpler), quiz generation, and answer checking. Ask Recall replies naturally and cites excerpts from your notes when relevant, falls back to general answers (calling the student “dawg” in greetings), and keeps the last 10 conversation turns in your account. Individual deletes sit in a Danger zone at the bottom of each detail page, while the quizzes index lets you select several quizzes and delete them in one confirmed action. Deleting a subject also removes its stored note files, while note, topic, or quiz deletion leaves unrelated study data intact.

Notes in TXT, Markdown, PDF, PPTX, and DOCX are extracted into sections (scanned PDFs need a text layer). When Groq is configured, uploads also get auto-generated study notes organized into paragraphs, headings, lists, key terms, and source tables when the reading material has them, with every point cited and suggested topics; notes can be attached while creating a subject or uploaded later. Without AI, uploads still work and can be summarized on demand. Groq features need `GROQ_API_KEY`; without it the app shows a clear message instead of calling the AI. Usage/quota management and the paid plan are not built yet.

## Documentation

Project docs live in [docs/](docs/README.md): product overview, architecture, roadmap and development phases, decisions, and workflow.

## License

Recall is licensed under the [GNU Affero General Public License v3.0 only](LICENSE) (`AGPL-3.0-only`). If you modify Recall and make it available to users over a network, you must offer them the corresponding source code as required by the license.
