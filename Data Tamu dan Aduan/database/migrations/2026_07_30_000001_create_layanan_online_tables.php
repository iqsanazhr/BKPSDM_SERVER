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
        Schema::create('layanan_online_kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->text('deskripsi')->nullable();
            $table->foreignId('bidang_id')->nullable()->constrained('bidangs')->nullOnDelete();
            $table->foreignId('default_staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('konsultasi_onlines', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket')->unique();
            $table->foreignId('asn_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pemohon')->nullable();
            $table->string('nip_pemohon')->nullable();
            $table->string('instansi_pemohon')->nullable();
            $table->string('no_hp_pemohon')->nullable();
            $table->foreignId('kategori_id')->nullable()->constrained('layanan_online_kategori')->nullOnDelete();
            $table->foreignId('bidang_id')->nullable()->constrained('bidangs')->nullOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->enum('status', ['submitted', 'in_chat', 'scheduled_office', 'scheduled_gmeet', 'closed'])->default('submitted');
            $table->string('metode_penanganan')->nullable(); // chat_only, tatap_muka, gmeet
            $table->dateTime('jadwal_pertemuan')->nullable();
            $table->string('link_gmeet')->nullable();
            $table->text('catatan_staff')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('konsultasi_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained('konsultasi_onlines')->cascadeOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('sender_type', ['asn', 'staff']);
            $table->text('message')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_type')->nullable(); // image, video, document
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konsultasi_messages');
        Schema::dropIfExists('konsultasi_onlines');
        Schema::dropIfExists('layanan_online_kategori');
    }
};
