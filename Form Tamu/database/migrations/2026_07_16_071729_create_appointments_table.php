<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tamu_id')->constrained('tamus')->cascadeOnDelete();
            $table->unsignedBigInteger('bidang_tujuan_id')->nullable();
            $table->unsignedBigInteger('pegawai_id')->nullable();
            $table->text('keperluan');
            $table->dateTime('waktu_diajukan');
            $table->string('status')->default('pending'); // pending, disetujui, ditolak
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
