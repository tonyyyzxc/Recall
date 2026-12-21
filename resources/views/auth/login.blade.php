<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FCFCFD">
    <title>Recall | Sign in</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="recall-auth min-h-svh bg-[#FCFCFD] text-[#172033] antialiased">
    <main class="relative z-10 flex min-h-svh items-center justify-center px-6 py-12">
        <section class="recall-auth-content w-full max-w-[390px]">
            <a href="{{ url('/') }}" class="mx-auto mb-8 flex w-fit rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]" aria-label="Recall home">
                <img src="{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}" width="142" height="65" alt="Recall" class="block h-auto w-[142px]">
            </a>

            <header class="mb-8 text-center">
                <h1 class="text-[30px] font-bold leading-tight tracking-[-0.04em] text-[#172033]">Sign in</h1>
                <p class="mt-2 text-[15px] leading-6 text-[#667085]">Welcome back. Enter your details to continue.</p>
            </header>

            @if (session('status'))
                <div class="mb-5 rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-800" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-[13px] font-semibold text-[#344054]">Email address</label>
                    <div class="relative mt-2">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-[#98A2B3]">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                        <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}"
                               class="min-h-12 w-full rounded-lg border border-[#D0D5DD] bg-white py-3 pl-11 pr-4 text-base text-[#172033] outline-none transition-[border-color,box-shadow] placeholder:text-[#98A2B3] focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-3">
                        <label for="password" class="text-[13px] font-semibold text-[#344054]">Password</label>
                        <span class="text-[13px] font-semibold text-[#2563EB]">Forgot password?</span>
                    </div>
                    <div class="relative mt-2">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-[#98A2B3]">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                        </svg>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="min-h-12 w-full rounded-lg border border-[#D0D5DD] bg-white py-3 pl-11 pr-12 text-base text-[#172033] outline-none transition-[border-color,box-shadow] placeholder:text-[#98A2B3] focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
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
                </div>

                <button type="submit" class="group inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-lg bg-[#2563EB] px-4 py-3 text-sm font-semibold text-white transition-[background-color,box-shadow,transform] hover:-translate-y-0.5 hover:bg-[#1D4ED8] hover:shadow-[0_6px_14px_rgba(37,99,235,0.18)] active:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] motion-reduce:transition-none">
                    <span>Continue</span>
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform group-hover:translate-x-0.5 motion-reduce:transition-none">
                        <path d="M3.5 10h13m-5-5 5 5-5 5"/>
                    </svg>
                </button>
            </form>

            <div class="my-6 flex items-center gap-3 text-[13px] font-medium text-[#98A2B3]">
                <span aria-hidden="true" class="h-px flex-1 bg-[#EAECF0]"></span>
                <span>or</span>
                <span aria-hidden="true" class="h-px flex-1 bg-[#EAECF0]"></span>
            </div>

            <button type="button" disabled aria-describedby="google-sign-in-status"
                    class="flex min-h-12 w-full cursor-not-allowed items-center justify-center gap-3 rounded-lg border border-[#D0D5DD] bg-white px-3 py-3 text-sm font-semibold text-[#475467]">
                <svg aria-hidden="true" viewBox="0 0 48 48" class="size-[18px]">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.64 13.72 17.91 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.75 7.18l7.7 5.99c4.5-4.15 7.09-10.28 7.09-17.64z"/>
                    <path fill="#FBBC05" d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.9-5.81l-7.7-5.99c-2.13 1.43-4.86 2.27-8.2 2.27-6.29 0-11.62-4.24-13.53-9.94l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                <span>Continue with Google</span>
            </button>
            <span id="google-sign-in-status" class="sr-only">Google sign-in is not connected yet.</span>

            <p class="mt-7 text-center text-sm text-[#667085]">
                Don’t have an account?
                <a href="{{ route('register') }}" class="landing-link-underline inline-block font-semibold text-[#2563EB] focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB]">Create one.</a>
            </p>
        </section>
    </main>
</body>
</html>
