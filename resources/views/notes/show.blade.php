@extends('layouts.app')

@section('title', $note->title)

@section('content')
    <div class="rc-page">
        <nav class="rc-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('subjects.index') }}">Subjects</a>
            <x-icon name="chevron-right" />
            <a href="{{ route('subjects.show', $subject) }}">{{ $subject->name }}</a>
            <x-icon name="chevron-right" />
            <span aria-current="page">{{ $note->title }}</span>
        </nav>

        <header class="rc-page-head">
            <div>
                <p class="rc-eyebrow">{{ $subject->name }} · Note</p>
                <h1 class="rc-h1">{{ $note->title }}</h1>
                <p class="rc-page-sub">
                    {{ $note->original_name }}
                    · {{ number_format(max(1, (int) ceil($note->size_bytes / 1024))) }} KB
                    · {{ $note->sections->count() }} {{ \Illuminate\Support\Str::plural('section', $note->sections->count()) }}
                    · {{ $note->created_at?->format('M j, Y') }}
                </p>
            </div>
        </header>

        <div class="rc-split-grid rc-split-grid-note">
            <section class="rc-card rc-pad" aria-labelledby="note-text-title">
                @include('partials.note-summary')
                <div class="rc-section-head">
                    <h2 id="note-text-title" class="rc-h2">Note text</h2>
                </div>
                @if ($note->sections->isEmpty())
                    <div class="rc-empty rc-empty-sm">
                        <p class="rc-empty-title">No text extracted yet.</p>
                        <p class="rc-muted">No readable text was found. Scanned PDFs may need OCR; TXT, MD, PDF, PPTX, and DOCX with selectable text are supported.</p>
                    </div>
                @else
                    <div class="rc-note-sections">
                        @foreach ($note->sections as $section)
                            <article class="rc-note-section">
                                @if ($section->heading)
                                    <h3 class="rc-note-heading">{{ $section->heading }}</h3>
                                @endif
                                <div class="rc-note-text">{{ $section->content }}</div>
                                @if ($section->page_start)
                                    <span class="rc-cite">{{ \App\Services\NoteRetriever::pageRangeLabel($section->page_start, $section->page_end) }}</span>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <aside class="rc-card rc-pad rc-note-ai" aria-labelledby="recall-helps-title" data-note-ai data-endpoint="{{ route('notes.ai', $note) }}">
                <div class="rc-section-head">
                    <div>
                        <h2 id="recall-helps-title" class="rc-h2">Recall helps</h2>
                        <p class="rc-muted rc-small">Grounded in this note only.</p>
                    </div>
                </div>

                @unless ($isConfigured)
                    <p class="rc-muted rc-small">{{ \App\Services\StudyAssistant::MISSING_KEY_MESSAGE }}</p>
                @endunless

                <div class="rc-help-actions">
                    <button type="button" class="rc-btn rc-btn-ghost rc-btn-sm" data-note-action="summarize">Summarize</button>
                    <button type="button" class="rc-btn rc-btn-ghost rc-btn-sm" data-note-action="key_ideas">Key ideas</button>
                    <button type="button" class="rc-btn rc-btn-ghost rc-btn-sm" data-modal-open="create-quiz">Quiz me</button>
                    <button type="button" class="rc-btn rc-btn-ghost rc-btn-sm" data-note-action="explain_simpler">Explain simpler</button>
                </div>

                <form class="rc-ask-form rc-ask-form-stack" data-note-ask>
                    <label class="rc-sr-only" for="note-question">Ask about this note</label>
                    <input id="note-question" name="question" class="rc-input" type="text" placeholder="Ask about this note…" autocomplete="off" maxlength="2000" required>
                    <button class="rc-btn rc-btn-primary" type="submit">Ask</button>
                </form>

                <div class="rc-ask-result" data-note-ai-result hidden></div>
            </aside>
        </div>

        <x-danger-zone description="Deleting this note permanently removes its stored file, extracted sections, and source links on quiz questions. Quizzes and mastery stay.">
            <x-delete-button
                :action="route('notes.destroy', $note)"
                :title="'Delete '.$note->title.'?'"
                :message="'This permanently removes the note, its uploaded file, and its extracted sections. Quizzes and mastery stay.'"
                label="Delete note"
                :aria-label="'Delete note '.$note->title"
            />
        </x-danger-zone>

        @include('partials.quiz-modal', ['quizSubjects' => $quizSubjects, 'quizPreset' => $quizPreset])
    </div>
@endsection
