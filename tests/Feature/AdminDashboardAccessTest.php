<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WebsiteService;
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
            ->assertDontSee('Login Admin')
            ->assertDontSee(route('login'))
            ->assertDontSee(route('admin.dashboard'));
    }

    public function test_public_pakta_pages_do_not_expose_admin_login_in_the_navigation(): void
    {
        $this->get(route('pakta.form'))
            ->assertOk()
            ->assertDontSee('Login Admin')
            ->assertDontSee(route('pakta.dashboard'));

        $this->get(route('pakta.dashboard'))
            ->assertOk()
            ->assertSee(route('pakta.dashboard'))
            ->assertDontSee('Login Admin')
            ->assertDontSee(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Login Admin BPMSPH')
            ->assertSee(route('admin.login.post'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Login Admin BPMSPH')
            ->assertSee(route('admin.login.post'))
            ->assertDontSee('Kembali ke Beranda');
    }

    public function test_home_navigation_points_both_services_to_the_public_services_section(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Layanan Lainnya')
            ->assertSee(route('home') . '#layanan-pakta')
            ->assertSee(route('home') . '#layanan-pengaduan')
            ->assertSee(route('layanan'))
            ->assertSeeInOrder(['Beranda', 'Pakta Integritas', 'Pengaduan', 'Layanan Lainnya', 'Kontak'])
            ->assertDontSee('aria-haspopup="true"', false)
            ->assertSee('id="layanan-pakta"', false)
            ->assertSee('id="layanan-pengaduan"', false);
    }

    public function test_other_public_services_page_keeps_all_existing_service_links(): void
    {
        $services = [
            ["Whistleblower's System", 'https://wbs.pertanian.go.id/'],
            ['DUMAS ITJENTAN', 'https://wa.me/6281112122023'],
            ['KALDU EMAS', 'https://dumas.pertanian.go.id/'],
            ['SP4N LAPOR!', 'https://www.lapor.go.id/'],
            ['siGAP UPG', 'https://sigap-upg.pertanian.go.id/'],
            ['Hallo BPMSPH', 'https://wa.me/6281382287646'],
            ['Lapor SPG!', 'https://form.jotform.com/212288407937060'],
            ['Lapor K3', 'https://docs.google.com/document/d/1btODQp8yFu-Z_XMPkGhrpju69Ja-jA4V/edit?pli=1'],
        ];

        foreach ($services as $index => [$name, $link]) {
            WebsiteService::create([
                'name' => $name,
                'link' => $link,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        $this->assertSame(8, WebsiteService::where('is_active', true)->count());

        $response = $this->get(route('layanan'));

        $response->assertOk()
            ->assertSee("Whistleblower&#039;s System", false)
            ->assertSee('DUMAS ITJENTAN')
            ->assertSee('KALDU EMAS')
            ->assertSee('SP4N LAPOR!')
            ->assertSee('siGAP UPG')
            ->assertSee('Hallo BPMSPH')
            ->assertSee('Lapor SPG!')
            ->assertSee('Lapor K3')
            ->assertSee('https://wbs.pertanian.go.id/')
            ->assertSee('https://www.lapor.go.id/');
    }

    public function test_pakta_admin_can_use_the_shared_login_and_reaches_pakta_dashboard(): void
    {
        User::create([
            'username' => 'admin-pakta',
            'name' => 'Admin Pakta',
            'email' => 'admin-pakta@example.test',
            'password' => 'password',
            'role' => 'admin_pakta',
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Login Admin BPMSPH')
            ->assertSee(route('home'))
            ->assertSee(route('admin.login'))
            ->assertDontSee('<nav', false)
            ->assertDontSee(route('pengaduan.index'))
            ->assertSee(route('admin.login.post'));

        $this->post(route('admin.login.post'), [
            'username' => 'admin-pakta',
            'password' => 'password',
        ])->assertRedirect(route('pakta.admin.dashboard'));

        $this->get(route('pakta.admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin Pakta Integritas')
            ->assertSee('Pengisi Pakta')
            ->assertDontSee(route('admin.pengaduan.index'));

        $this->get(route('admin.pengaduan.index'))
            ->assertForbidden();

        $this->get(route('pakta.admin.logout.confirm'))
            ->assertOk()
            ->assertSee('Admin Pakta Integritas')
            ->assertSee('Yakin ingin keluar?');
    }

    public function test_legacy_pakta_login_url_redirects_to_the_shared_login_page(): void
    {
        $this->get(route('pakta.admin.login'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_pengaduan_dashboard_keeps_authentication_and_role_protection(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('pakta.admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.dashboard.stats'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('pakta.admin.dashboard.stats'))
            ->assertRedirect(route('admin.login'));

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
            'role' => 'super_admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Super Admin')
            ->assertSee('id="superPaktaTrend"', false)
            ->assertSee('id="superPengaduanTrend"', false)
            ->assertSee(route('logout.confirm'));

        $this->actingAs($admin)
            ->get(route('logout.confirm'))
            ->assertOk()
            ->assertSee('Yakin ingin keluar?')
            ->assertSee('Anda akan keluar dari Dashboard Admin BPMSPH.')
            ->assertSee(route('logout'))
            ->assertSee('Batal');

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_pengaduan_admin_login_redirects_to_the_dashboard(): void
    {
        User::create([
            'username' => 'admin-pengaduan',
            'name' => 'Admin Pengaduan',
            'email' => 'admin-pengaduan@example.test',
            'password' => 'password',
            'role' => 'admin_pengaduan',
        ]);

        $this->post(route('admin.login.post'), [
            'username' => 'admin-pengaduan',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee(route('admin.pengaduan.index'))
            ->assertDontSee(route('admin.users.index'));
    }

    public function test_super_admin_can_access_both_services_and_manage_all_accounts(): void
    {
        $superAdmin = User::create([
            'username' => 'super-admin',
            'name' => 'Super Admin',
            'email' => 'super-admin@example.test',
            'password' => 'password',
            'role' => 'super_admin',
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Super Admin')
            ->assertSee('Ringkasan Pakta Integritas')
            ->assertSee('Ringkasan Pengaduan')
            ->assertSee('id="superPaktaTrend"', false)
            ->assertSee('id="superPengaduanTrend"', false)
            ->assertSee(route('admin.users.index'))
            ->assertSee('Kelola Akun');

        $this->actingAs($superAdmin)
            ->get(route('admin.dashboard.stats'))
            ->assertOk()
            ->assertJsonStructure(['total', 'harianLabel', 'mingguanLabel', 'bulananLabel', 'kategoriLabel']);

        $this->actingAs($superAdmin)
            ->get(route('pakta.admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.users.index'));

        $this->actingAs($superAdmin)
            ->get(route('pakta.admin.dashboard.stats'))
            ->assertOk();

        $this->actingAs($superAdmin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Super Admin');

        $this->actingAs($superAdmin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Admin Pengaduan')
            ->assertSee('Admin Pakta');
    }

    public function test_admin_pengaduan_cannot_access_pakta_or_account_management(): void
    {
        $pengaduanAdmin = User::create([
            'username' => 'admin-pengaduan',
            'name' => 'Admin Pengaduan',
            'email' => 'admin-pengaduan@example.test',
            'password' => 'password',
            'role' => 'admin_pengaduan',
        ]);

        $this->actingAs($pengaduanAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Pakta Integritas')
            ->assertDontSee('superPaktaTrend')
            ->assertSee('Dashboard Admin');

        $this->actingAs($pengaduanAdmin)
            ->get(route('admin.pengaduan.index'))
            ->assertOk();

        $this->actingAs($pengaduanAdmin)
            ->get(route('admin.dashboard.stats'))
            ->assertOk();

        $this->actingAs($pengaduanAdmin)
            ->get(route('pakta.admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($pengaduanAdmin)
            ->get(route('pakta.admin.dashboard.stats'))
            ->assertForbidden();

        $this->actingAs($pengaduanAdmin)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_super_admin_login_redirects_to_the_combined_dashboard(): void
    {
        User::create([
            'username' => 'super-admin',
            'name' => 'Super Admin',
            'email' => 'super-admin@example.test',
            'password' => 'password',
            'role' => 'super_admin',
        ]);

        $this->post(route('admin.login.post'), [
            'username' => 'super-admin',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_kepala_login_keeps_its_existing_pengaduan_dashboard_access(): void
    {
        User::create([
            'username' => 'kepala',
            'name' => 'Kepala Balai',
            'email' => 'kepala@example.test',
            'password' => 'password',
            'role' => 'kepala',
        ]);

        $this->post(route('admin.login.post'), [
            'username' => 'kepala',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin');
    }

    public function test_legacy_admin_role_cannot_log_in(): void
{
    User::create([
        'username' => 'admin-legacy',
        'name' => 'Admin Legacy',
        'email' => 'admin-legacy@example.test',
        'password' => 'password',
        'role' => 'admin',
    ]);

    $this->from(route('admin.login'))
    ->post(route('admin.login.post'), [
        'username' => 'admin-legacy',
        'password' => 'password',
    ])
    ->assertRedirect(route('admin.login'));

$this->assertGuest();
    $this->assertGuest();
}

public function test_super_admin_can_create_an_account_with_a_restricted_role(): void
    {
        $superAdmin = User::create([
            'username' => 'super-admin',
            'name' => 'Super Admin',
            'email' => 'super-admin@example.test',
            'password' => 'password',
            'role' => 'super_admin',
        ]);

        $this->actingAs($superAdmin)
            ->post(route('admin.users.store'), [
                'name' => 'Admin Pengaduan Baru',
                'username' => 'pengaduan-baru',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'admin_pengaduan',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'username' => 'pengaduan-baru',
            'role' => 'admin_pengaduan',
        ]);
    }

    public function test_super_admin_can_edit_and_delete_accounts(): void
    {
        $superAdmin = User::create([
            'username' => 'super-admin',
            'name' => 'Super Admin',
            'email' => 'super-admin@example.test',
            'password' => 'password',
            'role' => 'super_admin',
        ]);

        $account = User::create([
            'username' => 'admin-lama',
            'name' => 'Admin Lama',
            'email' => 'admin-lama@example.test',
            'password' => 'password',
            'role' => 'admin_pengaduan',
        ]);

        $this->actingAs($superAdmin)
            ->put(route('admin.users.update', $account), [
                'name' => 'Admin Pakta Baru',
                'username' => 'admin-pakta-baru',
                'password' => '',
                'password_confirmation' => '',
                'role' => 'admin_pakta',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $account->id,
            'username' => 'admin-pakta-baru',
            'role' => 'admin_pakta',
        ]);

        $this->actingAs($superAdmin)
            ->delete(route('admin.users.destroy', $account))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $account->id]);
    }
}
