<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Services\StudyStats;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request, StudyStats $stats): View
    {
        return view('review.index', [
            'subject' => null,
            'dueItems' => $stats->dueItems($request->user(), 20),
        ]);
    }

    public function subject(Request $request, Subject $subject, StudyStats $stats): View
    {
        abort_if($subject->user_id !== $request->user()->user_id, 404);

        $dueItems = $stats->dueItems($request->user(), 50)
            ->filter(fn ($item) => $item->subject_id === $subject->id)
            ->take(20)
            ->values();

        return view('review.index', [
            'subject' => $subject,
            'dueItems' => $dueItems,
        ]);
    }
}
