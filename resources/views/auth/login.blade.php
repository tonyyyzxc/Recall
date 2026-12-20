<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFFFFF">
    <title>Recall | Sign in</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="recall-auth min-h-screen bg-white text-[#111827] antialiased" style="background-image: radial-gradient(ellipse at 50% 0%, #EFF6FF 0%, #FFFFFF 58%);">
    <main class="flex min-h-screen items-center justify-center px-5 py-10">
        <div class="w-full max-w-[420px] rounded-3xl border border-[#111827]/10 bg-white p-6 shadow-[0_24px_80px_rgba(17,24,39,0.08)] sm:p-9">
            <a href="{{ url('/') }}" class="inline-flex rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]" aria-label="Recall home">
                <span class="font-display text-3xl font-semibold tracking-tight">Recall</span>
            </a>
            <p class="mt-2 text-sm text-slate-600">Stop rereading. Start recalling.</p>
            <h1 class="mt-8 text-2xl font-bold tracking-tight">Sign in</h1>

            @if (session('status'))
                <div class="mt-5 rounded-xl border border-blue-100 bg-blue-50 p-3 text-sm text-blue-800">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-100 bg-red-50 p-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="mt-7 space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold">Email address</label>
                    <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-[#111827] outline-none placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="text-sm font-semibold">Password</label>
                        <span class="text-sm text-slate-500">Forgot password?</span>
                    </div>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-[#111827] outline-none placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                </div>

                <button type="submit" class="min-h-12 w-full rounded-xl bg-[#2563EB] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB]">
                    Sign in
                </button>
            </form>

            <div class="my-5 flex items-center gap-3 text-xs font-semibold text-slate-400" aria-hidden="true">
                <span class="h-px flex-1 bg-slate-200"></span>
                <span>or</span>
                <span class="h-px flex-1 bg-slate-200"></span>
            </div>

            {{-- TODO: Add Google OAuth routes and configuration before enabling this button. --}}
            <button type="button" aria-describedby="google-sign-in-status"
                    class="flex min-h-12 w-full items-center justify-center gap-3 rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm font-semibold text-slate-700 opacity-75 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB]">
                <svg aria-hidden="true" viewBox="0 0 48 48" class="size-5">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.64 13.72 17.91 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.75 7.18l7.7 5.99c4.5-4.15 7.09-10.28 7.09-17.64z"/>
                    <path fill="#FBBC05" d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.9-5.81l-7.7-5.99c-2.13 1.43-4.86 2.27-8.2 2.27-6.29 0-11.62-4.24-13.53-9.94l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                <span>Continue with Google</span>
            </button>
            <span id="google-sign-in-status" class="sr-only">Google sign-in is not connected yet.</span>

            <p class="mt-6 text-center text-sm text-slate-600">
                New to Recall?
                <a href="{{ route('register') }}" class="font-semibold text-[#2563EB] underline decoration-[#2563EB]/30 underline-offset-4 hover:decoration-[#2563EB]">Create an account</a>
            </p>
        </div>
    </main>
</body>
</html>
