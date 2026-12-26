# Workflow

How work moves through the repository and how to run and verify Recall locally.

## Branches and integration

- `main` holds stable releases. Merge `integration` into `main` only when it is stable.
- `integration` is the staging/integration branch.
- Work happens on feature branches cut from `integration` (for example `feat/dashboard`, `feat/study-tracking`, `feat/paid-plan`, `feat/ai-quiz-generator`).
- Merge feature branches into `integration` with `git merge --no-ff` and push `integration` when asked. Do not commit or push unless explicitly requested.
- Keep changes small and focused. Do not commit `.env`, local config files, secrets, generated artifacts, or ignored planning/agent notes.

## Run locally

Requirements: PHP 8.2+ with Composer, Node.js with npm, and PostgreSQL.

1. Install dependencies:

```powershell
composer install
npm install
```

2. Create `.env` from `.env.example`, set the PostgreSQL connection (`DATABASE_URL=pgsql://...` or discrete `DB_*` values), and generate the app key:

```powershell
php artisan key:generate
```

3. Create the database (for example `recall`) and run migrations:

```powershell
php artisan migrate
```

`composer setup` automates install, `.env` copy, key generation, migration, and asset build. It copies `.env.example` when `.env` is missing and migrates right away, so create and edit `.env` with real database credentials first (or run the steps above instead).

4. Start the app:

```powershell
composer dev
```

This runs `php artisan serve` and `npm run dev` together. Open `http://localhost:8000`. For production-style assets, run `npm run build`.

AI features are optional locally. Leave `GROQ_API_KEY` blank to keep them disabled with the missing-key message, or set `GROQ_API_KEY` to enable them. `GROQ_MODEL` defaults to `openai/gpt-oss-120b`; `GROQ_BASE_URL` and `GROQ_TIMEOUT` are optional overrides. Never commit `.env` or API keys.

## Tests, lint, and build

```powershell
php artisan test
vendor/bin/pint --test
npm run build
```

- `php artisan test` runs the unit and feature suites; `composer test` clears the config cache first.
- Database tests run against SQLite in memory (`phpunit.xml`) with `RefreshDatabase`, so they do not touch PostgreSQL. AI tests never hit Groq: they use `Http::fake()` and set `config(['services.groq.key' => 'test-key'])` for configured paths.
- `vendor/bin/pint --test` checks PHP formatting; run `vendor/bin/pint` to fix.
- `npm run build` compiles CSS and JS with Vite and catches Tailwind or JavaScript errors.
- Feature tests cover the landing page and docs links, authentication, dashboard, subjects and topics, notes and AI actions, quizzes and mastery, delete controls, progress and review, and legal pages. Add or update tests for every behavior change.

## Definition of done

- The change does what was asked and nothing extra.
- Tests, lint, and build pass; new behavior is covered by tests.
- No secrets, debug code, or stray files are in the diff.
- Docs stay accurate: update these files and roadmap status when behavior, setup, or conventions change.
