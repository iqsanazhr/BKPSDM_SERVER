<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $appointment;

    /**
     * Create a new notification instance.
     */
    public function __construct($appointment)
    {
        $this->appointment = $appointment;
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
        $tamu = $this->appointment->tamu;
        $waktu = \Carbon\Carbon::parse($this->appointment->waktu_diajukan)->format('d-m-Y H:i');
        
        return [
            'type' => 'appointment',
            'appointment_id' => $this->appointment->id,
            'title' => 'Jadwal Temu Baru: ' . $tamu->nama,
            'message' => 'Terdapat pendaftaran Jadwal Temu baru untuk Anda.' . "\n\n" .
                         '*Tamu:* ' . $tamu->nama . "\n" .
                         '*Waktu:* ' . $waktu . ' WIB' . "\n" .
                         '*Keperluan:* ' . $this->appointment->keperluan . "\n\n" .
                         'Jadwal ini telah masuk ke dalam antrean (Disetujui).',
        ];
    }
}
