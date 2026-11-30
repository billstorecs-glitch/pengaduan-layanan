<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pengaduan_navigation_does_not_expose_the_admin_dashboard(): void
    {
        $this->get(route('pengaduan.index'))
            ->assertOk()
            ->assertSee(route('home'))
            ->assertSee(route('pengaduan.index'))
            ->assertDontSee(route('admin.dashboard'));
    }

    public function test_pengaduan_dashboard_keeps_authentication_and_role_protection(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $paktaAdmin = User::create([
            'username' => 'admin-pakta',
            'name' => 'Admin Pakta',
            'email' => 'admin-pakta@example.test',
            'password' => 'password',
            'role' => 'admin_pakta',
        ]);

        $this->actingAs($paktaAdmin)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $admin = User::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_pengaduan_admin_login_redirects_to_the_dashboard(): void
    {
        User::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->post(route('login.post'), [
            'username' => 'admin',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk();
    }
}
