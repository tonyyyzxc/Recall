@extends('layouts.app')

@section('title', 'Quiz results')

@section('content')
    @php
        $total = max(1, $attempt->total_questions);
        $percent = (int) round($attempt->correct_count / $total * 100);
        $duration = $attempt->duration_seconds;
        if ($duration === null) {
            $durationLabel = null;
        } elseif ($duration >= 60) {
            $durationLabel = intdiv($duration, 60).'m '.($duration % 60).'s';
        } else {
            $durationLabel = $duration.'s';
        }
    @endphp

    <div class="rc-page">
        <nav class="rc-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('quizzes.index') }}">Quizzes</a>
            <x-icon name="chevron-right" />
            <a href="{{ route('quizzes.show', $quiz) }}">{{ $quiz->title }}</a>
            <x-icon name="chevron-right" />
            <span aria-current="page">Results</span>
        </nav>

        <section class="rc-card rc-pad rc-result-hero">
            <p class="rc-eyebrow">{{ $subject?->name }} · {{ $quiz->title }}</p>
            <h1 class="rc-h1">Quiz complete</h1>
            <div class="rc-result-score">
                <span class="rc-result-big">{{ $attempt->correct_count }} / {{ $attempt->total_questions }}</span>
                <span class="rc-pill {{ $percent >= 80 ? 'rc-pill-green' : ($percent >= 50 ? 'rc-pill-amber' : 'rc-pill-red') }}">{{ $percent }}% correct</span>
            </div>
            <p class="rc-muted rc-small">
                {{ $attempt->completed_at?->format('M j, Y g:i A') }}
                @if ($durationLabel !== null)
                    · {{ $durationLabel }}
                @endif
            </p>
            <div class="rc-card-actions">
                <a href="{{ route('quizzes.index') }}" class="rc-btn rc-btn-ghost">Back to quizzes</a>
                <a href="{{ route('quizzes.show', $quiz) }}" class="rc-btn rc-btn-ghost">Retake quiz</a>
                <a href="{{ route('quizzes.index', ['new' => 1, 'subject_id' => $quiz->subject_id]) }}" class="rc-btn rc-btn-primary">New quiz</a>
            </div>
        </section>

        <section class="rc-card rc-pad" aria-labelledby="review-answers-title">
            <div class="rc-section-head">
                <h2 id="review-answers-title" class="rc-h2">Review answers</h2>
            </div>
            <ol class="rc-result-list">
                @foreach ($rows as $index => $row)
                    <li class="rc-result-row {{ $row['is_correct'] ? 'is-correct' : 'is-wrong' }}">
                        <div class="rc-result-row-head">
                            <span class="rc-result-icon">
                                <x-icon name="{{ $row['is_correct'] ? 'check' : 'x' }}" />
                            </span>
                            <div>
                                <p class="rc-result-question">{{ $index + 1 }}. {{ $row['question']->question }}</p>
                                <p class="rc-muted rc-small">
                                    Your answer:
                                    <strong>{{ $row['given'] !== '' ? $row['given'] : 'Not answered' }}</strong>
                                    @unless ($row['is_correct'])
                                        · Correct answer: <strong>{{ $row['question']->correct_answer }}</strong>
                                    @endunless
                                </p>
                                @if ($row['question']->explanation)
                                    <p class="rc-muted rc-small">{{ $row['question']->explanation }}</p>
                                @endif
                                @if ($row['question']->source_note_id && $row['question']->page_start)
                                    <span class="rc-cite">{{ \App\Services\NoteRetriever::pageRangeLabel($row['question']->page_start, $row['question']->page_end) }}</span>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        <x-danger-zone description="Deleting this quiz permanently removes its questions, this result, and all attempts. Topic mastery stays.">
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
