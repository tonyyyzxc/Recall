<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\ChatTurn;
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
            'api.groq.com/*' => Http::response([
                'choices' => [['message' => ['content' => json_encode([
                    'mode' => 'notes',
                    'reply' => 'Cells are the basic unit of life, dawg.',
                    'claims' => [
                        ['text' => 'Cells are the basic unit of life.', 'source' => 'S1'],
                        ['text' => 'Outside knowledge claim.', 'source' => 'S99'],
                    ],
                ])]]],
            ], 200),
        ]);

        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $this->makeNote($user, $subject, 'bio.txt', 'Cells are the basic unit of life.');

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'What is a cell?'])
            ->assertOk()
            ->assertJsonPath('mode', 'notes')
            ->assertJsonPath('reply', 'Cells are the basic unit of life, dawg.')
            ->assertJsonCount(1, 'claims')
            ->assertJsonPath('claims.0.text', 'Cells are the basic unit of life.')
            ->assertJsonPath('claims.0.note', 'bio.txt')
            ->assertJsonPath('claims.0.page_start', 1)
            ->assertJsonPath('claims.0.page_end', 1)
            ->assertJsonPath('answer', null);
    }

    public function test_ask_recall_notes_without_reply_still_returns_cited_claims(): void
    {
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response($this->claimsResponse([
                ['text' => 'Cells are the basic unit of life.', 'source' => 'S1'],
            ]), 200),
        ]);

        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $this->makeNote($user, $subject, 'bio.txt', 'Cells are the basic unit of life.');

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'What is a cell?'])
            ->assertOk()
            ->assertJsonPath('mode', 'notes')
            ->assertJsonPath('reply', null)
            ->assertJsonPath('claims.0.text', 'Cells are the basic unit of life.')
            ->assertJsonPath('answer', null);
    }

    public function test_ask_recall_notes_reply_requires_a_valid_citation(): void
    {
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response([
                'choices' => [['message' => ['content' => json_encode([
                    'mode' => 'notes',
                    'reply' => 'Uncited answer.',
                    'claims' => [['text' => 'Outside knowledge claim.', 'source' => 'S99']],
                ])]]],
            ], 200),
        ]);

        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $this->makeNote($user, $subject, 'bio.txt', 'Cells are the basic unit of life.');

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'What is a cell?'])
            ->assertStatus(422)
            ->assertJsonPath('message', 'The AI response could not be read. Please try again.');
    }

    public function test_ask_recall_without_notes_answers_generally_without_citations(): void
    {
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response([
                'choices' => [['message' => ['content' => json_encode([
                    'mode' => 'general',
                    'answer' => 'Hi! I am ready to help.',
                    'claims' => [['text' => 'Fake claim.', 'source' => 'S99']],
                ])]]],
            ], 200),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'hi?'])
            ->assertOk()
            ->assertJsonPath('mode', 'general')
            ->assertJsonPath('answer', 'Hi! I am ready to help.')
            ->assertJsonPath('claims', []);

        Http::assertSent(function ($request) {
            $systemMessage = collect($request['messages'])->first()['content'];
            $userMessage = collect($request['messages'])->last()['content'];

            return str_contains($userMessage, 'hi?')
                && str_contains($userMessage, '(no note excerpts matched)')
                && str_contains($systemMessage, 'friendly study buddy')
                && str_contains($systemMessage, '1 to 3 natural sentences')
                && str_contains($systemMessage, 'dawg')
                && str_contains($systemMessage, 'Sir raul');
        });
    }

    public function test_ask_recall_keeps_recent_history_and_sends_followup_context(): void
    {
        config(['services.groq.key' => 'test-key']);
        $requests = [];
        $calls = 0;

        Http::fake(function ($request) use (&$requests, &$calls) {
            $requests[] = $request;
            $calls++;
            $payload = $calls === 1
                ? ['mode' => 'notes', 'reply' => 'Every living thing is made of cells.', 'claims' => [['text' => 'Cells are the basic unit of life.', 'source' => 'S1']]]
                : ['mode' => 'general', 'answer' => 'Most cells divide by mitosis.'];

            return Http::response([
                'choices' => [['message' => ['content' => json_encode($payload)]]],
            ], 200);
        });

        $user = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $this->makeNote($user, $subject, 'bio.txt', 'Cells are the basic unit of life.');
        ChatTurn::create([
            'user_id' => $other->user_id,
            'question' => 'Other user question',
            'response' => ['mode' => 'general', 'claims' => [], 'answer' => 'Other answer'],
        ]);

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'What is a cell?'])
            ->assertOk()
            ->assertJsonPath('mode', 'notes');

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'How do they divide?'])
            ->assertOk()
            ->assertJsonPath('mode', 'general')
            ->assertJsonPath('answer', 'Most cells divide by mitosis.');

        $this->assertCount(2, $requests);
        $followupMessages = $requests[1]['messages'];
        $this->assertCount(4, $followupMessages);
        $this->assertSame('user', $followupMessages[1]['role']);
        $this->assertSame('What is a cell?', $followupMessages[1]['content']);
        $this->assertSame('assistant', $followupMessages[2]['role']);
        $this->assertSame('Every living thing is made of cells.', $followupMessages[2]['content']);

        $stored = ChatTurn::where('user_id', $user->user_id)->orderBy('id')->get();
        $this->assertCount(2, $stored);
        $this->assertSame('What is a cell?', $stored[0]->question);
        $this->assertSame('How do they divide?', $stored[1]->question);
        $this->assertSame('general', $stored[1]->response['mode']);
        $this->assertSame('Most cells divide by mitosis.', $stored[1]->response['answer']);
        $this->assertDatabaseHas('chat_turns', ['user_id' => $other->user_id, 'question' => 'Other user question']);
    }

    public function test_ask_recall_keeps_only_the_latest_ten_turns_per_user(): void
    {
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response([
                'choices' => [['message' => ['content' => json_encode(['mode' => 'general', 'answer' => 'Sure thing.'])]]],
            ], 200),
        ]);

        $user = User::factory()->create();
        $other = User::factory()->create();

        for ($index = 1; $index <= 10; $index++) {
            ChatTurn::create([
                'user_id' => $user->user_id,
                'question' => "Old question {$index}",
                'response' => ['mode' => 'general', 'claims' => [], 'answer' => "Old answer {$index}"],
            ]);
        }

        ChatTurn::create([
            'user_id' => $other->user_id,
            'question' => 'Other user question',
            'response' => ['mode' => 'general', 'claims' => [], 'answer' => 'Other answer'],
        ]);

        $this->actingAs($user)
            ->postJson(route('ai.ask'), ['question' => 'Newest question'])
            ->assertOk();

        $turns = ChatTurn::where('user_id', $user->user_id)->orderBy('id')->get();
        $this->assertCount(10, $turns);
        $this->assertSame('Old question 2', $turns->first()->question);
        $this->assertSame('Newest question', $turns->last()->question);
        $this->assertDatabaseCount('chat_turns', 11);
    }

    public function test_ask_recall_history_is_rendered_and_can_be_cleared(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $history = [
            [
                'question' => 'What is a cell?',
                'response' => [
                    'mode' => 'notes',
                    'reply' => 'Cells are the building blocks of life, dawg.',
                    'claims' => [[
                        'text' => 'Cells are the basic unit of life.',
                        'note' => 'bio.txt',
                        'page_start' => 1,
                        'page_end' => 1,
                    ]],
                    'answer' => null,
                ],
            ],
            [
                'question' => 'hi?',
                'response' => [
                    'mode' => 'general',
                    'claims' => [],
                    'answer' => 'Hi! Ask me anything.',
                ],
            ],
        ];

        foreach ($history as $turn) {
            ChatTurn::create([
                'user_id' => $user->user_id,
                'question' => $turn['question'],
                'response' => $turn['response'],
            ]);
        }

        ChatTurn::create([
            'user_id' => $other->user_id,
            'question' => 'Other user question',
            'response' => ['mode' => 'general', 'claims' => [], 'answer' => 'Other answer'],
        ]);

        $this->actingAs($user)
            ->flushSession()
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('What is a cell?')
            ->assertSee('Cells are the building blocks of life, dawg.')
            ->assertSee('Cells are the basic unit of life.')
            ->assertSee('bio.txt · page 1')
            ->assertDontSee('Not from your notes')
            ->assertSee('Hi! Ask me anything.')
            ->assertSee('ask me anything, dawg')
            ->assertDontSee('Other user question')
            ->assertSee('data-chat-clear', false);

        $this->actingAs($user)
            ->postJson(route('ai.chat.clear'))
            ->assertOk()
            ->assertJson(['cleared' => true]);

        $this->assertDatabaseMissing('chat_turns', ['user_id' => $user->user_id]);
        $this->assertDatabaseHas('chat_turns', ['user_id' => $other->user_id, 'question' => 'Other user question']);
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
