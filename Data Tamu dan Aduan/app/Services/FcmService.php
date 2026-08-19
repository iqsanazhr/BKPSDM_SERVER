<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    /**
     * Kirim notifikasi FCM ke token target
     */
    public static function sendPushNotification(string $fcmToken, string $title, string $body, array $data = [])
    {
        if (empty($fcmToken)) {
            return false;
        }

        // 1. Cek apakah ada Firebase Service Account JSON di storage/app/firebase-auth.json (FCM HTTP v1)
        $serviceAccountPath = storage_path('app/firebase-auth.json');
        if (file_exists($serviceAccountPath)) {
            return self::sendViaHttpV1($serviceAccountPath, $fcmToken, $title, $body, $data);
        }

        // 2. Fallback: Gunakan Legacy Server Key jika diset di .env (FCM_SERVER_KEY)
        $serverKey = env('FCM_SERVER_KEY');
        if (!empty($serverKey)) {
            return self::sendViaLegacy($serverKey, $fcmToken, $title, $body, $data);
        }

        Log::warning("[FCM] Belum ada konfigurasi credentials Firebase (firebase-auth.json atau FCM_SERVER_KEY).");
        return false;
    }

    /**
     * Kirim notifikasi ke sekelompok User
     */
    public static function sendToUsers($users, string $title, string $body, array $data = [])
    {
        $tokens = [];
        foreach ($users as $user) {
            if (!empty($user->fcm_token)) {
                $tokens[] = $user->fcm_token;
            }
        }

        $tokens = array_unique($tokens);
        $results = [];
        foreach ($tokens as $token) {
            $results[] = self::sendPushNotification($token, $title, $body, $data);
        }

        return $results;
    }

    /**
     * Kirim notifikasi saat Tamu Check-in
     */
    public static function notifyTamuCheckin($kunjungan)
    {
        $tamuNama = $kunjungan->tamu->nama ?? 'Tamu';
        $title = "📌 Tamu Telah Check-In: {$tamuNama}";
        $body = "Tamu {$tamuNama} telah tiba di lobi (Keperluan: {$kunjungan->keperluan}).";

        $bidangId = $kunjungan->bidang_tujuan_id ?? ($kunjungan->bidang_id ?? null);

        // Target: Staf / Admin Bidang di bidang terkait + Resepsionis + Super Admin
        $targetUsers = User::where('is_active', 1)
            ->where(function ($q) use ($bidangId) {
                if (!empty($bidangId)) {
                    $q->where('bidang_id', $bidangId);
                }
                $q->orWhereHas('roles', function ($r) {
                    $r->whereIn('name', ['Super Admin', 'Resepsionis', 'Admin Bidang']);
                });
            })
            ->whereNotNull('fcm_token')
            ->get();

        return self::sendToUsers($targetUsers, $title, $body, [
            'type' => 'tamu_checkin',
            'kunjungan_id' => (string)$kunjungan->id,
        ]);
    }

    /**
     * Kirim notifikasi saat Konsultasi Baru diajukan
     */
    public static function notifyKonsultasiBaru($konsultasi)
    {
        $pemohon = $konsultasi->nama_pemohon ?? ($konsultasi->nama_asn ?? 'ASN');
        $judul = $konsultasi->judul ?? ($konsultasi->topik ?? 'Konsultasi Kepegawaian');
        $title = "🆕 Permohonan Konsultasi Baru";
        $body = "ASN {$pemohon} mengajukan konsultasi baru mengenai: {$judul}.";

        $targetUsers = User::where('is_active', 1)
            ->where(function ($q) use ($konsultasi) {
                if (!empty($konsultasi->bidang_id)) {
                    $q->where('bidang_id', $konsultasi->bidang_id);
                }
                $q->orWhereHas('roles', function ($r) {
                    $r->whereIn('name', ['Super Admin']);
                });
            })
            ->whereNotNull('fcm_token')
            ->get();

        return self::sendToUsers($targetUsers, $title, $body, [
            'type' => 'konsultasi_baru',
            'konsultasi_id' => (string)$konsultasi->id,
            'kode_tiket' => (string)($konsultasi->kode_tiket ?? $konsultasi->ticket_number ?? ''),
        ]);
    }

    /**
     * Kirim notifikasi saat Konsultasi Dialihkan / Ditransfer ke Staf Baru
     */
    public static function notifyKonsultasiDialihkan($konsultasi, $newStaff, string $transferredBy = 'Staf BKPSDM')
    {
        $pemohon = $konsultasi->nama_pemohon ?? ($konsultasi->nama_asn ?? 'ASN');
        $judul = $konsultasi->judul ?? ($konsultasi->topik ?? 'Konsultasi Kepegawaian');
        $kodeTiket = $konsultasi->kode_tiket ?? ($konsultasi->ticket_number ?? 'Tiket');

        $title = "🔄 Konsultasi Dialihkan ke Anda";
        $body = "Permohonan {$kodeTiket} dari {$pemohon} ('{$judul}') telah dialihkan kepada Anda oleh {$transferredBy}.";

        $targetUsers = [];
        if ($newStaff instanceof User) {
            $targetUsers = [$newStaff];
        } else {
            $targetUsers = User::where('id', $newStaff)->whereNotNull('fcm_token')->get();
        }

        return self::sendToUsers($targetUsers, $title, $body, [
            'type' => 'konsultasi_dialihkan',
            'konsultasi_id' => (string)$konsultasi->id,
            'kode_tiket' => (string)$kodeTiket,
        ]);
    }

    /**
     * Kirim notifikasi saat ada Pesan Chat Baru dari ASN di Konsultasi Online
     */
    public static function notifyChatBaru($konsultasi, string $messageText = '', string $senderName = 'ASN')
    {
        $asnName = $senderName ?: ($konsultasi->nama_pemohon ?? ($konsultasi->nama_asn ?? 'ASN'));
        $title = "💬 Pesan Konsultasi Baru: {$asnName}";
        $body = !empty($messageText) ? "{$asnName}: \"{$messageText}\"" : "{$asnName} mengirim lampiran berkas baru.";

        // Target: Staf PIC yang menangani (staff_id / user_id) + Staf di Bidang terkait + Super Admin
        $targetUsers = User::where('is_active', 1)
            ->where(function ($q) use ($konsultasi) {
                if (!empty($konsultasi->staff_id)) {
                    $q->where('id', $konsultasi->staff_id);
                }
                if (!empty($konsultasi->user_id)) {
                    $q->orWhere('id', $konsultasi->user_id);
                }
                if (!empty($konsultasi->bidang_id)) {
                    $q->orWhere('bidang_id', $konsultasi->bidang_id);
                }
                $q->orWhereHas('roles', function ($r) {
                    $r->whereIn('name', ['Super Admin']);
                });
            })
            ->whereNotNull('fcm_token')
            ->get();

        return self::sendToUsers($targetUsers, $title, $body, [
            'type' => 'chat_konsultasi',
            'konsultasi_id' => (string)$konsultasi->id,
            'kode_tiket' => (string)($konsultasi->kode_tiket ?? $konsultasi->ticket_number ?? ''),
        ]);
    }

    /**
     * Kirim notifikasi saat ada Janji Temu / Pertemuan Baru di kemudian hari
     */
    public static function notifyJanjiTemuBaru($appointment)
    {
        $tamuNama = $appointment->tamu->nama ?? 'Tamu';
        $tamuInstansi = $appointment->tamu->instansi_opd ?? 'Masyarakat/ASN';
        $tglStr = $appointment->waktu_diajukan ? \Carbon\Carbon::parse($appointment->waktu_diajukan)->translatedFormat('l, d F Y H:i') : 'waktu yang ditentukan';

        $title = "📅 Janji Temu Baru: {$tamuNama}";
        $body = "{$tamuNama} ({$tamuInstansi}) menjadwalkan janji temu untuk {$tglStr}. Keperluan: {$appointment->keperluan}.";

        $targetUsers = User::where('is_active', 1)
            ->where(function ($q) use ($appointment) {
                if (!empty($appointment->pegawai_id)) {
                    $q->whereHas('bidang', function ($b) use ($appointment) {
                        $b->where('id', $appointment->bidang_tujuan_id);
                    })->orWhere('nip', function ($sub) use ($appointment) {
                        $sub->select('nip')->from('pegawais')->where('id', $appointment->pegawai_id);
                    });
                }
                if (!empty($appointment->bidang_tujuan_id)) {
                    $q->orWhere('bidang_id', $appointment->bidang_tujuan_id);
                }
                $q->orWhereHas('roles', function ($r) {
                    $r->whereIn('name', ['Super Admin', 'Resepsionis']);
                });
            })
            ->whereNotNull('fcm_token')
            ->get();

        return self::sendToUsers($targetUsers, $title, $body, [
            'type' => 'janji_temu_baru',
            'appointment_id' => (string)$appointment->id,
            'nomor_tiket' => (string)($appointment->nomor_tiket ?? ''),
        ]);
    }

    /**
     * Kirim via FCM Legacy HTTP API
     */
    private static function sendViaLegacy(string $serverKey, string $token, string $title, string $body, array $data = [])
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $serverKey,
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', [
                'to' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                    'sound' => 'default',
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                ],
                'data' => array_merge([
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    'title' => $title,
                    'body' => $body,
                ], $data),
                'priority' => 'high',
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("[FCM Legacy Error] " . $e->getMessage());
            return false;
        }
    }

    /**
     * Kirim via FCM HTTP v1 dengan Google Service Account
     */
    private static function sendViaHttpV1(string $serviceAccountPath, string $token, string $title, string $body, array $data = [])
    {
        try {
            $json = json_decode(file_get_contents($serviceAccountPath), true);
            $projectId = $json['project_id'] ?? 'bkpsdm-983f2';
            $accessToken = self::getGoogleAccessToken($json);

            if (!$accessToken) {
                return false;
            }

            $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post($url, [
                'message' => [
                    'token' => $token,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                    'data' => array_map('strval', array_merge([
                        'title' => $title,
                        'body' => $body,
                    ], $data)),
                    'android' => [
                        'priority' => 'high',
                        'notification' => [
                            'sound' => 'default',
                            'channel_id' => 'bkpsdm_staf_high_importance_v3',
                        ],
                    ],
                ]
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("[FCM v1 Error] " . $e->getMessage());
            return false;
        }
    }

    /**
     * Menghasilkan OAuth2 Access Token dari Google Service Account JSON
     */
    private static function getGoogleAccessToken(array $json)
    {
        $now = time();
        $header = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $payload = base64_encode(json_encode([
            'iss' => $json['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]));

        $rawSignature = '';
        openssl_sign(
            $header . '.' . $payload,
            $rawSignature,
            $json['private_key'],
            'SHA256'
        );
        $jwt = $header . '.' . $payload . '.' . base64_encode($rawSignature);

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        if ($response->successful()) {
            return $response->json()['access_token'] ?? null;
        }

        return null;
    }
}
