<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SurveyService;

class SurveyServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'nama_survei' => 'SKM - PELAYANAN PENGAJUAN PENSIUN',
                'jenis_layanan' => 'Pengajuan Pensiun',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 1,
            ],
            [
                'nama_survei' => 'SKM - PENGAJUAN CUTI PEGAWAI',
                'jenis_layanan' => 'Pengajuan Cuti Pegawai',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 2,
            ],
            [
                'nama_survei' => 'SKM - SURVEI PELAYANAN SURAT MENYURAT',
                'jenis_layanan' => 'Pelayanan Surat Menyurat',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 3,
            ],
            [
                'nama_survei' => 'SKM - PENGAJUAN KENAIKAN PANGKAT',
                'jenis_layanan' => 'Pengajuan Kenaikan Pangkat Melalui Penyesuaian Ijazah',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 4,
            ],
            [
                'nama_survei' => 'SKM - PENYELENGGARAAN DIKLAT KEPEMIMPINAN',
                'jenis_layanan' => 'Penyelenggaraan Diklat Kepemimpinan',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 5,
            ],
            [
                'nama_survei' => 'SKM - PENGUSULAN PESERTA DIKLAT',
                'jenis_layanan' => 'Pengusulan Peserta Diklat',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 6,
            ],
            [
                'nama_survei' => 'SKM - KENAIKAN GAJI BERKALA',
                'jenis_layanan' => 'Pengajuan Kenaikan Gaji Berkala',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 7,
            ],
            [
                'nama_survei' => 'SKM - PENGAJUAN IZIN PERCERAIAN',
                'jenis_layanan' => 'Pengajuan Izin Perceraian',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 8,
            ],
            [
                'nama_survei' => 'SKM - PENGAJUAN MASA PERSIAPAN PENSIUN',
                'jenis_layanan' => 'Pengajuan Masa Persiapan Pensiun',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 9,
            ],
            [
                'nama_survei' => 'SKM - PERMOHONAN LEGALISASI SALINAN DOKUMEN KEPEGAWAIAN',
                'jenis_layanan' => 'Permohonan Legalisasi Salinan Dokumen Kepegawaian',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 10,
            ],
            [
                'nama_survei' => 'SKM - PENGAJUAN TUGAS BELAJAR',
                'jenis_layanan' => 'Pengajuan Tugas Belajar',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 11,
            ],
            [
                'nama_survei' => 'SKM - PENERBITAN REKOMENDASI MUTASI APARATUR SIPIL NEGARA',
                'jenis_layanan' => 'Penerbitan Rekomendasi Mutasi Aparatur Sipil Negara',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 12,
            ],
            [
                'nama_survei' => 'SKM - KENAIKAN PANGKAT REGULER / KENAIKAN PANGKAT OTOMATIS',
                'jenis_layanan' => 'Pengajuan Kenaikan Pangkat Reguler/Otomatis',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 13,
            ],
            [
                'nama_survei' => 'SKM - PENANGANAN KASUS DUGAAN PELANGGARAN DISIPLIN KEPEGAWAIAN',
                'jenis_layanan' => 'Penanganan Kasus Dugaan Pelanggaran Disiplin Kepegawaian',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 14,
            ],
            [
                'nama_survei' => 'SKM - PENGUSULAN PENETAPAN NIP ASN',
                'jenis_layanan' => 'Pengusulan Penetapan Nomor Induk Pegawai ASN',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 15,
            ],
            [
                'nama_survei' => 'SKM - PENYELENGGARAAN UJIAN DINAS',
                'jenis_layanan' => 'Penyelenggaraan Ujian Dinas',
                'instansi' => 'BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA',
                'tahun' => 2026,
                'urutan' => 16,
            ],
        ];

        foreach ($services as $service) {
            SurveyService::updateOrCreate(
                ['nama_survei' => $service['nama_survei']],
                $service
            );
        }
    }
}
