<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\Mastery;
use App\Models\Note;
use App\Models\NoteSection;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.groq.key' => 'test-key']);
    }

    /**
     * @return array{0: User, 1: Subject, 2: Topic, 3: Note}
     */
    private function studyFixture(): array
    {
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $topic = Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);
        $note = Note::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Lecture',
            'original_name' => 'lecture.txt',
            'file_path' => 'notes/lecture.txt',
            'size_bytes' => 100,
        ]);
        NoteSection::create([
            'note_id' => $note->id,
            'subject_id' => $subject->id,
            'topic_id' => $topic->id,
            'heading' => 'Cells',
            'content' => 'Cells are the basic unit of life. Mitochondria make ATP.',
            'page_start' => 1,
            'page_end' => 1,
            'section_order' => 0,
        ]);

        return [$user, $subject, $topic, $note];
    }

    private function fakeQuestions(int $count, int $topicId, string $type = 'multiple_choice'): array
    {
        $questions = [];

        for ($i = 1; $i <= $count; $i++) {
            $questions[] = [
                'type' => $type,
                'question' => "Question {$i}?",
                'options' => $type === 'multiple_choice' ? ['Alpha', 'Beta', 'Gamma', 'Delta'] : null,
                'correct_answer' => $type === 'multiple_choice' ? 'Beta' : "answer{$i}",
                'hint' => 'Think about the lecture.',
                'explanation' => 'This comes from the notes.',
                'topic_id' => $topicId,
                'source' => 'S1',
            ];
        }

        return ['choices' => [['message' => ['content' => json_encode(['questions' => $questions])]]]];
    }

    public function test_empty_quizzes_page_has_one_new_quiz_action(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('quizzes.index'))
            ->assertOk()
            ->assertSee('No quizzes yet')
            ->assertSee('New quiz');

        $this->assertSame(1, substr_count($response->getContent(), 'data-modal-open="create-quiz"'));
    }

    public function test_user_can_generate_a_quiz_from_notes(): void
    {
        [$user, $subject, $topic] = $this->studyFixture();
        Http::fake(['api.groq.com/*' => Http::response($this->fakeQuestions(5, $topic->id), 200)]);

        $response = $this->actingAs($user)->post(route('quizzes.store'), [
            '_form' => 'create-quiz',
            'prompt' => 'Quiz me on cells',
            'subject_id' => $subject->id,
            'title' => 'Cells quiz',
            'topic_ids' => [$topic->id],
            'types' => ['multiple_choice'],
            'question_count' => 5,
            'difficulty' => 'medium',
        ]);

        $quiz = Quiz::firstOrFail();
        $response->assertRedirect(route('quizzes.show', $quiz));
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id, 'title' => 'Cells quiz', 'subject_id' => $subject->id]);
        $this->assertDatabaseCount('questions', 5);
        $this->assertDatabaseHas('questions', [
            'quiz_id' => $quiz->id,
            'topic_id' => $topic->id,
            'type' => 'multiple_choice',
            'correct_answer' => 'Beta',
        ]);
        $this->assertSame(5, Question::where('quiz_id', $quiz->id)->whereNotNull('source_note_id')->where('page_start', 1)->count());

        Http::assertSent(fn ($request) => $request['model'] === config('services.groq.model')
            && str_contains($request['messages'][1]['content'], 'Quiz me on cells'));

        $this->actingAs($user)
            ->get(route('quizzes.show', $quiz))
            ->assertOk()
            ->assertSee('Cells quiz')
            ->assertSee('Question 1?')
            ->assertSee('5 questions');

        $this->actingAs($user)
            ->get(route('quizzes.index'))
            ->assertOk()
            ->assertSee('Cells quiz')
            ->assertSee('Open quiz');
    }

    public function test_generation_failure_returns_to_modal_with_old_input_and_error(): void
    {
        [$user, $subject] = $this->studyFixture();
        Http::fake(['api.groq.com/*' => Http::response(['choices' => [['message' => ['content' => 'not json']]]], 200)]);
        $from = route('quizzes.index', ['new' => 1]);

        $response = $this->actingAs($user)->from($from)->post(route('quizzes.store'), [
            '_form' => 'create-quiz',
            'prompt' => 'Quiz me on cells',
            'subject_id' => $subject->id,
            'title' => 'Cells quiz',
            'types' => ['multiple_choice'],
            'question_count' => 5,
            'difficulty' => 'medium',
        ]);

        $response->assertRedirect($from)->assertSessionHasErrors('quiz');
        $response->assertSessionHasInput('title', 'Cells quiz');
        $this->assertDatabaseCount('quizzes', 0);

        $this->actingAs($user)
            ->get($from)
            ->assertOk()
            ->assertSee('The AI response could not be read. Please try again.')
            ->assertSee('Cells quiz')
            ->assertSee('data-auto-open="true"', false);
    }

    public function test_generation_without_key_returns_missing_key_error(): void
    {
        config(['services.groq.key' => null]);
        [$user, $subject] = $this->studyFixture();
        Http::fake();

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('quizzes.store'), [
                '_form' => 'create-quiz',
                'prompt' => 'Quiz me on cells',
                'subject_id' => $subject->id,
                'title' => 'Cells quiz',
                'types' => ['multiple_choice'],
                'question_count' => 5,
                'difficulty' => 'medium',
            ])
            ->assertSessionHasErrors(['quiz' => 'Add GROQ_API_KEY to enable Ask Recall.']);

        Http::assertNothingSent();
        $this->assertDatabaseCount('quizzes', 0);
    }

    public function test_quiz_generation_rejects_invalid_or_foreign_inputs(): void
    {
        [$user, $subject] = $this->studyFixture();
        $other = User::factory()->create();
        $otherSubject = Subject::create(['user_id' => $other->user_id, 'name' => 'Chemistry']);
        Http::fake();

        $this->actingAs($user)
            ->from(route('quizzes.index', ['new' => 1]))
            ->post(route('quizzes.store'), [
                'prompt' => 'Quiz me',
                'subject_id' => $otherSubject->id,
                'title' => 'Bad quiz',
                'topic_ids' => [999999],
                'types' => ['essay'],
                'question_count' => 7,
                'difficulty' => 'extreme',
            ])
            ->assertSessionHasErrors(['subject_id', 'topic_ids.0', 'types.0', 'question_count', 'difficulty']);

        Http::assertNothingSent();
    }

    public function test_multiple_choice_check_reports_correctness(): void
    {
        [$user, $subject, $topic] = $this->studyFixture();
        $quiz = $this->makeQuiz($user, $subject);
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'topic_id' => $topic->id,
            'type' => 'multiple_choice',
            'question' => 'What is the basic unit of life?',
            'options' => ['Alpha', 'Beta', 'Gamma', 'Delta'],
            'correct_answer' => 'Beta',
            'explanation' => 'Cells are the basic unit of life.',
            'order_index' => 0,
        ]);

        $this->actingAs($user)
            ->postJson(route('quizzes.check', $quiz), ['question_id' => $question->id, 'answer' => 'Beta'])
            ->assertOk()
            ->assertJsonPath('correct', true)
            ->assertJsonPath('near_miss', false);

        $this->actingAs($user)
            ->postJson(route('quizzes.check', $quiz), ['question_id' => $question->id, 'answer' => 'Gamma'])
            ->assertOk()
            ->assertJsonPath('correct', false)
            ->assertJsonPath('correct_answer', 'Beta');
    }

    public function test_identification_near_miss_uses_ai_judge(): void
    {
        [$user, $subject, $topic] = $this->studyFixture();
        Http::fake([
            'api.groq.com/*' => Http::response(['choices' => [['message' => ['content' => '{"accept":true}']]]], 200),
        ]);
        $quiz = $this->makeQuiz($user, $subject);
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'topic_id' => $topic->id,
            'type' => 'identification',
            'question' => 'Which organelle makes ATP?',
            'correct_answer' => 'Mitochondria',
            'order_index' => 0,
        ]);

        $this->actingAs($user)
            ->postJson(route('quizzes.check', $quiz), ['question_id' => $question->id, 'answer' => 'Mitocondria'])
            ->assertOk()
            ->assertJsonPath('correct', false)
            ->assertJsonPath('near_miss', true)
            ->assertJsonPath('feedback', 'Close miss — you are almost there. The correct answer is "Mitochondria".');

        Http::assertSentCount(1);
    }

    public function test_submitting_attempt_scores_it_and_updates_mastery(): void
    {
        [$user, $subject, $topic] = $this->studyFixture();
        $quiz = $this->makeQuiz($user, $subject);
        $mc = Question::create([
            'quiz_id' => $quiz->id,
            'topic_id' => $topic->id,
            'type' => 'multiple_choice',
            'question' => 'Question one?',
            'options' => ['Alpha', 'Beta', 'Gamma', 'Delta'],
            'correct_answer' => 'Beta',
            'order_index' => 0,
        ]);
        $id = Question::create([
            'quiz_id' => $quiz->id,
            'topic_id' => $topic->id,
            'type' => 'identification',
            'question' => 'Question two?',
            'correct_answer' => 'Mitochondria',
            'order_index' => 1,
        ]);

        $response = $this->actingAs($user)->post(route('quizzes.attempts.store', $quiz), [
            'duration_seconds' => 90,
            'answers' => [
                ['question_id' => $mc->id, 'answer' => 'beta'],
                ['question_id' => $id->id, 'answer' => 'wrongzzz'],
            ],
        ]);

        $attempt = $quiz->attempts()->firstOrFail();
        $response->assertRedirect(route('quizzes.show', ['quiz' => $quiz->id, 'result' => $attempt->id]));
        $this->assertDatabaseHas('attempts', [
            'id' => $attempt->id,
            'user_id' => $user->user_id,
            'total_questions' => 2,
            'correct_count' => 1,
            'duration_seconds' => 90,
        ]);
        $this->assertNotNull($attempt->fresh()->completed_at);
        $this->assertDatabaseHas('mastery', [
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'topic_id' => $topic->id,
            'attempts_count' => 2,
            'correct_count' => 1,
            'score' => 50,
        ]);
        $this->assertNotNull($user->mastery()->first()->next_review_at);

        $this->actingAs($user)
            ->get(route('quizzes.show', ['quiz' => $quiz->id, 'result' => $attempt->id]))
            ->assertOk()
            ->assertSee('Quiz complete')
            ->assertSee('1 / 2')
            ->assertSee('50% correct')
            ->assertSee('Question one?')
            ->assertSee('Question two?')
            ->assertSee('Mitochondria')
            ->assertSee('1m 30s');
    }

    public function test_another_user_cannot_access_or_submit_another_users_quiz(): void
    {
        [$owner, $subject, $topic] = $this->studyFixture();
        $other = User::factory()->create();
        $quiz = $this->makeQuiz($owner, $subject);
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'topic_id' => $topic->id,
            'type' => 'identification',
            'question' => 'Question one?',
            'correct_answer' => 'Cell',
            'order_index' => 0,
        ]);

        $this->actingAs($other)->get(route('quizzes.show', $quiz))->assertNotFound();
        $this->actingAs($other)->delete(route('quizzes.destroy', $quiz))->assertNotFound();
        $this->actingAs($other)->delete(route('quizzes.bulk-destroy'), ['ids' => [$quiz->id]])->assertNotFound();
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id]);
        $this->actingAs($other)->postJson(route('quizzes.check', $quiz), ['question_id' => $question->id, 'answer' => 'Cell'])->assertNotFound();
        $this->actingAs($other)->post(route('quizzes.attempts.store', $quiz), ['answers' => []])->assertNotFound();
    }

    public function test_user_can_delete_a_quiz_with_its_questions_and_attempts(): void
    {
        [$user, $subject, $topic] = $this->studyFixture();
        $other = User::factory()->create();
        $quiz = $this->makeQuiz($user, $subject);
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'topic_id' => $topic->id,
            'type' => 'identification',
            'question' => 'What is the basic unit of life?',
            'correct_answer' => 'Cell',
            'order_index' => 0,
        ]);
        $attempt = Attempt::create([
            'user_id' => $user->user_id,
            'quiz_id' => $quiz->id,
            'subject_id' => $subject->id,
            'total_questions' => 1,
            'correct_count' => 1,
            'completed_at' => now(),
        ]);
        $mastery = Mastery::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'topic_id' => $topic->id,
            'attempts_count' => 1,
            'correct_count' => 1,
            'score' => 100,
        ]);

        $this->actingAs($user)
            ->get(route('quizzes.index'))
            ->assertSee('data-bulk-bar="quizzes"', false)
            ->assertSee('data-confirm-action="'.route('quizzes.bulk-destroy').'"', false)
            ->assertSee('data-select-group="quizzes"', false)
            ->assertDontSee('data-confirm-action="'.route('quizzes.destroy', $quiz).'"', false);
        $this->actingAs($user)
            ->get(route('quizzes.show', $quiz))
            ->assertSee('Delete quiz')
            ->assertSee('Danger zone')
            ->assertSee('data-confirm-action="'.route('quizzes.destroy', $quiz).'"', false);
        $this->actingAs($user)
            ->get(route('quizzes.show', ['quiz' => $quiz->id, 'result' => $attempt->id]))
            ->assertSee('Delete quiz')
            ->assertSee('Danger zone')
            ->assertSee('data-confirm-action="'.route('quizzes.destroy', $quiz).'"', false);

        $this->actingAs($other)->delete(route('quizzes.destroy', $quiz))->assertNotFound();
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id]);

        $this->actingAs($user)
            ->delete(route('quizzes.destroy', $quiz))
            ->assertRedirect(route('quizzes.index'))
            ->assertSessionHas('status', 'Quiz deleted.');

        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
        $this->assertDatabaseMissing('questions', ['id' => $question->id]);
        $this->assertDatabaseMissing('attempts', ['id' => $attempt->id]);
        $this->assertDatabaseHas('mastery', ['id' => $mastery->id]);
    }

    public function test_user_can_bulk_delete_quizzes_with_their_questions_and_attempts(): void
    {
        [$user, $subject, $topic] = $this->studyFixture();
        $other = User::factory()->create();
        $otherSubject = Subject::create(['user_id' => $other->user_id, 'name' => 'Biology']);
        $first = $this->makeQuiz($user, $subject);
        $second = $this->makeQuiz($user, $subject);
        $kept = $this->makeQuiz($user, $subject);
        $otherQuiz = $this->makeQuiz($other, $otherSubject);
        $firstQuestion = Question::create([
            'quiz_id' => $first->id,
            'topic_id' => $topic->id,
            'type' => 'identification',
            'question' => 'First question?',
            'correct_answer' => 'Cell',
            'order_index' => 0,
        ]);
        $secondQuestion = Question::create([
            'quiz_id' => $second->id,
            'topic_id' => $topic->id,
            'type' => 'identification',
            'question' => 'Second question?',
            'correct_answer' => 'Nucleus',
            'order_index' => 0,
        ]);
        $firstAttempt = Attempt::create([
            'user_id' => $user->user_id,
            'quiz_id' => $first->id,
            'subject_id' => $subject->id,
            'total_questions' => 1,
            'correct_count' => 1,
            'completed_at' => now(),
        ]);
        $secondAttempt = Attempt::create([
            'user_id' => $user->user_id,
            'quiz_id' => $second->id,
            'subject_id' => $subject->id,
            'total_questions' => 1,
            'correct_count' => 0,
            'completed_at' => now(),
        ]);
        $mastery = Mastery::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'topic_id' => $topic->id,
            'attempts_count' => 2,
            'correct_count' => 1,
            'score' => 50,
        ]);

        $this->actingAs($user)
            ->delete(route('quizzes.bulk-destroy'), ['ids' => [$first->id, $otherQuiz->id]])
            ->assertNotFound();
        $this->assertDatabaseHas('quizzes', ['id' => $first->id]);

        $this->actingAs($user)
            ->delete(route('quizzes.bulk-destroy'), ['ids' => [$first->id, $second->id]])
            ->assertRedirect(route('quizzes.index'))
            ->assertSessionHas('status', '2 quizzes deleted.');

        $this->assertDatabaseMissing('quizzes', ['id' => $first->id]);
        $this->assertDatabaseMissing('quizzes', ['id' => $second->id]);
        $this->assertDatabaseMissing('questions', ['id' => $firstQuestion->id]);
        $this->assertDatabaseMissing('questions', ['id' => $secondQuestion->id]);
        $this->assertDatabaseMissing('attempts', ['id' => $firstAttempt->id]);
        $this->assertDatabaseMissing('attempts', ['id' => $secondAttempt->id]);
        $this->assertDatabaseHas('quizzes', ['id' => $kept->id]);
        $this->assertDatabaseHas('quizzes', ['id' => $otherQuiz->id]);
        $this->assertDatabaseHas('mastery', ['id' => $mastery->id]);

        $this->actingAs($user)
            ->delete(route('quizzes.bulk-destroy'), ['ids' => [$kept->id]])
            ->assertRedirect(route('quizzes.index'))
            ->assertSessionHas('status', 'Quiz deleted.');
        $this->assertDatabaseMissing('quizzes', ['id' => $kept->id]);
        $this->assertDatabaseHas('quizzes', ['id' => $otherQuiz->id]);
        $this->assertDatabaseHas('mastery', ['id' => $mastery->id]);
    }

    private function makeQuiz(User $user, Subject $subject): Quiz
    {
        return Quiz::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Cells quiz',
            'prompt' => 'Quiz me',
            'difficulty' => 'medium',
        ]);
    }
}
