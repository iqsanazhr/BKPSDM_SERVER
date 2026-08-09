<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JanjiTemuStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $appointment;

    /**
     * Create a new notification instance.
     */
    public function __construct($appointment)
    {
        $this->appointment = $appointment;
        $this->simulateExternalNotification();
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
        $status = ucfirst($this->appointment->status);
        return [
            'type' => 'appointment_status',
            'appointment_id' => $this->appointment->id,
            'title' => 'Janji Temu ' . $status . ': ' . $tamu->nama,
            'message' => 'Janji temu untuk tamu ' . $tamu->nama . ' pada ' . \Carbon\Carbon::parse($this->appointment->waktu_diajukan)->format('d-m-Y H:i') . ' telah ' . $this->appointment->status . '.',
        ];
    }

    protected function simulateExternalNotification()
    {
        $tamu = $this->appointment->tamu;
        $bidang = $this->appointment->bidangTujuan;
        $logPath = storage_path('logs/notification_gateway.log');
        $logMessage = "[" . now()->toDateTimeString() . "] [GATEWAY SIMULATOR] " .
            "Mengirim NOTIFIKASI WA ke Tamu (" . $tamu->nama . " - " . $tamu->no_hp . "): " .
            "Halo " . $tamu->nama . ", janji temu Anda di BKPSDM Banjarnegara pada " . \Carbon\Carbon::parse($this->appointment->waktu_diajukan)->format('d-m-Y H:i') . " WIB telah " . strtoupper($this->appointment->status) . ".\n";
        
        @file_put_contents($logPath, $logMessage, FILE_APPEND);
    }
}
