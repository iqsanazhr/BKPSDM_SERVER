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
            $table->unsignedBigInteger('pengaduan_id')->nullable()->after('id');
            
            // Assuming there's a pengaduans table, we can add a foreign key optionally.
            // But since the tables are tightly coupled we can just leave it as integer or add constraints.
            $table->foreign('pengaduan_id')->references('id')->on('pengaduans')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['pengaduan_id']);
            $table->dropColumn('pengaduan_id');
        });
    }
};
