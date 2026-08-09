<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tamus', 'email')) {
            Schema::table('tamus', function (Blueprint $table) {
                $table->string('email')->nullable()->after('no_hp');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tamus', 'email')) {
            Schema::table('tamus', function (Blueprint $table) {
                $table->dropColumn('email');
            });
        }
    }
};
