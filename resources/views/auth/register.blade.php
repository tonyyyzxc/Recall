<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FCFCFD">
    <title>Recall | Create account</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="recall-auth min-h-svh bg-[#FCFCFD] text-[#172033] antialiased">
    <main class="relative z-10 flex min-h-svh items-center justify-center px-6 py-6">
        <section class="recall-auth-content my-auto w-full max-w-[390px]">
            <a href="{{ url('/') }}" class="mx-auto mb-4 flex w-fit rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]" aria-label="Recall home">
                <img src="{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}" width="128" height="59" alt="Recall" class="block h-auto w-32">
            </a>

            <header class="mb-5 text-center">
                <h1 class="text-[26px] font-bold leading-tight tracking-[-0.04em] text-[#172033]">Create your account</h1>
                <p class="mt-1 text-sm leading-5 text-[#667085]">Organize notes and practice what you learn.</p>
            </header>

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label for="name" class="block text-[13px] font-semibold text-[#344054]">Name</label>
                    <div class="relative mt-1">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-[#98A2B3]">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21a7 7 0 0 1 14 0"/>
                        </svg>
                        <input id="name" name="name" type="text" required autocomplete="name" placeholder="Your name" value="{{ old('name') }}"
                               class="min-h-11 w-full rounded-lg border border-[#D0D5DD] bg-white py-2 pl-11 pr-4 text-base text-[#172033] outline-none transition-[border-color,box-shadow] placeholder:text-[#98A2B3] focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-[13px] font-semibold text-[#344054]">Email address</label>
                    <div class="relative mt-1">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-[#98A2B3]">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                        <input id="email" name="email" type="email" required autocomplete="email" placeholder="you@example.com" value="{{ old('email') }}"
                               class="min-h-11 w-full rounded-lg border border-[#D0D5DD] bg-white py-2 pl-11 pr-4 text-base text-[#172033] outline-none transition-[border-color,box-shadow] placeholder:text-[#98A2B3] focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-[13px] font-semibold text-[#344054]">Password</label>
                    <div class="relative mt-1">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-[#98A2B3]">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                        </svg>
                        <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Create a password" aria-describedby="password-requirements"
                               class="min-h-11 w-full rounded-lg border border-[#D0D5DD] bg-white py-2 pl-11 pr-12 text-base text-[#172033] outline-none transition-[border-color,box-shadow] placeholder:text-[#98A2B3] focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                        <button type="button" data-password-toggle aria-controls="password" aria-label="Show password" aria-pressed="false"
                                class="absolute right-0 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-md text-[#667085] transition-colors hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-[#2563EB]">
                            <svg data-password-icon="show" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-[18px]">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg data-password-icon="hide" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="hidden size-[18px]">
                                <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.4 0 2.6-.3 3.7-.8"/>
                            </svg>
                        </button>
                    </div>
                    <p id="password-requirements" class="mt-1 text-[13px] leading-5 text-[#667085]">Use at least 8 characters, including a letter and a number.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[13px] font-semibold text-[#344054]">Confirm password</label>
                    <div class="relative mt-1">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-[#98A2B3]">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                        </svg>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Confirm your password"
                               class="min-h-11 w-full rounded-lg border border-[#D0D5DD] bg-white py-2 pl-11 pr-12 text-base text-[#172033] outline-none transition-[border-color,box-shadow] placeholder:text-[#98A2B3] focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                        <button type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Show password" aria-pressed="false"
                                class="absolute right-0 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-md text-[#667085] transition-colors hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-[#2563EB]">
                            <svg data-password-icon="show" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-[18px]">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg data-password-icon="hide" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="hidden size-[18px]">
                                <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.4 0 2.6-.3 3.7-.8"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="group inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-[#2563EB] px-4 py-2 text-sm font-semibold text-white transition-[background-color,box-shadow,transform] hover:-translate-y-0.5 hover:bg-[#1D4ED8] hover:shadow-[0_6px_14px_rgba(37,99,235,0.18)] active:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] motion-reduce:transition-none">
                    <span>Create account</span>
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform group-hover:translate-x-0.5 motion-reduce:transition-none">
                        <path d="M3.5 10h13m-5-5 5 5-5 5"/>
                    </svg>
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-[#667085]">
                Already have an account?
                <a href="{{ route('login') }}" class="landing-link-underline inline-block font-semibold text-[#2563EB] focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB]">Sign in</a>
            </p>
        </section>
    </main>
</body>
</html>
