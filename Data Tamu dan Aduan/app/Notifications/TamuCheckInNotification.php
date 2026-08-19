<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TamuCheckInNotification extends Notification implements ShouldQueue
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
        return ['database', \App\Channels\WhatsAppChannel::class, \App\Channels\FcmChannel::class];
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
            'title' => 'Tamu Telah Tiba: ' . $tamu->nama,
            'message' => 'Tamu ' . $tamu->nama . ' telah tiba di lobi (Check-in) dan sedang menunggu atau menuju ruangan Anda.',
        ];
    }
}
