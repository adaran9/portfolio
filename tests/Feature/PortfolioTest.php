<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_lists_only_published_projects(): void
    {
        Project::factory()->create(['title' => 'Visible Project']);
        Project::factory()->draft()->create(['title' => 'Hidden Draft']);

        $this->get('/')
            ->assertOk()
            ->assertSee(config('portfolio.name'))
            ->assertSee('Visible Project')
            ->assertDontSee('Hidden Draft');
    }

    public function test_project_page_renders_markdown_without_raw_html(): void
    {
        $project = Project::factory()->create([
            'description' => "## Overview\n\n<script>alert(1)</script>\n\n**Bold**",
        ]);

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('<h2>Overview</h2>', false)
            ->assertSee('<strong>Bold</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_draft_project_page_is_hidden_from_guests(): void
    {
        $project = Project::factory()->draft()->create();

        $this->get(route('projects.show', $project))->assertNotFound();
    }
}
