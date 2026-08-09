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
        if (!Schema::hasTable('asn_users')) {
            Schema::create('asn_users', function (Blueprint $table) {
                $table->id();
                $table->string('nip')->unique();
                $table->string('nama');
                $table->string('email')->nullable();
                $table->string('no_hp')->nullable();
                $table->string('wa_id')->nullable();
                $table->string('password')->nullable();
                $table->string('instansi_opd')->nullable();
                $table->string('jabatan')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Migrasi data ASN dari tabel tamus ke tabel asn_users secara otomatis
        if (Schema::hasTable('tamus') && Schema::hasTable('asn_users')) {
            $tamuAsns = DB::table('tamus')
                ->whereNotNull('nip')
                ->where('nip', '!=', '')
                ->get();

            foreach ($tamuAsns as $tamu) {
                DB::table('asn_users')->updateOrInsert(
                    ['nip' => trim($tamu->nip)],
                    [
                        'nama' => $tamu->nama,
                        'email' => $tamu->email ?? null,
                        'no_hp' => $tamu->no_hp ?? null,
                        'password' => $tamu->password ?? null,
                        'instansi_opd' => $tamu->instansi_opd ?? 'Instansi Government',
                        'is_active' => true,
                        'created_at' => $tamu->created_at ?? now(),
                        'updated_at' => $tamu->updated_at ?? now(),
                    ]
                );
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asn_users');
    }
};
