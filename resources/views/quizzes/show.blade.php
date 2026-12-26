@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
    <div class="rc-page">
        <nav class="rc-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('quizzes.index') }}">Quizzes</a>
            <x-icon name="chevron-right" />
            <span aria-current="page">{{ $quiz->title }}</span>
        </nav>

        <header class="rc-page-head rc-head-row">
            <div>
                <p class="rc-eyebrow">{{ $subject?->name }} · {{ ucfirst($quiz->difficulty) }}</p>
                <h1 class="rc-h1">{{ $quiz->title }}</h1>
                <p class="rc-page-sub">{{ $payload['questions']->count() }} {{ \Illuminate\Support\Str::plural('question', $payload['questions']->count()) }} · Previous attempts: {{ $attempts->count() }}</p>
            </div>
        </header>

        @if ($payload['questions']->isEmpty())
            <section class="rc-card rc-pad">
                <div class="rc-empty">
                    <h2 class="rc-empty-title">This quiz has no questions.</h2>
                    <a href="{{ route('quizzes.index', ['new' => 1]) }}" class="rc-btn rc-btn-primary">Create a new quiz</a>
                </div>
            </section>
        @else
            <section class="rc-card rc-pad rc-quiz" data-quiz data-attempt-url="{{ $payload['attempt_url'] }}" data-check-url="{{ $payload['check_url'] }}">
                <div class="rc-quiz-top">
                    <span class="rc-muted rc-small" data-quiz-progress-label>Question 1 of {{ $payload['questions']->count() }}</span>
                    <span class="rc-muted rc-small" data-quiz-progress-count>0 answered</span>
                </div>
                <div class="rc-bar" role="progressbar" aria-label="Quiz progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-quiz-progress-track>
                    <span data-quiz-progress-bar style="width: 0%"></span>
                </div>

                <div class="rc-quiz-stage" data-quiz-stage></div>

                <noscript>
                    <div class="rc-alert rc-alert-error">Enable JavaScript to take this quiz.</div>
                </noscript>
            </section>

            <script type="application/json" data-quiz-data>@json($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>
        @endif

        <x-danger-zone description="Deleting this quiz permanently removes its questions and attempts. Topic mastery stays.">
            <x-delete-button
                :action="route('quizzes.destroy', $quiz)"
                :title="'Delete '.$quiz->title.'?'"
                :message="'This permanently deletes the quiz with its questions and attempts. Topic mastery stays.'"
                label="Delete quiz"
                :aria-label="'Delete quiz '.$quiz->title"
            />
        </x-danger-zone>
    </div>
@endsection
