<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tamu;
use App\Models\Kunjungan;
use App\Models\Pengaduan;
use App\Models\Bidang;
use App\Models\Pegawai;
use App\Models\Appointment;
use App\Models\KategoriPengaduan;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DummyTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        $bidangs = Bidang::all();
        $pegawais = Pegawai::all();
        $kategoris = KategoriPengaduan::all();
        $pimpinanUser = \App\Models\User::whereHas('roles', function($q) { $q->where('name', 'Super Admin'); })->first();
        
        if($bidangs->isEmpty() || $pegawais->isEmpty() || $kategoris->isEmpty()) {
            $this->command->info('Silakan jalankan MasterDataSeeder terlebih dahulu.');
            return;
        }

        // 1. Generate 50 Dummy ASN
        $this->command->info('Membuat data ASN...');
        $instansis = ['Dinas Pendidikan', 'Dinas Kesehatan', 'Dinas PUPR', 'Dinas Sosial', 'BAPPEDA', 'Inspektorat', 'Dinas Perhubungan', 'Dinas Kependudukan', 'Kecamatan Banjarnegara', 'BKPSDM'];
        for ($i = 0; $i < 50; $i++) {
            \App\Models\MasterAsn::create([
                'nip' => '19' . $faker->numberBetween(70,99) . $faker->numberBetween(10,12) . $faker->numberBetween(10,28) . '20' . $faker->numberBetween(10,20) . '01' . $faker->numberBetween(1000,9999),
                'nama' => $faker->name,
                'instansi_opd' => $faker->randomElement($instansis),
                'no_hp' => '08' . $faker->numberBetween(10000000, 99999999),
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            ]);
        }
        $asns = \App\Models\MasterAsn::all();

        // 2. Generate Pengaduan & Janji Temu
        $this->command->info('Membuat data Pengaduan & Kunjungan...');
        
        // Pivot Date
        $pivotDate = Carbon::create(2026, 7, 17, 0, 0, 0);

        for ($i = 0; $i < 40; $i++) {
            $isAsn = $faker->boolean(70);
            $pelapor = $isAsn ? $asns->random() : null;
            
            $nama = $pelapor ? $pelapor->nama : $faker->name;
            $instansi = $pelapor ? $pelapor->instansi_opd : 'Masyarakat Umum';
            $kontak = $pelapor ? $pelapor->no_hp : '08' . $faker->numberBetween(10000000, 99999999);
            
            // Random date between -30 days and +5 days from today
            // However, we need to respect the pivot date rules.
            $daysOffset = $faker->numberBetween(-30, 5);
            $waktuPertemuan = Carbon::now()->addDays($daysOffset)->setHour($faker->numberBetween(9, 14))->setMinute($faker->randomElement([0, 30]))->setSecond(0);
            
            // Hindari Sabtu/Minggu
            if ($waktuPertemuan->isWeekend()) {
                $waktuPertemuan->addDays(2);
            }
            
            $dateStr = $waktuPertemuan->format('Ymd');
            $randomStr = strtoupper(Str::random(4));
            $nomorTiket = "ADUAN-{$dateStr}-{$randomStr}";

            // Decide status based on pivot date
            if ($waktuPertemuan->lt($pivotDate)) {
                // Before pivot date: ALWAYS selesai
                $status = 'selesai';
            } else {
                // On or after pivot date (today and future): Mix of statuses
                if ($waktuPertemuan->isSameDay(Carbon::today())) {
                    $status = $faker->randomElement(['disetujui', 'diproses', 'selesai']);
                } else if ($waktuPertemuan->isFuture()) {
                    $status = $faker->randomElement(['pending', 'disetujui']);
                } else {
                    $status = 'selesai'; // past but after pivot? (if any)
                }
            }
            
            $isDisposisi = $status === 'pending';
            $bidang = $isDisposisi ? null : $bidangs->random();
            $pegawai = $isDisposisi ? null : Pegawai::where('bidang_id', $bidang->id)->get()->random();

            // 1. CREATE PENGADUAN
            $pengaduan = Pengaduan::create([
                'nomor_tiket' => $nomorTiket,
                'pelapor_nip' => $pelapor ? $pelapor->nip : $faker->numerify('330#############'),
                'pelapor_nama' => $nama,
                'pelapor_instansi' => $instansi,
                'pelapor_kontak' => $kontak,
                'kategori_id' => $kategoris->random()->id,
                'bidang_tujuan_id' => $bidang ? $bidang->id : null,
                'isi_aduan' => $faker->realText(150),
                'status' => $status,
                'created_at' => $waktuPertemuan->copy()->subDays(rand(1, 3)),
            ]);

            // 2. CREATE TAMU
            $tamu = Tamu::firstOrCreate(
                ['no_hp' => $kontak],
                [
                    'nip' => $pelapor ? $pelapor->nip : $faker->numerify('330#############'),
                    'nama' => $nama,
                    'instansi_opd' => $instansi,
                    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                ]
            );

            // 3. CREATE APPOINTMENT (if not pending)
            if (!$isDisposisi) {
                $nomorTiketKns = 'KNS-' . $waktuPertemuan->format('Ymd') . '-' . strtoupper(Str::random(4));
                $appointment = Appointment::create([
                    'tamu_id' => $tamu->id,
                    'nomor_tiket' => $nomorTiketKns,
                    'pengaduan_id' => $pengaduan->id,
                    'bidang_tujuan_id' => $bidang->id,
                    'pegawai_id' => $pegawai ? $pegawai->id : null,
                    'keperluan' => "Tindak lanjut pengaduan tiket: " . $nomorTiket,
                    'waktu_diajukan' => $waktuPertemuan,
                    'status' => $status, // Same status as pengaduan
                ]);

                // 4. CREATE KUNJUNGAN (if diproses or selesai)
                if (in_array($status, ['diproses', 'selesai'])) {
                    $waktuCheckin = $waktuPertemuan->copy()->addMinutes(rand(-15, 15));
                    $waktuCheckout = $status === 'selesai' ? $waktuCheckin->copy()->addMinutes(rand(30, 120)) : null;

                    Kunjungan::create([
                        'tamu_id' => $tamu->id,
                        'appointment_id' => $appointment->id,
                        'bidang_tujuan_id' => $appointment->bidang_tujuan_id,
                        'pegawai_id' => $appointment->pegawai_id,
                        'resepsionis_id' => $pimpinanUser->id ?? 1,
                        'waktu_checkin' => $waktuCheckin,
                        'waktu_checkout' => $waktuCheckout,
                        'status' => $status === 'selesai' ? 'completed' : 'active',
                    ]);
                }
            }
        }
        
        // 5. Generate Pure Konsultasi (Tanpa Pengaduan)
        $this->command->info('Membuat data Konsultasi Murni (Non-Aduan)...');
        for ($i = 0; $i < 20; $i++) {
            $isAsn = $faker->boolean(40);
            $pelapor = $isAsn ? $asns->random() : null;
            
            $nama = $pelapor ? $pelapor->nama : $faker->name;
            $instansi = $pelapor ? $pelapor->instansi_opd : 'Masyarakat Umum';
            $kontak = $pelapor ? $pelapor->no_hp : '08' . $faker->numberBetween(10000000, 99999999);
            
            $daysOffset = $faker->numberBetween(-20, 5);
            $waktuPertemuan = Carbon::now()->addDays($daysOffset)->setHour($faker->numberBetween(9, 14))->setMinute($faker->randomElement([0, 30]))->setSecond(0);
            
            // Hindari Sabtu/Minggu
            if ($waktuPertemuan->isWeekend()) {
                $waktuPertemuan->addDays(2);
            }

            // Decide status based on pivot date
            if ($waktuPertemuan->lt($pivotDate)) {
                $status = 'selesai';
            } else {
                if ($waktuPertemuan->isSameDay(Carbon::today())) {
                    $status = $faker->randomElement(['disetujui', 'diproses', 'selesai']);
                } else if ($waktuPertemuan->isFuture()) {
                    $status = 'disetujui';
                } else {
                    $status = 'selesai';
                }
            }

            $tamu = Tamu::firstOrCreate(
                ['no_hp' => $kontak],
                [
                    'nip' => $pelapor ? $pelapor->nip : $faker->numerify('330#############'),
                    'nama' => $nama,
                    'instansi_opd' => $instansi,
                    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                ]
            );

            $bidang = $bidangs->random();
            $pegawai = Pegawai::where('bidang_id', $bidang->id)->get()->random();

            $nomorTiketKns = 'KNS-' . $waktuPertemuan->format('Ymd') . '-' . strtoupper(Str::random(4));
            $appointment = Appointment::create([
                'tamu_id' => $tamu->id,
                'nomor_tiket' => $nomorTiketKns,
                'pengaduan_id' => null,
                'bidang_tujuan_id' => $bidang->id,
                'pegawai_id' => $pegawai ? $pegawai->id : null,
                'keperluan' => "Konsultasi kepegawaian mengenai " . $faker->word,
                'waktu_diajukan' => $waktuPertemuan,
                'status' => $status,
            ]);

            if (in_array($status, ['diproses', 'selesai'])) {
                $waktuCheckin = $waktuPertemuan->copy()->addMinutes(rand(-15, 15));
                $waktuCheckout = $status === 'selesai' ? $waktuCheckin->copy()->addMinutes(rand(30, 120)) : null;

                Kunjungan::create([
                    'tamu_id' => $tamu->id,
                    'appointment_id' => $appointment->id,
                    'bidang_tujuan_id' => $appointment->bidang_tujuan_id,
                    'pegawai_id' => $appointment->pegawai_id,
                    'resepsionis_id' => $pimpinanUser->id ?? 1,
                    'waktu_checkin' => $waktuCheckin,
                    'waktu_checkout' => $waktuCheckout,
                    'status' => $status === 'selesai' ? 'completed' : 'active',
                ]);
            }
        }
    }
}
