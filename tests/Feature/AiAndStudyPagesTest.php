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
use App\Services\StudyAssistant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiAndStudyPagesTest extends TestCase
{
    use RefreshDatabase;

    private function makeNote(User $user, Subject $subject, string $file, string $content, ?string $title = null): Note
    {
        $note = Note::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => $title ?? pathinfo($file, PATHINFO_FILENAME),
            'original_name' => $file,
            'file_path' => 'notes/'.$file,
            'size_bytes' => strlen($content),
        ]);

        NoteSection::create([
            'note_id' => $note->id,
            'subject_id' => $subject->id,
            'heading' => null,
            'content' => $content,
            'page_start' => 1,
            'page_end' => 1,
            'section_order' => 0,
        ]);

        return $note;
    }

    private function claimsResponse(array $claims): array
    {
        return ['choices' => [['message' => ['content' => json_encode(['claims' => $claims])]]]];
    }

    public function test_ask_recall_without_key_returns_missing_key_message(): void
    {
        config(['services.groq.key' => null]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'What is a cell?'])
            ->assertStatus(422)
            ->assertJson([
                'message' => StudyAssistant::MISSING_KEY_MESSAGE,
                'missing_key' => true,
            ]);
    }

    public function test_ask_recall_returns_only_sourced_claims_from_users_notes(): void
    {
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response($this->claimsResponse([
                ['text' => 'Cells are the basic unit of life.', 'source' => 'S1'],
                ['text' => 'Outside knowledge claim.', 'source' => 'S99'],
            ]), 200),
        ]);

        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $this->makeNote($user, $subject, 'bio.txt', 'Cells are the basic unit of life.');

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'What is a cell?'])
            ->assertOk()
            ->assertJsonCount(1, 'claims')
            ->assertJsonPath('claims.0.text', 'Cells are the basic unit of life.')
            ->assertJsonPath('claims.0.note', 'bio.txt')
            ->assertJsonPath('claims.0.page_start', 1)
            ->assertJsonPath('claims.0.page_end', 1)
            ->assertJsonPath('answer', null);
    }

    public function test_ask_recall_without_notes_does_not_call_ai(): void
    {
        config(['services.groq.key' => 'test-key']);
        Http::fake();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'What is a cell?'])
            ->assertStatus(422)
            ->assertJson([
                'message' => 'Your notes do not cover this yet. Add notes first.',
                'missing_key' => false,
            ]);

        Http::assertNothingSent();
    }

    public function test_subject_ask_only_sends_notes_from_that_subject(): void
    {
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response($this->claimsResponse([
                ['text' => 'Cells are the basic unit of life.', 'source' => 'S1'],
            ]), 200),
        ]);

        $user = User::factory()->create();
        $biology = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $history = Subject::create(['user_id' => $user->user_id, 'name' => 'History']);
        $this->makeNote($user, $biology, 'biology.txt', 'Cells are the basic unit of life.');
        $this->makeNote($user, $history, 'history.txt', 'The treaty was signed in 1919.');

        $this->actingAs($user)
            ->postJson(route('subjects.ai.ask', $biology), ['question' => 'What is a cell?'])
            ->assertOk()
            ->assertJsonPath('claims.0.note', 'biology.txt');

        Http::assertSent(function ($request) {
            $prompt = $request['messages'][1]['content'];

            return str_contains($prompt, 'biology.txt') && ! str_contains($prompt, 'history.txt');
        });
    }

    public function test_subject_ask_is_scoped_to_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::create(['user_id' => $owner->user_id, 'name' => 'Biology']);

        $this->actingAs($other)
            ->postJson(route('subjects.ai.ask', $subject), ['question' => 'What is a cell?'])
            ->assertNotFound();
    }

    public function test_topic_explanation_is_stored_with_citations_and_shown(): void
    {
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response($this->claimsResponse([
                ['text' => 'Cells are the basic unit of life.', 'source' => 'S1'],
            ]), 200),
        ]);

        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $topic = Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);
        $this->makeNote($user, $subject, 'bio.txt', 'Cells are the basic unit of life.');

        $this->actingAs($user)
            ->from(route('topics.show', $topic))
            ->post(route('topics.explain', $topic))
            ->assertRedirect(route('topics.show', $topic))
            ->assertSessionHasNoErrors();

        $topic->refresh();
        $this->assertNotNull($topic->explained_at);
        $this->assertSame('Cells are the basic unit of life.', $topic->explanation[0]['text']);
        $this->assertSame('bio.txt', $topic->explanation[0]['note']);

        $this->actingAs($user)
            ->get(route('topics.show', $topic))
            ->assertOk()
            ->assertSee('Cells are the basic unit of life.')
            ->assertSee('bio.txt')
            ->assertSee('page 1')
            ->assertSee('Explain again');
    }

    public function test_topic_explanation_without_key_shows_error_on_topic_page(): void
    {
        config(['services.groq.key' => null]);
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $topic = Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);
        $this->makeNote($user, $subject, 'bio.txt', 'Cells are the basic unit of life.');

        $this->actingAs($user)
            ->from(route('topics.show', $topic))
            ->post(route('topics.explain', $topic))
            ->assertRedirect(route('topics.show', $topic))
            ->assertSessionHasErrors(['explain' => StudyAssistant::MISSING_KEY_MESSAGE]);

        $this->actingAs($user)
            ->get(route('topics.show', $topic))
            ->assertOk()
            ->assertSee(StudyAssistant::MISSING_KEY_MESSAGE);
    }

    public function test_progress_page_shows_empty_state_and_real_stats(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('progress.index'))
            ->assertOk()
            ->assertSee('Progress')
            ->assertSee('Total questions')
            ->assertSee('Accuracy')
            ->assertSee('No quizzes yet')
            ->assertSee('Study time')
            ->assertSee('0 min')
            ->assertSee('Last 7 days')
            ->assertSee('Study heatmap')
            ->assertSee('Milestones')
            ->assertSee('First quiz completed')
            ->assertSee('No quizzes completed in the last 7 days');

        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $topic = Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);
        $quiz = Quiz::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Cells quiz',
            'prompt' => 'Quiz me',
            'difficulty' => 'medium',
        ]);
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'topic_id' => $topic->id,
            'type' => 'identification',
            'question' => 'Question one?',
            'correct_answer' => 'Cell',
            'order_index' => 0,
        ]);
        Attempt::create([
            'user_id' => $user->user_id,
            'quiz_id' => $quiz->id,
            'subject_id' => $subject->id,
            'total_questions' => 4,
            'correct_count' => 3,
            'answers' => [['question_id' => $question->id, 'answer' => 'Cell', 'is_correct' => true]],
            'duration_seconds' => 180,
            'completed_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('progress.index'))
            ->assertOk()
            ->assertSee('75%')
            ->assertSee('3 min')
            ->assertSee('1 day')
            ->assertDontSee('No quizzes completed in the last 7 days');
    }

    public function test_review_pages_show_due_topics_and_respect_ownership(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $emptyReview = $this->actingAs($user)
            ->get(route('review.index'))
            ->assertOk()
            ->assertSee('Review cards')
            ->assertSee('Nothing due right now');
        $this->assertSame(1, substr_count($emptyReview->getContent(), 'New quiz'));

        $biology = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $history = Subject::create(['user_id' => $user->user_id, 'name' => 'History']);
        $topic = Topic::create(['subject_id' => $biology->id, 'name' => 'Cells', 'status' => 'approved']);
        Mastery::create([
            'user_id' => $user->user_id,
            'subject_id' => $biology->id,
            'topic_id' => $topic->id,
            'attempts_count' => 2,
            'correct_count' => 1,
            'score' => 50,
            'last_reviewed_at' => now()->subDay(),
            'next_review_at' => now()->subHour(),
        ]);

        $this->actingAs($user)
            ->get(route('review.index'))
            ->assertOk()
            ->assertSee('Cells')
            ->assertSee('Biology')
            ->assertSee('50% mastery')
            ->assertSee('Quiz me');

        $this->actingAs($user)
            ->get(route('subjects.review', $biology))
            ->assertOk()
            ->assertSee('Cells')
            ->assertDontSee('history.txt');

        $this->actingAs($user)
            ->get(route('subjects.review', $history))
            ->assertOk()
            ->assertSee('Nothing due right now')
            ->assertDontSee('Cells');

        $this->actingAs($other)->get(route('subjects.review', $biology))->assertNotFound();
    }
}
