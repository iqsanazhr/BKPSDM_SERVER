<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Appointment;
use App\Channels\WhatsAppChannel;
use Carbon\Carbon;

class JanjiTemuRescheduleNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $appointment;
    protected $waktuLama;
    protected $waktuBaru;

    /**
     * Create a new notification instance.
     */
    public function __construct(Appointment $appointment, Carbon $waktuLama, Carbon $waktuBaru)
    {
        $this->appointment = $appointment;
        $this->waktuLama = $waktuLama;
        $this->waktuBaru = $waktuBaru;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [WhatsAppChannel::class];
    }

    public function toWhatsApp($notifiable)
    {
        $tamu = $this->appointment->tamu->nama;
        $tiket = $this->appointment->nomor_tiket;
        
        $lama = $this->waktuLama->isoFormat('dddd, D MMMM YYYY - HH:mm') . ' WIB';
        $baru = $this->waktuBaru->isoFormat('dddd, D MMMM YYYY - HH:mm') . ' WIB';

        $message = "*PERUBAHAN JADWAL KONSULTASI* 🕒\n\n";
        $message .= "Halo *{$tamu}*,\n";
        $message .= "Menginformasikan bahwa jadwal konsultasi Anda dengan nomor tiket *{$tiket}* telah dijadwalkan ulang.\n\n";
        $message .= "🗓 *Jadwal Lama:* {$lama}\n";
        $message .= "✅ *Jadwal Baru:* {$baru}\n\n";
        $message .= "Mohon datang tepat waktu sesuai dengan jadwal yang baru.\n\n";
        $message .= "Terima kasih,\n*Admin BKPSDM*";

        return $message;
    }
}
