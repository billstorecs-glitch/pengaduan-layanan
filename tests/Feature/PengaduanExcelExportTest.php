<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class PengaduanExcelExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_an_excel_file_with_all_rows_and_only_requested_columns(): void
    {
        $admin = $this->createUser('admin_pengaduan');
        $this->actingAs($admin);

        foreach (range(1, 12) as $number) {
            Pengaduan::create($this->pengaduanAttributes([
                'nama' => "Pelapor {$number}",
                'instansi' => "Instansi {$number}",
                'kategori' => "Kategori {$number}",
            ]));
        }

        $response = $this->get(route('admin.pengaduan.export-excel'));

        $response->assertOk();
        $response->assertDownload('Data-Pengaduan-BPMSPH.xlsx');

        $temporaryFile = tempnam(sys_get_temp_dir(), 'pengaduan-excel-test-');
        file_put_contents($temporaryFile, $response->streamedContent());

        try {
            $sheet = IOFactory::load($temporaryFile)->getActiveSheet();

            $this->assertSame(
                ['No', 'Nama', 'Instansi', 'Kategori', 'Tanggal'],
                $sheet->rangeToArray('A1:E1')[0]
            );
            $this->assertSame('E', $sheet->getHighestColumn());
            $this->assertSame(13, $sheet->getHighestRow());
            $names = array_column($sheet->rangeToArray('B2:B13'), 0);
            $categories = array_column($sheet->rangeToArray('D2:D13'), 0);
            $this->assertContains('Pelapor 12', $names);
            $this->assertContains('Pelapor 1', $names);
            $this->assertContains('Kategori 1', $categories);
        } finally {
            unlink($temporaryFile);
        }
    }

    public function test_kepala_bagian_cannot_download_the_excel_file(): void
    {
        $this->actingAs($this->createUser('kepala'));

        $this->get(route('admin.pengaduan.export-excel'))
            ->assertForbidden();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'username' => $role,
            'name' => ucfirst($role),
            'email' => "{$role}@example.test",
            'password' => 'password',
            'role' => $role,
        ]);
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
        ], $overrides);
    }
}
