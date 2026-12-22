<?php

namespace App\Http\Controllers;

use App\Services\StudyStats;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgressController extends Controller
{
    public function index(Request $request, StudyStats $stats): View
    {
        $user = $request->user();
        $total = $stats->totalQuestions($user);
        $accuracy = $stats->accuracy($user);
        $streak = $stats->streak($user);

        return view('progress.index', [
            'totalQuestions' => $total,
            'accuracy' => $accuracy,
            'studyMinutes' => $stats->studyMinutes($user),
            'streak' => $streak,
            'lastSevenDays' => $stats->lastSevenDays($user),
            'heatmap' => $stats->heatmap($user),
            'milestones' => [
                ['label' => 'First quiz completed', 'description' => 'Finish any quiz to start tracking.', 'done' => $total > 0],
                ['label' => '7-day streak', 'description' => 'Study 7 days in a row.', 'done' => $streak >= 7],
                ['label' => '100 questions answered', 'description' => 'Answer 100 quiz questions.', 'done' => $total >= 100],
                ['label' => '80% accuracy', 'description' => 'Reach 80% average accuracy.', 'done' => ($accuracy ?? 0) >= 80],
            ],
        ]);
    }
}
