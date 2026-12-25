<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_root_shows_the_landing_page(): void
    {
        $githubUrl = 'https://github.com/tonyyyzxc/Recall';
        $handle = str_replace(['https://github.com/', '/Recall'], '', $githubUrl);

        $this->get('/')
            ->assertOk()
            ->assertSee('AI study companion for students')
            ->assertSee('role="img"', false)
            ->assertSee('3 key ideas found')
            ->assertSee('Summary ready')
            ->assertSee('ACTIVE RECALL')
            ->assertSee('12 of 18 questions')
            ->assertSee('id="main"', false)
            ->assertSee('Skip to content')
            ->assertSee('recall-theme')
            ->assertSee('id="features"', false)
            ->assertDontSee('href="#features"', false)
            ->assertSee('href="#how-it-works"', false)
            ->assertSee('A study loop built around your material')
            ->assertSee('Summarize and explain')
            ->assertSee('Practice active recall')
            ->assertSee('data-loop-toggle', false)
            ->assertSee('data-study-timeline', false)
            ->assertSee('Organize by subject')
            ->assertSee('Open a note')
            ->assertSee('TXT or Markdown notes')
            ->assertSee('Review key ideas')
            ->assertSee('Practice recall')
            ->assertSee('Track progress')
            ->assertSee('aria-pressed="false"', false)
            ->assertSee('© '.date('Y').' Recall')
            ->assertSee('v'.config('app.version'))
            ->assertSee('Developed by '.$handle)
            ->assertDontSee('Developed By')
            ->assertSee('Back to top')
            ->assertSee('data-back-to-top', false)
            ->assertSee('id="top"', false)
            ->assertDontSee('About us')
            ->assertSee('data-theme-toggle', false)
            ->assertSee($githubUrl, false)
            ->assertSee('Get started')
            ->assertSee('Sign in')
            ->assertSee('href="'.url('/').'#features"', false)
            ->assertSee('href="'.url('/').'#how-it-works"', false)
            ->assertSee('href="'.route('docs').'"', false)
            ->assertSee('Docs')
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('href="'.route('privacy').'"', false)
            ->assertSee('href="'.route('terms').'"', false)
            ->assertSee('Privacy Policy')
            ->assertSee('Terms of Use')
            ->assertDontSee('href="#"', false)
            ->assertDontSee('How it works?')
            ->assertDontSee('recall-blue-mark.svg')
            ->assertDontSee('Create your account');
    }
}
