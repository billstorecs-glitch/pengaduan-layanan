<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('pengaduans', function (Blueprint $table) {

    $table->id();

    $table->string('nama');

    $table->string('jabatan');

    $table->string('instansi');

    $table->string('email');

    $table->text('alamat');

    $table->string('telepon');

    $table->string('kategori');

    $table->longText('kritik');

    $table->longText('saran')->nullable();

    $table->longText('signature')->nullable();

    $table->string('tempat_tanggal')->nullable();

    $table->enum('status',[
        'baru',
        'diproses',
        'selesai'
    ])->default('baru');

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};