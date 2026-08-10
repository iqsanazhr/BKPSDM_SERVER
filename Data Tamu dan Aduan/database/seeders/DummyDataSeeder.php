<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Asn;
use App\Models\Tamu;
use App\Models\Pengaduan;
use App\Models\Appointment;
use App\Models\Kunjungan;
use App\Models\Bidang;
use App\Models\Pegawai;
use App\Models\KategoriPengaduan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $bidangs = Bidang::all();
        $pegawais = Pegawai::all();
        $kategoris = KategoriPengaduan::all();
        $pimpinanUser = User::whereHas('roles', function($q) { $q->where('name', 'Super Admin'); })->first();
        
        if($bidangs->isEmpty() || $pegawais->isEmpty() || $kategoris->isEmpty()) {
            $this->command->info('Silakan jalankan MasterDataSeeder terlebih dahulu.');
            return;
        }

        // 1. Generate 50 Dummy ASN
        $this->command->info('Membuat data ASN...');
        $instansis = ['Dinas Pendidikan', 'Dinas Kesehatan', 'Dinas PUPR', 'Dinas Sosial', 'BAPPEDA', 'Inspektorat', 'Dinas Perhubungan', 'Dinas Kependudukan', 'Kecamatan Banjarnegara', 'BKPSDM'];
        for ($i = 0; $i < 50; $i++) {
            Asn::create([
                'nip' => '19' . $faker->numberBetween(70,99) . $faker->numberBetween(10,12) . $faker->numberBetween(10,28) . '20' . $faker->numberBetween(10,20) . '01' . $faker->numberBetween(1000,9999),
                'nama' => $faker->name,
                'instansi_opd' => $faker->randomElement($instansis),
                'no_hp' => '08' . $faker->numberBetween(10000000, 99999999),
            ]);
        }
        $asns = Asn::all();

        // 2. Generate Pengaduan & Janji Temu
        $this->command->info('Membuat data Pengaduan & Kunjungan...');
        
        $masalahOnline = \App\Models\LayananOnlineKategori::all();

        for ($i = 0; $i < 30; $i++) {
            $isAsn = $faker->boolean(70);
            $pelapor = $isAsn ? $asns->random() : null;
            
            $nama = $pelapor ? $pelapor->nama : $faker->name;
            $instansi = $pelapor ? $pelapor->instansi_opd : 'Masyarakat Umum';
            $kontak = $pelapor ? $pelapor->no_hp : '08' . $faker->numberBetween(10000000, 99999999);
            
            $daysOffset = $faker->numberBetween(-30, 5);
            $waktuPertemuan = Carbon::now()->addDays($daysOffset)->setHour($faker->numberBetween(9, 14))->setMinute($faker->randomElement([0, 30]))->setSecond(0);
            
            $dateStr = $waktuPertemuan->format('Ymd');
            $randomStr = strtoupper(Str::random(4));
            $nomorTiket = "ADUAN-{$dateStr}-{$randomStr}";
            
            if ($daysOffset > 0) {
                $status = $faker->boolean(30) ? 'pending' : 'disetujui';
            } else {
                $status = $faker->randomElement(['diproses', 'selesai', 'selesai', 'selesai']);
            }

            $isDisposisi = $status === 'pending';
            $selectedMasalah = $masalahOnline->isNotEmpty() ? $masalahOnline->random() : null;
            $bidang = $isDisposisi ? null : ($selectedMasalah ? $selectedMasalah->bidang : $bidangs->random());
            $pegawaiUser = $isDisposisi ? null : ($selectedMasalah ? $selectedMasalah->defaultStaff : null);
            $pegawai = $pegawaiUser ? Pegawai::where('user_id', $pegawaiUser->id)->first() : ($bidang ? Pegawai::where('bidang_id', $bidang->id)->get()->random() : null);

            $pengaduan = Pengaduan::create([
                'nomor_tiket' => $nomorTiket,
                'pelapor_nama' => $nama,
                'pelapor_instansi' => $instansi,
                'pelapor_kontak' => $kontak,
                'kategori_id' => $kategoris->random()->id,
                'bidang_tujuan_id' => $bidang ? $bidang->id : null,
                'isi_aduan' => $faker->realText(150),
                'status' => $status,
                'created_at' => $waktuPertemuan->copy()->subDays(rand(1, 3)),
            ]);

            $tamu = Tamu::firstOrCreate(
                ['no_hp' => $kontak],
                [
                    'nip' => $pelapor ? $pelapor->nip : null,
                    'nama' => $nama,
                    'instansi_opd' => $instansi,
                ]
            );

            $appointment = Appointment::create([
                'tamu_id' => $tamu->id,
                'pengaduan_id' => $pengaduan->id,
                'masalah_id' => $selectedMasalah ? $selectedMasalah->id : null,
                'bidang_tujuan_id' => $bidang ? $bidang->id : null,
                'pegawai_id' => $pegawai ? $pegawai->id : null,
                'keperluan' => 'Tindak Lanjut Aduan: ' . $nomorTiket,
                'waktu_diajukan' => $waktuPertemuan,
                'status' => $isDisposisi ? 'pending' : 'disetujui',
                'created_at' => $pengaduan->created_at,
            ]);

            if (in_array($status, ['diproses', 'selesai'])) {
                $waktuCheckin = $waktuPertemuan->copy()->subMinutes(rand(5, 20));
                
                Kunjungan::create([
                    'tamu_id' => $tamu->id,
                    'appointment_id' => $appointment->id,
                    'bidang_tujuan_id' => $bidang->id,
                    'pegawai_id' => $pegawai->id,
                    'keperluan' => $appointment->keperluan,
                    'waktu_checkin' => $waktuCheckin,
                    'status' => $status === 'selesai' ? 'selesai' : 'aktif',
                    'waktu_checkout' => $status === 'selesai' ? $waktuCheckin->copy()->addMinutes(rand(30, 90)) : null,
                ]);
            }

            if ($status === 'selesai') {
                $userPegawai = User::where('nip', $pegawai->nip)->first();
                
                \App\Models\TindakLanjutPengaduan::create([
                    'pengaduan_id' => $pengaduan->id,
                    'user_id' => $userPegawai ? $userPegawai->id : $pimpinanUser->id,
                    'status_baru' => 'selesai',
                    'catatan_tindakan' => 'Masalah telah diselesaikan dan dokumen telah diserahkan. ' . $faker->sentence(6),
                    'created_at' => $waktuPertemuan->copy()->addMinutes(rand(30, 120)),
                ]);
            }
            
            if (!$isDisposisi && $faker->boolean(20)) {
                \App\Models\DisposisiPengaduan::create([
                    'pengaduan_id' => $pengaduan->id,
                    'dari_user_id' => $pimpinanUser->id,
                    'ke_bidang_id' => $bidang->id,
                    'catatan' => 'Mohon ditangani sesuai prosedur.',
                    'created_at' => $pengaduan->created_at->copy()->addHours(1),
                ]);
            }
        }
        
        // Generate pure Appointments
        for ($i = 0; $i < 20; $i++) {
            $isAsn = $faker->boolean(70);
            $pelapor = $isAsn ? $asns->random() : null;
            
            $nama = $pelapor ? $pelapor->nama : $faker->name;
            $instansi = $pelapor ? $pelapor->instansi_opd : 'Masyarakat Umum';
            $kontak = $pelapor ? $pelapor->no_hp : '08' . $faker->numberBetween(10000000, 99999999);
            
            $daysOffset = $faker->numberBetween(-30, 7);
            $waktuPertemuan = Carbon::now()->addDays($daysOffset)->setHour($faker->numberBetween(9, 14))->setMinute($faker->randomElement([0, 30]))->setSecond(0);
            
            $selectedMasalah = $masalahOnline->isNotEmpty() ? $masalahOnline->random() : null;
            $bidang = $selectedMasalah ? $selectedMasalah->bidang : $bidangs->random();
            $pegawaiUser = $selectedMasalah ? $selectedMasalah->defaultStaff : null;
            $pegawai = $pegawaiUser ? Pegawai::where('user_id', $pegawaiUser->id)->first() : ($bidang ? Pegawai::where('bidang_id', $bidang->id)->get()->random() : null);

            $tamu = Tamu::firstOrCreate(
                ['no_hp' => $kontak],
                [
                    'nip' => $pelapor ? $pelapor->nip : null,
                    'nama' => $nama,
                    'instansi_opd' => $instansi,
                ]
            );

            $appointment = Appointment::create([
                'tamu_id' => $tamu->id,
                'pengaduan_id' => null,
                'masalah_id' => $selectedMasalah ? $selectedMasalah->id : null,
                'bidang_tujuan_id' => $bidang ? $bidang->id : null,
                'pegawai_id' => $pegawai ? $pegawai->id : null,
                'keperluan' => 'Konsultasi: ' . ($selectedMasalah ? $selectedMasalah->nama_kategori : $faker->sentence(4)),
                'waktu_diajukan' => $waktuPertemuan,
                'status' => 'disetujui',
                'created_at' => $waktuPertemuan->copy()->subDays(rand(1, 3)),
            ]);
            
            if ($daysOffset <= 0) {
                $waktuCheckin = $waktuPertemuan->copy()->subMinutes(rand(5, 30));
                
                Kunjungan::create([
                    'tamu_id' => $tamu->id,
                    'appointment_id' => $appointment->id,
                    'bidang_tujuan_id' => $bidang->id,
                    'pegawai_id' => $pegawai->id,
                    'keperluan' => $appointment->keperluan,
                    'waktu_checkin' => $waktuCheckin,
                    'status' => 'selesai',
                    'waktu_checkout' => $waktuCheckin->copy()->addMinutes(rand(30, 90)),
                ]);
            }
        }

        $this->command->info('Dummy data berhasil di-generate!');
    }
}
