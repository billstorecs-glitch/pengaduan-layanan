<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_options', function (Blueprint $table) {
            $table->id();
            $table->string('type', 32);
            $table->string('name');
            $table->string('normalized_key', 64);
            $table->timestamps();

            $table->unique(['type', 'normalized_key']);
        });

        $legacyOptions = [
            'complaint_category' => [
                'Pelayanan Pengujian Laboratorium',
                'Pelayanan Sertifikasi',
                'Penerimaan Sampel',
                'Hasil Pengujian',
                'Pembayaran/PNBP',
                'Website/Aplikasi',
                'Sarana dan Prasarana',
                'Pelayanan Petugas',
                'Keterlambatan Pelayanan',
                'Gratifikasi',
                'Pungutan Liar',
                'Suap/Korupsi',
                'Benturan Kepentingan',
                'Pelanggaran Etika Pegawai',
                'Perlindungan Data',
                'Whistleblowing',
                'Lainnya',
            ],
            'pakta_interest' => [
                'Pengguna Jasa Pengujian',
                'Penyedia Barang/Jasa',
                'Magang/PKL',
                'Pengguna Sewa Gedung',
                'Auditor',
                'Pengguna Jasa Uji Profesi',
            ],
        ];

        if (Schema::hasTable('pengaduans')) {
            $legacyOptions['complaint_category'] = array_merge(
                $legacyOptions['complaint_category'],
                DB::table('pengaduans')->whereNotNull('kategori')->distinct()->pluck('kategori')->all()
            );
        }

        if (Schema::hasTable('paktas')) {
            $legacyOptions['pakta_interest'] = array_merge(
                $legacyOptions['pakta_interest'],
                DB::table('paktas')->whereNotNull('kepentingan')->distinct()->pluck('kepentingan')->all()
            );
        }

        $now = now();
        $rows = [];
        $seen = [];

        foreach ($legacyOptions as $type => $names) {
            foreach ($names as $name) {
                $name = (string) $name;
                $normalized = preg_replace('/\s+/u', ' ', trim($name));
                $normalized = mb_strtolower($normalized ?? trim($name));

                if ($normalized === '') {
                    continue;
                }

                $key = $type . ':' . hash('sha256', $normalized);
                if (isset($seen[$key])) {
                    continue;
                }

                $seen[$key] = true;
                $rows[] = [
                    'type' => $type,
                    'name' => $name,
                    'normalized_key' => hash('sha256', $normalized),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('form_options')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('form_options');
    }
};
