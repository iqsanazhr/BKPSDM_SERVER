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
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'masalah_id')) {
                $table->unsignedBigInteger('masalah_id')->nullable()->after('pengaduan_id');
                $table->foreign('masalah_id')->references('id')->on('layanan_online_kategori')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'masalah_id')) {
                $table->dropForeign(['masalah_id']);
                $table->dropColumn('masalah_id');
            }
        });
    }
};
