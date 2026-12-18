<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F7F7F4">
    <title>Recallio | Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F7F4] text-slate-900 antialiased">
    <!-- Static dashboard content; replace the sample values with PHP output. -->
    <div class="min-h-screen lg:flex">
        <aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white lg:fixed lg:inset-y-0 lg:flex lg:flex-col">
            <a href="#top" class="flex h-[76px] items-center gap-3 border-b border-slate-100 px-6 text-xl font-bold tracking-tight text-[#123B35]">
                <span class="grid size-9 place-items-center rounded-xl bg-[#123B35] text-base font-black text-[#D6F36A]" aria-hidden="true">R</span>
                Recallio
            </a>

            <nav aria-label="Main navigation" class="flex-1 space-y-1 px-4 py-6">
                <a href="#top" aria-current="page" class="flex min-h-11 items-center gap-3 rounded-xl bg-[#123B35]/[0.07] px-3 text-sm font-semibold text-[#123B35]">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 10.5 8.25-6.75 8.25 6.75v9a.75.75 0 0 1-.75.75h-5.25v-6h-4.5v6H4.5a.75.75 0 0 1-.75-.75v-9Z"/>
                    </svg>
                    Dashboard
                </a>
                <a href="#decks" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 4.5h11.25a2.25 2.25 0 0 1 2.25 2.25v12.75H7.5a2.25 2.25 0 0 1-2.25-2.25V4.5Zm0 0v12.75A2.25 2.25 0 0 1 3 19.5"/>
                        <path stroke-linecap="round" d="M9 8.25h6m-6 3.75h6"/>
                    </svg>
                    My decks
                </a>
                <a href="#review" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    Study plan
                </a>
                <a href="#activity" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5V12m5 7.5V7.5m5 12V10.5m5 9V4.5"/>
                    </svg>
                    Progress
                </a>
            </nav>

            <div class="border-t border-slate-100 p-4">
                <div id="profile" class="flex items-center gap-3 rounded-xl p-2">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#E8EDDF] text-sm font-semibold text-[#123B35]" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                        <span class="block text-xs text-slate-500">Your account</span>
                    </span>
                    <svg class="size-4 text-slate-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/>
                    </svg>
                </div>
            </div>
        </aside>

        <div class="min-w-0 flex-1 lg:ml-64">
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto flex min-h-[76px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <a href="#top" class="flex items-center gap-2 text-lg font-bold tracking-tight text-[#123B35] lg:hidden">
                        <span class="grid size-8 place-items-center rounded-lg bg-[#123B35] text-sm font-black text-[#D6F36A]" aria-hidden="true">R</span>
                        Recallio
                    </a>
                    <p class="hidden text-sm text-slate-500 lg:block">Your study space</p>
                    <div class="flex items-center gap-3">
                        <label class="relative hidden sm:block">
                            <span class="sr-only">Search your decks</span>
                            <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5"/>
                            </svg>
                            <input type="search" name="search" placeholder="Search decks" class="h-10 w-56 rounded-xl border border-slate-200 bg-[#FAFAF8] pl-9 pr-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#123B35] focus:ring-4 focus:ring-[#123B35]/10">
                        </label>
                        <span class="grid size-9 place-items-center rounded-full bg-[#E8EDDF] text-sm font-semibold text-[#123B35] lg:hidden" aria-label="{{ auth()->user()->name }}">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg px-3 py-2 text-sm font-semibold text-[#123B35] transition hover:bg-[#123B35]/[0.06]">Sign out</button>
                        </form>
                    </div>
                </div>
                <nav aria-label="Mobile navigation" class="flex gap-2 overflow-x-auto border-t border-slate-100 px-4 py-2 lg:hidden">
                    <a href="#top" aria-current="page" class="shrink-0 rounded-lg bg-[#123B35] px-3 py-2 text-sm font-medium text-white">Dashboard</a>
                    <a href="#decks" class="shrink-0 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">My decks</a>
                    <a href="#review" class="shrink-0 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Study plan</a>
                    <a href="#activity" class="shrink-0 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Progress</a>
                </nav>
            </header>

            <main id="top" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
                <section aria-labelledby="welcome-heading" class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Your learning dashboard</p>
                        <h1 id="welcome-heading" class="mt-2 text-3xl font-bold tracking-tight text-[#123B35] sm:text-4xl">Ready when you are.</h1>
                        <p class="mt-2 text-base text-slate-600">Pick a deck and keep your learning moving.</p>
                    </div>
                    <a href="#decks" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#123B35] px-5 text-sm font-semibold text-white transition hover:bg-[#1A5148] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#123B35]">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M12 5v14m-7-7h14"/>
                        </svg>
                        Create a deck
                    </a>
                </section>

                <section aria-label="Study overview" class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="rounded-2xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-600">Cards due today</p>
                            <span class="grid size-9 place-items-center rounded-xl bg-[#F0F5D9] text-[#45651F]" aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">12</p>
                        <p class="mt-1 text-sm text-slate-500">Across your decks</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-600">Active decks</p>
                            <span class="grid size-9 place-items-center rounded-xl bg-[#E8F1EE] text-[#123B35]" aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 4.5h11.25a2.25 2.25 0 0 1 2.25 2.25v12.75H7.5a2.25 2.25 0 0 1-2.25-2.25V4.5Zm0 0v12.75A2.25 2.25 0 0 1 3 19.5"/>
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">4</p>
                        <p class="mt-1 text-sm text-slate-500">Ready for a review</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-600">Study streak</p>
                            <span class="grid size-9 place-items-center rounded-xl bg-[#FFF1D8] text-[#8A5710]" aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a7 7 0 0 0 7-7c0-3.5-2.5-5.5-3.5-8.5-.5 2-1.5 3-2.5 3.5C12.5 5.5 10 3 8 2c.5 4-3 6.5-3 12a7 7 0 0 0 7 7Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a3 3 0 0 0 3-3c0-1.5-1-2.5-1.5-4-.5 1-1 1.5-1.5 1.5-.5-2-1.5-3-2.5-4-.5 2-1 3-1 4.5a3.5 3.5 0 0 0 3.5 5Z"/>
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">5 days</p>
                        <p class="mt-1 text-sm text-slate-500">A little practice adds up</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-600">Recall rate</p>
                            <span class="grid size-9 place-items-center rounded-xl bg-[#EAF0FB] text-[#355789]" aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 4.5 4.5 10.5-10.5"/>
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">86%</p>
                        <p class="mt-1 text-sm text-slate-500">For your recent reviews</p>
                    </article>
                </section>

                <div class="mt-8 grid items-start gap-6 xl:grid-cols-[minmax(0,1.55fr)_minmax(320px,0.85fr)]">
                    <div class="space-y-6">
                        <section id="review" aria-labelledby="review-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                            <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
                                <div>
                                    <p class="text-sm font-semibold text-[#52715E]">Your next session</p>
                                    <h2 id="review-heading" class="mt-2 text-2xl font-bold tracking-tight text-[#123B35]">Today's review</h2>
                                    <p class="mt-2 max-w-md text-sm leading-6 text-slate-600">Review cards that are ready, and strengthen what you already know.</p>
                                    <a href="#decks" class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#123B35] px-5 text-sm font-semibold text-white transition hover:bg-[#1A5148] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#123B35]">
                                        Start reviewing
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                        </svg>
                                    </a>
                                </div>
                                <div class="flex items-center gap-4 rounded-2xl bg-[#F7F7F4] px-5 py-4 sm:min-w-36 sm:flex-col sm:gap-1 sm:text-center">
                                    <span class="text-4xl font-bold tracking-tight text-[#123B35]">12</span>
                                    <span class="text-sm text-slate-600">cards to review</span>
                                </div>
                            </div>
                            <div class="border-t border-slate-100 bg-[#FCFCFA] px-6 py-4 sm:px-8">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-slate-700">Daily goal</span>
                                    <span class="text-slate-500">8 of 12 cards</span>
                                </div>
                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200" role="progressbar" aria-label="Daily study goal" aria-valuemin="0" aria-valuemax="12" aria-valuenow="8">
                                    <div class="h-full w-2/3 rounded-full bg-[#9BBE46]"></div>
                                </div>
                            </div>
                        </section>

                        <section id="activity" aria-labelledby="activity-heading" class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                            <div class="flex flex-wrap items-end justify-between gap-3">
                                <div>
                                    <h2 id="activity-heading" class="text-xl font-bold tracking-tight text-slate-900">Study activity</h2>
                                    <p class="mt-1 text-sm text-slate-500">Your reviews over the last seven days</p>
                                </div>
                                <span class="rounded-full bg-[#F1F4EA] px-3 py-1.5 text-xs font-semibold text-[#45651F]">This week</span>
                            </div>
                            <div role="img" aria-label="Bar chart showing study activity from Monday through Sunday" class="mt-7 grid h-44 grid-cols-7 items-end gap-3 border-b border-slate-100 px-1 sm:gap-5">
                                <div class="flex h-full flex-col items-center justify-end gap-2"><div class="h-[42%] w-full max-w-8 rounded-t-md bg-[#DCE5C8]"></div><span class="pb-2 text-xs text-slate-500">Mon</span></div>
                                <div class="flex h-full flex-col items-center justify-end gap-2"><div class="h-[67%] w-full max-w-8 rounded-t-md bg-[#DCE5C8]"></div><span class="pb-2 text-xs text-slate-500">Tue</span></div>
                                <div class="flex h-full flex-col items-center justify-end gap-2"><div class="h-[52%] w-full max-w-8 rounded-t-md bg-[#DCE5C8]"></div><span class="pb-2 text-xs text-slate-500">Wed</span></div>
                                <div class="flex h-full flex-col items-center justify-end gap-2"><div class="h-[84%] w-full max-w-8 rounded-t-md bg-[#DCE5C8]"></div><span class="pb-2 text-xs text-slate-500">Thu</span></div>
                                <div class="flex h-full flex-col items-center justify-end gap-2"><div class="h-[61%] w-full max-w-8 rounded-t-md bg-[#DCE5C8]"></div><span class="pb-2 text-xs text-slate-500">Fri</span></div>
                                <div class="flex h-full flex-col items-center justify-end gap-2"><div class="h-[96%] w-full max-w-8 rounded-t-md bg-[#9BBE46]"></div><span class="pb-2 text-xs font-semibold text-[#123B35]">Sat</span></div>
                                <div class="flex h-full flex-col items-center justify-end gap-2"><div class="h-[28%] w-full max-w-8 rounded-t-md bg-[#E5E7E1]"></div><span class="pb-2 text-xs text-slate-500">Sun</span></div>
                            </div>
                        </section>
                    </div>

                    <div class="space-y-6">
                        <section id="decks" aria-labelledby="decks-heading" class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <h2 id="decks-heading" class="text-xl font-bold tracking-tight text-slate-900">Your decks</h2>
                                    <p class="mt-1 text-sm text-slate-500">Pick up where you left off</p>
                                </div>
                                <a href="#decks" class="rounded-lg px-3 py-2 text-sm font-semibold text-[#123B35] transition hover:bg-[#123B35]/[0.06] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#123B35]">View all</a>
                            </div>
                            <div class="mt-5 divide-y divide-slate-100">
                                <a href="#review" class="group flex items-center gap-3 py-4 first:pt-0">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#E8F1EE] text-sm font-bold text-[#123B35]" aria-hidden="true">B</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-slate-800 group-hover:text-[#123B35]">Biology essentials</span>
                                        <span class="mt-1 block text-xs text-slate-500">32 cards · 4 due</span>
                                    </span>
                                    <svg class="size-4 shrink-0 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-[#123B35]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                                    </svg>
                                </a>
                                <a href="#review" class="group flex items-center gap-3 py-4">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#F7EBDD] text-sm font-bold text-[#875426]" aria-hidden="true">S</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-slate-800 group-hover:text-[#123B35]">Spanish vocabulary</span>
                                        <span class="mt-1 block text-xs text-slate-500">48 cards · 5 due</span>
                                    </span>
                                    <svg class="size-4 shrink-0 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-[#123B35]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                                    </svg>
                                </a>
                                <a href="#review" class="group flex items-center gap-3 py-4 last:pb-0">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#EAF0FB] text-sm font-bold text-[#355789]" aria-hidden="true">H</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-slate-800 group-hover:text-[#123B35]">World history</span>
                                        <span class="mt-1 block text-xs text-slate-500">24 cards · 3 due</span>
                                    </span>
                                    <svg class="size-4 shrink-0 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-[#123B35]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                                    </svg>
                                </a>
                            </div>
                        </section>

                        <section aria-labelledby="goal-heading" class="rounded-2xl bg-[#123B35] p-6 text-white sm:p-7">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-sm font-medium text-white/70">A steady habit</p>
                                    <h2 id="goal-heading" class="mt-1 text-lg font-semibold">Weekly study goal</h2>
                                </div>
                                <span class="grid size-10 place-items-center rounded-xl bg-white/10 text-[#D6F36A]" aria-hidden="true">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3m9-9h-3M6 12H3m15.36-6.36-2.12 2.12M7.76 16.24l-2.12 2.12m12.72 0-2.12-2.12M7.76 7.76 5.64 5.64"/>
                                        <circle cx="12" cy="12" r="4"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="mt-6 flex items-end justify-between">
                                <p class="text-3xl font-bold tracking-tight">5 <span class="text-base font-medium text-white/70">/ 7 days</span></p>
                                <span class="text-sm font-medium text-[#D6F36A]">2 days left</span>
                            </div>
                            <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/15" role="progressbar" aria-label="Weekly study goal" aria-valuemin="0" aria-valuemax="7" aria-valuenow="5">
                                <div class="h-full w-[71%] rounded-full bg-[#D6F36A]"></div>
                            </div>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
