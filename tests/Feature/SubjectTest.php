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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_subjects_page_shows_empty_state(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('subjects.index'));

        $response
            ->assertOk()
            ->assertSee('Subjects')
            ->assertSee('No subjects yet')
            ->assertSee('Add subject')
            ->assertSee('Add notes')
            ->assertSee('(optional)')
            ->assertSee('name="files[]"', false)
            ->assertSee('Ask Recall')
            ->assertSee('Notes first, then general answers')
            ->assertSee('data-chat-toggle', false)
            ->assertSee('aria-hidden="true"', false);

        $this->assertSame(1, substr_count($response->getContent(), 'data-modal-open="add-subject"'));
    }

    public function test_user_can_create_update_and_view_a_subject(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('subjects.store'), ['_form' => 'add-subject', 'name' => 'Biology 101'])
            ->assertRedirect();

        $subject = Subject::firstOrFail();
        $this->assertSame('Biology 101', $subject->name);

        $subjectIndex = $this->actingAs($user)
            ->get(route('subjects.index'));
        $subjectIndex
            ->assertOk()
            ->assertSee('Biology 101')
            ->assertSee('Open')
            ->assertSee('Review')
            ->assertDontSee('data-bulk-bar', false)
            ->assertDontSee('data-select-group="subjects"', false)
            ->assertDontSee('data-confirm-action="'.route('subjects.destroy', $subject).'"', false);
        $this->assertSame(1, substr_count($subjectIndex->getContent(), 'data-modal-open="add-subject"'));

        $subjectPage = $this->actingAs($user)
            ->get(route('subjects.show', $subject));
        $subjectPage
            ->assertOk()
            ->assertSee('Biology 101')
            ->assertSee('Edit subject')
            ->assertSee('Delete subject')
            ->assertSee('Danger zone')
            ->assertSee('data-confirm-action="'.route('subjects.destroy', $subject).'"', false)
            ->assertSee('Review cards')
            ->assertSee('Mastery')
            ->assertSee('Topics')
            ->assertSee('Cards due')
            ->assertSee('Last studied')
            ->assertSee('Recent explanations')
            ->assertSee('Add notes')
            ->assertSee('Quiz this subject');
        $this->assertSame(1, substr_count($subjectPage->getContent(), 'data-modal-open="create-quiz"'));

        $this->actingAs($user)
            ->patch(route('subjects.update', $subject), ['_form' => 'edit-subject', 'name' => 'Biology 102'])
            ->assertRedirect(route('subjects.show', $subject));

        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'name' => 'Biology 102']);
    }

    public function test_user_can_create_subject_with_optional_notes_upload(): void
    {
        Storage::fake('local');
        config(['services.groq.key' => null]);
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent(
            'lecture.txt',
            "# Cells\nCells are the basic unit of life.\n\n# Energy\nMitochondria make ATP.",
        );

        $response = $this->actingAs($user)
            ->post(route('subjects.store'), [
                '_form' => 'add-subject',
                'name' => 'Biology',
                'files' => [$file],
            ]);

        $subject = Subject::firstOrFail();
        $response
            ->assertRedirect(route('subjects.show', $subject))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Subject created. 1 note added.');

        $note = Note::with('sections')->firstOrFail();
        $this->assertSame($subject->id, $note->subject_id);
        $this->assertSame($user->user_id, $note->user_id);
        $this->assertSame('lecture', $note->title);
        $this->assertSame('lecture.txt', $note->original_name);
        $this->assertCount(2, $note->sections);
        $this->assertSame('Cells are the basic unit of life.', $note->sections[0]->content);
        Storage::disk('local')->assertExists($note->file_path);

        $this->actingAs($user)
            ->get(route('subjects.show', $subject))
            ->assertOk()
            ->assertSee('lecture')
            ->assertSee('1 note');
    }

    public function test_invalid_note_file_prevents_subject_creation(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent('virus.exe', 'not allowed');

        $this->actingAs($user)
            ->from(route('subjects.index'))
            ->post(route('subjects.store'), [
                '_form' => 'add-subject',
                'name' => 'Biology',
                'files' => [$file],
            ])
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHasErrors('files.0');

        $this->assertSame('add-subject', session()->getOldInput('_form'));
        $this->assertDatabaseCount('subjects', 0);
        $this->assertDatabaseCount('notes', 0);
    }

    public function test_subject_name_must_be_unique_per_user(): void
    {
        $user = User::factory()->create();
        Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);

        $this->actingAs($user)
            ->from(route('subjects.index'))
            ->post(route('subjects.store'), ['_form' => 'add-subject', 'name' => 'Biology'])
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('subjects', 1);
    }

    public function test_another_user_cannot_access_or_rename_a_subject(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::create(['user_id' => $owner->user_id, 'name' => 'Biology']);

        $this->actingAs($other)->get(route('subjects.show', $subject))->assertNotFound();
        $this->actingAs($other)->get(route('subjects.review', $subject))->assertNotFound();
        $this->actingAs($other)->patch(route('subjects.update', $subject), ['name' => 'Hacked'])->assertNotFound();
        $this->actingAs($other)->post(route('topics.store', $subject), ['name' => 'Cells'])->assertNotFound();
        $this->actingAs($other)->post(route('notes.store', $subject), [])->assertNotFound();
        $this->actingAs($other)->delete(route('subjects.destroy', $subject))->assertNotFound();
        $this->assertDatabaseHas('subjects', ['id' => $subject->id]);
    }

    public function test_user_can_add_topics_and_suggested_topics_need_no_approval(): void
    {
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);

        $this->actingAs($user)
            ->post(route('topics.store', $subject), ['_form' => 'add-topic', 'name' => 'Cells'])
            ->assertRedirect(route('subjects.show', $subject))
            ->assertSessionHas('status', 'Topic added.');

        $this->assertDatabaseHas('topics', [
            'subject_id' => $subject->id,
            'name' => 'Cells',
            'status' => 'approved',
        ]);

        $suggested = Topic::create(['subject_id' => $subject->id, 'name' => 'Genetics', 'status' => 'suggested']);

        $this->actingAs($user)
            ->get(route('subjects.show', $subject))
            ->assertSee('Suggested')
            ->assertDontSee('Pending')
            ->assertDontSee('Approve');

        $this->actingAs($user)
            ->get(route('topics.show', $suggested))
            ->assertSee('Suggested')
            ->assertDontSee('Pending approval')
            ->assertDontSee('Approve topic');
    }

    public function test_topics_must_be_unique_within_a_subject(): void
    {
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('topics.store', $subject), ['_form' => 'add-topic', 'name' => 'Cells'])
            ->assertSessionHasErrors('name');
    }

    public function test_user_can_delete_a_subject_with_its_study_data_and_files(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $otherSubject = Subject::create(['user_id' => $other->user_id, 'name' => 'History']);
        $topic = Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);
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
            'topic_id' => $topic->id,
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
            'topic_id' => $topic->id,
            'type' => 'identification',
            'question' => 'What is the basic unit of life?',
            'correct_answer' => 'Cell',
            'source_note_id' => $note->id,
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
            ->delete(route('subjects.destroy', $subject))
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHas('status', 'Subject deleted.');

        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
        $this->assertDatabaseMissing('topics', ['id' => $topic->id]);
        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
        $this->assertDatabaseMissing('note_sections', ['id' => $section->id]);
        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
        $this->assertDatabaseMissing('questions', ['id' => $question->id]);
        $this->assertDatabaseMissing('attempts', ['id' => $attempt->id]);
        $this->assertDatabaseMissing('mastery', ['id' => $mastery->id]);
        Storage::disk('local')->assertMissing($path);
        $this->assertDatabaseHas('subjects', ['id' => $otherSubject->id]);
    }

    public function test_user_can_delete_a_topic_and_its_mastery(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $topic = Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);
        $otherSubject = Subject::create(['user_id' => $other->user_id, 'name' => 'Biology']);
        $otherTopic = Topic::create(['subject_id' => $otherSubject->id, 'name' => 'Cells', 'status' => 'approved']);
        $note = Note::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Lecture',
            'original_name' => 'lecture.txt',
            'file_path' => 'notes/lecture.txt',
            'size_bytes' => 30,
        ]);
        $section = NoteSection::create([
            'note_id' => $note->id,
            'subject_id' => $subject->id,
            'topic_id' => $topic->id,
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
            'topic_id' => $topic->id,
            'type' => 'identification',
            'question' => 'What is the basic unit of life?',
            'correct_answer' => 'Cell',
            'order_index' => 0,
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
            ->get(route('subjects.show', $subject))
            ->assertDontSee('data-bulk-bar', false)
            ->assertDontSee('Ask about this subject')
            ->assertDontSee('data-select-group="topics"', false)
            ->assertDontSee('data-confirm-action="'.route('topics.destroy', $topic).'"', false);
        $this->actingAs($user)
            ->get(route('topics.show', $topic))
            ->assertSee('Delete topic')
            ->assertSee('Danger zone')
            ->assertSee('data-confirm-action="'.route('topics.destroy', $topic).'"', false);

        $this->actingAs($other)
            ->delete(route('topics.destroy', $topic))
            ->assertNotFound();
        $this->assertDatabaseHas('topics', ['id' => $topic->id]);

        $this->actingAs($user)
            ->delete(route('topics.destroy', $topic))
            ->assertRedirect(route('subjects.show', $subject))
            ->assertSessionHas('status', 'Topic deleted.');

        $this->assertDatabaseMissing('topics', ['id' => $topic->id]);
        $this->assertNull($section->fresh()->topic_id);
        $this->assertNull($question->fresh()->topic_id);
        $this->assertDatabaseMissing('mastery', ['id' => $mastery->id]);
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id]);
        $this->assertDatabaseHas('topics', ['id' => $otherTopic->id]);
    }
}
