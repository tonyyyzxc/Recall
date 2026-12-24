<?php

namespace App\Services;

use App\Models\Attempt;
use App\Models\Mastery;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class MasteryUpdater
{
    public function updateFromAttempt(Attempt $attempt, array $answers): void
    {
        $questions = Question::query()
            ->where('quiz_id', $attempt->quiz_id)
            ->whereNotNull('topic_id')
            ->get()
            ->keyBy('id');

        $byTopic = [];

        foreach ($answers as $answer) {
            $question = $questions->get((int) ($answer['question_id'] ?? 0));

            if (! $question || $question->topic_id === null) {
                continue;
            }

            $topicId = $question->topic_id;
            $byTopic[$topicId]['attempts'] = ($byTopic[$topicId]['attempts'] ?? 0) + 1;
            $byTopic[$topicId]['correct'] = ($byTopic[$topicId]['correct'] ?? 0) + (! empty($answer['is_correct']) ? 1 : 0);
        }

        if ($byTopic === []) {
            return;
        }

        DB::transaction(function () use ($attempt, $byTopic): void {
            foreach ($byTopic as $topicId => $counts) {
                $mastery = Mastery::firstOrNew([
                    'user_id' => $attempt->user_id,
                    'subject_id' => $attempt->subject_id,
                    'topic_id' => $topicId,
                ]);

                $mastery->attempts_count = ($mastery->attempts_count ?? 0) + $counts['attempts'];
                $mastery->correct_count = ($mastery->correct_count ?? 0) + $counts['correct'];
                $mastery->score = $mastery->attempts_count > 0
                    ? round($mastery->correct_count / $mastery->attempts_count * 100, 2)
                    : 0;
                $mastery->last_reviewed_at = now();
                $mastery->next_review_at = now()->addDays($mastery->score >= 80 ? 3 : 1);
                $mastery->save();
            }
        });
    }
}
