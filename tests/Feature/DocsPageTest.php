<?php

namespace Tests\Feature;

use Tests\TestCase;

class DocsPageTest extends TestCase
{
    public function test_docs_page_renders_project_docs(): void
    {
        $this->get('/docs')
            ->assertOk()
            ->assertSee('Documentation')
            ->assertSee('Project docs')
            ->assertSee('Overview')
            ->assertSee('Architecture')
            ->assertSee('Roadmap')
            ->assertSee('Decisions')
            ->assertSee('Workflow')
            ->assertSee('id="overview"', false)
            ->assertSee('id="architecture"', false)
            ->assertSee('id="roadmap"', false)
            ->assertSee('id="decisions"', false)
            ->assertSee('id="workflow"', false)
            ->assertSee('Study loop')
            ->assertSee('Phase 1')
            ->assertSee('Phase 7')
            ->assertDontSee('.md"', false)
            ->assertDontSee('href="setup.md"', false)
            ->assertDontSee('id="setup"', false)
            ->assertDontSee('id="testing"', false)
            ->assertSee('href="'.route('docs').'"', false)
            ->assertSee('Back to home')
            ->assertSee('Back to top')
            ->assertSee('data-theme-toggle', false)
            ->assertSee("localStorage.getItem('recall-theme')", false)
            ->assertSee('dark:bg-[#0f172a]', false)
            ->assertDontSee('href="#"', false);
    }
}
