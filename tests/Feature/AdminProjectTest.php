<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.projects.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.projects.store'), [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->post(route('admin.login'), ['email' => $user->email, 'password' => 'secret-pass'])
            ->assertRedirect(route('admin.projects.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_create_project_with_images(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.projects.store'), [
                'title' => 'New Shop',
                'summary' => 'A small shop.',
                'stack' => 'Laravel, Vue',
                'github_url' => 'https://github.com/me/shop',
                'is_published' => '1',
                'new_images' => [UploadedFile::fake()->image('a.png'), UploadedFile::fake()->image('b.jpg')],
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::firstWhere('slug', 'new-shop');
        $this->assertNotNull($project);
        $this->assertCount(2, $project->images);
        Storage::disk('public')->assertExists($project->images);
    }

    public function test_admin_can_remove_images_and_pick_cover(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('projects/one.png', 'x');
        Storage::disk('public')->put('projects/two.png', 'x');
        Storage::disk('public')->put('projects/three.png', 'x');
        $project = Project::factory()->create(['images' => ['projects/one.png', 'projects/two.png', 'projects/three.png']]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.projects.update', $project), [
                'title' => $project->title,
                'slug' => $project->slug,
                'summary' => $project->summary,
                'is_published' => '1',
                'remove_images' => ['projects/one.png', '../../.env'],
                'cover' => 'projects/three.png',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->assertSame(['projects/three.png', 'projects/two.png'], $project->fresh()->images);
        Storage::disk('public')->assertMissing('projects/one.png');
    }

    public function test_non_image_uploads_are_rejected(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.projects.store'), [
                'title' => 'Bad',
                'summary' => 'x',
                'new_images' => [UploadedFile::fake()->create('evil.php', 1, 'application/x-php')],
            ])
            ->assertSessionHasErrors('new_images.0');

        $this->assertDatabaseCount('projects', 0);
    }
}
