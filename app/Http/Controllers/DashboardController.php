<?php

namespace App\Http\Controllers;

use App\Services\StudyAssistant;
use App\Services\StudyStats;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, StudyStats $stats, StudyAssistant $assistant): View
    {
        $user = $request->user();
        $subjects = $user->subjects()->withCount(['topics', 'notes'])->orderBy('name')->get();

        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        return view('dashboard', [
            'user' => $user,
            'greeting' => $greeting,
            'streak' => $stats->streak($user),
            'dueCards' => $stats->dueCards($user),
            'accuracy' => $stats->accuracy($user),
            'studyMinutes' => $stats->studyMinutes($user),
            'dueItems' => $stats->dueItems($user, 5),
            'subjectCards' => $subjects->map(fn ($subject) => [
                'subject' => $subject,
                'mastery' => $stats->subjectMastery($user, $subject),
                'due' => $stats->dueCards($user, $subject),
            ]),
            'hasData' => $subjects->isNotEmpty() || $stats->totalQuestions($user) > 0,
            'isConfigured' => $assistant->isConfigured(),
        ]);
    }
}
