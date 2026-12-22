@extends('layouts.app')

@section('title', 'Subjects')

@section('content')
    <div class="rc-page">
        <header class="rc-page-head rc-head-row">
            <div>
                <p class="rc-eyebrow">Your courses</p>
                <h1 class="rc-h1">Subjects</h1>
                <p class="rc-page-sub">Keep every course, set of notes, and quiz in one place.</p>
            </div>
            <button type="button" class="rc-btn rc-btn-primary" data-modal-open="add-subject">
                <x-icon name="plus" />
                Add subject
            </button>
        </header>

        @if ($subjectCards->isEmpty())
            <section class="rc-card rc-pad">
                <div class="rc-empty">
                    <span class="rc-empty-icon"><x-icon name="book" /></span>
                    <h2 class="rc-empty-title">No subjects yet</h2>
                    <p class="rc-muted">Create your first subject to start collecting notes and building quizzes.</p>
                </div>
            </section>
        @else
            <div class="rc-subject-grid">
                @foreach ($subjectCards as $card)
                    @php $subject = $card['subject']; @endphp
                    <article class="rc-card rc-subject-card">
                        <div class="rc-subject-card-top">
                            <span class="rc-subject-icon"><x-icon name="book" /></span>
                            <div class="rc-badges">
                                @if ($card['due'] > 0)
                                    <span class="rc-pill rc-pill-amber">{{ $card['due'] }} due</span>
                                @else
                                    <span class="rc-pill rc-pill-green">On track</span>
                                @endif
                            </div>
                        </div>
                        <h2 class="rc-card-title">
                            <a href="{{ route('subjects.show', $subject) }}">{{ $subject->name }}</a>
                        </h2>
                        <p class="rc-muted rc-small">{{ $subject->topics_count }} {{ \Illuminate\Support\Str::plural('topic', $subject->topics_count) }} · {{ $subject->notes_count }} {{ \Illuminate\Support\Str::plural('note', $subject->notes_count) }}</p>
                        <div class="rc-mastery-line">
                            <span class="rc-muted rc-small">Mastery</span>
                            <span class="rc-mastery-val">{{ $card['mastery'] !== null ? number_format($card['mastery'], 0).'%' : '—' }}</span>
                        </div>
                        <div class="rc-bar" role="progressbar" aria-label="{{ $subject->name }} mastery" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) round($card['mastery'] ?? 0) }}">
                            <span style="width: {{ $card['mastery'] ?? 0 }}%"></span>
                        </div>
                        <div class="rc-card-actions">
                            <a href="{{ route('subjects.show', $subject) }}" class="rc-btn rc-btn-primary rc-btn-sm">Open</a>
                            <a href="{{ route('subjects.review', $subject) }}" class="rc-btn rc-btn-ghost rc-btn-sm">Review</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @include('partials.add-subject-modal')
    </div>
@endsection
