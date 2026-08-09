<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TamuCheckOutNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $kunjungan;

    /**
     * Create a new notification instance.
     */
    public function __construct($kunjungan)
    {
        $this->kunjungan = $kunjungan;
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
        $tamu = $this->kunjungan->tamu;
        return [
            'type' => 'kunjungan',
            'kunjungan_id' => $this->kunjungan->id,
            'title' => 'Tamu Selesai (Check-out): ' . $tamu->nama,
            'message' => 'Tamu atas nama *' . $tamu->nama . '* telah menyelesaikan kunjungannya (Check-out) dan telah meninggalkan lobi/ruangan.',
        ];
    }
}
