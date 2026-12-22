@extends('layouts.app')

@section('title', 'Review cards')

@section('content')
    <div class="rc-page">
        @if ($subject)
            <nav class="rc-crumbs" aria-label="Breadcrumb">
                <a href="{{ route('subjects.index') }}">Subjects</a>
                <x-icon name="chevron-right" />
                <a href="{{ route('subjects.show', $subject) }}">{{ $subject->name }}</a>
                <x-icon name="chevron-right" />
                <span aria-current="page">Review</span>
            </nav>
        @endif

        <header class="rc-page-head rc-head-row">
            <div>
                <p class="rc-eyebrow">{{ $subject ? $subject->name : 'Spaced review' }}</p>
                <h1 class="rc-h1">Review cards</h1>
                <p class="rc-page-sub">Topics due for recall, based on your mastery scores.</p>
            </div>
            <a href="{{ route('quizzes.index', array_filter(['new' => 1, 'subject_id' => $subject?->id])) }}" class="rc-btn rc-btn-primary">
                <x-icon name="plus" />
                New quiz
            </a>
        </header>

        <section class="rc-card rc-pad">
            @if ($dueItems->isEmpty())
                <div class="rc-empty">
                    <span class="rc-empty-icon"><x-icon name="clock" /></span>
                    <h2 class="rc-empty-title">Nothing due right now</h2>
                    <p class="rc-muted">Take a quiz and topics you answer will be scheduled here for review.</p>
                </div>
            @else
                <ul class="rc-review-list">
                    @foreach ($dueItems as $item)
                        <li class="rc-review-row">
                            <div class="rc-review-main">
                                <a href="{{ route('topics.show', $item->topic) }}" class="rc-list-title">{{ $item->topic?->name }}</a>
                                <span class="rc-muted rc-small">
                                    @unless ($subject)
                                        {{ $item->subject?->name }} ·
                                    @endunless
                                    {{ number_format($item->score, 0) }}% mastery
                                    @if ($item->last_reviewed_at)
                                        · Last reviewed {{ $item->last_reviewed_at->format('M j, Y') }}
                                    @endif
                                </span>
                            </div>
                            <a href="{{ route('quizzes.index', ['new' => 1, 'subject_id' => $item->subject_id, 'topic_id' => $item->topic_id]) }}" class="rc-btn rc-btn-ghost rc-btn-sm">Quiz me</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
