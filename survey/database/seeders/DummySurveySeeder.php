<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tamu;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use App\Models\SurveyAnswer;
use App\Models\SurveyService;
use Carbon\Carbon;

class DummySurveySeeder extends Seeder
{
    public function run()
    {
        // 0. Reset data lama agar tidak ada respons survei dengan survey_service_id NULL ("Semua Layanan")
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        SurveyAnswer::truncate();
        SurveyResponse::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Pastikan Layanan & Pertanyaan Tersedia
        $services = SurveyService::where('is_active', true)->get();
        if ($services->isEmpty()) {
            $this->call(SurveyServiceSeeder::class);
            $services = SurveyService::where('is_active', true)->get();
        }

        if (SurveyQuestion::count() === 0) {
            $this->call(SurveyQuestionSeeder::class);
        }

        // Data List Dummy
        $namaList = [
            'Budi Santoso', 'Siti Rahmawati', 'Agus Setiawan', 'Dewi Lestari', 'Eko Prasetyo',
            'Rina Wijaya', 'Hendra Pratama', 'Sri Wahyuni', 'Dedi Kurniawan', 'Nurbaiti',
            'Fajar Nugroho', 'Lia Nuraini', 'Aris Munandar', 'Titin Indah', 'Bayu Firmansyah',
            'Rini Astuti', 'Dodi Iskandar', 'Mega Puspita', 'Tri Wibowo', 'Yuni Kurniati',
            'Ahmad Fauzi', 'Novi Melani', 'Wahyu Hidayat', 'Endang Suherman', 'Rahmat Hidayat',
            'Bambang Sukoco', 'Dian Sastro', 'Surya Saputra', 'Maya Indah', 'Irwan Kurnia'
        ];

        $instansiList = [
            'Dinas Pendidikan, Kepemudaan dan Olahraga', 'Dinas Kesehatan Kab. Banjarnegara',
            'Bappeda Kab. Banjarnegara', 'Kecamatan Batur', 'Kecamatan Mandiraja',
            'Kecamatan Banjarnegara', 'RSUD H. Anna Lasmanah', 'Dinas Sosial PPPA',
            'Diskominfo Banjarnegara', 'Inspektorat Kabupaten Banjarnegara', 'Umum / Mandiri'
        ];

        $pendidikanList = ['SMA/Sederajat', 'D1/D2/D3', 'D4/S1', 'S2', 'S3'];
        $pekerjaanList = ['ASN (PNS/PPPK)', 'TNI/POLRI', 'SWASTA', 'WIRASWASTA', 'Pensiunan', 'Pekerja Lepas/Freelance'];
        $disabilitasList = [null, null, null, null, 'Disabilitas Fisik', null];

        $saranList = [
            'Pelayanan sangat cepat dan petugas ramah sekali. Terima kasih BKPSDM!',
            'Ruang tunggu sangat nyaman dan sejuk. Informasi mudah dipahami.',
            'Proses berkas lancar tanpa kendala.',
            'Semoga sistem digital ini terus dipertahankan dan ditingkatkan.',
            'Petugas sangat informatif dan membantu menjelaskan kelengkapan dokumen.',
            'Sangat puas dengan respon cepat petugas ruang pelayanan.',
            'Fasilitas bersih dan tempat duduk nyaman.',
            'Pelayanan transparan dan tidak ada pungli sama sekali. Hebat!'
        ];

        $totalInserted = 0;

        // Generate 6-8 respons per layanan untuk seluruh 16 layanan
        foreach ($services as $service) {
            $questions = SurveyQuestion::where('survey_service_id', $service->id)
                ->orderBy('urutan', 'asc')
                ->get();

            if ($questions->isEmpty()) {
                continue;
            }

            $countPerService = rand(6, 8);
            for ($i = 0; $i < $countPerService; $i++) {
                $totalInserted++;
                $idx = ($totalInserted - 1);
                $nama = $namaList[$idx % count($namaList)];
                if ($totalInserted > count($namaList)) {
                    $nama .= ' ' . chr(65 + ($idx % 26));
                }

                $instansi = $instansiList[array_rand($instansiList)];
                $noHp = '08' . rand(111111111, 999999999);
                $email = strtolower(str_replace([' ', '.'], '', $nama)) . rand(10, 99) . '@gmail.com';
                $daysAgo = rand(1, 180);
                $createdAt = Carbon::now()->subDays($daysAgo);

                $tamu = Tamu::create([
                    'nama' => $nama,
                    'email' => $email,
                    'no_hp' => $noHp,
                    'instansi_opd' => $instansi,
                    'nip' => rand(0, 1) ? '198' . rand(1000000000000, 9999999999999) : null,
                    'alamat' => 'Kab. Banjarnegara',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $isFeatured = ($totalInserted <= 4);
                $saran = rand(0, 1) === 1 ? $saranList[array_rand($saranList)] : null;
                $pendidikan = $pendidikanList[array_rand($pendidikanList)];
                $pekerjaan = $pekerjaanList[array_rand($pekerjaanList)];
                $disabilitas = $disabilitasList[array_rand($disabilitasList)];
                $usia = rand(22, 58);
                $pusat = rand(8, 10);
                $daerah = rand(8, 10);

                $response = SurveyResponse::create([
                    'survey_service_id' => $service->id,
                    'tamu_id' => $tamu->id,
                    'tanggal_layanan' => $createdAt->format('Y-m-d'),
                    'pendidikan' => $pendidikan,
                    'usia' => $usia,
                    'pekerjaan' => $pekerjaan,
                    'disabilitas' => $disabilitas,
                    'saran_masukan' => $saran,
                    'kepercayaan_pusat' => $pusat,
                    'kepercayaan_daerah' => $daerah,
                    'is_featured' => $isFeatured,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                foreach ($questions as $q) {
                    $randVal = rand(1, 100);
                    if ($randVal <= 70) {
                        $nilai = 4;
                    } elseif ($randVal <= 95) {
                        $nilai = 3;
                    } else {
                        $nilai = 2;
                    }

                    SurveyAnswer::create([
                        'survey_response_id' => $response->id,
                        'survey_question_id' => $q->id,
                        'nilai' => $nilai,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }
            }
        }
    }
}
