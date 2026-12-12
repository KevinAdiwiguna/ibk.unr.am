<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_non_admin_users_cannot_access_the_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admins_can_access_dashboard_and_content_modules(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard');

        foreach ([
            '/admin/settings/general',
            '/admin/settings/profile',
            '/admin/settings/appearance',
            '/admin/settings/social',
            '/admin/pages',
            '/admin/projects',
            '/admin/research-areas',
            '/admin/publications',
            '/admin/education',
            '/admin/experience',
            '/admin/gallery',
            '/admin/media',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
