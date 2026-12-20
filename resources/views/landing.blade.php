<!DOCTYPE html>
<html lang="en" data-type="software" class="recall-landing-page">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFFFFF">
    <meta name="description" content="Recall turns study notes and documents into summaries, key ideas and active-recall quizzes for students.">
    <meta property="og:title" content="Recall: AI study companion for students">
    <meta property="og:description" content="Turn study notes and documents into summaries, key ideas and active-recall quizzes.">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary">
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Recall: AI study companion for students</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="recall-landing bg-white text-[#111827] antialiased">
    <header class="relative z-20 border-b border-[#111827]/10 bg-white">
        <div class="mx-auto flex h-18 max-w-7xl items-center justify-between px-5 sm:px-8">
            <a href="#top" class="inline-flex items-center gap-3 rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]" aria-label="Recall home">
                <img src="{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}" width="132" height="61" alt="" class="landing-wordmark">
            </a>
            <nav aria-label="Main navigation" class="flex items-center gap-5 text-sm font-semibold sm:gap-8">
                <a href="#how-it-works" class="hidden underline decoration-transparent underline-offset-4 transition hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] sm:inline">How it works</a>
                <a href="{{ route('login') }}" class="underline decoration-[#111827]/30 underline-offset-4 transition hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">Sign in</a>
                <a href="{{ route('register') }}" class="hidden min-h-11 items-center rounded-full bg-[#2563EB] px-5 font-semibold text-white transition hover:-translate-y-px hover:bg-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] sm:inline-flex">Create account</a>
            </nav>
        </div>
    </header>

    <main id="top">
        <section class="landing-hero">
            <div class="landing-grid" aria-hidden="true"></div>

            <div class="landing-content mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 sm:px-8 sm:py-20 lg:min-h-[calc(100svh-4.5rem)] lg:grid-cols-[0.88fr_1.12fr] lg:gap-14 lg:py-12">
                <div class="max-w-xl">
                    <p class="mb-5 text-sm font-bold text-[#2563EB]">Recall for students</p>
                    <h1 class="text-5xl font-bold leading-[1.04] tracking-tight sm:text-6xl">AI study companion for students</h1>
                    <p class="mt-6 text-2xl font-semibold leading-tight sm:text-3xl">Turn your notes into recall.</p>
                    <p class="mt-4 max-w-lg text-base leading-7 text-[#4B5563] sm:text-lg sm:leading-8">
                        Turn lecture notes, textbooks, PDFs and class handouts into summaries, highlighted key ideas and active-recall quizzes.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#2563EB] px-6 text-sm font-bold text-white transition hover:-translate-y-px hover:bg-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">
                            Create your account
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center justify-center rounded-full px-5 text-sm font-semibold text-[#111827] underline decoration-[#111827]/30 underline-offset-4 transition hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">
                            Sign in
                        </a>
                    </div>
                </div>

                <aside class="mx-auto w-full max-w-[760px]">
                    <x-study-illustration />
                </aside>
            </div>
        </section>

        <section id="how-it-works" class="bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="max-w-2xl">
                    <p class="mb-4 text-sm font-bold text-[#2563EB]">How Recall works</p>
                    <h2 class="text-4xl font-bold leading-tight tracking-tight sm:text-5xl">From study material to recall practice</h2>
                    <p class="mt-5 text-base leading-7 text-[#4B5563] sm:text-lg sm:leading-8">
                        Keep the original material in view while you review ideas and practise what you have learned.
                    </p>
                </div>

                <ol class="mt-12 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-5">
                    <li class="border-t border-[#111827]/15 pt-5">
                        <span class="text-3xl font-bold text-[#2563EB]">01</span>
                        <h3 class="mt-4 text-lg font-bold">Organize subjects</h3>
                        <p class="mt-2 text-base leading-7 text-[#4B5563]">Keep study material and progress together by subject.</p>
                    </li>
                    <li class="border-t border-[#111827]/15 pt-5">
                        <span class="text-3xl font-bold text-[#2563EB]">02</span>
                        <h3 class="mt-4 text-lg font-bold">Open your material</h3>
                        <p class="mt-2 text-base leading-7 text-[#4B5563]">Work from notes, textbooks, PDFs and class handouts.</p>
                    </li>
                    <li class="border-t border-[#111827]/15 pt-5">
                        <span class="text-3xl font-bold text-[#2563EB]">03</span>
                        <h3 class="mt-4 text-lg font-bold">Review key ideas</h3>
                        <p class="mt-2 text-base leading-7 text-[#4B5563]">Read summaries, key terms and important passages beside the source.</p>
                    </li>
                    <li class="border-t border-[#111827]/15 pt-5">
                        <span class="text-3xl font-bold text-[#2563EB]">04</span>
                        <h3 class="mt-4 text-lg font-bold">Practise recall</h3>
                        <p class="mt-2 text-base leading-7 text-[#4B5563]">Create multiple-choice and identification quizzes from your material.</p>
                    </li>
                    <li class="border-t border-[#111827]/15 pt-5 sm:col-span-2 lg:col-span-1">
                        <span class="text-3xl font-bold text-[#2563EB]">05</span>
                        <h3 class="mt-4 text-lg font-bold">Track study sessions</h3>
                        <p class="mt-2 text-base leading-7 text-[#4B5563]">See your consistency through sessions, streaks and quiz accuracy.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section class="bg-[#111827] px-5 py-16 text-white sm:px-8 sm:py-20">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 sm:flex-row sm:items-center">
                <div class="max-w-2xl">
                    <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Start with the material you already study.</h2>
                    <p class="mt-4 text-base leading-7 text-[#D1D5DB]">Organize it by subject, review key ideas and practise with a quiz.</p>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#2563EB] px-6 text-sm font-bold text-white transition hover:-translate-y-px hover:bg-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                        Create your account
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center justify-center rounded-full px-4 text-sm font-semibold text-white underline decoration-white/40 underline-offset-4 transition hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                        Sign in
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-[#111827] px-5 py-5 text-center text-xs text-[#D1D5DB] sm:px-8">
        <p>&copy; {{ date('Y') }} Recall</p>
    </footer>
</body>
</html>
