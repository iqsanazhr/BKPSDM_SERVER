<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('survey_questions', function (Blueprint $table) {
            $table->text('opsi_jawaban')->nullable()->after('tipe');
        });

        // Ubah tipe dari enum menjadi string/varchar agar mendukung tipe jawaban fleksibel
        DB::statement("ALTER TABLE survey_questions MODIFY COLUMN tipe VARCHAR(50) NOT NULL DEFAULT 'rating'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_questions', function (Blueprint $table) {
            $table->dropColumn('opsi_jawaban');
        });

        DB::statement("ALTER TABLE survey_questions MODIFY COLUMN tipe ENUM('rating', 'text') NOT NULL DEFAULT 'rating'");
    }
};
