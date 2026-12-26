<?php

namespace App\Http\Controllers;

use App\Exceptions\GroqException;
use App\Models\Note;
use App\Models\Subject;
use App\Models\User;
use App\Services\NoteUploader;
use App\Services\StudyAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function show(Request $request, Note $note): View
    {
        $this->authorizeOwner($note, $request->user());

        $note->load(['subject.topics', 'sections', 'topics']);

        return view('notes.show', [
            'note' => $note,
            'subject' => $note->subject,
            'isConfigured' => app(StudyAssistant::class)->isConfigured(),
            'quizSubjects' => collect([$note->subject]),
            'quizPreset' => [
                'subject_id' => $note->subject_id,
                'topic_ids' => [],
                'note_id' => $note->id,
                'fixed_subject' => true,
            ],
        ]);
    }

    public function store(Request $request, Subject $subject, NoteUploader $uploader): RedirectResponse
    {
        $this->authorizeOwner($subject, $request->user());

        $validated = $request->validate(
            [
                ...NoteUploader::fileRules(),
                'topic_ids' => ['nullable', 'array'],
                'topic_ids.*' => ['integer', Rule::exists('topics', 'id')->where('subject_id', $subject->id)],
            ],
            NoteUploader::fileMessages(),
        );

        $result = $uploader->upload(
            $subject,
            $request->file('files', []),
            $validated['topic_ids'] ?? [],
        );

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', $uploader->statusMessage($result));
    }

    public function destroy(Request $request, Note $note): RedirectResponse
    {
        $this->authorizeOwner($note, $request->user());

        $subjectId = $note->subject_id;
        $path = $note->file_path;
        $note->delete();
        Storage::disk('local')->delete($path);

        return redirect()
            ->route('subjects.show', $subjectId)
            ->with('status', 'Note deleted.');
    }

    public function ai(Request $request, Note $note, StudyAssistant $assistant): JsonResponse
    {
        $this->authorizeOwner($note, $request->user());

        $validated = $request->validate([
            'action' => ['required', 'string', Rule::in(['summarize', 'key_ideas', 'explain_simpler', 'ask'])],
            'question' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $result = $assistant->noteAction($note, $validated['action'], $validated['question'] ?? null);
        } catch (GroqException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'missing_key' => $exception->missingKey,
            ], 422);
        }

        return response()->json($result);
    }

    private function authorizeOwner(Note|Subject $model, User $user): void
    {
        abort_if($model->user_id !== $user->user_id, 404);
    }
}
