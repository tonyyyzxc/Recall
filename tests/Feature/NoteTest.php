<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\NoteSection;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_text_note_and_topics_are_attached(): void
    {
        Storage::fake('local');
        config(['services.groq.key' => null]);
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
        $this->assertNull($note->summary);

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

    public function test_user_can_upload_docx_note_and_extract_sections(): void
    {
        Storage::fake('local');
        config(['services.groq.key' => null]);
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $path = $this->makeDocxFile();

        try {
            $file = new UploadedFile(
                $path,
                'lesson.docx',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                null,
                true,
            );

            $response = $this->actingAs($user)
                ->post(route('notes.store', $subject), [
                    '_form' => 'add-notes',
                    'files' => [$file],
                ]);

            $response->assertRedirect(route('subjects.show', $subject))->assertSessionHasNoErrors();
            $this->assertStringContainsString('1 note added.', (string) $response->getSession()->get('status'));
        } finally {
            @unlink($path);
        }

        $note = Note::with('sections')->firstOrFail();
        $this->assertSame('lesson', $note->title);
        $this->assertCount(2, $note->sections);
        $this->assertSame('Cells', $note->sections[0]->heading);
        $this->assertSame('Cells are the basic unit of life.', $note->sections[0]->content);
        $this->assertSame('Energy', $note->sections[1]->heading);
        $this->assertNull($note->summary);
    }

    public function test_upload_with_ai_stores_summary_and_suggests_topics(): void
    {
        Storage::fake('local');
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response([
                'choices' => [['message' => ['content' => json_encode([
                    'summary' => [
                        'overview' => [
                            'text' => 'Cells are the basic units of life and need energy.',
                            'sources' => ['S1'],
                        ],
                        'blocks' => [
                            ['type' => 'heading', 'text' => 'Cell basics'],
                            [
                                'type' => 'paragraph',
                                'text' => 'Cells are the basic unit of life.',
                                'sources' => ['S1'],
                            ],
                            [
                                'type' => 'list',
                                'ordered' => false,
                                'items' => [
                                    ['text' => 'Mitochondria make ATP.', 'sources' => ['S2']],
                                    ['text' => 'Made up item.', 'sources' => ['S99']],
                                ],
                            ],
                            [
                                'type' => 'table',
                                'headers' => ['Part', 'Job'],
                                'rows' => [
                                    ['cells' => ['Cells', 'Basic unit of life'], 'sources' => ['S1']],
                                    ['cells' => ['Ghost', 'Fake'], 'sources' => ['S99']],
                                    ['cells' => ['Mitochondria'], 'sources' => ['S2']],
                                ],
                            ],
                        ],
                        'key_terms' => [
                            ['term' => 'Cell', 'definition' => 'The basic unit of life.', 'sources' => ['S1']],
                            ['term' => 'Ghost', 'definition' => 'Made up.', 'sources' => ['S99']],
                        ],
                    ],
                    'topics' => ['cells', 'Cell Theory', 'cell theory'],
                ])]]],
            ], 200),
        ]);

        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $existing = Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);
        $manual = Topic::create(['subject_id' => $subject->id, 'name' => 'Biology Basics', 'status' => 'approved']);
        $file = UploadedFile::fake()->createWithContent(
            'lecture.txt',
            "# Cells\nCells are the basic unit of life.\n\n# Energy\nMitochondria make ATP.",
        );

        $response = $this->actingAs($user)
            ->post(route('notes.store', $subject), [
                '_form' => 'add-notes',
                'files' => [$file],
                'topic_ids' => [$manual->id],
            ]);

        $response->assertRedirect(route('subjects.show', $subject))->assertSessionHasNoErrors();
        $status = (string) $response->getSession()->get('status');
        $this->assertStringContainsString('1 note added.', $status);
        $this->assertStringContainsString('AI added 1 summary and 2 suggested topics.', $status);
        $this->assertStringNotContainsString('pending approval', $status);

        $note = Note::with('topics')->firstOrFail();
        $summary = $note->summary;
        $this->assertSame(2, $summary['version']);
        $this->assertSame('Cells are the basic units of life and need energy.', $summary['overview']['text']);
        $this->assertSame('lecture.txt', $summary['overview']['sources'][0]['note']);
        $this->assertSame(1, $summary['overview']['sources'][0]['page_start']);
        $this->assertCount(4, $summary['blocks']);
        $this->assertSame('heading', $summary['blocks'][0]['type']);
        $this->assertSame('Cell basics', $summary['blocks'][0]['text']);
        $this->assertSame('paragraph', $summary['blocks'][1]['type']);
        $this->assertCount(1, $summary['blocks'][2]['items']);
        $this->assertSame('Mitochondria make ATP.', $summary['blocks'][2]['items'][0]['text']);
        $this->assertSame('table', $summary['blocks'][3]['type']);
        $this->assertCount(1, $summary['blocks'][3]['rows']);
        $this->assertSame(['Cells', 'Basic unit of life'], $summary['blocks'][3]['rows'][0]['cells']);
        $this->assertCount(1, $summary['blocks'][3]['sources']);
        $this->assertCount(1, $summary['key_terms']);
        $this->assertSame('Cell', $summary['key_terms'][0]['term']);

        $this->assertDatabaseCount('topics', 3);
        $this->assertDatabaseHas('topics', [
            'subject_id' => $subject->id,
            'name' => 'Cells',
            'status' => 'approved',
        ]);
        $created = Topic::where('name', 'Cell Theory')->firstOrFail();
        $this->assertSame('suggested', $created->status);
        $this->assertEqualsCanonicalizing(
            [$manual->id, $existing->id, $created->id],
            $note->topics->pluck('id')->all(),
        );

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            $system = collect($request['messages'])->first()['content'];
            $userMessage = collect($request['messages'])->last()['content'];

            return str_contains($system, 'summary')
                && str_contains($system, 'table')
                && str_contains($system, 'key_terms')
                && str_contains($userMessage, 'EXISTING SUBJECT TOPICS:')
                && str_contains($userMessage, 'Cells')
                && str_contains($userMessage, '[S1]');
        });
    }

    public function test_upload_with_failed_ai_analysis_keeps_note_and_reports_it(): void
    {
        Storage::fake('local');
        config(['services.groq.key' => 'test-key']);
        Http::fake([
            'api.groq.com/*' => Http::response([], 500),
        ]);

        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $file = UploadedFile::fake()->createWithContent(
            'lecture.txt',
            "# Cells\nCells are the basic unit of life.",
        );

        $response = $this->actingAs($user)
            ->post(route('notes.store', $subject), [
                '_form' => 'add-notes',
                'files' => [$file],
            ]);

        $response->assertRedirect(route('subjects.show', $subject))->assertSessionHasNoErrors();
        $status = (string) $response->getSession()->get('status');
        $this->assertStringContainsString('1 note added.', $status);
        $this->assertStringContainsString('AI analysis was unavailable for 1 note.', $status);

        $note = Note::with('sections')->firstOrFail();
        $this->assertNull($note->summary);
        $this->assertCount(1, $note->sections);
        $this->assertDatabaseCount('topics', 0);
        Http::assertSentCount(1);
    }

    public function test_note_page_renders_stored_ai_summary_with_citations(): void
    {
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $note = Note::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Lecture',
            'original_name' => 'lecture.txt',
            'file_path' => 'notes/lecture.txt',
            'size_bytes' => 10,
            'summary' => [
                [
                    'text' => 'Cells are the basic unit of life.',
                    'note' => 'lecture.txt',
                    'page_start' => 1,
                    'page_end' => 2,
                ],
            ],
        ]);

        $this->actingAs($user)
            ->get(route('notes.show', $note))
            ->assertOk()
            ->assertSee('AI summary')
            ->assertSee('Cells are the basic unit of life.')
            ->assertSee('lecture.txt · pages 1-2');
    }

    public function test_note_page_renders_structured_ai_summary_with_tables_and_inline_citations(): void
    {
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $source = ['note' => 'lecture.pdf', 'page_start' => 1, 'page_end' => 1];
        $note = Note::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Lecture',
            'original_name' => 'lecture.pdf',
            'file_path' => 'notes/lecture.pdf',
            'size_bytes' => 10,
            'summary' => [
                'version' => 2,
                'overview' => [
                    'text' => 'Cells are the basic unit of life.',
                    'sources' => [$source],
                ],
                'blocks' => [
                    ['type' => 'heading', 'text' => 'Cell parts'],
                    [
                        'type' => 'paragraph',
                        'text' => 'Cells contain specialized organelles.',
                        'sources' => [['note' => 'lecture.pdf', 'page_start' => 2, 'page_end' => 2]],
                    ],
                    [
                        'type' => 'list',
                        'ordered' => true,
                        'items' => [[
                            'text' => 'Observe the cell under a microscope.',
                            'sources' => [$source],
                        ]],
                    ],
                    [
                        'type' => 'table',
                        'headers' => ['Organelle', 'Function'],
                        'rows' => [[
                            'cells' => ['Nucleus', 'Stores DNA'],
                            'sources' => [['note' => 'lecture.pdf', 'page_start' => 3, 'page_end' => 3]],
                        ]],
                        'sources' => [['note' => 'lecture.pdf', 'page_start' => 3, 'page_end' => 3]],
                    ],
                ],
                'key_terms' => [[
                    'term' => 'Cell',
                    'definition' => 'The basic unit of life.',
                    'sources' => [$source],
                ]],
            ],
        ]);

        $this->actingAs($user)
            ->get(route('notes.show', $note))
            ->assertOk()
            ->assertSee('AI summary')
            ->assertSee('lecture.pdf · p. 1')
            ->assertSee('lecture.pdf · p. 2')
            ->assertSee('Cell parts')
            ->assertSee('Cells contain specialized organelles.')
            ->assertSee('rc-summary-list-ordered', false)
            ->assertSee('Observe the cell under a microscope.')
            ->assertSee('<table class="rc-summary-table">', false)
            ->assertSee('Organelle')
            ->assertSee('Nucleus')
            ->assertSee('Stores DNA')
            ->assertSee('lecture.pdf · p. 3')
            ->assertSee('Key terms')
            ->assertSee('The basic unit of life.');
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
        $this->actingAs($other)->delete(route('notes.destroy', $note))->assertNotFound();
        $this->assertDatabaseHas('notes', ['id' => $note->id]);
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

    public function test_user_can_delete_a_note_and_its_file_while_quiz_questions_stay(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $path = 'notes/'.$user->user_id.'/lecture.txt';
        Storage::disk('local')->put($path, 'Cells are the basic unit of life.');
        $note = Note::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Lecture',
            'original_name' => 'lecture.txt',
            'file_path' => $path,
            'size_bytes' => 30,
        ]);
        $section = NoteSection::create([
            'note_id' => $note->id,
            'subject_id' => $subject->id,
            'heading' => 'Cells',
            'content' => 'Cells are the basic unit of life.',
            'page_start' => 1,
            'page_end' => 1,
            'section_order' => 0,
        ]);
        $quiz = Quiz::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Cells quiz',
        ]);
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'identification',
            'question' => 'What is the basic unit of life?',
            'correct_answer' => 'Cell',
            'source_note_id' => $note->id,
            'order_index' => 0,
        ]);

        $this->actingAs($user)
            ->get(route('subjects.show', $subject))
            ->assertDontSee('data-bulk-bar', false)
            ->assertDontSee('data-select-group="notes"', false)
            ->assertDontSee('data-confirm-action="'.route('notes.destroy', $note).'"', false);
        $this->actingAs($user)
            ->get(route('notes.show', $note))
            ->assertSee('Delete note')
            ->assertSee('Danger zone')
            ->assertSee('data-confirm-action="'.route('notes.destroy', $note).'"', false);

        $this->actingAs($other)->delete(route('notes.destroy', $note))->assertNotFound();
        $this->assertDatabaseHas('notes', ['id' => $note->id]);
        Storage::disk('local')->assertExists($path);

        $this->actingAs($user)
            ->delete(route('notes.destroy', $note))
            ->assertRedirect(route('subjects.show', $subject))
            ->assertSessionHas('status', 'Note deleted.');

        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
        $this->assertDatabaseMissing('note_sections', ['id' => $section->id]);
        Storage::disk('local')->assertMissing($path);
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id]);
        $this->assertNull($question->fresh()->source_note_id);
    }

    private function makeDocxFile(): string
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'recall_'.bin2hex(random_bytes(6)).'.docx';
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            .'</Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            .'</Relationships>');
        $zip->addFromString('word/document.xml', <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:body>
    <w:p><w:pPr><w:pStyle w:val="Heading1"/></w:pPr><w:r><w:t>Cells</w:t></w:r></w:p>
    <w:p><w:r><w:t>Cells are the basic unit of life.</w:t></w:r></w:p>
    <w:p><w:pPr><w:pStyle w:val="Heading2"/></w:pPr><w:r><w:t>Energy</w:t></w:r></w:p>
    <w:p><w:r><w:t>Mitochondria make ATP.</w:t></w:r></w:p>
  </w:body>
</w:document>
XML);
        $zip->close();

        return $path;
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
