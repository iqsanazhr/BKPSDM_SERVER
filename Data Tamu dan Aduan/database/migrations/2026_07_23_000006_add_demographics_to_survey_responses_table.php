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
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->date('tanggal_layanan')->nullable()->after('survey_service_id');
            $table->string('pendidikan')->nullable()->after('tanggal_layanan');
            $table->integer('usia')->nullable()->after('pendidikan');
            $table->string('pekerjaan')->nullable()->after('usia');
            $table->string('disabilitas')->nullable()->after('pekerjaan');
            $table->integer('kepercayaan_pusat')->nullable()->after('disabilitas');
            $table->integer('kepercayaan_daerah')->nullable()->after('kepercayaan_pusat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_layanan',
                'pendidikan',
                'usia',
                'pekerjaan',
                'disabilitas',
                'kepercayaan_pusat',
                'kepercayaan_daerah',
            ]);
        });
    }
};
