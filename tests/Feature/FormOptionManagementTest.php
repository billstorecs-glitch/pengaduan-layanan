<?php

namespace Tests\Feature;

use App\Models\FormOption;
use App\Models\Pakta;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FormOptionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_add_options_and_searchable_forms_sort_them_alphabetically(): void
    {
        $superAdmin = $this->createUser('super-admin', User::ROLE_SUPER_ADMIN);
        $this->actingAs($superAdmin);

        $this->get(route('admin.form-options.index'))
            ->assertOk()
            ->assertSee('Pengelolaan Pilihan Form')
            ->assertSee('Tambahkan kategori Pengaduan dan pilihan kepentingan Pakta Integritas.');

        $this->post(route('admin.form-options.categories.store'), [
            'kategori' => '  Z   Kategori Baru  ',
        ])->assertRedirect(route('admin.form-options.index'));

        $this->post(route('admin.form-options.categories.store'), [
            'kategori' => ' z kategori   baru ',
        ])->assertSessionHasErrors('kategori');

        $this->post(route('admin.form-options.categories.store'), [
            'kategori' => '   ',
        ])->assertSessionHasErrors('kategori');

        $this->post(route('admin.form-options.interests.store'), [
            'kepentingan' => 'A Kepentingan Baru',
        ])->assertRedirect(route('admin.form-options.index'));
        $this->post(route('admin.form-options.interests.store'), [
            'kepentingan' => 'a  kepentingan baru',
        ])->assertSessionHasErrors('kepentingan');

        $categoryNames = FormOption::ordered(FormOption::TYPE_COMPLAINT_CATEGORY)
            ->pluck('name')
            ->all();
        $this->assertSame(
            $categoryNames,
            collect($categoryNames)->sort(fn (string $left, string $right) => strnatcasecmp($left, $right))->values()->all()
        );

                $this->get(route('pengaduan.index'))
            ->assertOk()
            ->assertSee('type="search"', false)
            ->assertSee('Kategori tidak ditemukan.')
            ->assertSee('Z Kategori Baru')
            ->assertSeeInOrder($categoryNames);

        $interestNames = FormOption::ordered(FormOption::TYPE_PAKTA_INTEREST)
            ->pluck('name')
            ->all();
        $this->get(route('pakta.form'))
            ->assertOk()
            ->assertSee('type="search"', false)
            ->assertSee('Data tidak ditemukan.')
            ->assertSee('A Kepentingan Baru')
            ->assertSeeInOrder($interestNames);

        $this->get(route('pakta.admin.dashboard.stats'))
            ->assertOk()
            ->assertJsonPath('kepentingan.A Kepentingan Baru', 0);
    }

    
public function test_form_options_access_is_limited_by_role(): void
{
    // Admin Pengaduan: hanya boleh mengelola kategori
    $adminPengaduan = $this->createUser('admin-pengaduan-test', User::ROLE_PENGADUAN_ADMIN);

    $this->actingAs($adminPengaduan);

    $this->get(route('admin.form-options.index'))
        ->assertOk()
        ->assertSee('Tambahkan kategori Pengaduan.')
        ->assertDontSee('Tambahkan pilihan kepentingan Pakta Integritas.');
    $category = FormOption::ordered(FormOption::TYPE_COMPLAINT_CATEGORY)->firstOrFail();
    $interest = FormOption::ordered(FormOption::TYPE_PAKTA_INTEREST)->firstOrFail();
    $this->get(route('admin.form-options.index'))
        ->assertOk()
        ->assertSee(route('admin.form-options.categories.edit', $category))
        ->assertSee('bi-pencil-square')
        ->assertSee('bi-trash')
        ->assertDontSee(route('admin.form-options.interests.edit', $interest));
    $this->get(route('admin.form-options.categories.edit', $category))
        ->assertOk()
        ->assertSee('Edit Kategori Pengaduan')
        ->assertSee(route('admin.form-options.categories.update', $category))
        ->assertSee('name="kategori"', false);
    $this->get(route('admin.form-options.interests.edit', $interest))->assertForbidden();

    $this->post(route('admin.form-options.categories.store'), [
        'kategori' => 'Kategori Admin Pengaduan',
    ])->assertRedirect();

    $this->post(route('admin.form-options.interests.store'), [
        'kepentingan' => 'Kepentingan Terlarang Pengaduan',
    ])->assertForbidden();

    // Admin Pakta: hanya boleh mengelola kepentingan
    $adminPakta = $this->createUser('admin-pakta-test', User::ROLE_PAKTA_ADMIN);

    $this->actingAs($adminPakta);

    $this->get(route('admin.form-options.index'))
        ->assertOk()
        ->assertSee('Tambahkan pilihan kepentingan Pakta Integritas.')
        ->assertDontSee('Tambahkan kategori Pengaduan dan pilihan kepentingan Pakta Integritas.');
    $this->get(route('admin.form-options.categories.edit', $category))->assertForbidden();
    $this->get(route('admin.form-options.interests.edit', $interest))
        ->assertOk()
        ->assertSee('Edit Kepentingan Pakta Integritas')
        ->assertSee(route('admin.form-options.interests.update', $interest))
        ->assertSee('name="kepentingan"', false);

    $this->post(route('admin.form-options.categories.store'), [
        'kategori' => 'Kategori Terlarang Pakta',
    ])->assertForbidden();

    $this->post(route('admin.form-options.interests.store'), [
        'kepentingan' => 'Kepentingan Admin Pakta',
    ])->assertRedirect();

    // Kepala: tidak boleh mengakses pengelolaan pilihan form
    $kepala = $this->createUser('kepala-test', User::ROLE_KEPALA);

    $this->actingAs($kepala);

    $this->get(route('admin.form-options.index'))->assertForbidden();

    $this->post(route('admin.form-options.categories.store'), [
        'kategori' => 'Kategori Terlarang Kepala',
    ])->assertForbidden();

    $this->post(route('admin.form-options.interests.store'), [
        'kepentingan' => 'Kepentingan Terlarang Kepala',
    ])->assertForbidden();
}

public function test_super_admin_can_edit_categories_and_interests_from_separate_edit_pages(): void
{
    $superAdmin = $this->createUser('super-admin-edit', User::ROLE_SUPER_ADMIN);
    $category = FormOption::ordered(FormOption::TYPE_COMPLAINT_CATEGORY)->firstOrFail();
    $interest = FormOption::ordered(FormOption::TYPE_PAKTA_INTEREST)->firstOrFail();
    $existingComplaint = Pengaduan::create([
        'nama' => 'Pelapor Sebelum Edit',
        'jabatan' => 'Pegawai',
        'instansi' => 'BPMSPH',
        'email' => 'pelapor-sebelum-edit@example.test',
        'alamat' => 'Bogor',
        'kategori' => $category->name,
        'kritik' => 'Pengaduan lama',
    ]);
    $existingPakta = Pakta::create([
        'ref_number' => 'PI-BEFORE-EDIT-0001',
        'nama' => 'Peserta Sebelum Edit',
        'jabatan' => 'Pegawai',
        'instansi' => 'BPMSPH',
        'email' => 'peserta-sebelum-edit@example.test',
        'kepentingan' => $interest->name,
        'alamat' => 'Bogor',
        'signature' => 'signature',
    ]);

    $this->actingAs($superAdmin);

    $this->get(route('admin.form-options.index'))
        ->assertOk()
        ->assertSee(route('admin.form-options.categories.edit', $category))
        ->assertSee(route('admin.form-options.interests.edit', $interest))
        ->assertSee('bi-pencil-square')
        ->assertSee('bi-trash');

    $this->get(route('admin.form-options.categories.edit', $category))
        ->assertOk()
        ->assertSee('Edit Kategori Pengaduan')
        ->assertSee('value="' . e($category->name) . '"', false);

    $this->get(route('admin.form-options.interests.edit', $interest))
        ->assertOk()
        ->assertSee('Edit Kepentingan Pakta Integritas')
        ->assertSee('value="' . e($interest->name) . '"', false);

    $this->put(route('admin.form-options.categories.update', $category), [
        'kategori' => 'Kategori Pengaduan Diperbarui',
    ])->assertRedirect(route('admin.form-options.index'));

    $this->put(route('admin.form-options.interests.update', $interest), [
        'kepentingan' => 'Kepentingan Pakta Diperbarui',
    ])->assertRedirect(route('admin.form-options.index'));

    $this->assertDatabaseHas('form_options', [
        'id' => $category->id,
        'name' => 'Kategori Pengaduan Diperbarui',
        'normalized_key' => FormOption::normalizedKey('Kategori Pengaduan Diperbarui'),
    ]);
    $this->assertDatabaseHas('form_options', [
        'id' => $interest->id,
        'name' => 'Kepentingan Pakta Diperbarui',
        'normalized_key' => FormOption::normalizedKey('Kepentingan Pakta Diperbarui'),
    ]);
    $this->assertSame($category->name, $existingComplaint->fresh()->kategori);
    $this->assertSame($interest->name, $existingPakta->fresh()->kepentingan);

    $duplicateCategory = FormOption::query()
        ->where('type', FormOption::TYPE_COMPLAINT_CATEGORY)
        ->where('id', '!=', $category->id)
        ->firstOrFail();
    $this->put(route('admin.form-options.categories.update', $category), [
        'kategori' => mb_strtoupper($duplicateCategory->name),
    ])->assertSessionHasErrors('kategori');

    $this->get(route('admin.form-options.interests.edit', $category))->assertNotFound();
    $this->get(route('admin.form-options.categories.edit', $interest))->assertNotFound();
}


public function test_new_options_are_validated_and_saved_without_changing_existing_records(): void
    {
        $category = FormOption::ordered(FormOption::TYPE_COMPLAINT_CATEGORY)->firstOrFail();
        $interest = FormOption::ordered(FormOption::TYPE_PAKTA_INTEREST)->firstOrFail();

        $existingComplaint = Pengaduan::create([
            'nama' => 'Pelapor Lama',
            'jabatan' => 'Pegawai',
            'instansi' => 'BPMSPH',
            'email' => 'pelapor@example.test',
            'alamat' => 'Bogor',
            'kategori' => $category->name,
            'kritik' => 'Kritik lama',
        ]);
        $existingPakta = Pakta::create([
            'ref_number' => 'PI-OLD-0001',
            'nama' => 'Peserta Lama',
            'jabatan' => 'Pegawai',
            'instansi' => 'BPMSPH',
            'email' => 'peserta@example.test',
            'kepentingan' => $interest->name,
            'alamat' => 'Bogor',
            'signature' => 'signature',
        ]);

        $this->actingAs($this->createUser('super-admin', User::ROLE_SUPER_ADMIN))
            ->post(route('admin.form-options.categories.store'), [
                'kategori' => 'Kategori Pengujian Baru',
            ])->assertRedirect(route('admin.form-options.index'));

        $this->actingAs($this->createUser('super-admin-2', User::ROLE_SUPER_ADMIN))
            ->post(route('admin.form-options.interests.store'), [
                'kepentingan' => 'Kepentingan Pengujian Baru',
            ])->assertRedirect(route('admin.form-options.index'));

        Mail::fake();
        Storage::fake('public');

        $this->post(route('pengaduan.store'), [
            'nama' => 'Pelapor Baru',
            'jabatan' => 'Pegawai',
            'instansi' => 'BPMSPH',
            'email' => 'pelapor-baru@example.test',
            'alamat' => 'Bogor',
            'kategori' => 'Kategori Pengujian Baru',
            'kritik' => 'Kritik baru',
        ])->assertRedirect();

        $this->post(route('pakta.store'), [
            'nama' => 'Peserta Baru',
            'jabatan' => 'Pegawai',
            'instansi' => 'BPMSPH',
            'email' => 'peserta-baru@example.test',
            'kepentingan' => 'Kepentingan Pengujian Baru',
            'alamat' => 'Bogor',
            'signature' => 'signature',
        ])->assertRedirect(route('pakta.form'));

        $this->assertDatabaseHas('pengaduans', [
            'nama' => 'Pelapor Baru',
            'kategori' => 'Kategori Pengujian Baru',
        ]);
        $this->assertDatabaseHas('paktas', [
            'nama' => 'Peserta Baru',
            'kepentingan' => 'Kepentingan Pengujian Baru',
        ]);
        $this->assertSame($category->name, $existingComplaint->fresh()->kategori);
        $this->assertSame($interest->name, $existingPakta->fresh()->kepentingan);
    }

    public function test_super_admin_chart_animation_is_enabled_once_per_session(): void
    {
        $outputBufferLevel = ob_get_level();
        $superAdmin = $this->createUser('super-admin', User::ROLE_SUPER_ADMIN);
        $this->actingAs($superAdmin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('const allowInitialChartAnimation = true;', false)
            ->assertSee('window.setInterval(refreshPakta, 15000);', false);
        $this->assertSame($outputBufferLevel, ob_get_level());

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('const allowInitialChartAnimation = false;', false);
        $this->assertSame($outputBufferLevel, ob_get_level());

        $this->post(route('logout'))->assertRedirect(route('admin.login'));
        $this->assertSame($outputBufferLevel, ob_get_level());

        $this->post(route('admin.login.post'), [
            'username' => 'super-admin',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertSame($outputBufferLevel, ob_get_level());

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('const allowInitialChartAnimation = true;', false);
        $this->assertSame($outputBufferLevel, ob_get_level());
    }

    private function createUser(string $username, string $role): User
    {
        return User::create([
            'username' => $username,
            'name' => $username,
            'email' => "{$username}@example.test",
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
