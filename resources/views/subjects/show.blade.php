@extends('layouts.app')

@section('title', $subject->name)

@section('content')
    @inject('assistant', 'App\Services\StudyAssistant')

    <div class="rc-page">
        <nav class="rc-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('subjects.index') }}">Subjects</a>
            <x-icon name="chevron-right" />
            <span aria-current="page">{{ $subject->name }}</span>
        </nav>

        <header class="rc-page-head rc-head-row">
            <div>
                <p class="rc-eyebrow">Subject</p>
                <h1 class="rc-h1">{{ $subject->name }}</h1>
            </div>
            <div class="rc-head-actions">
                <button type="button" class="rc-btn rc-btn-ghost" data-modal-open="edit-subject">
                    <x-icon name="edit" />
                    Edit subject
                </button>
                <a href="{{ route('subjects.review', $subject) }}" class="rc-btn rc-btn-primary">
                    Review cards
                </a>
            </div>
        </header>

        <section class="rc-card rc-pad rc-ask-box" aria-label="Ask about this subject">
            <div class="rc-ask-head">
                <span class="rc-chat-icon"><x-icon name="sparkles" /></span>
                <div>
                    <h2 class="rc-h2">Ask about {{ $subject->name }}</h2>
                    <p class="rc-muted rc-small">Answers come from this subject's notes only.</p>
                </div>
            </div>
            @unless ($assistant->isConfigured())
                <p class="rc-muted rc-small">{{ \App\Services\StudyAssistant::MISSING_KEY_MESSAGE }}</p>
            @endunless
            <form class="rc-ask-form" data-ask-form data-endpoint="{{ route('subjects.ai.ask', $subject) }}">
                <label class="rc-sr-only" for="subject-ask">Ask about {{ $subject->name }}</label>
                <input id="subject-ask" name="question" class="rc-input" type="text" placeholder="Ask a question about this subject…" autocomplete="off" maxlength="2000" required>
                <button class="rc-btn rc-btn-primary" type="submit">Ask Recall</button>
            </form>
            <div class="rc-ask-result" data-ask-result hidden></div>
        </section>

        <section class="rc-stats rc-stats-4" aria-label="Subject summary">
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Mastery</p>
                <p class="rc-stat-value">{{ $mastery !== null ? number_format($mastery, 0).'%' : '—' }}</p>
                <p class="rc-stat-sub">{{ $mastery !== null ? 'Average across topics' : 'Take a quiz to begin' }}</p>
            </article>
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Topics</p>
                <p class="rc-stat-value">{{ $topics->count() }}</p>
                <p class="rc-stat-sub">{{ $topics->count() === 1 ? 'Topic in this subject' : 'Topics in this subject' }}</p>
            </article>
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Cards due</p>
                <p class="rc-stat-value">{{ $dueCards }}</p>
                <p class="rc-stat-sub">{{ $dueCards > 0 ? 'Ready for review' : 'Nothing due right now' }}</p>
            </article>
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Last studied</p>
                <p class="rc-stat-value rc-stat-value-sm">{{ $lastStudied ? $lastStudied->format('M j, Y') : 'Never' }}</p>
                <p class="rc-stat-sub">{{ $lastStudied ? 'Most recent quiz' : 'Take a quiz to start' }}</p>
            </article>
        </section>

        <div class="rc-split-grid">
            <div class="rc-stack">
                <section class="rc-card rc-pad" aria-labelledby="topics-title">
                    <div class="rc-section-head">
                        <div>
                            <h2 id="topics-title" class="rc-h2">Topics</h2>
                            <p class="rc-muted rc-small">Mastery updates when you finish a quiz.</p>
                        </div>
                        <button type="button" class="rc-btn rc-btn-primary rc-btn-sm" data-modal-open="create-quiz">
                            <x-icon name="sparkles" />
                            Quiz this subject
                        </button>
                    </div>

                    @if ($topics->isEmpty())
                        <div class="rc-empty rc-empty-sm">
                            <p class="rc-empty-title">No topics yet.</p>
                            <p class="rc-muted">Add a topic below or tag topics when you upload notes.</p>
                        </div>
                    @else
                        <div class="rc-table-wrap">
                            <table class="rc-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Topic</th>
                                        <th scope="col">Mastery</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topics as $row)
                                        @php
                                            $topic = $row['topic'];
                                            $masteryRow = $row['mastery'];
                                            $isDue = $masteryRow && $masteryRow->next_review_at && $masteryRow->next_review_at->isPast();
                                        @endphp
                                        <tr>
                                            <td>
                                                <a href="{{ route('topics.show', $topic) }}" class="rc-table-title">{{ $topic->name }}</a>
                                                @if ($topic->status === 'pending')
                                                    <span class="rc-pill rc-pill-amber">Pending</span>
                                                    <form method="POST" action="{{ route('topics.approve', $topic) }}" class="rc-inline-action">
                                                        @csrf
                                                        <button type="submit" class="rc-link">Approve</button>
                                                    </form>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="rc-mastery-cell">
                                                    <div class="rc-bar">
                                                        <span style="width: {{ $masteryRow?->score ?? 0 }}%"></span>
                                                    </div>
                                                    <span class="rc-muted rc-small">{{ $masteryRow ? number_format($masteryRow->score, 0).'%' : '—' }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($masteryRow === null)
                                                    <span class="rc-pill rc-pill-muted">New</span>
                                                @elseif ($isDue)
                                                    <span class="rc-pill rc-pill-amber">Due</span>
                                                @else
                                                    <span class="rc-pill rc-pill-green">On track</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('topics.store', $subject) }}" class="rc-inline-form">
                        @csrf
                        <input type="hidden" name="_form" value="add-topic">
                        <label class="rc-sr-only" for="topic-name">Add topic</label>
                        <input id="topic-name" name="name" class="rc-input" type="text" maxlength="100" required placeholder="Add a topic…" value="{{ old('_form') === 'add-topic' ? old('name') : '' }}">
                        <button type="submit" class="rc-btn rc-btn-ghost">Add topic</button>
                    </form>
                    @if (old('_form') === 'add-topic' && $errors->any())
                        <p class="rc-error-text" role="alert">{{ $errors->first() }}</p>
                    @endif
                </section>

                <section class="rc-card rc-pad" aria-labelledby="explanations-title">
                    <div class="rc-section-head">
                        <h2 id="explanations-title" class="rc-h2">Recent explanations</h2>
                    </div>
                    @if ($recentExplanations->isEmpty())
                        <div class="rc-empty rc-empty-sm">
                            <p class="rc-empty-title">No explanations yet.</p>
                            <p class="rc-muted">Open a topic and ask Recall to explain it from your notes.</p>
                        </div>
                    @else
                        <ul class="rc-list">
                            @foreach ($recentExplanations as $explained)
                                @php $firstClaim = collect($explained->explanation ?? [])->first(); @endphp
                                <li class="rc-list-row rc-list-row-top">
                                    <div class="rc-list-main">
                                        <a href="{{ route('topics.show', $explained) }}" class="rc-list-title">{{ $explained->name }}</a>
                                        @if ($firstClaim)
                                            <p class="rc-muted rc-small">{{ \Illuminate\Support\Str::limit($firstClaim['text'] ?? '', 170) }}</p>
                                            <span class="rc-cite">{{ $firstClaim['note'] ?? 'Note' }} · {{ \App\Services\NoteRetriever::pageRangeLabel($firstClaim['page_start'] ?? null, $firstClaim['page_end'] ?? null) }}</span>
                                        @endif
                                    </div>
                                    <span class="rc-muted rc-small">{{ $explained->explained_at?->format('M j, Y') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            <div class="rc-stack">
                <section class="rc-card rc-pad" aria-labelledby="notes-title">
                    <div class="rc-section-head">
                        <div>
                            <h2 id="notes-title" class="rc-h2">Notes</h2>
                            <p class="rc-muted rc-small">{{ $notes->count() }} {{ \Illuminate\Support\Str::plural('file', $notes->count()) }} in this subject</p>
                        </div>
                        <button type="button" class="rc-btn rc-btn-ghost rc-btn-sm" data-modal-open="add-notes">
                            <x-icon name="plus" />
                            Add notes
                        </button>
                    </div>
                    @if ($notes->isEmpty())
                        <div class="rc-empty rc-empty-sm">
                            <p class="rc-empty-title">No notes yet.</p>
                            <p class="rc-muted">Upload PDFs, slides, documents, or text notes so Recall can work from them.</p>
                        </div>
                    @else
                        <ul class="rc-file-rows">
                            @foreach ($notes as $note)
                                <li>
                                    <a href="{{ route('notes.show', $note) }}" class="rc-file-row">
                                        <span class="rc-file-icon"><x-icon name="file" /></span>
                                        <span class="rc-file-meta">
                                            <span class="rc-file-name">{{ $note->title }}</span>
                                            <span class="rc-muted rc-small">{{ $note->original_name }} · {{ $note->sections_count }} {{ \Illuminate\Support\Str::plural('section', $note->sections_count) }}</span>
                                        </span>
                                        <x-icon name="chevron-right" class="rc-file-chevron" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

            </div>
        </div>

        <div class="rc-modal" data-modal="edit-subject" @if ($autoOpenEdit) data-auto-open="true" @endif hidden>
            <div class="rc-modal-backdrop" data-modal-close></div>
            <div class="rc-modal-card" role="dialog" aria-modal="true" aria-labelledby="edit-subject-title">
                <div class="rc-modal-head">
                    <div>
                        <h2 id="edit-subject-title" class="rc-h2">Edit subject</h2>
                        <p class="rc-muted rc-small">Rename this subject.</p>
                    </div>
                    <button type="button" class="rc-icon-btn" data-modal-close aria-label="Close">
                        <x-icon name="x" />
                    </button>
                </div>
                <form method="POST" action="{{ route('subjects.update', $subject) }}" class="rc-form">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_form" value="edit-subject">
                    @if (old('_form') === 'edit-subject' && $errors->any())
                        <div class="rc-alert rc-alert-error" role="alert">
                            @foreach ($errors->all() as $message)
                                <p>{{ $message }}</p>
                            @endforeach
                        </div>
                    @endif
                    <div class="rc-field">
                        <label class="rc-label" for="edit-subject-name">Subject name</label>
                        <input class="rc-input" id="edit-subject-name" name="name" type="text" maxlength="100" required value="{{ old('_form') === 'edit-subject' ? old('name') : $subject->name }}">
                    </div>
                    <div class="rc-modal-actions">
                        <button type="button" class="rc-btn rc-btn-ghost" data-modal-close>Cancel</button>
                        <button type="submit" class="rc-btn rc-btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>

        @include('partials.notes-modal', ['subject' => $subject, 'autoOpen' => $autoOpenNotes])
        @include('partials.quiz-modal', ['quizSubjects' => $quizSubjects, 'quizPreset' => $quizPreset])
    </div>
@endsection
