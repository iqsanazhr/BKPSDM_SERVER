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
        if (Schema::hasTable('master_asns') && !Schema::hasColumn('master_asns', 'password')) {
            Schema::table('master_asns', function (Blueprint $table) {
                $table->string('password')->nullable()->after('no_hp');
            });
        }

        if (Schema::hasTable('tamus') && !Schema::hasColumn('tamus', 'password')) {
            Schema::table('tamus', function (Blueprint $table) {
                $table->string('password')->nullable()->after('no_hp');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('master_asns') && Schema::hasColumn('master_asns', 'password')) {
            Schema::table('master_asns', function (Blueprint $table) {
                $table->dropColumn('password');
            });
        }

        if (Schema::hasTable('tamus') && Schema::hasColumn('tamus', 'password')) {
            Schema::table('tamus', function (Blueprint $table) {
                $table->dropColumn('password');
            });
        }
    }
};
