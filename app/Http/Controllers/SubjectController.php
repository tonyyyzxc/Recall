<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\User;
use App\Services\NoteUploader;
use App\Services\StudyStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request, StudyStats $stats): View
    {
        $user = $request->user();
        $subjects = $user->subjects()->withCount(['topics', 'notes', 'quizzes'])->orderBy('name')->get();

        return view('subjects.index', [
            'subjectCards' => $subjects->map(fn (Subject $subject) => [
                'subject' => $subject,
                'mastery' => $stats->subjectMastery($user, $subject),
                'due' => $stats->dueCards($user, $subject),
            ]),
            'autoOpen' => $request->boolean('add') || old('_form') === 'add-subject',
        ]);
    }

    public function store(Request $request, NoteUploader $uploader): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validateWithBag('default', [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('subjects', 'name')->where('user_id', $user->user_id),
            ],
            ...NoteUploader::fileRules(false),
        ], [
            'name.unique' => 'You already have a subject with that name.',
            ...NoteUploader::fileMessages(),
        ]);

        $subject = $user->subjects()->create([
            'name' => trim($validated['name']),
        ]);

        $status = 'Subject created.';
        $files = $request->file('files', []);
        $files = is_array($files) ? $files : [];

        if ($files !== []) {
            $result = $uploader->upload($subject, $files);
            $status .= ' '.$uploader->statusMessage($result);
        }

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', $status);
    }

    public function show(Request $request, Subject $subject, StudyStats $stats): View
    {
        $this->authorizeOwner($subject, $request->user());

        $user = $request->user();
        $topics = $subject->topics()->orderBy('name')->get();
        $masteryByTopic = $user->mastery()
            ->where('subject_id', $subject->id)
            ->whereNotNull('topic_id')
            ->get()
            ->keyBy('topic_id');

        $notes = $subject->notes()->withCount('sections')->latest()->get();
        $quizSubjects = collect([$subject->load('topics')]);

        return view('subjects.show', [
            'subject' => $subject,
            'topics' => $topics->map(fn ($topic) => [
                'topic' => $topic,
                'mastery' => $masteryByTopic->get($topic->id),
            ]),
            'notes' => $notes,
            'mastery' => $stats->subjectMastery($user, $subject),
            'dueCards' => $stats->dueCards($user, $subject),
            'lastStudied' => $stats->lastStudied($user, $subject),
            'recentExplanations' => $topics->whereNotNull('explanation')
                ->sortByDesc(fn ($topic) => $topic->explained_at?->timestamp ?? 0)
                ->take(3)
                ->values(),
            'autoOpenNotes' => old('_form') === 'add-notes',
            'autoOpenEdit' => old('_form') === 'edit-subject',
            'quizSubjects' => $quizSubjects,
            'quizPreset' => [
                'subject_id' => $subject->id,
                'topic_ids' => [],
                'note_id' => null,
                'fixed_subject' => true,
            ],
        ]);
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $this->authorizeOwner($subject, $request->user());

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('subjects', 'name')
                    ->where('user_id', $request->user()->user_id)
                    ->ignore($subject->id),
            ],
        ], [
            'name.unique' => 'You already have a subject with that name.',
        ]);

        $subject->update(['name' => trim($validated['name'])]);

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', 'Subject updated.');
    }

    public function destroy(Request $request, Subject $subject): RedirectResponse
    {
        $this->authorizeOwner($subject, $request->user());

        $paths = $subject->notes()->pluck('file_path')->filter()->all();
        $subject->delete();
        Storage::disk('local')->delete($paths);

        return redirect()
            ->route('subjects.index')
            ->with('status', 'Subject deleted.');
    }

    private function authorizeOwner(Subject $subject, User $user): void
    {
        abort_if($subject->user_id !== $user->user_id, 404);
    }
}
