<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ScheduleReminderNotification;

class SendScheduleReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wa:schedule-reminder {--period=daily : Waktu periode (daily, weekly, monthly)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengirimkan rekap jadwal temu ke masing-masing Pegawai/Bidang berdasarkan periode';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $period = $this->option('period');
        
        $startDate = Carbon::today();
        $endDate = Carbon::today();
        
        $periodTitle = 'HARI INI';

        if ($period === 'weekly') {
            $endDate = Carbon::today()->addDays(7);
            $periodTitle = 'MINGGU INI';
        } elseif ($period === 'monthly') {
            $endDate = Carbon::today()->addDays(30);
            $periodTitle = 'BULAN INI';
        }
        
        $this->info("Menyiapkan rekap jadwal untuk periode: {$period} ({$startDate->format('Y-m-d')} s/d {$endDate->format('Y-m-d')})");

        // Ambil appointment yang statusnya disetujui (antrean) dalam rentang tanggal
        $appointments = Appointment::with(['tamu', 'pegawai', 'bidangTujuan'])
            ->whereIn('status', ['disetujui'])
            ->whereDate('waktu_diajukan', '>=', $startDate)
            ->whereDate('waktu_diajukan', '<=', $endDate)
            ->orderBy('waktu_diajukan', 'asc')
            ->get();

        if ($appointments->isEmpty()) {
            $this->info("Tidak ada jadwal temu yang ditemukan.");
            return;
        }

        // Kelompokkan berdasarkan bidang_tujuan_id dan pegawai_id
        // Key: bidang_id_pegawai_id (misal: 1_2 atau 1_null)
        $grouped = [];
        
        foreach ($appointments as $appt) {
            $bidangId = $appt->bidang_tujuan_id;
            $pegawaiId = $appt->pegawai_id;
            
            // Cari users target
            $usersTarget = [];
            if ($pegawaiId) {
                // Notif ke pegawai spesifik
                $pegawai = \App\Models\Pegawai::find($pegawaiId);
                if ($pegawai && $pegawai->nip) {
                    $user = User::where('nip', $pegawai->nip)->first();
                    if ($user) $usersTarget[] = $user;
                }
            }
            
            // Jika tidak ada user pegawai, kirim ke Admin Bidang tersebut
            if (empty($usersTarget)) {
                $users = User::where('bidang_id', $bidangId)->get();
                foreach ($users as $u) {
                    $usersTarget[] = $u;
                }
            }
            
            foreach ($usersTarget as $user) {
                if (!isset($grouped[$user->id])) {
                    $grouped[$user->id] = [
                        'user' => $user,
                        'appointments' => []
                    ];
                }
                
                // Cek duplikasi appt untuk user ini
                $exists = false;
                foreach($grouped[$user->id]['appointments'] as $existing) {
                    if ($existing->id === $appt->id) $exists = true;
                }
                
                if (!$exists) {
                    $grouped[$user->id]['appointments'][] = $appt;
                }
            }
        }
        
        $count = 0;
        foreach ($grouped as $userId => $data) {
            $user = $data['user'];
            $userAppointments = $data['appointments'];
            
            if (count($userAppointments) > 0) {
                Notification::send($user, new ScheduleReminderNotification($userAppointments, $periodTitle));
                $count++;
            }
        }
        
        $this->info("Berhasil mengirim rekap jadwal ke {$count} akun (pegawai/bidang).");
    }
}
