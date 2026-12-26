<?php

namespace Tests\Feature;

use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    public function test_privacy_policy_page_is_public(): void
    {
        $this->get('/privacy')
            ->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('Last updated: December 26, 2026')
            ->assertSee('Ask Recall chat history')
            ->assertSee('Groq')
            ->assertSee('href="'.route('terms').'"', false)
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('https://github.com/tonyyyzxc/Recall', false)
            ->assertSee('Back to home')
            ->assertSee('Back to top')
            ->assertSee('data-theme-toggle', false)
            ->assertSee("localStorage.getItem('recall-theme')", false)
            ->assertSee('dark:bg-[#0f172a]', false)
            ->assertDontSee('href="#"', false);
    }

    public function test_terms_of_use_page_is_public(): void
    {
        $this->get('/terms')
            ->assertOk()
            ->assertSee('Terms of Use')
            ->assertSee('Last updated: December 23, 2026')
            ->assertSee('href="'.route('privacy').'"', false)
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('https://github.com/tonyyyzxc/Recall', false)
            ->assertSee('Back to home')
            ->assertSee('Back to top')
            ->assertSee('data-theme-toggle', false)
            ->assertSee("localStorage.getItem('recall-theme')", false)
            ->assertSee('dark:bg-[#0f172a]', false)
            ->assertDontSee('href="#"', false);
    }
}
