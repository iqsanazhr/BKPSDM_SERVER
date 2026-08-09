<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SurveyQuestion;
use App\Models\SurveyService;
use App\Models\SurveyAnswer;
use Illuminate\Support\Facades\DB;

class SurveyQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 16 Pertanyaan Standar SKM (Sesuai Dokumen Lampiran Permen PANRB No. 14 Tahun 2017 & No. 9 Tahun 2024 / Form Luring)
        $standardQuestions = [
            // BAGIAN 2: Penilaian Kualitas Pelayanan (Urutan 1 - 11, No. Form 6 - 16)
            [
                'pertanyaan' => 'Informasi pelayanan tersedia melalui media elektronik maupun nonelektronik',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 1,
            ],
            [
                'pertanyaan' => 'Persyaratan yang diminta sesuai dengan yang diinformasikan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 2,
            ],
            [
                'pertanyaan' => 'Standar dan prosedur layanan diinformasikan dengan jelas',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 3,
            ],
            [
                'pertanyaan' => 'Prosedur/Alur layanan mudah dipahami dan dilakukan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 4,
            ],
            [
                'pertanyaan' => 'Jangka waktu layanan sesuai dengan yang diinformasikan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 5,
            ],
            [
                'pertanyaan' => 'Biaya layanan sesuai dengan yang diinformasikan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 6,
            ],
            [
                'pertanyaan' => 'Produk layanan yang diterima sesuai dengan yang dipublikasikan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 7,
            ],
            [
                'pertanyaan' => 'Aplikasi sistem pelayanan merespon kebutuhan dengan cepat (membuka halaman, konten, pencarian informasi, unduh/unggah)',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 8,
            ],
            [
                'pertanyaan' => 'Fitur pada aplikasi sistem layanan mudah digunakan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 9,
            ],
            [
                'pertanyaan' => 'Layanan konsultasi dan pengaduan mudah diakses',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 10,
            ],
            [
                'pertanyaan' => 'Sistem layanan online nyaman dan mudah digunakan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 11,
            ],

            // BAGIAN 3: Integritas Pelayanan (Urutan 12 - 16, No. Form 17 - 21)
            [
                'pertanyaan' => 'Saya dilayani secara adil tanpa diskriminasi',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 12,
            ],
            [
                'pertanyaan' => 'Layanan diberikan sesuai prosedur tanpa adanya kecurangan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 13,
            ],
            [
                'pertanyaan' => 'Pelayanan diberikan tanpa imbalan uang, barang, atau fasilitas di luar aturan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 14,
            ],
            [
                'pertanyaan' => 'Tidak ada pungutan liar (pungli) dalam pelayanan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 15,
            ],
            [
                'pertanyaan' => 'Tidak ada percaloan/perantara tidak resmi dalam pelayanan',
                'tipe' => 'likert_4',
                'opsi_jawaban' => ['1' => 'Sangat Tidak Setuju', '2' => 'Tidak Setuju', '3' => 'Setuju', '4' => 'Sangat Setuju'],
                'urutan' => 16,
            ],
        ];

        // Reset data pertanyaan & jawaban lama agar bersih dan terstruktur
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        SurveyAnswer::truncate();
        SurveyQuestion::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $services = SurveyService::all();
        if ($services->isEmpty()) {
            $this->call(SurveyServiceSeeder::class);
            $services = SurveyService::all();
        }

        foreach ($services as $service) {
            foreach ($standardQuestions as $q) {
                SurveyQuestion::create(array_merge($q, [
                    'is_active' => true,
                    'survey_service_id' => $service->id,
                ]));
            }
        }
    }
}
