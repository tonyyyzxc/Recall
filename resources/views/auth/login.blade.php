<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F7F7F4">
    <title>Recallio | Login</title>
    <link rel="stylesheet" href="{{ asset('assets/css/tailwind.css') }}">
</head>
<body class="flex min-h-screen flex-col bg-[#F7F7F4] text-slate-900">
    <main class="flex flex-1 flex-col items-center px-4 pt-12">
        <div class="w-full max-w-[340px]">
            <p class="flex items-center justify-center gap-2 text-2xl font-bold tracking-tight text-[#123B35]">
                <span class="grid size-8 place-items-center rounded-lg bg-[#123B35] text-sm font-black text-[#D6F36A]" aria-hidden="true">R</span>
                Recallio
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

            <p class="mt-6 text-center text-sm">
                New to Recallio?
                <a href="{{ route('register') }}" class="font-semibold text-[#123B35] underline decoration-[#123B35]/30 underline-offset-4 hover:decoration-[#123B35]">Create an account</a>
            </p>
        </div>
    </main>
</body>
</html>
