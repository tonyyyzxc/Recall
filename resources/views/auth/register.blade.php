<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFFFFF">
    <title>Recall | Create account</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="recall-auth min-h-screen bg-white text-[#111827] antialiased" style="background-image: radial-gradient(ellipse at 50% 0%, #EFF6FF 0%, #FFFFFF 58%);">
    <main class="flex min-h-screen items-center justify-center px-5 py-10">
        <div class="my-auto w-full max-w-[420px] rounded-3xl border border-[#111827]/10 bg-white p-6 shadow-[0_24px_80px_rgba(17,24,39,0.08)] sm:p-9">
            <a href="{{ url('/') }}" class="inline-flex rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]" aria-label="Recall home">
                <span class="font-display text-3xl font-semibold tracking-tight">Recall</span>
            </a>
            <p class="mt-2 text-sm text-slate-600">Stop rereading. Start recalling.</p>
            <h1 class="mt-8 text-2xl font-bold tracking-tight">Create your account</h1>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-100 bg-red-50 p-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            <form class="mt-7 space-y-5" action="{{ route('register.store') }}" method="POST">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-semibold">Name</label>
                    <input id="name" name="name" type="text" required autocomplete="name" placeholder="Your name" value="{{ old('name') }}"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-[#111827] outline-none placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold">Email address</label>
                    <input id="email" name="email" type="email" required autocomplete="email" placeholder="you@example.com" value="{{ old('email') }}"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-[#111827] outline-none placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Create a password"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-[#111827] outline-none placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Confirm password"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-[#111827] outline-none placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10">
                </div>

                <button type="submit" class="min-h-12 w-full rounded-xl bg-[#2563EB] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB]">
                    Create account
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-[#2563EB] underline decoration-[#2563EB]/30 underline-offset-4 hover:decoration-[#2563EB]">Sign in</a>
            </p>
        </div>
    </main>
</body>
</html>
