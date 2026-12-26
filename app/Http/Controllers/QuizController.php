<?php

namespace App\Http\Controllers;

use App\Exceptions\GroqException;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\User;
use App\Services\MasteryUpdater;
use App\Services\StudyAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('quizzes.index', [
            'quizzes' => $user->quizzes()->with('subject')->withCount(['questions', 'attempts'])->latest()->get(),
            'quizSubjects' => $user->subjects()->with('topics')->orderBy('name')->get(),
            'quizPreset' => [
                'subject_id' => $request->integer('subject_id') ?: null,
                'topic_ids' => $request->filled('topic_id') ? [(int) $request->input('topic_id')] : [],
                'note_id' => $request->integer('note_id') ?: null,
                'fixed_subject' => false,
            ],
        ]);
    }

    public function store(Request $request, StudyAssistant $assistant): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:2000'],
            'subject_id' => ['required', 'integer', Rule::exists('subjects', 'id')->where('user_id', $user->user_id)],
            'title' => ['required', 'string', 'max:120'],
            'topic_ids' => ['nullable', 'array'],
            'topic_ids.*' => ['integer', Rule::exists('topics', 'id')->where('subject_id', $request->input('subject_id'))],
            'types' => ['required', 'array', 'min:1'],
            'types.*' => ['string', Rule::in(['multiple_choice', 'identification'])],
            'question_count' => ['required', 'integer', Rule::in([5, 10, 15, 20])],
            'difficulty' => ['required', 'string', Rule::in(['easy', 'medium', 'hard'])],
            'note_id' => [
                'nullable',
                'integer',
                Rule::exists('notes', 'id')
                    ->where('subject_id', $request->input('subject_id'))
                    ->where('user_id', $user->user_id),
            ],
        ], [
            'types.required' => 'Choose at least one question type.',
            'topic_ids.*.exists' => 'Choose topics that belong to the selected subject.',
            'note_id.exists' => 'Choose a note that belongs to the selected subject.',
        ]);

        $subject = Subject::findOrFail($validated['subject_id']);
        abort_if($subject->user_id !== $user->user_id, 404);

        try {
            $questions = $assistant->generateQuiz($subject, [
                'prompt' => $validated['prompt'],
                'topic_ids' => $validated['topic_ids'] ?? [],
                'types' => $validated['types'],
                'question_count' => $validated['question_count'],
                'difficulty' => $validated['difficulty'],
                'note_id' => $validated['note_id'] ?? null,
            ]);
        } catch (GroqException $exception) {
            return back()
                ->withInput()
                ->withErrors(['quiz' => $exception->getMessage()]);
        }

        $quiz = DB::transaction(function () use ($user, $subject, $validated, $questions) {
            $quiz = $user->quizzes()->create([
                'subject_id' => $subject->id,
                'title' => trim($validated['title']),
                'prompt' => trim($validated['prompt']),
                'difficulty' => $validated['difficulty'],
            ]);

            $quiz->questions()->createMany($questions);

            return $quiz;
        });

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('status', 'Quiz ready.');
    }

    public function show(Request $request, Quiz $quiz): View
    {
        $user = $request->user();
        $this->authorizeOwner($quiz, $user);

        $quiz->load(['subject', 'questions']);
        $attempts = $quiz->attempts()->where('user_id', $user->user_id)->whereNotNull('completed_at')->latest()->get();

        if ($request->filled('result')) {
            $attempt = $attempts->firstWhere('id', $request->integer('result'));

            if ($attempt) {
                $questions = $quiz->questions->keyBy('id');
                $rows = collect($attempt->answers ?? [])->map(function (array $answer) use ($questions) {
                    $question = $questions->get((int) ($answer['question_id'] ?? 0));

                    return [
                        'question' => $question,
                        'given' => (string) ($answer['answer'] ?? ''),
                        'is_correct' => (bool) ($answer['is_correct'] ?? false),
                    ];
                })->filter(fn (array $row) => $row['question'] !== null)->values();

                return view('quizzes.result', [
                    'quiz' => $quiz,
                    'subject' => $quiz->subject,
                    'attempt' => $attempt,
                    'rows' => $rows,
                ]);
            }
        }

        $payload = [
            'questions' => $quiz->questions->map(fn (Question $question) => [
                'id' => $question->id,
                'type' => $question->type,
                'question' => $question->question,
                'options' => $question->options ?? [],
                'hint' => $question->hint,
                'explanation' => $question->explanation,
                'correct_answer' => $question->correct_answer,
            ])->values(),
            'check_url' => route('quizzes.check', $quiz),
            'attempt_url' => route('quizzes.attempts.store', $quiz),
        ];

        return view('quizzes.show', [
            'quiz' => $quiz,
            'subject' => $quiz->subject,
            'payload' => $payload,
            'attempts' => $attempts,
        ]);
    }

    public function check(Request $request, Quiz $quiz, StudyAssistant $assistant): JsonResponse
    {
        $this->authorizeOwner($quiz, $request->user());

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'answer' => ['nullable', 'string', 'max:2000'],
        ]);

        $question = $quiz->questions()->findOrFail($validated['question_id']);

        return response()->json($assistant->checkAnswer($question, (string) ($validated['answer'] ?? '')));
    }

    public function storeAttempt(Request $request, Quiz $quiz, MasteryUpdater $updater): RedirectResponse
    {
        $user = $request->user();
        $this->authorizeOwner($quiz, $user);

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*.question_id' => ['required', 'integer'],
            'answers.*.answer' => ['nullable', 'string', 'max:5000'],
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
        ]);

        $submitted = collect($validated['answers'] ?? [])->keyBy(fn (array $answer) => (int) $answer['question_id']);
        $questions = $quiz->questions()->get();
        $records = [];

        foreach ($questions as $question) {
            $entry = $submitted->get($question->id);
            $given = is_array($entry) ? (string) ($entry['answer'] ?? '') : '';
            $isCorrect = trim($given) !== ''
                && StudyAssistant::normalizeAnswer($given) === StudyAssistant::normalizeAnswer($question->correct_answer);

            $records[] = [
                'question_id' => $question->id,
                'answer' => $given,
                'is_correct' => $isCorrect,
            ];
        }

        $attempt = $quiz->attempts()->create([
            'user_id' => $user->user_id,
            'subject_id' => $quiz->subject_id,
            'total_questions' => $questions->count(),
            'correct_count' => collect($records)->where('is_correct', true)->count(),
            'answers' => $records,
            'duration_seconds' => $validated['duration_seconds'] ?? null,
            'completed_at' => now(),
        ]);

        $updater->updateFromAttempt($attempt, $records);

        return redirect()->route('quizzes.show', ['quiz' => $quiz->id, 'result' => $attempt->id]);
    }

    public function destroy(Request $request, Quiz $quiz): RedirectResponse
    {
        $this->authorizeOwner($quiz, $request->user());

        $quiz->delete();

        return redirect()
            ->route('quizzes.index')
            ->with('status', 'Quiz deleted.');
    }

    public function destroyMany(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $quizzes = $user->quizzes()->whereIn('id', $validated['ids'])->get();
        abort_if($quizzes->count() !== count($validated['ids']), 404);

        foreach ($quizzes as $quiz) {
            $quiz->delete();
        }

        $count = $quizzes->count();

        return redirect()
            ->route('quizzes.index')
            ->with('status', $count === 1 ? 'Quiz deleted.' : "{$count} quizzes deleted.");
    }

    private function authorizeOwner(Quiz $quiz, User $user): void
    {
        abort_if($quiz->user_id !== $user->user_id, 404);
    }
}
