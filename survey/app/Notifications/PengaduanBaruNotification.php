<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PengaduanBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $pengaduan;

    /**
     * Create a new notification instance.
     */
    public function __construct($pengaduan)
    {
        $this->pengaduan = $pengaduan;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', \App\Channels\WhatsAppChannel::class];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'pengaduan',
            'pengaduan_id' => $this->pengaduan->id,
            'title' => 'Pengaduan Baru: ' . $this->pengaduan->nomor_tiket,
            'message' => 'Ada pengaduan baru dari ' . $this->pengaduan->pelapor_nama . ' untuk bidang Anda. Harap segera lakukan disposisi.',
        ];
    }
}
