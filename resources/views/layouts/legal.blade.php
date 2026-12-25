<!DOCTYPE html>
<html lang="en" data-type="software" data-theme="light" class="recall-landing-page">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFFFFF">
    <meta name="description" content="@yield('meta_description')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>@yield('title') | Recall</title>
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
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-[#2563EB] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">Skip to content</a>

    <header id="top" class="border-b border-[#E2E8F0] bg-white dark:border-white/10 dark:bg-[#0f172a] motion-safe:transition-colors motion-safe:duration-500 motion-reduce:transition-none">
        <div class="mx-auto flex min-h-18 max-w-7xl flex-wrap items-center justify-between gap-x-4 gap-y-2 px-5 py-2 sm:px-8">
            <a href="{{ url('/') }}" data-brand-kind="image" style="--brand-mask-image: url('{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}')" aria-label="Recall home" class="recall-brand-link inline-flex items-center rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">
                <img src="{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}" width="132" height="61" alt="" class="recall-brand-mark block h-auto w-[108px] sm:w-[132px]">
            </a>
            <div class="flex items-center gap-2">
                <button type="button" data-theme-toggle aria-label="Switch to dark mode" aria-pressed="false" class="relative inline-flex size-11 items-center justify-center rounded-full text-[#111827] transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-100 dark:hover:bg-white/10 motion-safe:transition-colors motion-safe:duration-500 motion-reduce:transition-none">
                    <svg data-theme-icon="moon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5 transition duration-300 ease-in-out motion-reduce:transition-none">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                    </svg>
                    <svg data-theme-icon="sun" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute size-5 scale-0 rotate-90 opacity-0 transition duration-300 ease-in-out motion-reduce:transition-none">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
                    </svg>
                </button>
                <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center gap-1.5 rounded-full px-3 text-sm font-semibold text-[#475569] transition hover:bg-slate-100 hover:text-[#111827] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-slate-100 motion-reduce:transition-none">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                        <path d="M19 12H5m7-7-7 7 7 7"/>
                    </svg>
                    Back to home
                </a>
            </div>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    @include('partials.landing-footer')
</body>
</html>
