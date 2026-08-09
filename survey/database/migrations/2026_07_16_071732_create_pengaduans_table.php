<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket')->unique();
            $table->string('pelapor_nama');
            $table->string('pelapor_instansi')->nullable();
            $table->string('pelapor_kontak')->nullable();
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->text('isi_aduan');
            $table->string('status')->default('pending'); // pending, diproses, selesai, ditolak
            $table->unsignedBigInteger('bidang_tujuan_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
