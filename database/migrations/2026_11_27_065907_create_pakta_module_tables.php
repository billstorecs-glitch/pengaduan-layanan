<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paktas', function (Blueprint $table) {
            $table->id();
            $table->string('ref_number')->unique();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('instansi');
            $table->string('email');
            $table->string('kepentingan');
            $table->text('alamat');
            $table->longText('signature');
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });

        Schema::create('pengunjungs', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pakta_id')
                ->constrained('paktas')
                ->cascadeOnDelete();
            $table->json('kriteria');
            $table->text('catatan')->nullable();
            $table->longText('signature')->nullable();
            $table->string('nama_penilai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaians');
        Schema::dropIfExists('pengunjungs');
        Schema::dropIfExists('paktas');
    }
};
