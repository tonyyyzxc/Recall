<?php

namespace App\Http\Controllers;

use App\Exceptions\GroqException;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use App\Services\StudyAssistant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function show(Request $request, Topic $topic): View
    {
        $subject = $topic->subject;
        abort_if($subject === null || $subject->user_id !== $request->user()->user_id, 404);

        $mastery = $request->user()->mastery()
            ->where('subject_id', $subject->id)
            ->where('topic_id', $topic->id)
            ->first();

        return view('topics.show', [
            'topic' => $topic,
            'subject' => $subject,
            'mastery' => $mastery,
            'quizSubjects' => collect([$subject->load('topics')]),
            'quizPreset' => [
                'subject_id' => $subject->id,
                'topic_ids' => [$topic->id],
                'note_id' => null,
                'fixed_subject' => true,
            ],
        ]);
    }

    public function store(Request $request, Subject $subject): RedirectResponse
    {
        $this->authorizeOwner($subject, $request->user());

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('topics', 'name')->where('subject_id', $subject->id),
            ],
        ], [
            'name.unique' => 'This subject already has that topic.',
        ]);

        $subject->topics()->create([
            'name' => trim($validated['name']),
            'status' => 'approved',
        ]);

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', 'Topic added.');
    }

    public function destroy(Request $request, Topic $topic): RedirectResponse
    {
        $subject = $topic->subject;
        abort_if($subject === null || $subject->user_id !== $request->user()->user_id, 404);

        $topic->delete();

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', 'Topic deleted.');
    }

    public function explain(Topic $topic, StudyAssistant $assistant): RedirectResponse
    {
        $subject = $topic->subject;
        abort_if($subject === null || $subject->user_id !== auth()->id(), 404);

        try {
            $assistant->explainTopic($topic, $subject);
        } catch (GroqException $exception) {
            return back()->withErrors(['explain' => $exception->getMessage()]);
        }

        return back()->with('status', 'Topic explained from your notes.');
    }

    private function authorizeOwner(Subject $subject, User $user): void
    {
        abort_if($subject->user_id !== $user->user_id, 404);
    }
}
