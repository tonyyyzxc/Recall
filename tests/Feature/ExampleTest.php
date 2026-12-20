<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_root_shows_the_landing_page_with_auth_actions(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('AI study companion for students')
            ->assertSee('role="img"', false)
            ->assertSee('3 key ideas found')
            ->assertSee('Summary ready')
            ->assertSee('ACTIVE RECALL')
            ->assertSee('12 of 18 questions')
            ->assertSee('id="features"', false)
            ->assertSee('href="#features"', false)
            ->assertSee('href="#how-it-works"', false)
            ->assertSee('A study loop built around your material')
            ->assertSee('Practice active recall')
            ->assertSee('data-loop-toggle', false)
            ->assertSee('data-study-timeline', false)
            ->assertSee('Organize by subject')
            ->assertSee('Open your material')
            ->assertSee('Review key ideas')
            ->assertSee('Practice recall')
            ->assertSee('Track progress')
            ->assertSee('aria-pressed="false"', false)
            ->assertSee('© ' . date('Y') . ' Recall')
            ->assertSee('Developed By tonyyyzxc_')
            ->assertSee('Back to top')
            ->assertSee('data-back-to-top', false)
            ->assertSee('id="top"', false)
            ->assertSee('About us')
            ->assertSee('data-theme-toggle', false)
            ->assertSee('https://github.com/tonyyyzxc/Recall', false)
            ->assertSee('Create account')
            ->assertSee('Sign in')
            ->assertSee('href="' . route('login') . '"', false)
            ->assertSee('href="' . route('register') . '"', false)
            ->assertDontSee('recall-blue-mark.svg')
            ->assertDontSee('Create your account');
    }
}
