<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_root_shows_a_landing_page_with_a_login_link(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('AI study companion for students')
            ->assertSee('role="img"', false)
            ->assertSee('3 key ideas found')
            ->assertSee('Summary ready')
            ->assertSee('ACTIVE RECALL')
            ->assertSee('12 of 18 questions')
            ->assertDontSee('recall-blue-mark.svg')
            ->assertSee('href="' . route('login') . '"', false)
            ->assertSee('href="' . route('register') . '"', false);
    }
}
