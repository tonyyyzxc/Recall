<?php

namespace App\Services;

use App\Models\Attempt;
use App\Models\Mastery;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class StudyStats
{
    public function totalQuestions(User $user): int
    {
        return (int) $user->attempts()->whereNotNull('completed_at')->sum('total_questions');
    }

    public function correctAnswers(User $user): int
    {
        return (int) $user->attempts()->whereNotNull('completed_at')->sum('correct_count');
    }

    public function accuracy(User $user): ?int
    {
        $total = $this->totalQuestions($user);

        return $total > 0 ? (int) round($this->correctAnswers($user) / $total * 100) : null;
    }

    public function studyMinutes(User $user): int
    {
        $seconds = (int) $user->attempts()->whereNotNull('completed_at')->sum('duration_seconds');

        return $seconds > 0 ? (int) floor($seconds / 60) : 0;
    }

    public function streak(User $user): int
    {
        $dates = $user->attempts()
            ->whereNotNull('completed_at')
            ->pluck('completed_at')
            ->map(fn ($date) => CarbonImmutable::parse($date)->toDateString())
            ->unique()
            ->sortDesc()
            ->values();

        if ($dates->isEmpty()) {
            return 0;
        }

        $today = CarbonImmutable::today();
        $cursor = $today;

        if ($dates->first() !== $today->toDateString()) {
            $yesterday = $today->subDay();

            if ($dates->first() !== $yesterday->toDateString()) {
                return 0;
            }

            $cursor = $yesterday;
        }

        $streak = 0;

        foreach ($dates as $date) {
            if ($date === $cursor->toDateString()) {
                $streak++;
                $cursor = $cursor->subDay();
            } elseif ($date < $cursor->toDateString()) {
                break;
            }
        }

        return $streak;
    }

    public function dueCards(User $user, ?Subject $subject = null): int
    {
        $dueTopicIds = Mastery::query()
            ->where('user_id', $user->user_id)
            ->when($subject, fn ($q) => $q->where('subject_id', $subject->id))
            ->whereNotNull('topic_id')
            ->whereNotNull('next_review_at')
            ->where('next_review_at', '<=', now())
            ->pluck('topic_id');

        if ($dueTopicIds->isEmpty()) {
            return 0;
        }

        return Question::query()
            ->whereIn('topic_id', $dueTopicIds)
            ->whereHas('quiz', fn ($q) => $q->where('user_id', $user->user_id)->when($subject, fn ($q2) => $q2->where('subject_id', $subject->id)))
            ->count();
    }

    public function subjectMastery(User $user, Subject $subject): ?float
    {
        $scores = Mastery::query()
            ->where('user_id', $user->user_id)
            ->where('subject_id', $subject->id)
            ->whereNotNull('topic_id')
            ->pluck('score');

        return $scores->isEmpty() ? null : round((float) $scores->avg(), 1);
    }

    public function lastStudied(User $user, Subject $subject): ?CarbonImmutable
    {
        $date = $user->attempts()
            ->where('subject_id', $subject->id)
            ->whereNotNull('completed_at')
            ->max('completed_at');

        return $date ? CarbonImmutable::parse($date) : null;
    }

    public function dueItems(User $user, int $limit = 5): Collection
    {
        return Mastery::query()
            ->with(['topic', 'subject'])
            ->where('user_id', $user->user_id)
            ->whereNotNull('topic_id')
            ->whereNotNull('next_review_at')
            ->where('next_review_at', '<=', now())
            ->orderBy('next_review_at')
            ->limit($limit)
            ->get();
    }

    public function lastSevenDays(User $user): array
    {
        $start = CarbonImmutable::today()->subDays(6);
        $attempts = $user->attempts()
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', $start->startOfDay())
            ->get(['completed_at', 'correct_count', 'total_questions']);

        $days = [];

        for ($i = 0; $i < 7; $i++) {
            $day = $start->addDays($i);
            $key = $day->toDateString();
            $count = $attempts->filter(fn (Attempt $a) => $a->completed_at?->toDateString() === $key)->count();
            $days[] = [
                'date' => $key,
                'label' => $day->format('D'),
                'count' => $count,
            ];
        }

        return $days;
    }

    public function heatmap(User $user): array
    {
        $start = CarbonImmutable::today()->subDays(34);
        $attempts = $user->attempts()
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', $start->startOfDay())
            ->pluck('completed_at');

        $counts = [];

        foreach ($attempts as $timestamp) {
            $key = CarbonImmutable::parse($timestamp)->toDateString();
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }

        $cells = [];

        for ($i = 0; $i < 35; $i++) {
            $day = $start->addDays($i);
            $count = $counts[$day->toDateString()] ?? 0;
            $level = $count === 0 ? 0 : ($count === 1 ? 1 : ($count === 2 ? 2 : ($count <= 4 ? 3 : 4)));
            $cells[] = ['date' => $day->toDateString(), 'count' => $count, 'level' => $level];
        }

        return $cells;
    }
}
