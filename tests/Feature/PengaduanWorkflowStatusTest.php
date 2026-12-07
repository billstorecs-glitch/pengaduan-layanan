<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PengaduanWorkflowStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_tracks_assignment_and_answer_and_reads_legacy_records_by_workflow(): void
    {
        $kepala = User::create([
            'username' => 'kepala',
            'name' => 'Kepala Bagian',
            'email' => 'kepala@example.test',
            'password' => 'password',
            'role' => 'kepala',
        ]);

        $pengaduan = Pengaduan::create($this->pengaduanAttributes([
            'status' => 'selesai',
        ]));

        $this->assertSame('baru', $pengaduan->status);

        $pengaduan->update(['kepala_id' => $kepala->id]);
        $this->assertSame('diproses', $pengaduan->status);
        $this->assertSame('diproses', $pengaduan->fresh()->getRawOriginal('status'));
        $this->assertSame('diproses', $pengaduan->statusForRole('admin_pengaduan'));
        $this->assertSame('baru', $pengaduan->statusForRole('kepala'));

        $pengaduan->update([
            'jawaban' => 'Jawaban pengaduan.',
            'dijawab_at' => now(),
        ]);
        $this->assertSame('selesai', $pengaduan->status);
        $this->assertSame('selesai', $pengaduan->fresh()->getRawOriginal('status'));

        $legacy = Pengaduan::create($this->pengaduanAttributes([
            'kepala_id' => $kepala->id,
            'jawaban' => 'Jawaban lama.',
        ]));
        DB::table('pengaduans')
            ->where('id', $legacy->id)
            ->update(['status' => 'baru']);
        $legacy->refresh();

        $this->assertSame('selesai', $legacy->status);
        $this->assertSame('baru', $legacy->getRawOriginal('status'));
        $this->assertSame(2, Pengaduan::forWorkflowStatus('selesai')->count());
        $this->assertSame(0, Pengaduan::forWorkflowStatus('baru')->count());
        $this->assertSame(0, Pengaduan::forWorkflowStatus('diproses')->count());
    }

    public function test_dashboard_and_pengaduan_list_show_role_specific_statuses(): void
    {
        $kepala = User::create([
            'username' => 'kepala',
            'name' => 'Kepala Bagian',
            'email' => 'kepala@example.test',
            'password' => 'password',
            'role' => 'kepala',
        ]);
        $admin = User::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin_pengaduan',
        ]);
        $pengaduan = Pengaduan::create($this->pengaduanAttributes([
            'kepala_id' => $kepala->id,
        ]));

        $this->actingAs($kepala);

        $this->get(route('admin.pengaduan.index'))
            ->assertOk()
            ->assertSee('>Baru</span>', false)
            ->assertDontSee('>Diproses</span>', false);

        $this->get(route('admin.pengaduan.show', $pengaduan))
            ->assertOk()
            ->assertSee('>Baru</span>', false)
            ->assertDontSee('>Diproses</span>', false);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Belum Dijawab')
            ->assertDontSee('Sedang Diproses');

        $this->actingAs($admin);

        $this->get(route('admin.pengaduan.index'))
            ->assertOk()
            ->assertSee('>Diproses</span>', false);

        $this->get(route('admin.pengaduan.show', $pengaduan))
            ->assertOk()
            ->assertSee('>Diproses</span>', false);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Sedang Diproses');
    }

    private function pengaduanAttributes(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Pelapor',
            'jabatan' => 'Pegawai',
            'instansi' => 'Instansi',
            'email' => 'pelapor@example.test',
            'alamat' => 'Bogor',
            'telepon' => '08123456789',
            'kategori' => 'Layanan',
            'kritik' => 'Kritik pengaduan',
            'status' => 'baru',
        ], $overrides);
    }
}
