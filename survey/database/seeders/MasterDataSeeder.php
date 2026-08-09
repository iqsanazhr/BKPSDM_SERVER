<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bidang;
use App\Models\Pegawai;
use App\Models\KategoriPengaduan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Kategori Pengaduan
        $kategori = [
            ['nama_kategori' => 'Pelayanan Kepegawaian', 'deskripsi' => 'Pengaduan terkait mutasi, promosi, dan administrasi kepegawaian.'],
            ['nama_kategori' => 'Disiplin Pegawai', 'deskripsi' => 'Pelanggaran disiplin, jam kerja, atau kode etik.'],
            ['nama_kategori' => 'Fasilitas & Infrastruktur', 'deskripsi' => 'Pengaduan terkait fasilitas kantor.'],
            ['nama_kategori' => 'Lainnya', 'deskripsi' => 'Pengaduan lain-lain di luar kategori utama.'],
        ];
        
        foreach ($kategori as $kat) {
            KategoriPengaduan::firstOrCreate($kat);
        }

        // 2. Bidang (Struktur Organisasi BKPSDM)
        $bidangs = [
            ['nama_bidang' => 'Sekretariat'],
            ['nama_bidang' => 'Bidang Pengadaan, Pemberhentian, dan Informasi Kepegawaian'],
            ['nama_bidang' => 'Bidang Mutasi dan Promosi'],
            ['nama_bidang' => 'Bidang Pengembangan Aparatur'],
        ];

        foreach ($bidangs as $b) {
            Bidang::firstOrCreate($b);
        }

        $bidangs = Bidang::all();

        // 3. Pegawai & Akun Bidang (3 per Bidang)
        foreach ($bidangs as $index => $bidang) {
            // Format base username: sekre, pengadaan, mutasi, dll
            $baseUser = strtolower(explode(' ', $bidang->nama_bidang)[0]); 
            if ($baseUser == 'bidang') {
                $baseUser = strtolower(explode(' ', $bidang->nama_bidang)[1]);
            }

            for ($i = 1; $i <= 3; $i++) {
                $role = ($i === 1) ? 'Admin Bidang' : 'Pegawai';
                $jabatan = ($i === 1) ? 'Kepala Bidang' : 'Staf Pelaksana';
                
                $nip = '198' . rand(0,9) . '0' . rand(1,9) . '1220' . rand(10,20) . '01100' . rand(1,9) . $index . $i;
                $no_hp = '0812' . rand(10000000, 99999999);
                $nama = $jabatan . ' ' . $bidang->nama_bidang . ' ' . $i;
                
                // Buat User (Akun)
                $user = User::firstOrCreate(
                    ['username' => $baseUser . $i],
                    [
                        'name' => $nama,
                        'email' => $baseUser . $i . '@bkpsdm.local',
                        'password' => Hash::make('password123'),
                        'bidang_id' => $bidang->id,
                        'is_active' => true,
                        'nip' => $nip,
                        'no_hp' => $no_hp,
                    ]
                );
                $user->assignRole($role);

                // Buat Pegawai
                Pegawai::firstOrCreate(
                    ['nip' => $nip],
                    [
                        'nama' => $nama,
                        'jabatan' => $jabatan,
                        'bidang_id' => $bidang->id,
                        'user_id' => $user->id,
                    ]
                );
            }
        }

        // 4. Akun Demo Khusus (Non-Bidang)
        // Resepsionis
        $resepsionis = User::firstOrCreate(
            ['username' => 'resepsionis'],
            [
                'name' => 'Resepsionis BKPSDM',
                'email' => 'resepsionis@bkpsdm.local',
                'password' => Hash::make('password123'),
                'is_active' => true,
                'nip' => '199501012020122001',
                'no_hp' => '081233334444',
            ]
        );
        $resepsionis->assignRole('Resepsionis');

        // Kepala BKPSDM
        $kepala = User::firstOrCreate(
            ['username' => 'kepala'],
            [
                'name' => 'Kepala BKPSDM',
                'email' => 'kepala@bkpsdm.local',
                'password' => Hash::make('password123'),
                'is_active' => true,
                'nip' => '197001011995031001',
                'no_hp' => '081112223333',
            ]
        );
        $kepala->assignRole('Kepala BKPSDM');
    }
}
