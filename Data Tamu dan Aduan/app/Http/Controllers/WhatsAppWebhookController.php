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
            // Cek apakah perintah bantuan bagi user belum terdaftar
            if (in_array($message, ['bantuan', 'help', 'menu', 'panduan', '?'])) {
                $helpText = "🤖 *PANDUAN PENAUTAN AKUN BOT BKPSDM*\n\nPerangkat WhatsApp Anda belum terhubung ke sistem.\n\n📌 *Perintah Penautan:*\n*TAUTKAN <Nomor HP Anda> <Password Web Anda*\nContoh: *TAUTKAN 08812073198 password123*\n\nSetelah akun terhubung, Anda dapat menggunakan perintah:\n• *BANTUAN* : Menampilkan daftar menu & perintah.\n• *INFO* : Cek profil & status akun Anda.\n• *JADWAL* : Cek jadwal tamu & konsultasi.\n• *REKAP* : Cek statistik rekapitulasi bulanan.";
                $this->reply($sender, $helpText);
                return response()->json(['status' => 'success']);
            }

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
                    $this->reply($sender, "Berhasil! Perangkat ini telah ditautkan secara aman ke akun *{$targetUser->name}*. Silakan ketik *bantuan* atau *jadwal* untuk melihat perintah yang tersedia.");
                    return response()->json(['status' => 'linked']);
                } else {
                    $this->reply($sender, "Gagal menautkan. Nomor HP {$noHp} tidak ditemukan di sistem kami.");
                    return response()->json(['status' => 'not found']);
                }
            }

            // Jika bukan perintah TAUTKAN, beri petunjuk
            $this->reply($sender, "Sistem mendeteksi Anda menggunakan perangkat baru atau fitur privasi WhatsApp.\n\nSilakan balas dengan perintah *TAUTKAN <Nomor HP Anda> <Password Web Anda>* (Contoh: TAUTKAN 08812073198 password123) untuk mengenali perangkat ini.\n\nKetik *BANTUAN* untuk melihat panduan lengkap.");
            return response()->json(['status' => 'unregistered user']);
        }

        if (in_array($message, ['bantuan', 'help', 'menu', 'panduan', '?'])) {
            $helpMsg = "🤖 *PANDUAN & DAFTAR PERINTAH BOT BKPSDM*\n\nHalo *{$user->name}*, berikut adalah daftar perintah yang dapat Anda gunakan:\n\n1. 📌 *BANTUAN* / *HELP* / *MENU*\n   Menampilkan daftar perintah bantuan ini.\n\n2. 👤 *INFO* / *CEK*\n   Melihat informasi profil & hak akses akun Anda.\n\n3. 📅 *JADWAL*\n   Melihat daftar jadwal kunjungan/konsultasi tamu hari ini.\n   • *JADWAL MINGGUAN* : Jadwal 7 hari ke depan.\n   • *JADWAL BULANAN*  : Jadwal 30 hari ke depan.\n\n4. 📊 *REKAP* / *REKAP BULANAN*\n   Melihat rekapitulasi statistik kunjungan bulan ini.\n\n5. 🔗 *TAUTKAN <No HP> <Password>\n   Menautkan nomor/perangkat baru ke akun Web Anda.\n\n---\n_Ketik salah satu perintah di atas untuk menggunakan fitur Bot BKPSDM._";
            $this->reply($sender, $helpMsg);
            return response()->json(['status' => 'success']);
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
            
            $bidangName = 'Tidak ada spesifik bidang';
            if ($user->bidang_id) {
                $bidang = \App\Models\Bidang::find($user->bidang_id);
                if ($bidang) {
                    $bidangName = $bidang->nama_bidang;
                }
            }

            $replyText = "Halo *{$user->name}*!\n\nNomor Anda telah terhubung. Berikut data akun Anda di sistem BKPSDM:\n- *Role/Akses:* {$roleNames}\n- *Unit/Bidang:* {$bidangName}\n\nKetik *BANTUAN* untuk melihat daftar semua perintah, atau *JADWAL* untuk cek jadwal hari ini.";
            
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
        $title = "Jadwal Tamu & Konsultasi Hari Ini";

        if ($messageText === 'jadwal mingguan') {
            $endDate = Carbon::today()->addDays(7);
            $title = "Jadwal Tamu & Konsultasi Mingguan (7 Hari Ke Depan)";
        } elseif ($messageText === 'jadwal bulanan') {
            $endDate = Carbon::today()->addDays(30);
            $title = "Jadwal Tamu & Konsultasi Bulanan (30 Hari Ke Depan)";
        }

        // 1. Query Janji Temu / Buku Tamu Onsite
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

        // 2. Query Layanan Konsultasi Online ASN
        $onlineQuery = \App\Models\KonsultasiOnline::with(['kategori', 'bidang', 'asn'])
            ->whereIn('status', ['submitted', 'in_chat', 'scheduled_office', 'scheduled_gmeet', 'pending', 'diproses']);

        if ($user->hasRole('Admin Bidang')) {
            $onlineQuery->where('bidang_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $onlineQuery->where('staff_id', $user->id);
        }

        $onlineConsultations = $onlineQuery->orderBy('created_at', 'desc')->get();

        if ($appointments->isEmpty() && $onlineConsultations->isEmpty()) {
            $this->reply($senderPhone, "Tidak ada jadwal tamu onsite maupun konsultasi online aktif untuk Anda saat ini.");
            return response()->json(['status' => 'success']);
        }

        $replyMsg = "*{$title}*\n\n";
        Carbon::setLocale('id');

        if ($appointments->isNotEmpty()) {
            $replyMsg .= "📋 *BUKU TAMU & JANJI TEMU ONSITE:*\n";
            foreach ($appointments as $idx => $appt) {
                $time = Carbon::parse($appt->waktu_diajukan)->translatedFormat('l, d M Y - H:i');
                $status = strtoupper($appt->status);
                $replyMsg .= ($idx + 1) . ". [{$time} WIB] {$appt->tamu->nama}\n   Keperluan: {$appt->keperluan}\n   Status: {$status}\n\n";
            }
        }

        if ($onlineConsultations->isNotEmpty()) {
            $replyMsg .= "💬 *LAYANAN KONSULTASI ONLINE ASN:*\n";
            foreach ($onlineConsultations as $idx => $c) {
                $pemohon = $c->nama_pemohon ?? ($c->asn->name ?? 'Pemohon ASN');
                $statusStr = strtoupper($c->status);
                $meetInfo = $c->jadwal_pertemuan ? " (Meet: " . Carbon::parse($c->jadwal_pertemuan)->translatedFormat('d M H:i') . " WIB)" : "";
                $replyMsg .= ($idx + 1) . ". [{$c->kode_tiket}] {$pemohon}\n   Topik: {$c->judul}\n   Status: {$statusStr}{$meetInfo}\n\n";
            }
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

        $replyMsg = "*REKAPITULASI DATA BULAN INI*\n(Periode: {$monthName})\n\n";

        if ($user->hasRole('Super Admin') || $user->hasRole('Kepala BKPSDM')) {
            // Rekap semua bidang
            $kunjungans = $query->get();
            $total = $kunjungans->count();
            
            $grouped = $kunjungans->groupBy('bidang_tujuan_id');
            $replyMsg .= "📋 *BUKU TAMU ONSITE:*\nTotal Kunjungan: *{$total} Tamu*\nRincian per Bidang:\n";
            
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
            
            $replyMsg .= "📋 *BUKU TAMU ONSITE ({$namaBidang}):*\nTotal: *{$total} Tamu*\nRincian per Pegawai:\n";
            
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
            
            $replyMsg .= "📋 *BUKU TAMU ONSITE ANDA:*\nTotal: *{$total} Tamu*\nRincian Status:\n";
            
            $grouped = $kunjungans->groupBy('status');
            foreach ($grouped as $status => $items) {
                $statusName = strtoupper($status);
                $replyMsg .= "- {$statusName}: {$items->count()} Tamu\n";
            }
        } else {
             $this->reply($senderPhone, "Maaf, Anda tidak memiliki akses untuk melihat rekapitulasi data.");
             return response()->json(['status' => 'forbidden']);
        }

        // Tambahan Rekap Layanan Konsultasi Online ASN
        $onlineQuery = \App\Models\KonsultasiOnline::whereBetween('created_at', [$startOfMonth, $endOfMonth]);
        if ($user->hasRole('Admin Bidang')) {
            $onlineQuery->where('bidang_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $onlineQuery->where('staff_id', $user->id);
        }
        $onlineTotal = $onlineQuery->count();
        $onlineBelum = (clone $onlineQuery)->whereIn('status', ['submitted', 'pending'])->count();
        $onlineAktif = (clone $onlineQuery)->whereIn('status', ['in_chat', 'scheduled_office', 'scheduled_gmeet', 'diproses'])->count();
        $onlineSelesai = (clone $onlineQuery)->whereIn('status', ['closed', 'selesai'])->count();

        $replyMsg .= "\n💬 *LAYANAN KONSULTASI ONLINE ASN:*\n";
        $replyMsg .= "Total Tiket Masuk: *{$onlineTotal} Tiket*\n";
        $replyMsg .= "- Belum Diproses (Baru): {$onlineBelum} Tiket\n";
        $replyMsg .= "- Sesi Aktif / Dalam Proses: {$onlineAktif} Tiket\n";
        $replyMsg .= "- Selesai (Closed): {$onlineSelesai} Tiket\n";

        $this->reply($senderPhone, $replyMsg);
        return response()->json(['status' => 'success']);
    }

    private function reply($target, $message)
    {
        $botUrl = config('services.wa_bot.url') ?: env('WA_BOT_URL');

        if ($botUrl) {
            try {
                $endpoint = rtrim($botUrl, '/') . '/send';
                $response = Http::timeout(10)->post($endpoint, [
                    'target' => $target,
                    'message' => $message,
                ]);

                if ($response->successful()) {
                    return;
                }
                Log::warning("WA Bot Microservice returned unsuccessful status: " . $response->body());
            } catch (\Exception $e) {
                Log::error("Failed to send WhatsApp message via wa-bot microservice: " . $e->getMessage());
            }
        }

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
