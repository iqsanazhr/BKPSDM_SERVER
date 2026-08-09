<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TindakLanjutSelesaiNotification extends Notification implements ShouldQueue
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
            'type' => 'pengaduan_selesai',
            'pengaduan_id' => $this->pengaduan->id,
            'title' => 'Tindak Lanjut Selesai: ' . $this->pengaduan->nomor_tiket,
            'message' => 'Pegawai telah selesai menindaklanjuti pengaduan ' . $this->pengaduan->nomor_tiket . '. Status aduan sekarang: ' . ucfirst($this->pengaduan->status) . '.',
        ];
    }
}
