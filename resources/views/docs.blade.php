@extends('layouts.legal')

@section('title', 'Documentation')
@section('meta_description', 'Project documentation for Recall: product overview, architecture, development phases, decisions, and workflow.')

@section('content')
    <section class="border-b border-[#E2E8F0] bg-[#F8FAFC] dark:border-white/10 dark:bg-[#111827]">
        <div class="mx-auto max-w-[1200px] px-5 py-14 sm:px-8 sm:py-20">
            <p class="text-sm font-bold text-[#2563EB] dark:text-blue-400">Project docs</p>
            <h1 class="mt-3 text-4xl font-bold leading-tight tracking-tight text-[#111827] dark:text-slate-100 sm:text-5xl">Documentation</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-[#4B5563] dark:text-slate-300 sm:text-lg sm:leading-8">
                How Recall is designed, planned, and built: product overview, architecture, development phases, decisions, and workflow. The same docs live in <code class="rounded bg-[#E2E8F0] px-1.5 py-0.5 text-sm text-[#1E293B] dark:bg-white/10 dark:text-slate-100">docs/</code> in the repository.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-[1200px] px-5 py-12 sm:px-8 sm:py-16">
        <div class="grid gap-10 lg:grid-cols-[220px_minmax(0,1fr)] lg:gap-14">
            <nav aria-label="Documentation sections" class="lg:sticky lg:top-8 lg:self-start">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#64748B] dark:text-slate-400">On this page</h2>
                <ul class="mt-3 flex flex-wrap gap-2 lg:flex-col lg:gap-1">
                    @foreach ($sections as $section)
                        <li>
                            <a href="#{{ $section['id'] }}" class="inline-flex min-h-11 items-center rounded-full px-3 text-sm font-semibold text-[#475569] transition hover:bg-[#EFF6FF] hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-blue-400 lg:min-h-9 lg:rounded-lg lg:px-2.5 motion-reduce:transition-none">{{ $section['title'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="min-w-0 space-y-14">
                @foreach ($sections as $section)
                    <section id="{{ $section['id'] }}" aria-labelledby="{{ $section['id'] }}-title" class="scroll-mt-6">
                        <h2 id="{{ $section['id'] }}-title" class="text-2xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-3xl">{{ $section['title'] }}</h2>
                        <div class="docs-prose mt-5">
                            {!! $section['html'] !!}
                        </div>
                    </section>
                @endforeach
            </div>
        </div>
    </div>
@endsection
