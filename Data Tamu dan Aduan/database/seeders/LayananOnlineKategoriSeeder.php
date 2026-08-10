<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LayananOnlineKategori;
use App\Models\KonsultasiOnline;
use App\Models\KonsultasiMessage;
use App\Models\Bidang;
use App\Models\User;

class LayananOnlineKategoriSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil Bidang dari MasterDataSeeder
        $bidangInformasi = Bidang::where('nama_bidang', 'like', '%Informasi%')->first();
        $bidangSekretariat = Bidang::where('nama_bidang', 'like', '%Sekretariat%')->first();
        $bidangMutasi = Bidang::where('nama_bidang', 'like', '%Mutasi%')->first();
        $bidangPengembangan = Bidang::where('nama_bidang', 'like', '%Pengembangan%')->first();

        // Ambil Akun Staff & Kabid Riil dari MasterDataSeeder
        $staffInformasi = User::where('name', 'like', '%Haris Widodo%')->first() ?? User::where('name', 'like', '%Edy Wibowo%')->first();
        $staffSekretariat = User::where('name', 'like', '%Matsnay Asyaroh%')->first() ?? User::where('name', 'like', '%Itsna Ihyana%')->first();
        $staffMutasi = User::where('name', 'like', '%MEGY RIZAL%')->first() ?? User::where('name', 'like', '%Praptono%')->first();
        $staffPengembangan = User::where('name', 'like', '%Teguh Eko%')->first() ?? User::where('name', 'like', '%Noviar%')->first();
        $kabidMutasi = User::where('name', 'like', '%HERMAWAN WIJAYA%')->first();

        // 1. Seed Master Kategori Masalah
        $kategoriList = [
            [
                'nama_kategori' => 'Lupa Password / Kendala Akun SIMPEG',
                'deskripsi' => 'Konsultasi dan bantuan reset kata sandi atau kendala login pada portal SIMPEG & E-Kinerja ASN.',
                'bidang_id' => $bidangInformasi?->id,
                'default_staff_id' => $staffInformasi?->id,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Pengajuan & Layanan Cuti ASN',
                'deskripsi' => 'Konsultasi persyaratan cuti tahunan, cuti melahirkan, cuti alasan penting, dan perizinan.',
                'bidang_id' => $bidangSekretariat?->id,
                'default_staff_id' => $staffSekretariat?->id,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Kenaikan Pangkat & Berkala',
                'deskripsi' => 'Pemeriksaan kelengkapan berkas dan syarat administrasi Kenaikan Pangkat Pilihan/Reguler.',
                'bidang_id' => $bidangMutasi?->id,
                'default_staff_id' => $staffMutasi?->id,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Pengembangan Kompetensi & Pelatihan (Diklat)',
                'deskripsi' => 'Informasi beasiswa, izin belajar, tugas belajar, dan pelatihan kepemimpinan ASN.',
                'bidang_id' => $bidangPengembangan?->id,
                'default_staff_id' => $staffPengembangan?->id,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Konsultasi Mutasi & Pindah Unit Kerja',
                'deskripsi' => 'Mekanisme dan alur rekomendasi mutasi antar OPD atau perpindahan instansi.',
                'bidang_id' => $bidangMutasi?->id,
                'default_staff_id' => $kabidMutasi?->id ?? $staffMutasi?->id,
                'is_active' => true,
            ],
        ];

        foreach ($kategoriList as $kat) {
            LayananOnlineKategori::updateOrCreate(['nama_kategori' => $kat['nama_kategori']], $kat);
        }

        // 2. Seed Data Dummy Transaksi Konsultasi (Real-world Scenario)
        $katSimpeg = LayananOnlineKategori::where('nama_kategori', 'like', '%SIMPEG%')->first();
        $katMutasi = LayananOnlineKategori::where('nama_kategori', 'like', '%Mutasi%')->first();
        $katCuti = LayananOnlineKategori::where('nama_kategori', 'like', '%Cuti%')->first();
        $katDiklat = LayananOnlineKategori::where('nama_kategori', 'like', '%Pelatihan%')->first();

        $dummyKonsultasis = [
            [
                'kode_tiket' => 'LKN-202607-0001',
                'nama_pemohon' => 'Budi Santoso, S.STP',
                'nip_pemohon' => '199005122019031002',
                'instansi_pemohon' => 'Dinas Pendidikan dan Kebudayaan',
                'no_hp_pemohon' => '081234567891',
                'kategori_id' => $katSimpeg?->id,
                'bidang_id' => $bidangInformasi?->id,
                'staff_id' => $staffInformasi?->id,
                'judul' => 'Lupa Password SIMPEG dan Email Terdaftar',
                'deskripsi' => 'Mohon bantuan untuk reset kata sandi akun SIMPEG saya karena email yang terdaftar sudah tidak aktif.',
                'status' => 'in_chat',
                'created_at' => now()->subHours(5),
            ],
            [
                'kode_tiket' => 'LKN-202607-0002',
                'nama_pemohon' => 'Dr. Ratna Sari, M.Si',
                'nip_pemohon' => '198508202010012005',
                'instansi_pemohon' => 'Dinas Kesehatan Kabupaten Banjarnegara',
                'no_hp_pemohon' => '081234567892',
                'kategori_id' => $katMutasi?->id,
                'bidang_id' => $bidangMutasi?->id,
                'staff_id' => $staffMutasi?->id,
                'judul' => 'Konsultasi Jadwal Wawancara Mutasi Jabatan',
                'deskripsi' => 'Ingin mengonfirmasi jadwal wawancara teknis mutasi unit kerja dari Puskesmas Batur ke RSUD.',
                'status' => 'scheduled_gmeet',
                'metode_penanganan' => 'gmeet',
                'jadwal_pertemuan' => now()->addDays(1)->setTime(10, 0),
                'link_gmeet' => 'https://meet.google.com/bkp-snet-online',
                'catatan_staff' => 'Harap menyiapkan SK Pangkat Terakhir dan rekomendasi atasan.',
                'created_at' => now()->subDays(1),
            ],
            [
                'kode_tiket' => 'LKN-202607-0003',
                'nama_pemohon' => 'Siti Rahmawati, S.Pd',
                'nip_pemohon' => '199203152020122008',
                'instansi_pemohon' => 'Kecamatan Batur',
                'no_hp_pemohon' => '081234567893',
                'kategori_id' => $katCuti?->id,
                'bidang_id' => $bidangSekretariat?->id,
                'staff_id' => $staffSekretariat?->id,
                'judul' => 'Penjelasan Syarat Cuti Besar Keagamaan',
                'deskripsi' => 'Mohon penjelasan syarat administrasi pengajuan cuti besar ibadah keagamaan tahun 2026.',
                'status' => 'scheduled_office',
                'metode_penanganan' => 'tatap_muka',
                'jadwal_pertemuan' => now()->addDays(2)->setTime(9, 30),
                'catatan_staff' => 'Konsultasi tatap muka langsung di Ruang Bidang Sekretariat lantai 1.',
                'created_at' => now()->subHours(2),
            ],
            [
                'kode_tiket' => 'LKN-202607-0004',
                'nama_pemohon' => 'Hendra Setiawan, ST',
                'nip_pemohon' => '198811102014021003',
                'instansi_pemohon' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'no_hp_pemohon' => '081234567894',
                'kategori_id' => $katDiklat?->id,
                'bidang_id' => $bidangPengembangan?->id,
                'staff_id' => $staffPengembangan?->id,
                'judul' => 'Pengajuan Izin Belajar S2 Magister Teknik',
                'deskripsi' => 'Pengajuan rekomendasi tugas belajar dan verifikasi berkas akreditasi universitas.',
                'status' => 'closed',
                'metode_penanganan' => 'chat_only',
                'closed_at' => now()->subHours(1),
                'created_at' => now()->subDays(2),
            ],
            [
                'kode_tiket' => 'LKN-202607-0005',
                'nama_pemohon' => 'Eko Prasetyo, A.Md',
                'nip_pemohon' => '199507042022031001',
                'instansi_pemohon' => 'Badan Pengelolaan Keuangan dan Aset Daerah',
                'no_hp_pemohon' => '081234567895',
                'kategori_id' => $katSimpeg?->id,
                'bidang_id' => $bidangInformasi?->id,
                'staff_id' => $staffInformasi?->id,
                'judul' => 'Kendala Penginputan Bukti Fisik E-Kinerja',
                'deskripsi' => 'Gagal melampirkan berkas PDF bukti fisik kegiatan bulan Juli pada sistem E-Kinerja.',
                'status' => 'submitted',
                'created_at' => now()->subMinutes(30),
            ]
        ];

        foreach ($dummyKonsultasis as $data) {
            $konsul = KonsultasiOnline::firstOrCreate(['kode_tiket' => $data['kode_tiket']], $data);

            // Tambahkan Pesan-pesan Chat Dummy
            if ($konsul->messages()->count() === 0) {
                KonsultasiMessage::create([
                    'konsultasi_id' => $konsul->id,
                    'sender_type' => 'asn',
                    'message' => $data['deskripsi'],
                    'created_at' => $data['created_at'],
                ]);

                if (in_array($data['status'], ['in_chat', 'scheduled_gmeet', 'scheduled_office', 'closed'])) {
                    KonsultasiMessage::create([
                        'konsultasi_id' => $konsul->id,
                        'sender_id' => $data['staff_id'],
                        'sender_type' => 'staff',
                        'message' => "Halo Bapak/Ibu " . $data['nama_pemohon'] . ", terima kasih telah menghubungi Layanan Online BKPSDM. Permohonan Anda dengan kode tiket " . $data['kode_tiket'] . " sedang kami proses.",
                        'created_at' => $data['created_at']->addMinutes(10),
                    ]);
                }
            }
        }
    }
}
