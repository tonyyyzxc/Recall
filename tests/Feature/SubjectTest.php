<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('Ask Recall')
            ->assertSee('Answers come from your notes')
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
            ->assertSee('Review');
        $this->assertSame(1, substr_count($subjectIndex->getContent(), 'data-modal-open="add-subject"'));

        $subjectPage = $this->actingAs($user)
            ->get(route('subjects.show', $subject));
        $subjectPage
            ->assertOk()
            ->assertSee('Biology 101')
            ->assertSee('Edit subject')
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
    }

    public function test_user_can_add_and_approve_topics(): void
    {
        $user = User::factory()->create();
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);

        $this->actingAs($user)
            ->post(route('topics.store', $subject), ['_form' => 'add-topic', 'name' => 'Cells'])
            ->assertRedirect(route('subjects.show', $subject));

        $this->assertDatabaseHas('topics', [
            'subject_id' => $subject->id,
            'name' => 'Cells',
            'status' => 'approved',
        ]);

        $pending = Topic::create(['subject_id' => $subject->id, 'name' => 'Genetics', 'status' => 'pending']);

        $this->actingAs($user)
            ->post(route('topics.approve', $pending))
            ->assertRedirect();

        $this->assertSame('approved', $pending->fresh()->status);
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
}
