<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_the_sign_in_form_and_password_toggle(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Welcome back. Enter your details to continue.')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('data-password-toggle', false)
            ->assertSee('Continue with Google');
    }

    public function test_registration_page_shows_account_fields_and_password_requirements(): void
    {
        $response = $this->get(route('register'))
            ->assertOk()
            ->assertSee('Organize notes and practice what you learn.')
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('Use at least 8 characters, including a letter and a number.');

        $this->assertSame(2, substr_count($response->getContent(), 'data-password-toggle'));
    }

    public function test_registration_stores_legacy_compatible_password_hash_and_authenticates(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Recallio Learner',
            'email' => 'LEARNER@example.com',
            'password' => 'Recallio123',
            'password_confirmation' => 'Recallio123',
        ])->assertRedirect(route('login'));

        $storedHash = DB::table('users')
            ->where('email', 'learner@example.com')
            ->value('password_hash');

        $this->assertIsString($storedHash);
        $this->assertTrue(password_verify('Recallio123', $storedHash));

        $this->post(route('login.store'), [
            'email' => ' learner@example.com ',
            'password' => 'Recallio123',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Recallio Learner')
            ->assertSee('Sign out');
    }

    public function test_existing_password_hash_field_can_authenticate(): void
    {
        $user = User::create([
            'name' => 'Existing Learner',
            'email' => 'existing@example.com',
            'password_hash' => Hash::make('Legacy123'),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Legacy123',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))->assertOk()->assertSee('Existing Learner');
    }

    public function test_invalid_registration_is_rejected(): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Learner',
                'email' => 'invalid@example.com',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['password']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}
