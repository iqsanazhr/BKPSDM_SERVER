<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pegawai;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WhatsAppWebhookController extends Controller
{
    /**
     * Handle incoming WhatsApp messages from gateway.
     */
    public function handleWebhook(Request $request)
    {
        // Parameter name depends on the gateway. (Contoh menggunakan standar Fonnte)
        $sender = $request->input('sender'); // Contoh: 62812...
        $message = strtolower(trim($request->input('message')));

        if (!$sender || !$message) {
            return response()->json(['status' => 'ignored']);
        }

        // Cari user berdasarkan nomor HP.
        $user = $this->findUserByPhone($sender);

        if (!$user) {
            // Cek apakah perintah adalah penautan (contoh: TAUTKAN 08812073198 password123)
            if (str_starts_with($message, 'tautkan ')) {
                // Hapus kata 'tautkan ' lalu pisahkan berdasarkan spasi
                $args = explode(' ', trim(substr($message, 8)));
                
                if (count($args) < 2) {
                    $this->reply($sender, "Format salah. Silakan ketik: *TAUTKAN <Nomor HP> <Password Web Anda>*\nContoh: TAUTKAN 08812073198 password123");
                    return response()->json(['status' => 'invalid format']);
                }

                $noHp = $args[0];
                // Menggabungkan sisa argumen sebagai password (jika password mengandung spasi)
                $password = implode(' ', array_slice($args, 1));
                
                // Cari user berdasarkan no_hp
                $targetUser = \App\Models\User::where('no_hp', $noHp)
                    ->orWhere('no_hp', '0' . substr($noHp, 2))
                    ->first();
                
                if ($targetUser) {
                    // Validasi Kredensial Password
                    if (!\Illuminate\Support\Facades\Hash::check($password, $targetUser->password)) {
                        $this->reply($sender, "Gagal menautkan. Password yang Anda masukkan salah.");
                        return response()->json(['status' => 'wrong password']);
                    }

                    // Proteksi Single-Bind: Tolak jika sudah terhubung ke perangkat lain
                    if (!empty($targetUser->wa_id) && $targetUser->wa_id !== $sender) {
                        $this->reply($sender, "Gagal menautkan. Akun ini sudah ditautkan ke perangkat lain. Hubungi Super Admin jika Anda mengganti nomor/perangkat.");
                        return response()->json(['status' => 'already bound']);
                    }

                    $targetUser->update(['wa_id' => $sender]);
                    $this->reply($sender, "Berhasil! Perangkat ini telah ditautkan secara aman ke akun *{$targetUser->name}*. Silakan ketik *info* atau *jadwal* untuk memulai.");
                    return response()->json(['status' => 'linked']);
                } else {
                    $this->reply($sender, "Gagal menautkan. Nomor HP {$noHp} tidak ditemukan di sistem kami.");
                    return response()->json(['status' => 'not found']);
                }
            }

            // Jika bukan perintah TAUTKAN, beri petunjuk
            $this->reply($sender, "Sistem mendeteksi Anda menggunakan perangkat baru atau fitur privasi WhatsApp (ID Tersembunyi).\n\nSilakan balas dengan perintah *TAUTKAN <Nomor HP Anda> <Password Web Anda>* (Contoh: TAUTKAN 08812073198 password123) untuk mengenali perangkat ini dengan aman.");
            return response()->json(['status' => 'unregistered user']);
        }

        if (in_array($message, ['jadwal', 'jadwal hari ini', 'jadwal mingguan', 'jadwal bulanan'])) {
            return $this->handleJadwalCommand($user, $sender, $message);
        }

        if (in_array($message, ['rekap', 'rekap bulanan', 'laporan bulanan'])) {
            return $this->handleRekapCommand($user, $sender);
        }

        if (in_array($message, ['info', 'cek', 'cek akun', 'akun', 'ping', 'halo', 'hi'])) {
            // Ambil data role dan bidang (jika ada)
            $roleNames = $user->getRoleNames()->join(', ');
            
            // Perlu import Bidang jika tidak ada relasinya di User model, 
            // tapi kita asumsikan relasi bidang() ada atau kita query manual
            $bidangName = 'Tidak ada spesifik bidang';
            if ($user->bidang_id) {
                $bidang = \App\Models\Bidang::find($user->bidang_id);
                if ($bidang) {
                    $bidangName = $bidang->nama_bidang;
                }
            }

            $replyText = "Halo *{$user->name}*!\n\nNomor Anda telah kami kenali. Berikut adalah data akun Anda di sistem BKPSDM:\n- *Role/Akses:* {$roleNames}\n- *Unit/Bidang:* {$bidangName}\n\nKetik *Jadwal* untuk melihat jadwal tamu/konsultasi Anda hari ini.";
            
            $this->reply($sender, $replyText);
            return response()->json(['status' => 'success']);
        }

        // Command tidak dikenal, abaikan secara diam-diam agar tidak membalas chat sembarangan
        return response()->json(['status' => 'unknown command']);
    }

    private function findUserByPhone($phone)
    {
        // Jika format @lid, prioritas cari di wa_id
        if (str_contains($phone, '@lid')) {
            $user = User::where('wa_id', $phone)->first();
            if ($user) return $user;
        }

        // Hapus kode negara 62 lalu cari format 08... atau 628...
        $localFormat = '0' . substr($phone, 2);
        
        $user = User::where('no_hp', $phone)
            ->orWhere('no_hp', $localFormat)
            ->orWhere('wa_id', $phone)
            ->first();

        return $user;
    }

    private function handleJadwalCommand($user, $senderPhone, $messageText)
    {
        $startDate = Carbon::today();
        $endDate = Carbon::today();
        $title = "Jadwal Tamu Hari Ini";

        if ($messageText === 'jadwal mingguan') {
            $endDate = Carbon::today()->addDays(7);
            $title = "Jadwal Tamu Mingguan (7 Hari Ke Depan)";
        } elseif ($messageText === 'jadwal bulanan') {
            $endDate = Carbon::today()->addDays(30);
            $title = "Jadwal Tamu Bulanan (30 Hari Ke Depan)";
        }

        $appointmentsQuery = Appointment::with(['tamu', 'bidangTujuan'])
            ->whereDate('waktu_diajukan', '>=', $startDate)
            ->whereDate('waktu_diajukan', '<=', $endDate)
            ->whereIn('status', ['disetujui', 'diproses']);

        if ($user->hasRole('Admin Bidang')) {
            $appointmentsQuery->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $appointmentsQuery->where('pegawai_id', $pegawai->id);
            } else {
                $appointmentsQuery->where('id', 0);
            }
        } elseif (!$user->hasRole('Super Admin') && !$user->hasRole('Resepsionis')) {
             $this->reply($senderPhone, "Maaf, Anda tidak memiliki akses untuk melihat jadwal.");
             return response()->json(['status' => 'forbidden']);
        }

        $appointments = $appointmentsQuery->orderBy('waktu_diajukan', 'asc')->get();

        if ($appointments->isEmpty()) {
            $this->reply($senderPhone, "Tidak ada jadwal tamu/konsultasi untuk Anda hari ini.");
            return response()->json(['status' => 'success']);
        }

        $replyMsg = "*{$title}*\n\n";
        
        Carbon::setLocale('id'); // Pastikan menggunakan bahasa Indonesia
        foreach ($appointments as $idx => $appt) {
            $time = Carbon::parse($appt->waktu_diajukan)->translatedFormat('l, d M Y - H:i');
            $status = strtoupper($appt->status);
            $replyMsg .= ($idx + 1) . ". [{$time} WIB] {$appt->tamu->nama}\n   Keperluan: {$appt->keperluan}\n   Status: {$status}\n\n";
        }

        $this->reply($senderPhone, $replyMsg);
        return response()->json(['status' => 'success']);
    }

    private function handleRekapCommand($user, $senderPhone)
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        $monthName = Carbon::now()->translatedFormat('F Y');

        $query = \App\Models\Kunjungan::with(['bidangTujuan', 'pegawai'])
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth]);

        $replyMsg = "*REKAP KUNJUNGAN BULAN INI*\n(Periode: {$monthName})\n\n";

        if ($user->hasRole('Super Admin') || $user->hasRole('Kepala BKPSDM')) {
            // Rekap semua bidang
            $kunjungans = $query->get();
            $total = $kunjungans->count();
            
            $grouped = $kunjungans->groupBy('bidang_tujuan_id');
            $replyMsg .= "Total Kunjungan Keseluruhan: *{$total} Tamu*\n\nRincian per Bidang:\n";
            
            foreach ($grouped as $bidangId => $items) {
                $bidangName = $items->first()->bidangTujuan->nama_bidang ?? 'Umum/Lainnya';
                $replyMsg .= "- {$bidangName}: {$items->count()} Tamu\n";
            }
        } elseif ($user->hasRole('Admin Bidang')) {
            // Rekap khusus bidang admin tersebut, dikelompokkan per pegawai
            $query->where('bidang_tujuan_id', $user->bidang_id);
            $kunjungans = $query->get();
            $total = $kunjungans->count();
            
            $bidang = \App\Models\Bidang::find($user->bidang_id);
            $namaBidang = $bidang ? $bidang->nama_bidang : 'Bidang Anda';
            
            $replyMsg .= "Total Kunjungan {$namaBidang}: *{$total} Tamu*\n\nRincian per Pegawai:\n";
            
            $grouped = $kunjungans->groupBy('pegawai_id');
            foreach ($grouped as $pegawaiId => $items) {
                $pegawaiName = $items->first()->pegawai->nama ?? 'Tanpa Spesifik Pegawai';
                $replyMsg .= "- {$pegawaiName}: {$items->count()} Tamu\n";
            }
        } elseif ($user->hasRole('Pegawai')) {
            // Rekap khusus pegawai tersebut, dikelompokkan berdasarkan status
            $pegawai = Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $query->where('pegawai_id', $pegawai->id);
            } else {
                $query->where('id', 0); // Pastikan kosong jika pegawai tidak valid
            }
            
            $kunjungans = $query->get();
            $total = $kunjungans->count();
            
            $replyMsg .= "Total Tamu Anda: *{$total} Tamu*\n\nRincian Status:\n";
            
            $grouped = $kunjungans->groupBy('status');
            foreach ($grouped as $status => $items) {
                $statusName = strtoupper($status);
                $replyMsg .= "- {$statusName}: {$items->count()} Tamu\n";
            }
        } else {
             $this->reply($senderPhone, "Maaf, Anda tidak memiliki akses untuk melihat rekapitulasi data.");
             return response()->json(['status' => 'forbidden']);
        }

        $this->reply($senderPhone, $replyMsg);
        return response()->json(['status' => 'success']);
    }

    private function reply($target, $message)
    {
        $apiUrl = env('WA_API_URL', 'https://api.fonnte.com/send');
        $apiToken = env('WA_API_TOKEN', 'dummy-token');

        try {
            Http::withHeaders([
                'Authorization' => $apiToken
            ])->post($apiUrl, [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62',
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to reply WhatsApp message: " . $e->getMessage());
        }
    }
}
