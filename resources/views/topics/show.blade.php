@extends('layouts.app')

@section('title', $topic->name)

@section('content')
    <div class="rc-page">
        <nav class="rc-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('subjects.index') }}">Subjects</a>
            <x-icon name="chevron-right" />
            <a href="{{ route('subjects.show', $subject) }}">{{ $subject->name }}</a>
            <x-icon name="chevron-right" />
            <span aria-current="page">{{ $topic->name }}</span>
        </nav>

        <header class="rc-page-head rc-head-row">
            <div>
                <p class="rc-eyebrow">{{ $subject->name }}</p>
                <h1 class="rc-h1">{{ $topic->name }}</h1>
                @if ($topic->isSuggested())
                    <span class="rc-pill rc-pill-blue">Suggested</span>
                @endif
            </div>
            <div class="rc-head-actions">
                <button type="button" class="rc-btn rc-btn-primary" data-modal-open="create-quiz">
                    <x-icon name="sparkles" />
                    Quiz me on this
                </button>
            </div>
        </header>

        <div class="rc-split-grid">
            <section class="rc-card rc-pad" aria-labelledby="explanation-title">
                <div class="rc-section-head">
                    <div>
                        <h2 id="explanation-title" class="rc-h2">Explanation</h2>
                        <p class="rc-muted rc-small">Every sentence traces back to a page in your notes.</p>
                    </div>
                    <form method="POST" action="{{ route('topics.explain', $topic) }}">
                        @csrf
                        <button type="submit" class="rc-btn rc-btn-ghost rc-btn-sm">
                            <x-icon name="sparkles" />
                            {{ $topic->explanation ? 'Explain again' : 'Explain this topic' }}
                        </button>
                    </form>
                </div>

                @if ($errors->has('explain'))
                    <div class="rc-alert rc-alert-error" role="alert">
                        <p>{{ $errors->first('explain') }}</p>
                    </div>
                @endif

                @php $claims = $topic->explanation ?? []; @endphp
                @if (empty($claims))
                    <div class="rc-empty rc-empty-sm">
                        <p class="rc-empty-title">No explanation yet.</p>
                        <p class="rc-muted">Ask Recall to explain this topic using this subject's notes.</p>
                    </div>
                @else
                    <ol class="rc-claims">
                        @foreach ($claims as $claim)
                            <li class="rc-claim">
                                <p>{{ $claim['text'] ?? '' }}</p>
                                <span class="rc-cite">{{ $claim['note'] ?? 'Note' }} · {{ \App\Services\NoteRetriever::pageRangeLabel($claim['page_start'] ?? null, $claim['page_end'] ?? null) }}</span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>

            <aside class="rc-stack">
                <section class="rc-card rc-pad" aria-labelledby="topic-mastery-title">
                    <h2 id="topic-mastery-title" class="rc-h2">Mastery</h2>
                    <div class="rc-mastery-hero">
                        <span class="rc-mastery-big">{{ $mastery ? number_format($mastery->score, 0).'%' : '—' }}</span>
                        @if ($mastery === null)
                            <span class="rc-pill rc-pill-muted">New</span>
                        @elseif ($mastery->next_review_at && $mastery->next_review_at->isPast())
                            <span class="rc-pill rc-pill-amber">Due</span>
                        @else
                            <span class="rc-pill rc-pill-green">On track</span>
                        @endif
                    </div>
                    <div class="rc-bar" role="progressbar" aria-label="Topic mastery" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) round($mastery?->score ?? 0) }}">
                        <span style="width: {{ $mastery?->score ?? 0 }}%"></span>
                    </div>
                    <dl class="rc-detail-list">
                        <div>
                            <dt>Answered</dt>
                            <dd>{{ $mastery->attempts_count ?? 0 }}</dd>
                        </div>
                        <div>
                            <dt>Correct</dt>
                            <dd>{{ $mastery->correct_count ?? 0 }}</dd>
                        </div>
                        <div>
                            <dt>Next review</dt>
                            <dd>{{ $mastery?->next_review_at?->format('M j, Y') ?? 'After your first quiz' }}</dd>
                        </div>
                    </dl>
                </section>
            </aside>
        </div>

        <x-danger-zone description="Deleting this topic untags its note sections and quiz questions and removes its mastery.">
            <x-delete-button
                :action="route('topics.destroy', $topic)"
                :title="'Delete '.$topic->name.'?'"
                :message="'This removes the topic from this subject. Its sections and quiz questions become untagged and its mastery is deleted.'"
                label="Delete topic"
                :aria-label="'Delete topic '.$topic->name"
            />
        </x-danger-zone>

        @include('partials.quiz-modal', ['quizSubjects' => $quizSubjects, 'quizPreset' => $quizPreset])
    </div>
@endsection
