<!DOCTYPE html>
<html lang="en" data-type="software" data-theme="light" class="recall-landing-page">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFFFFF">
    <meta name="description" content="Recall turns your notes into short summaries, key ideas, and active-recall quizzes for students.">
    <meta property="og:title" content="Recall: AI study companion for students">
    <meta property="og:description" content="Turn your notes into short summaries, key ideas, and active-recall quizzes.">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary">
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Recall: AI study companion for students</title>
    <script>
        (function () {
            try {
                var forced = new URLSearchParams(window.location.search).get('theme');
                var saved = localStorage.getItem('recall-theme');
                var theme = (forced === 'dark' || forced === 'light') ? forced : saved;
                document.documentElement.dataset.theme = theme === 'dark' ? 'dark' : 'light';
            } catch (error) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="recall-landing bg-white text-[#111827] antialiased dark:bg-[#0f172a] dark:text-slate-100 motion-safe:transition-colors motion-safe:duration-500 motion-safe:ease-in-out motion-reduce:transition-none">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:inline-flex focus:min-h-11 focus:items-center focus:rounded-full focus:bg-[#2563EB] focus:px-4 focus:text-sm focus:font-semibold focus:text-white focus:shadow-sm focus:outline-2 focus:outline-offset-2 focus:outline-[#2563EB]">Skip to content</a>
    <header id="top" class="relative z-20 border-b border-[#111827]/10 bg-transparent dark:border-white/10 motion-safe:transition-colors motion-safe:duration-500 motion-safe:ease-in-out motion-reduce:transition-none">
        <div class="mx-auto flex min-h-18 max-w-7xl flex-wrap items-center justify-between gap-y-2 px-5 py-2 sm:px-8 md:min-h-18 md:flex-nowrap md:gap-y-0 md:py-0">
            <a href="#top" data-brand-kind="image" style="--brand-mask-image: url('{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}')" class="recall-brand-link inline-flex items-center gap-3 rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]" aria-label="Recall home">
                <img src="{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}" width="132" height="61" alt="" class="recall-brand-mark block h-auto w-[108px] sm:w-[132px]">
            </a>
            <nav aria-label="Main navigation" class="order-3 flex w-full items-center justify-end gap-3 md:order-2 md:w-auto md:gap-4">
                <a href="#how-it-works" class="hidden min-h-11 items-center rounded-sm text-sm font-semibold text-[#4B5563] transition-colors hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:text-blue-400 motion-safe:duration-200 motion-reduce:transition-none md:inline-flex md:min-h-10">How it works</a>
                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-full px-4 text-sm font-semibold text-[#111827] transition-colors hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] active:bg-slate-200 dark:text-slate-100 dark:hover:bg-white/10 dark:active:bg-white/15 motion-safe:duration-200 motion-reduce:transition-none md:min-h-10">Sign in</a>
                <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-full bg-[#2563EB] px-4 text-sm font-semibold text-white shadow-sm shadow-blue-600/25 transition-colors hover:bg-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] active:bg-[#1E40AF] motion-safe:duration-200 motion-reduce:transition-none md:min-h-10">Get started</a>
            </nav>
            <div class="order-2 flex items-center gap-2 md:order-3">
                <button type="button" data-theme-toggle aria-label="Switch to dark mode" aria-pressed="false" class="relative inline-flex size-11 items-center justify-center rounded-full text-[#111827] transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-100 dark:hover:bg-white/10 motion-safe:transition-colors motion-safe:duration-500 motion-reduce:transition-none">
                    <svg data-theme-icon="moon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5 transition duration-300 ease-in-out motion-reduce:transition-none">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                    </svg>
                    <svg data-theme-icon="sun" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute size-5 scale-0 rotate-90 opacity-0 transition duration-300 ease-in-out motion-reduce:transition-none">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
                    </svg>
                </button>
                <span aria-hidden="true" class="text-slate-400 dark:text-slate-500">|</span>
                <a href="https://github.com/tonyyyzxc/Recall" target="_blank" rel="noopener noreferrer" aria-label="Recall on GitHub" class="inline-flex size-11 items-center justify-center rounded-full text-[#111827] transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-100 dark:hover:bg-white/10 motion-safe:transition-colors motion-safe:duration-500 motion-reduce:transition-none">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                        <path d="M12 .7C5.8.7.7 5.8.7 12c0 5 3.2 9.2 7.6 10.7.6.1.8-.3.8-.6v-2.1c-3.1.7-3.8-1.3-3.8-1.3-.5-1.3-1.2-1.7-1.2-1.7-1-.7.1-.7.1-.7 1.1.1 1.5 1.1 1.5 1.1.9 1.5 2.4 1.1 3 .8.1-.7.3-1.1.6-1.4-2.5-.3-5.1-1.2-5.1-5.5 0-1.2.4-2.1 1.1-2.9-.1-.3-.5-1.4.1-2.9 0 0 .9-.3 3 1.1a10.5 10.5 0 0 1 5.5 0c2.1-1.4 3-1.1 3-1.1.6 1.5.2 2.6.1 2.9.7.8 1.1 1.7 1.1 2.9 0 4.3-2.6 5.2-5.1 5.5.4.3.7.9.7 1.8v2.7c0 .3.2.7.8.6 4.4-1.5 7.6-5.7 7.6-10.7C23.3 5.8 18.2.7 12 .7Z"/>
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <main id="main">
        <section class="landing-hero bg-white dark:bg-[#0f172a] motion-safe:transition-colors motion-safe:duration-500 motion-safe:ease-in-out motion-reduce:transition-none">
            <div class="landing-grid" aria-hidden="true"></div>

            <div class="landing-content mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 sm:px-8 sm:py-20 lg:min-h-[calc(100svh-4.5rem)] lg:grid-cols-[0.88fr_1.12fr] lg:gap-14 lg:py-12">
                <div class="max-w-xl">
                    <p class="mb-5 text-sm font-bold text-[#2563EB]">An investment in knowledge pays the best interest.</p>
                    <h1 class="text-5xl font-bold leading-[1.04] tracking-tight sm:text-6xl">Reading feels like learning. Recall proves it,</h1>
                    <p class="mt-6 text-2xl font-semibold leading-tight sm:text-3xl">one question at a time.</p>
                    <p class="mt-4 max-w-lg text-base leading-7 text-[#4B5563] sm:text-lg sm:leading-8 dark:text-slate-300 motion-safe:transition-colors motion-safe:duration-500 motion-reduce:transition-none">
                        Turn your notes into short summaries, key ideas, and active-recall quizzes.
                    </p>
                </div>

                <aside class="mx-auto w-full max-w-[760px]">
                    <x-study-illustration />
                </aside>
            </div>
        </section>

        <x-features-loop />

        <section id="how-it-works" class="bg-white py-20 sm:py-24 dark:bg-[#0f172a] motion-safe:transition-colors motion-safe:duration-500 motion-safe:ease-in-out motion-reduce:transition-none">
            <div class="mx-auto max-w-[1200px] px-5 sm:px-8">
                <div class="max-w-2xl">
                    <p class="mb-4 text-sm font-bold text-[#2563EB]">How Recall works</p>
                    <h2 class="text-4xl font-bold leading-tight tracking-tight sm:text-5xl">From study material to recall practice</h2>
                    <p class="mt-5 text-base leading-7 text-[#4B5563] sm:text-lg sm:leading-8 dark:text-slate-300 motion-safe:transition-colors motion-safe:duration-500 motion-reduce:transition-none">
                        Keep your note text in view while you review ideas and practice what you have learned.
                    </p>
                </div>

                <div data-study-timeline class="mt-12">
                    <div data-timeline-track class="relative">
                        <div aria-hidden="true" class="absolute bottom-4 left-[9px] top-[15px] w-0.5 bg-[#BFDBFE] lg:bottom-auto lg:left-[9px] lg:right-[calc(20%_-_9px)] lg:top-[9px] lg:h-0.5 lg:w-auto"></div>
                        <div data-timeline-progress aria-hidden="true" class="absolute bottom-4 left-[9px] top-[15px] w-0.5 origin-top bg-[#2563EB] [transform:scaleY(0)] motion-safe:transition-transform motion-safe:duration-300 motion-reduce:transition-none lg:bottom-auto lg:left-[9px] lg:right-[calc(20%_-_9px)] lg:top-[9px] lg:h-0.5 lg:w-auto lg:origin-left lg:[transform:scaleX(0)]"></div>

                        <ol class="relative grid gap-8 lg:grid-cols-5 lg:gap-0">
                            <li>
                                <button type="button" data-timeline-step data-detail="Create a subject and upload your notes so everything stays together." aria-pressed="false" class="group relative flex w-full flex-col items-start pl-9 text-left focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] motion-safe:transition-[opacity,transform] motion-safe:duration-500 motion-safe:ease-out motion-reduce:transition-none lg:pl-0 lg:pt-10">
                                    <span aria-hidden="true" class="absolute left-0 top-[6px] size-[18px] rounded-full border-[3px] border-[#2563EB] bg-white motion-safe:transition-colors group-aria-pressed:bg-[#2563EB] group-aria-pressed:scale-110 motion-reduce:transition-none dark:bg-[#0f172a] lg:top-0"></span>
                                    <span class="text-3xl font-extrabold text-[#2563EB]">01</span>
                                    <span class="mt-2 text-lg font-bold text-[#0f172a] dark:text-slate-100">Organize by subject</span>
                                    <span class="mt-2 text-base leading-7 text-[#475569] dark:text-slate-300">Keep notes and quizzes in one subject, with topics for finer focus.</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" data-timeline-step data-detail="Recall extracts text from TXT, Markdown, PDF, PPTX, and DOCX notes, with page or slide references where available." aria-pressed="false" class="group relative flex w-full flex-col items-start pl-9 text-left focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] motion-safe:transition-[opacity,transform] motion-safe:duration-500 motion-safe:ease-out motion-reduce:transition-none lg:pl-0 lg:pt-10">
                                    <span aria-hidden="true" class="absolute left-0 top-[6px] size-[18px] rounded-full border-[3px] border-[#2563EB] bg-white motion-safe:transition-colors group-aria-pressed:bg-[#2563EB] group-aria-pressed:scale-110 motion-reduce:transition-none dark:bg-[#0f172a] lg:top-0"></span>
                                    <span class="text-3xl font-extrabold text-[#2563EB]">02</span>
                                    <span class="mt-2 text-lg font-bold text-[#0f172a] dark:text-slate-100">Open a note</span>
                                    <span class="mt-2 text-base leading-7 text-[#475569] dark:text-slate-300">Read the extracted text from your PDF, PPTX, DOCX, TXT, or Markdown notes.</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" data-timeline-step data-detail="Summaries and key ideas are generated from your note and cited back to it." aria-pressed="false" class="group relative flex w-full flex-col items-start pl-9 text-left focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] motion-safe:transition-[opacity,transform] motion-safe:duration-500 motion-safe:ease-out motion-reduce:transition-none lg:pl-0 lg:pt-10">
                                    <span aria-hidden="true" class="absolute left-0 top-[6px] size-[18px] rounded-full border-[3px] border-[#2563EB] bg-white motion-safe:transition-colors group-aria-pressed:bg-[#2563EB] group-aria-pressed:scale-110 motion-reduce:transition-none dark:bg-[#0f172a] lg:top-0"></span>
                                    <span class="text-3xl font-extrabold text-[#2563EB]">03</span>
                                    <span class="mt-2 text-lg font-bold text-[#0f172a] dark:text-slate-100">Review key ideas</span>
                                    <span class="mt-2 text-base leading-7 text-[#475569] dark:text-slate-300">Read summaries and key ideas beside your note, each cited to its source.</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" data-timeline-step data-detail="Quizzes are generated from your own note text." aria-pressed="false" class="group relative flex w-full flex-col items-start pl-9 text-left focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] motion-safe:transition-[opacity,transform] motion-safe:duration-500 motion-safe:ease-out motion-reduce:transition-none lg:pl-0 lg:pt-10">
                                    <span aria-hidden="true" class="absolute left-0 top-[6px] size-[18px] rounded-full border-[3px] border-[#2563EB] bg-white motion-safe:transition-colors group-aria-pressed:bg-[#2563EB] group-aria-pressed:scale-110 motion-reduce:transition-none dark:bg-[#0f172a] lg:top-0"></span>
                                    <span class="text-3xl font-extrabold text-[#2563EB]">04</span>
                                    <span class="mt-2 text-lg font-bold text-[#0f172a] dark:text-slate-100">Practice recall</span>
                                    <span class="mt-2 text-base leading-7 text-[#475569] dark:text-slate-300">Create multiple-choice and identification quizzes from your notes.</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" data-timeline-step data-detail="Use accuracy, study time, and due topics to decide what to review next." aria-pressed="false" class="group relative flex w-full flex-col items-start pl-9 text-left focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] motion-safe:transition-[opacity,transform] motion-safe:duration-500 motion-safe:ease-out motion-reduce:transition-none lg:pl-0 lg:pt-10">
                                    <span aria-hidden="true" class="absolute left-0 top-[6px] size-[18px] rounded-full border-[3px] border-[#2563EB] bg-white motion-safe:transition-colors group-aria-pressed:bg-[#2563EB] group-aria-pressed:scale-110 motion-reduce:transition-none dark:bg-[#0f172a] lg:top-0"></span>
                                    <span class="text-3xl font-extrabold text-[#2563EB]">05</span>
                                    <span class="mt-2 text-lg font-bold text-[#0f172a] dark:text-slate-100">Track progress</span>
                                    <span class="mt-2 text-base leading-7 text-[#475569] dark:text-slate-300">See your day streak, quiz accuracy, and study time, then revisit due topics.</span>
                                </button>
                            </li>
                        </ol>
                    </div>
                    <p data-timeline-detail aria-live="polite" class="mt-10 min-h-7 text-base text-[#475569] dark:text-slate-300">Hover over or select a step to see where it fits in the flow.</p>
                </div>
            </div>
        </section>
    </main>

    @include('partials.landing-footer')
</body>
</html>
