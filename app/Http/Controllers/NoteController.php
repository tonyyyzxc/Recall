<?php

namespace App\Http\Controllers;

use App\Exceptions\GroqException;
use App\Models\Note;
use App\Models\Subject;
use App\Models\User;
use App\Services\NoteExtractor;
use App\Services\StudyAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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

    public function store(Request $request, Subject $subject, NoteExtractor $extractor): RedirectResponse
    {
        $this->authorizeOwner($subject, $request->user());

        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:20'],
            'files.*' => ['required', 'file', 'max:51200', 'mimes:pdf,pptx,docx,txt,md'],
            'topic_ids' => ['nullable', 'array'],
            'topic_ids.*' => ['integer', Rule::exists('topics', 'id')->where('subject_id', $subject->id)],
        ], [
            'files.required' => 'Choose at least one note file to upload.',
            'files.max' => 'You can upload up to 20 files at a time.',
            'files.*.max' => 'Each file must be 50 MB or smaller.',
            'files.*.mimes' => 'Only PDF, PPTX, DOCX, TXT, and MD files are allowed.',
        ]);

        $topicIds = array_values(array_map('intval', $validated['topic_ids'] ?? []));
        $userId = $request->user()->user_id;
        $added = 0;
        $withoutText = 0;

        foreach ($request->file('files', []) as $file) {
            $originalName = $file->getClientOriginalName();
            $storedPath = $file->store('notes/'.$userId, 'local');
            $absolutePath = Storage::disk('local')->path($storedPath);
            $mimeType = $file->getMimeType();
            $sections = $extractor->extract($absolutePath, $originalName, (string) $mimeType);

            $note = Note::create([
                'user_id' => $userId,
                'subject_id' => $subject->id,
                'title' => Str::limit(pathinfo($originalName, PATHINFO_FILENAME) ?: $originalName, 250, ''),
                'original_name' => Str::limit($originalName, 250, ''),
                'file_path' => $storedPath,
                'mime_type' => $mimeType,
                'size_bytes' => $file->getSize() ?: 0,
                'status' => 'ready',
                'page_count' => $sections === [] ? null : 1,
            ]);

            if ($topicIds !== []) {
                $note->topics()->sync($topicIds);
            }

            $extractor->persistSections($note, $sections);

            if (count($topicIds) === 1) {
                $note->sections()->update(['topic_id' => $topicIds[0]]);
            }

            if ($sections === []) {
                $withoutText++;
            }

            $added++;
        }

        $message = $added === 1 ? '1 note added.' : "{$added} notes added.";

        if ($withoutText > 0) {
            $message .= ' Text extraction is available for TXT and MD files right now.';
        }

        return redirect()
            ->route('subjects.show', $subject)
            ->with('status', $message);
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
