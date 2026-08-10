<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bidang;
use App\Models\Pegawai;
use App\Models\KategoriPengaduan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
        $namaBidangs = [
            'Sekretariat',
            'Bidang Pengadaan, Pengembangan Kompetensi dan Informasi',
            'Bidang Mutasi dan Promosi',
            'Bidang Penilaian Kinerja Aparatur dan Penghargaan',
        ];

        $bidangMap = [];
        foreach ($namaBidangs as $nama) {
            $b = Bidang::firstOrCreate(['nama_bidang' => $nama]);
            $bidangMap[$nama] = $b->id;
        }

        // Helper function to generate unique username & NIP
        $counter = 100;
        $createStaffUser = function ($nama, $jabatan, $bidangName, $isKabid = false) use (&$bidangMap, &$counter) {
            $bidangId = $bidangMap[$bidangName] ?? null;
            
            // Clean username from name
            $cleanName = preg_replace('/[^a-zA-Z0-9\s]/', '', $nama);
            $firstWord = strtolower(explode(' ', trim($cleanName))[0]);
            if (strlen($firstWord) < 3) {
                $words = explode(' ', trim($cleanName));
                $firstWord = strtolower(($words[0] ?? 'user') . ($words[1] ?? ''));
            }
            
            $username = Str::slug($firstWord);
            $baseUsername = $username;
            $userNum = 1;
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $userNum;
                $userNum++;
            }

            $counter++;
            $nip = '19880101201503' . sprintf('%04d', $counter);
            $role = $isKabid ? 'Admin Bidang' : 'Pegawai';

            $user = User::where('username', $username)->first();
            if (!$user) {
                $user = User::create([
                    'username' => $username,
                    'name' => $nama,
                    'email' => $username . '@bkpsdm.banjarnegarakab.go.id',
                    'password' => Hash::make('password123'),
                    'bidang_id' => $bidangId,
                    'is_active' => true,
                    'nip' => $nip,
                    'no_hp' => '0812' . rand(10000000, 99999999),
                ]);
            }
            
            if (!$user->hasAnyRole(['Admin Bidang', 'Pegawai', 'Super Admin', 'Kepala BKPSDM'])) {
                $user->assignRole($role);
            }

            Pegawai::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nip' => $nip,
                    'nama' => $nama,
                    'jabatan' => $jabatan,
                    'bidang_id' => $bidangId,
                ]
            );

            if ($isKabid && $bidangId) {
                Bidang::where('id', $bidangId)->update(['kepala_bidang_id' => $user->id]);
            }

            return $user;
        };

        // 3. Pimpinan (Plt. Kepala Badan)
        $kepalaUser = User::firstOrCreate(
            ['username' => 'esti.widodo'],
            [
                'name' => 'ESTI WIDODO, S.STP., M.Si',
                'email' => 'esti.widodo@bkpsdm.banjarnegarakab.go.id',
                'password' => Hash::make('password123'),
                'is_active' => true,
                'nip' => '197508151996031001',
                'no_hp' => '081122334455',
            ]
        );
        if (!$kepalaUser->hasRole('Kepala BKPSDM')) {
            $kepalaUser->assignRole('Kepala BKPSDM');
        }
        Pegawai::firstOrCreate(
            ['user_id' => $kepalaUser->id],
            [
                'nip' => '197508151996031001',
                'nama' => 'ESTI WIDODO, S.STP., M.Si',
                'jabatan' => 'Plt. Kepala Badan',
                'bidang_id' => null,
            ]
        );

        // 4. Resepsionis (Akun Default)
        $resepsionis = User::firstOrCreate(
            ['username' => 'resepsionis'],
            [
                'name' => 'Resepsionis BKPSDM',
                'email' => 'resepsionis@bkpsdm.banjarnegarakab.go.id',
                'password' => Hash::make('password123'),
                'is_active' => true,
                'nip' => '199501012020122001',
                'no_hp' => '081233334444',
            ]
        );
        if (!$resepsionis->hasRole('Resepsionis')) {
            $resepsionis->assignRole('Resepsionis');
        }

        // 5. Data Kepala Bidang & Staf per Bidang

        // A. Sekretariat
        $createStaffUser('HELING SUHONO, M.Pd., M.M', 'Sekretaris', 'Sekretariat');
        $createStaffUser('Itsna Ihyana, S.H', 'Ka Sub Bag Perencanaan dan Keuangan', 'Sekretariat');
        $createStaffUser('Juwariyah, S.E.', 'Ka Sub Bag Umum dan Kepegawaian', 'Sekretariat', true);
        $createStaffUser('Matsnay Asyaroh, S.Pd.Ing', 'Staf Sekretariat', 'Sekretariat');
        $createStaffUser('LINDA AYU LISTIYANI, S.E.', 'Staf Sekretariat', 'Sekretariat');
        $createStaffUser('MU\'AZ NUR OKTIANI, S.E', 'Staf Sekretariat', 'Sekretariat');
        $createStaffUser('Neman', 'Staf Sekretariat', 'Sekretariat');
        $createStaffUser('Edi Siyanto', 'Staf Sekretariat', 'Sekretariat');
        $createStaffUser('Mahmudin', 'Staf Sekretariat', 'Sekretariat');
        $createStaffUser('Nur Aini Sofiana', 'Staf Sekretariat', 'Sekretariat');
        $createStaffUser('Herdika Danang Wibisono', 'Staf Sekretariat', 'Sekretariat');
        $createStaffUser('Wahyu', 'Staf Sekretariat', 'Sekretariat');

        // B. Bidang Pengadaan, Pengembangan Kompetensi dan Informasi
        $bidang2 = 'Bidang Pengadaan, Pengembangan Kompetensi dan Informasi';
        $createStaffUser('RATNAJATI SETIANINGSIH, S.H', 'Kepala Bidang', $bidang2);
        $createStaffUser('Teguh Eko Pramono, S.IP', 'Ketua Tim Pengembangan Kompetensi / Analis SDM Aparatur Ahli Muda', $bidang2);
        $createStaffUser('Noviar Bagus Sulistyanto, S.Kom', 'Ketua Tim Formasi dan Pengadaan / Analis SDM Aparatur Ahli Muda', $bidang2, true);
        $createStaffUser('Edy Wibowo, S.Hut, M.Eng', 'Ketua Tim Data dan Sistem Informasi Kepegawaian / Pranata Komputer Ahli Muda', $bidang2);
        $createStaffUser('Husnan Wibowo, A.Md', 'Staf Bidang Pengadaan', $bidang2);
        $createStaffUser('Haris Widodo, S.Kom', 'Staf Bidang Pengadaan', $bidang2);
        $createStaffUser('YUNESTI, S.Sos', 'Staf Bidang Pengadaan', $bidang2);
        $createStaffUser('Herni Pamungkas, S.M.', 'Staf Bidang Pengadaan', $bidang2);

        // C. Bidang Mutasi dan Promosi
        $bidang3 = 'Bidang Mutasi dan Promosi';
        $createStaffUser('HERMAWAN WIJAYA, S.Sos', 'Kepala Bidang', $bidang3);
        $createStaffUser('YOVI ANDRIANI, S.Sos., M.I.Kom', 'Ketua Tim Mutasi dan Pemberhentian / Analis SDM Aparatur Ahli Madya', $bidang3);
        $createStaffUser('HERMY DWI UTAMI, SH, M.Hum', 'Ketua Tim Pengembangan Fungsional dan Kepangkatan / Analis SDM Aparatur Ahli Muda', $bidang3, true);
        $createStaffUser('Praptono Christiandani, S.E', 'Staf Bidang Mutasi', $bidang3);
        $createStaffUser('MEGY RIZAL HERMANTO, S.Kom.', 'Staf Bidang Mutasi', $bidang3);
        $createStaffUser('EVI SETIYANI, S.E', 'Staf Bidang Mutasi', $bidang3);
        $createStaffUser('CATUR SETIAWAN, S.A.P', 'Staf Bidang Mutasi', $bidang3);

        // D. Bidang Penilaian Kinerja Aparatur dan Penghargaan
        $bidang4 = 'Bidang Penilaian Kinerja Aparatur dan Penghargaan';
        $createStaffUser('SRI WAHYUNINGSIH, S.Psi, M.Psi.', 'Kepala Bidang', $bidang4);
        $createStaffUser('EMAN SEPTIANA PANCA NUGRAHA, S.Sos.', 'Ketua Tim Penilaian Kinerja Aparatur', $bidang4);
        $createStaffUser('SEPTA IMINDIA LUSIANI, SE', 'Ketua Tim Kesejahteraan dan Penghargaan / Analis SDM Aparatur Ahli Muda', $bidang4, true);
        $createStaffUser('ISNAWAN SOEPRIADI, S.AP', 'Staf Bidang Penilaian Kinerja', $bidang4);
        $createStaffUser('Susi Soimah', 'Staf Bidang Penilaian Kinerja', $bidang4);
    }
}
