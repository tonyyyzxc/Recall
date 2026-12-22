@extends('layouts.app')

@section('title', 'Quizzes')

@section('content')
    <div class="rc-page">
        <header class="rc-page-head rc-head-row">
            <div>
                <p class="rc-eyebrow">Practice</p>
                <h1 class="rc-h1">Quizzes</h1>
                <p class="rc-page-sub">Turn your notes into active-recall practice.</p>
            </div>
            <button type="button" class="rc-btn rc-btn-primary" data-modal-open="create-quiz">
                <x-icon name="plus" />
                New quiz
            </button>
        </header>

        @if ($quizzes->isEmpty())
            <section class="rc-card rc-pad">
                <div class="rc-empty">
                    <span class="rc-empty-icon"><x-icon name="quiz" /></span>
                    <h2 class="rc-empty-title">No quizzes yet</h2>
                    <p class="rc-muted">Create a quiz from your notes and start testing what you remember.</p>
                </div>
            </section>
        @else
            <div class="rc-quiz-grid">
                @foreach ($quizzes as $quiz)
                    <article class="rc-card rc-quiz-card">
                        <div class="rc-quiz-card-top">
                            <span class="rc-subject-icon"><x-icon name="quiz" /></span>
                            <span class="rc-pill rc-pill-muted">{{ ucfirst($quiz->difficulty) }}</span>
                        </div>
                        <h2 class="rc-card-title">
                            <a href="{{ route('quizzes.show', $quiz) }}">{{ $quiz->title }}</a>
                        </h2>
                        <p class="rc-muted rc-small">{{ $quiz->subject?->name }}</p>
                        <p class="rc-muted rc-small">
                            {{ $quiz->questions_count }} {{ \Illuminate\Support\Str::plural('question', $quiz->questions_count) }}
                            · {{ $quiz->attempts_count }} {{ \Illuminate\Support\Str::plural('attempt', $quiz->attempts_count) }}
                        </p>
                        <div class="rc-card-actions">
                            <a href="{{ route('quizzes.show', $quiz) }}" class="rc-btn rc-btn-primary rc-btn-sm">Open quiz</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @include('partials.quiz-modal', ['quizSubjects' => $quizSubjects, 'quizPreset' => $quizPreset])
    </div>
@endsection
