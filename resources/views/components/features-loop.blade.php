@php
    $features = [
        ['number' => '01', 'title' => 'Organize by subject', 'description' => 'Group notes and quizzes by subject, with optional topics for focus.', 'detail' => 'Keep notes and quizzes in one subject; tag topics to focus review.', 'icon' => 'folder', 'step' => 1],
        ['number' => '02', 'title' => 'Summarize and explain', 'description' => 'Ask for a summary, key ideas, or a simpler explanation beside your note.', 'detail' => 'Each point is generated from your note and cited to its source.', 'icon' => 'lines', 'step' => 2],
        ['number' => '03', 'title' => 'Practice active recall', 'description' => 'Generate multiple-choice and identification quizzes from your notes.', 'detail' => 'Test what you remember with questions written from your note text.', 'icon' => 'question', 'step' => 3],
        ['number' => '04', 'title' => 'See your progress', 'description' => 'Track quiz accuracy, study time, and your day streak, then revisit due topics.', 'detail' => 'Use accuracy, study time, and due topics to plan what to review next.', 'icon' => 'chart', 'step' => 4],
    ];
@endphp

<section id="features" class="bg-[#F8FAFC] px-5 py-8 sm:px-8 dark:bg-[#111827] motion-safe:transition-colors motion-safe:duration-500 motion-reduce:transition-none">
    <div class="mx-auto w-full max-w-[1200px]">
        <header data-feature-intro class="mx-auto max-w-5xl text-center">
            <p class="mb-2 text-sm font-bold text-[#2563EB]">Features</p>
            <h2 class="text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">A study loop built around your material</h2>
            <p class="mx-auto mt-3 text-base leading-7 text-[#4B5563] sm:text-lg sm:leading-8 min-[900px]:whitespace-nowrap dark:text-slate-300">Keep your notes close, review cited summaries and key ideas, and practice what you learn.</p>
        </header>

        <div data-feature-loop class="relative mx-auto mt-6 max-w-[1200px]">
            <svg aria-hidden="true" viewBox="0 0 1200 368" fill="none" class="pointer-events-none absolute inset-0 z-0 hidden h-full w-full min-[900px]:block">
                <path data-loop-arrow="1" d="M544 78 C570 54 630 54 656 78" stroke="#BFDBFE" stroke-width="2" stroke-linecap="round" stroke-dasharray="6 6" marker-end="url(#feature-arrow-1)" class="motion-safe:transition-colors motion-safe:duration-200 motion-reduce:transition-none"/>
                <path data-loop-arrow="2" d="M926 166 V196" stroke="#BFDBFE" stroke-width="2" stroke-linecap="round" stroke-dasharray="6 6" marker-end="url(#feature-arrow-2)" class="motion-safe:transition-colors motion-safe:duration-200 motion-reduce:transition-none"/>
                <path data-loop-arrow="4" d="M656 290 C630 314 570 314 544 290" stroke="#BFDBFE" stroke-width="2" stroke-linecap="round" stroke-dasharray="6 6" marker-end="url(#feature-arrow-4)" class="motion-safe:transition-colors motion-safe:duration-200 motion-reduce:transition-none"/>
                <path data-loop-arrow="3" d="M274 202 C250 190 250 178 274 166" stroke="#BFDBFE" stroke-width="2" stroke-linecap="round" stroke-dasharray="6 6" marker-end="url(#feature-arrow-3)" class="motion-safe:transition-colors motion-safe:duration-200 motion-reduce:transition-none"/>
                <path data-loop-dash="1" d="M544 78 C570 54 630 54 656 78" stroke="#2563EB" stroke-width="3" stroke-linecap="round" stroke-dasharray="7 9" class="hidden"/>
                <path data-loop-dash="2" d="M926 166 V196" stroke="#2563EB" stroke-width="3" stroke-linecap="round" stroke-dasharray="7 9" class="hidden"/>
                <path data-loop-dash="4" d="M656 290 C630 314 570 314 544 290" stroke="#2563EB" stroke-width="3" stroke-linecap="round" stroke-dasharray="7 9" class="hidden"/>
                <path data-loop-dash="3" d="M274 202 C250 190 250 178 274 166" stroke="#2563EB" stroke-width="3" stroke-linecap="round" stroke-dasharray="7 9" class="hidden"/>
                <defs>
                    @foreach ([1, 2, 3, 4] as $marker)
                        <marker id="feature-arrow-{{ $marker }}" data-loop-marker="{{ $marker }}" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto"><path d="M1 1l5 3-5 3" stroke="#BFDBFE" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></marker>
                    @endforeach
                </defs>
            </svg>

            <div class="relative z-10 grid gap-5 min-[900px]:grid-cols-[minmax(0,1fr)_clamp(64px,10vw,120px)_minmax(0,1fr)] min-[900px]:grid-rows-[172px_24px_172px] min-[900px]:gap-x-0 min-[900px]:gap-y-0">
                @foreach ($features as $feature)
                    @php
                        $placement = match ($feature['step']) { 1 => 'min-[900px]:col-start-1 min-[900px]:row-start-1', 2 => 'min-[900px]:col-start-3 min-[900px]:row-start-1', 3 => 'min-[900px]:col-start-1 min-[900px]:row-start-3', 4 => 'min-[900px]:col-start-3 min-[900px]:row-start-3' };
                    @endphp
                    <button type="button" data-feature-card data-step="{{ $feature['step'] }}" data-title="{{ $feature['title'] }}" data-detail="{{ $feature['detail'] }}" aria-pressed="false" class="group relative flex min-h-[172px] w-full items-center gap-5 rounded-[22px] border-[1.5px] border-slate-200 bg-white p-6 text-left shadow-[0_8px_24px_rgba(15,23,42,0.06)] motion-safe:transition motion-safe:duration-200 motion-safe:ease-out motion-safe:hover:-translate-y-1 hover:border-[#bfdbfe] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] aria-pressed:border-[#2563EB] aria-pressed:shadow-[0_12px_30px_rgba(37,99,235,0.12)] dark:border-white/10 dark:bg-[#0f172a] motion-reduce:transition-none {{ $placement }}">
                        <span aria-hidden="true" class="inline-flex size-16 shrink-0 items-center justify-center rounded-2xl bg-[#EFF6FF] text-[#2563EB]">
                            @if ($feature['icon'] === 'folder')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-8"><path d="M3 6.5A1.5 1.5 0 0 1 4.5 5H10l2 2h7.5A1.5 1.5 0 0 1 21 8.5v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5z"/><path d="M3 9h18"/></svg>
                            @elseif ($feature['icon'] === 'lines')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" class="size-8"><path d="M5 6h14M5 10h14M5 14h9M5 18h12"/></svg>
                            @elseif ($feature['icon'] === 'question')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-8"><circle cx="12" cy="12" r="9"/><path d="M9.6 9a2.5 2.5 0 1 1 4.4 1.6c-1.2 1.3-2 1.5-2 3M12 17.5h.01"/></svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-8"><path d="M4 19V5m0 14h16"/><path d="M8 16v-4m4 4V8m4 8v-7m4 7v-3"/></svg>
                            @endif
                        </span>
                        <span class="min-w-0 flex-1"><span class="mb-2 block text-lg font-bold tracking-tight">{{ $feature['title'] }}</span><span class="block text-sm leading-6 text-[#4B5563] dark:text-slate-300">{{ $feature['description'] }}</span></span>
                        <span aria-hidden="true" class="absolute right-6 top-5 text-xs font-bold tracking-[0.12em] text-slate-400">{{ $feature['number'] }}</span>
                    </button>
                @endforeach
            </div>

            <button type="button" data-loop-start aria-label="Play the study loop" aria-pressed="false" class="absolute left-1/2 top-[184px] z-20 hidden size-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-blue-100 bg-white text-[#2563EB] shadow-[0_6px_18px_rgba(15,23,42,0.12)] motion-safe:transition motion-safe:hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] min-[900px]:inline-flex disabled:cursor-not-allowed disabled:opacity-50 dark:border-white/15 dark:bg-[#0f172a] motion-reduce:transition-none"><svg data-loop-icon aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-6"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9A7 7 0 0 1 18 6.5L20 12M4 12l2 5.5A7 7 0 0 0 18.4 15"/></svg></button>
        </div>
        <div class="mt-3 flex flex-col items-center gap-3 sm:flex-row sm:justify-between">
            <div class="text-center sm:text-left">
                <p data-loop-hint class="text-sm font-medium text-[#64748B] dark:text-slate-400">Select a feature or play the loop to follow the flow.</p>
                <p data-feature-explanation aria-live="polite" class="mt-1 min-h-6 text-sm font-semibold text-slate-700 dark:text-slate-200"></p>
            </div>
            <button type="button" data-loop-toggle aria-pressed="false" class="inline-flex min-h-11 items-center justify-center rounded-full border border-[#BFDBFE] px-5 text-sm font-semibold text-[#2563EB] motion-safe:transition-colors hover:bg-[#EFF6FF] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] disabled:cursor-not-allowed disabled:opacity-50 dark:hover:bg-white/10 min-[900px]:hidden motion-reduce:transition-none">Play loop</button>
        </div>
    </div>
</section>
