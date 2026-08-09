<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppChannel
{
    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        if (method_exists($notification, 'toWhatsApp')) {
            $message = $notification->toWhatsApp($notifiable);
        } else {
            // Default format if toWhatsApp is not defined
            $data = $notification->toArray($notifiable);
            $message = "*" . $data['title'] . "*\n\n" . $data['message'];
        }

        // Coba metode routeNotificationForWhatsApp, jika tidak ada pakai property wa_id lalu no_hp
        $no_hp = null;
        if (method_exists($notifiable, 'routeNotificationForWhatsApp')) {
            $no_hp = $notifiable->routeNotificationForWhatsApp();
        } else {
            // PRIORITAS: wa_id (jika ditautkan) -> no_hp
            $no_hp = $notifiable->wa_id ?? $notifiable->no_hp ?? null;
        }

        if (!$no_hp) {
            return;
        }

        // Standarisasi format nomor: ganti awalan 0 menjadi 62 (HANYA JIKA BUKAN format @lid)
        if (!str_contains($no_hp, '@') && substr($no_hp, 0, 1) === '0') {
            $no_hp = '62' . substr($no_hp, 1);
        }

        // Konfigurasi endpoint (Default menggunakan format Fonnte API sebagai contoh)
        $apiUrl = env('WA_API_URL', 'https://api.fonnte.com/send');
        $apiToken = env('WA_API_TOKEN', 'dummy-token');

        try {
            $response = Http::withHeaders([
                'Authorization' => $apiToken
            ])->post($apiUrl, [
                'target' => $no_hp,
                'message' => $message,
                'countryCode' => '62',
            ]);

            $body = $response->json();
            
            // Periksa jika HTTP status gagal atau JSON response dari wa-bot mengandung status: false
            if (!$response->successful() || (isset($body['status']) && $body['status'] === false)) {
                $errorMsg = isset($body['error']) ? $body['error'] : $response->body();
                throw new \Exception("WhatsApp API Error: " . $errorMsg);
            }

            Log::info("WhatsApp API Target [{$no_hp}] Response: " . $response->body());
        } catch (\Exception $e) {
            Log::error("Failed to send WhatsApp message to [{$no_hp}]: " . $e->getMessage());
            // Lemparkan kembali exception agar ditangkap oleh Queue Laravel dan dimasukkan ke failed_jobs
            throw $e;
        }
    }
}
