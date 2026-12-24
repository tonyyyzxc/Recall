@extends('layouts.app')

@section('title', 'Progress')

@section('content')
    @php
        $maxDay = max(array_column($lastSevenDays, 'count') ?: [0]);
    @endphp

    <div class="rc-page">
        <header class="rc-page-head">
            <div>
                <p class="rc-eyebrow">Your habits</p>
                <h1 class="rc-h1">Progress</h1>
                <p class="rc-page-sub">See how your recall is building over time.</p>
            </div>
        </header>

        <section class="rc-stats rc-stats-4" aria-label="Progress summary">
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Total questions</p>
                <p class="rc-stat-value">{{ $totalQuestions }}</p>
                <p class="rc-stat-sub">Across completed quizzes</p>
            </article>
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Accuracy</p>
                <p class="rc-stat-value">{{ $accuracy !== null ? $accuracy.'%' : '—' }}</p>
                <p class="rc-stat-sub">{{ $accuracy !== null ? 'Correct answers overall' : 'No quizzes yet' }}</p>
            </article>
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Study time</p>
                <p class="rc-stat-value">{{ $studyMinutes }} min</p>
                <p class="rc-stat-sub">Time spent practicing</p>
            </article>
            <article class="rc-card rc-stat">
                <p class="rc-stat-label">Day streak</p>
                <p class="rc-stat-value">{{ $streak }} {{ \Illuminate\Support\Str::plural('day', $streak) }}</p>
                <p class="rc-stat-sub">{{ $streak > 0 ? 'Keep it going' : 'Start with one quiz' }}</p>
            </article>
        </section>

        <div class="rc-split-grid rc-split-grid-even">
            <section class="rc-card rc-pad" aria-labelledby="week-chart-title">
                <div class="rc-section-head">
                    <div>
                        <h2 id="week-chart-title" class="rc-h2">Last 7 days</h2>
                        <p class="rc-muted rc-small">Quizzes completed each day</p>
                    </div>
                </div>
                <div class="rc-chart" role="img" aria-label="Quizzes completed in the last 7 days">
                    @foreach ($lastSevenDays as $day)
                        @php $height = $maxDay > 0 ? (int) round($day['count'] / $maxDay * 100) : 0; @endphp
                        <div class="rc-chart-col" title="{{ $day['date'] }}: {{ $day['count'] }} {{ \Illuminate\Support\Str::plural('quiz', $day['count']) }}">
                            <span class="rc-chart-count">{{ $day['count'] }}</span>
                            <div class="rc-chart-track">
                                <div class="rc-chart-bar {{ $day['count'] === 0 ? 'is-empty' : '' }}" style="height: {{ max($height, $day['count'] > 0 ? 8 : 2) }}%"></div>
                            </div>
                            <span class="rc-chart-label">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                @if ($maxDay === 0)
                    <p class="rc-muted rc-small">No quizzes completed in the last 7 days. Take a quiz to start your chart.</p>
                @endif
            </section>

            <section class="rc-card rc-pad" aria-labelledby="heatmap-title">
                <div class="rc-section-head">
                    <div>
                        <h2 id="heatmap-title" class="rc-h2">Study heatmap</h2>
                        <p class="rc-muted rc-small">Last 5 weeks</p>
                    </div>
                </div>
                <div class="rc-heat" role="img" aria-label="Study activity over the last 5 weeks">
                    @foreach ($heatmap as $cell)
                        <span class="rc-heat-cell rc-heat-{{ $cell['level'] }}" title="{{ $cell['date'] }}: {{ $cell['count'] }} {{ \Illuminate\Support\Str::plural('quiz', $cell['count']) }}"></span>
                    @endforeach
                </div>
                <div class="rc-heat-legend">
                    <span class="rc-muted rc-small">Less</span>
                    <span class="rc-heat-cell rc-heat-0"></span>
                    <span class="rc-heat-cell rc-heat-1"></span>
                    <span class="rc-heat-cell rc-heat-2"></span>
                    <span class="rc-heat-cell rc-heat-3"></span>
                    <span class="rc-heat-cell rc-heat-4"></span>
                    <span class="rc-muted rc-small">More</span>
                </div>
            </section>
        </div>

        <section class="rc-card rc-pad" aria-labelledby="milestones-title">
            <div class="rc-section-head">
                <div>
                    <h2 id="milestones-title" class="rc-h2">Milestones</h2>
                    <p class="rc-muted rc-small">Small wins that add up.</p>
                </div>
            </div>
            <div class="rc-milestones">
                @foreach ($milestones as $milestone)
                    <article class="rc-milestone {{ $milestone['done'] ? 'is-done' : '' }}">
                        <span class="rc-milestone-icon">
                            <x-icon name="{{ $milestone['done'] ? 'check' : 'target' }}" />
                        </span>
                        <div>
                            <h3>{{ $milestone['label'] }}</h3>
                            <p class="rc-muted rc-small">{{ $milestone['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection
