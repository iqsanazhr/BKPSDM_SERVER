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
        Schema::table('kunjungans', function (Blueprint $table) {
            $table->index(['waktu_checkin', 'status'], 'idx_kunjungan_checkin_status');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->index(['waktu_diajukan', 'status'], 'idx_appointment_waktu_status');
        });

        Schema::table('pengaduans', function (Blueprint $table) {
            $table->index(['status', 'bidang_tujuan_id'], 'idx_pengaduan_status_bidang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kunjungans', function (Blueprint $table) {
            $table->dropIndex('idx_kunjungan_checkin_status');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('idx_appointment_waktu_status');
        });

        Schema::table('pengaduans', function (Blueprint $table) {
            $table->dropIndex('idx_pengaduan_status_bidang');
        });
    }
};
