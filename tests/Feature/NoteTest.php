<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\NoteSection;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_text_note_and_topics_are_attached(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $topic = Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);

        $file = UploadedFile::fake()->createWithContent(
            'lecture.txt',
            "# Cells\nCells are the basic unit of life.\n\n# Energy\nMitochondria make ATP.",
        );

        $this->actingAs($user)
            ->post(route('notes.store', $subject), [
                '_form' => 'add-notes',
                'files' => [$file],
                'topic_ids' => [$topic->id],
            ])
            ->assertRedirect(route('subjects.show', $subject))
            ->assertSessionHasNoErrors();

        $note = Note::firstOrFail();
        $this->assertSame('lecture', $note->title);
        $this->assertSame('lecture.txt', $note->original_name);
        $this->assertSame($subject->id, $note->subject_id);
        Storage::disk('local')->assertExists($note->file_path);

        $this->assertDatabaseCount('note_sections', 2);
        $this->assertDatabaseHas('note_sections', [
            'note_id' => $note->id,
            'heading' => 'Cells',
            'content' => 'Cells are the basic unit of life.',
            'topic_id' => $topic->id,
            'page_start' => 1,
            'page_end' => 1,
        ]);
        $this->assertDatabaseHas('note_topic', ['note_id' => $note->id, 'topic_id' => $topic->id]);

        $this->actingAs($user)
            ->get(route('notes.show', $note))
            ->assertOk()
            ->assertSee('lecture')
            ->assertSee('Cells are the basic unit of life.')
            ->assertSee('Mitochondria make ATP.')
            ->assertSee('Summarize')
            ->assertSee('Key ideas')
            ->assertSee('Quiz me')
            ->assertSee('Explain simpler');
    }

    public function test_unsupported_file_type_is_rejected(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $file = UploadedFile::fake()->createWithContent('virus.exe', 'not allowed');

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('notes.store', $subject), [
                '_form' => 'add-notes',
                'files' => [$file],
            ])
            ->assertSessionHasErrors('files.0');

        $this->assertDatabaseCount('notes', 0);
    }

    public function test_another_user_cannot_open_or_ask_about_a_note(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::create(['user_id' => $owner->user_id, 'name' => 'Biology']);
        $note = Note::create([
            'user_id' => $owner->user_id,
            'subject_id' => $subject->id,
            'title' => 'Lecture',
            'original_name' => 'lecture.txt',
            'file_path' => 'notes/lecture.txt',
            'size_bytes' => 10,
        ]);

        $this->actingAs($other)->get(route('notes.show', $note))->assertNotFound();
        $this->actingAs($other)->postJson(route('notes.ai', $note), ['action' => 'summarize'])->assertNotFound();
    }

    public function test_note_ai_returns_claims_with_citations(): void
    {
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response([
                'choices' => [[
                    'message' => [
                        'content' => json_encode([
                            'claims' => [
                                ['text' => 'Cells are the basic unit of life.', 'source' => 'S1'],
                                ['text' => 'Made up claim.', 'source' => 'S99'],
                            ],
                        ]),
                    ],
                ]],
            ], 200),
        ]);

        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $note = Note::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Lecture',
            'original_name' => 'lecture.txt',
            'file_path' => 'notes/lecture.txt',
            'size_bytes' => 10,
        ]);
        NoteSection::create([
            'note_id' => $note->id,
            'subject_id' => $subject->id,
            'heading' => 'Cells',
            'content' => 'Cells are the basic unit of life.',
            'page_start' => 1,
            'page_end' => 1,
            'section_order' => 0,
        ]);

        $this->actingAs($user)
            ->postJson(route('notes.ai', $note), ['action' => 'summarize'])
            ->assertOk()
            ->assertJsonCount(1, 'claims')
            ->assertJsonPath('claims.0.text', 'Cells are the basic unit of life.')
            ->assertJsonPath('claims.0.note', 'lecture.txt')
            ->assertJsonPath('claims.0.page_start', 1)
            ->assertJsonPath('claims.0.page_end', 1);
    }

    public function test_note_ai_without_key_returns_missing_key_message(): void
    {
        config(['services.groq.key' => null]);

        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $note = Note::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Lecture',
            'original_name' => 'lecture.txt',
            'file_path' => 'notes/lecture.txt',
            'size_bytes' => 10,
        ]);

        $this->actingAs($user)
            ->postJson(route('notes.ai', $note), ['action' => 'ask', 'question' => 'What is a cell?'])
            ->assertStatus(422)
            ->assertJson([
                'message' => 'Add GROQ_API_KEY to enable Ask Recall.',
                'missing_key' => true,
            ]);
    }
}
