<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_set_no_cookies(): void
    {
        $project = Project::factory()->create();

        foreach (['/', route('projects.show', $project), route('privacy')] as $url) {
            $response = $this->get($url)->assertOk();
            $this->assertSame([], $response->headers->getCookies(), "Cookies set on {$url}");
        }
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_admin_login_still_uses_session_and_csrf(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertCookie('XSRF-TOKEN');
    }
}
