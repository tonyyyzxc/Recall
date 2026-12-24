@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $firstName = \Illuminate\Support\Str::of($user->name)->trim()->explode(' ')->first();
    @endphp

    <div class="rc-page">
        <header class="rc-page-head">
            <div>
                <p class="rc-eyebrow">{{ $greeting }}, {{ $firstName }}</p>
                <div class="rc-streak" aria-label="{{ $streak }} day streak">
                    <span class="rc-bolts" aria-hidden="true">
                        @for ($i = 0; $i < 7; $i++)
                            <x-icon name="bolt" class="rc-bolt {{ $i < min($streak, 7) ? 'is-on' : '' }}" />
                        @endfor
                    </span>
                    <span class="rc-streak-count">{{ $streak }} {{ \Illuminate\Support\Str::plural('day', $streak) }}</span>
                </div>
                <h1 class="rc-h1">{{ $hasData ? 'Welcome back, '.$firstName.'.' : 'Welcome to Recall.' }}</h1>
            </div>
        </header>

        <section class="rc-stats rc-stats-3" aria-label="Study overview">
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Cards due</p>
                <p class="rc-stat-value">{{ $dueCards }}</p>
                <p class="rc-stat-sub">{{ $dueCards > 0 ? 'Ready for review' : 'Nothing due right now' }}</p>
            </article>
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Accuracy</p>
                <p class="rc-stat-value">{{ $accuracy !== null ? $accuracy.'%' : '—' }}</p>
                <p class="rc-stat-sub">{{ $accuracy !== null ? 'Across completed quizzes' : 'No quizzes yet' }}</p>
            </article>
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Study time</p>
                <p class="rc-stat-value">{{ $studyMinutes }} min</p>
                <p class="rc-stat-sub">Total time practicing</p>
            </article>
        </section>

        <div class="rc-dash-main">
                @if (! $hasData)
                    <section class="rc-card rc-pad rc-get-started" aria-labelledby="get-started-title">
                        <div class="rc-section-head">
                            <div>
                                <h2 id="get-started-title" class="rc-h2">Get started</h2>
                                <p class="rc-muted">Three steps to your first recall session.</p>
                            </div>
                        </div>
                        <ol class="rc-steps">
                            <li class="rc-step">
                                <span class="rc-step-num">1</span>
                                <div class="rc-step-copy">
                                    <h3>Create a subject</h3>
                                    <p>Group your notes and quizzes by course or exam.</p>
                                </div>
                                <a href="{{ route('subjects.index', ['add' => 1]) }}" class="rc-btn rc-btn-ghost rc-btn-sm">
                                    Add subject
                                    <x-icon name="arrow-right" />
                                </a>
                            </li>
                            <li class="rc-step">
                                <span class="rc-step-num">2</span>
                                <div class="rc-step-copy">
                                    <h3>Add your notes</h3>
                                    <p>Upload PDFs, slides, documents, or plain text notes.</p>
                                </div>
                                <a href="{{ route('subjects.index') }}" class="rc-btn rc-btn-ghost rc-btn-sm">
                                    Choose subject
                                    <x-icon name="arrow-right" />
                                </a>
                            </li>
                            <li class="rc-step">
                                <span class="rc-step-num">3</span>
                                <div class="rc-step-copy">
                                    <h3>Take your first quiz</h3>
                                    <p>Turn your notes into active-recall questions.</p>
                                </div>
                                <a href="{{ route('quizzes.index', ['new' => 1]) }}" class="rc-btn rc-btn-ghost rc-btn-sm">
                                    New quiz
                                    <x-icon name="arrow-right" />
                                </a>
                            </li>
                        </ol>
                    </section>
                @endif

                <div class="rc-dash-row">
                    <section class="rc-card rc-pad" aria-labelledby="due-title">
                        <div class="rc-section-head">
                            <h2 id="due-title" class="rc-h2">Due for recall</h2>
                            <a href="{{ route('review.index') }}" class="rc-link">View all</a>
                        </div>
                        @if ($dueItems->isEmpty())
                            <div class="rc-empty rc-empty-sm">
                                <p class="rc-empty-title">Nothing due yet.</p>
                                <p class="rc-muted">Finish a quiz and topics you miss will show up here when it is time to review.</p>
                            </div>
                        @else
                            <ul class="rc-list">
                                @foreach ($dueItems as $item)
                                    <li class="rc-list-row">
                                        <div class="rc-list-main">
                                            <a href="{{ route('topics.show', $item->topic) }}" class="rc-list-title">{{ $item->topic?->name }}</a>
                                            <span class="rc-muted rc-small">{{ $item->subject?->name }} · {{ number_format($item->score, 0) }}% mastery</span>
                                        </div>
                                        <a href="{{ route('quizzes.index', ['new' => 1, 'subject_id' => $item->subject_id, 'topic_id' => $item->topic_id]) }}" class="rc-btn rc-btn-ghost rc-btn-sm">Quiz me</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>

                    <section class="rc-card rc-pad" aria-labelledby="subject-progress-title">
                        <div class="rc-section-head">
                            <h2 id="subject-progress-title" class="rc-h2">Subject progress</h2>
                            @if ($hasData)
                                <a href="{{ route('subjects.index', ['add' => 1]) }}" class="rc-btn rc-btn-ghost rc-btn-sm">
                                    <x-icon name="plus" />
                                    Add subject
                                </a>
                            @endif
                        </div>
                        @if ($subjectCards->isEmpty())
                            <div class="rc-empty rc-empty-sm">
                                <p class="rc-empty-title">No subjects yet.</p>
                                <p class="rc-muted">Add a subject to organize your notes and quizzes.</p>
                            </div>
                        @else
                            <ul class="rc-progress-list">
                                @foreach ($subjectCards as $card)
                                    <li>
                                        <a href="{{ route('subjects.show', $card['subject']) }}" class="rc-progress-row">
                                            <span class="rc-progress-name">{{ $card['subject']->name }}</span>
                                            <span class="rc-progress-val">{{ $card['mastery'] !== null ? number_format($card['mastery'], 0).'%' : '—' }}</span>
                                        </a>
                                        <div class="rc-bar" role="progressbar" aria-label="{{ $card['subject']->name }} mastery" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) round($card['mastery'] ?? 0) }}">
                                            <span style="width: {{ $card['mastery'] ?? 0 }}%"></span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                </div>
        </div>
    </div>
@endsection
