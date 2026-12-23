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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="recall-landing bg-white text-[#111827] antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-[#2563EB] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">Skip to content</a>

    <header id="top" class="border-b border-[#E2E8F0] bg-white">
        <div class="mx-auto flex min-h-18 max-w-7xl items-center justify-between gap-4 px-5 py-2 sm:px-8">
            <a href="{{ url('/') }}" data-brand-kind="image" style="--brand-mask-image: url('{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}')" aria-label="Recall home" class="recall-brand-link inline-flex items-center rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">
                <img src="{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}" width="132" height="61" alt="" class="recall-brand-mark block h-auto w-[108px] sm:w-[132px]">
            </a>
            <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center gap-1.5 rounded-full px-3 text-sm font-semibold text-[#475569] transition hover:bg-slate-100 hover:text-[#111827] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] motion-reduce:transition-none">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M19 12H5m7-7-7 7 7 7"/>
                </svg>
                Back to home
            </a>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    @include('partials.landing-footer')
</body>
</html>
