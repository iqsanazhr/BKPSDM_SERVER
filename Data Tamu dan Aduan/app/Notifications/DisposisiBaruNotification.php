<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DisposisiBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $disposisi;

    /**
     * Create a new notification instance.
     */
    public function __construct($disposisi)
    {
        $this->disposisi = $disposisi;
        
        // Simulasi notifikasi eksternal (WhatsApp/Email)
        $this->simulateExternalNotification();
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $pengaduan = $this->disposisi->pengaduan;
        return [
            'type' => 'disposisi',
            'pengaduan_id' => $pengaduan->id,
            'nomor_tiket' => $pengaduan->nomor_tiket,
            'pelapor_nama' => $pengaduan->pelapor_nama,
            'catatan' => $this->disposisi->catatan,
            'title' => 'Disposisi Baru: ' . $pengaduan->nomor_tiket,
            'message' => 'Aduan dari ' . $pengaduan->pelapor_nama . ' didisposisikan ke bidang Anda dengan catatan: ' . $this->disposisi->catatan,
        ];
    }

    protected function simulateExternalNotification()
    {
        $pengaduan = $this->disposisi->pengaduan;
        $keBidang = $this->disposisi->keBidang;
        $logPath = storage_path('logs/notification_gateway.log');
        $logMessage = "[" . now()->toDateTimeString() . "] [GATEWAY SIMULATOR] " .
            "Mengirim NOTIFIKASI WA ke Admin Bidang (" . ($keBidang->nama_bidang ?? 'Umum') . "): " .
            "Ada disposisi pengaduan baru! Tiket: " . $pengaduan->nomor_tiket . ", Catatan: " . $this->disposisi->catatan . "\n";
        
        @file_put_contents($logPath, $logMessage, FILE_APPEND);
    }
}
