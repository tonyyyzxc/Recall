<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\Mastery;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_dashboard_shows_real_zero_stats_and_empty_states(): void
    {
        $user = User::factory()->create(['name' => 'Alex Rivera']);

        $response = $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Welcome to Recall.')
            ->assertSee('Alex Rivera')
            ->assertSee('0 day')
            ->assertSee('Cards due')
            ->assertSee('Accuracy')
            ->assertSee('Study time')
            ->assertSee('Get started')
            ->assertSee('Due for recall')
            ->assertSee('Nothing due yet.')
            ->assertSee('Subject progress')
            ->assertSee('Ask Recall')
            ->assertSee('Sign out')
            ->assertDontSee('Biology essentials')
            ->assertDontSee('Spanish vocabulary')
            ->assertDontSee('World history');

        $this->assertSame(1, substr_count($response->getContent(), 'add=1'));
    }

    public function test_dashboard_shows_real_progress_and_due_topics(): void
    {
        $user = User::factory()->create(['name' => 'Alex Rivera']);
        $subject = Subject::create(['user_id' => $user->user_id, 'name' => 'Biology']);
        $topic = Topic::create(['subject_id' => $subject->id, 'name' => 'Cells', 'status' => 'approved']);
        $quiz = Quiz::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'title' => 'Cells quiz',
            'prompt' => 'Quiz me on cells',
            'difficulty' => 'medium',
        ]);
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
            'total_questions' => 2,
            'correct_count' => 1,
            'answers' => [['question_id' => $question->id, 'answer' => 'Cell', 'is_correct' => true]],
            'duration_seconds' => 120,
            'completed_at' => now(),
        ]);

        Mastery::create([
            'user_id' => $user->user_id,
            'subject_id' => $subject->id,
            'topic_id' => $topic->id,
            'attempts_count' => 2,
            'correct_count' => 1,
            'score' => 50,
            'last_reviewed_at' => now()->subDay(),
            'next_review_at' => now()->subHour(),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Welcome back, Alex.')
            ->assertSee('1 day')
            ->assertSee('50%')
            ->assertSee('2 min')
            ->assertSee('Cells')
            ->assertSee('Biology')
            ->assertSee('Quiz me')
            ->assertDontSee('Get started')
            ->assertDontSee('Nothing due yet.');
    }

    public function test_sidebar_profile_menu_contains_theme_toggle_and_sign_out(): void
    {
        $user = User::factory()->create(['name' => 'Alex Rivera']);

        $html = $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->getContent();

        $dom = new \DOMDocument;
        @$dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);

        $menus = $xpath->query('//*[@data-profile-menu]');
        $this->assertCount(1, $menus);

        $menu = $menus->item(0);
        $trigger = $xpath->query('.//button[@data-profile-toggle]', $menu)->item(0);
        $dropup = $xpath->query('.//*[@data-profile-dropup]', $menu)->item(0);

        $this->assertNotNull($trigger);
        $this->assertNotNull($dropup);
        $this->assertSame('sidebar-profile-menu', $trigger->getAttribute('aria-controls'));
        $this->assertSame('false', $trigger->getAttribute('aria-expanded'));
        $this->assertSame('sidebar-profile-menu', $dropup->getAttribute('id'));
        $this->assertSame('true', $dropup->getAttribute('aria-hidden'));
        $this->assertTrue($dropup->hasAttribute('inert'));

        $this->assertSame(1, $xpath->query('.//*[@data-recall-theme-toggle]', $dropup)->length);
        $this->assertSame(
            1,
            $xpath->query(
                './/form[@action="'.route('logout').'"]//button[@type="submit"]',
                $dropup
            )->length
        );
    }
}
