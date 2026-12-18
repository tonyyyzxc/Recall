<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F7F7F4">
    <title>Recall | Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#F7F7F4] text-slate-900">
    <main class="flex flex-1 flex-col items-center justify-center px-4 py-6">
        <div class="w-full max-w-[340px]">
            <p class="flex items-center justify-center gap-2 text-2xl font-bold tracking-tight text-[#123B35]">
                <span class="grid size-8 place-items-center rounded-lg bg-[#123B35] text-sm font-black text-[#D6F36A]" aria-hidden="true">R</span>
                Recall
            </p>
            <h1 class="mt-4 text-center text-2xl font-semibold text-[#123B35]">Sign in</h1>

            @if (session('status'))
                <div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold">Email address</label>
                    <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}"
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-[#123B35] focus:ring-4 focus:ring-[#123B35]/10">
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="text-sm font-semibold">Password</label>
                        <span class="text-sm text-slate-500">Forgot password?</span>
                    </div>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-[#123B35] focus:ring-4 focus:ring-[#123B35]/10">
                </div>

                <button type="submit" class="w-full rounded-lg bg-[#123B35] py-2.5 text-sm font-semibold text-white transition hover:bg-[#1A5148] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#123B35]">
                    Sign in
                </button>
            </form>

            <div class="my-4 flex items-center gap-3 text-xs font-medium uppercase tracking-wide text-slate-400" aria-hidden="true">
                <span class="h-px flex-1 bg-slate-200"></span>
                <span>or</span>
                <span class="h-px flex-1 bg-slate-200"></span>
            </div>

            {{-- TODO: Add Google OAuth routes and configuration before enabling this button. --}}
            <button type="button" aria-describedby="google-sign-in-status"
                    class="flex w-full items-center justify-center gap-3 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700 opacity-75">
                <svg aria-hidden="true" viewBox="0 0 48 48" class="size-5">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.64 13.72 17.91 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.75 7.18l7.7 5.99c4.5-4.15 7.09-10.28 7.09-17.64z"/>
                    <path fill="#FBBC05" d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.9-5.81l-7.7-5.99c-2.13 1.43-4.86 2.27-8.2 2.27-6.29 0-11.62-4.24-13.53-9.94l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                <span>Continue with Google</span>
            </button>
            <span id="google-sign-in-status" class="sr-only">Google sign-in is not connected yet.</span>

            <p class="mt-4 text-center text-sm">
                New to Recall?
                <a href="{{ route('register') }}" class="font-semibold text-[#123B35] underline decoration-[#123B35]/30 underline-offset-4 hover:decoration-[#123B35]">Create an account</a>
            </p>
        </div>
    </main>
</body>
</html>
