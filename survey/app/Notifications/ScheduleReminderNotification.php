<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Channels\WhatsAppChannel;
use Carbon\Carbon;

class ScheduleReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $appointments;
    protected $periodTitle;

    /**
     * Create a new notification instance.
     */
    public function __construct($appointments, $periodTitle)
    {
        $this->appointments = $appointments;
        $this->periodTitle = $periodTitle;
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

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $lines = [];
        $lines[] = "*REKAP JADWAL TEMU (" . $this->periodTitle . ")*";
        $lines[] = "Berikut adalah daftar antrean tamu Anda yang telah disetujui:\n";
        
        $i = 1;
        Carbon::setLocale('id'); // Bahasa Indonesia
        foreach ($this->appointments as $appt) {
            $waktu = Carbon::parse($appt->waktu_diajukan)->translatedFormat('l, d M Y - H:i');
            $tamu = $appt->tamu->nama;
            $keperluan = $appt->keperluan;
            $lines[] = "{$i}. [{$waktu} WIB] {$tamu} - {$keperluan}";
            $i++;
        }
        
        $lines[] = "\nMohon persiapkan diri Anda untuk menyambut tamu sesuai jadwal.";
        
        return [
            'title' => 'Rekap Jadwal Temu',
            'message' => implode("\n", $lines)
        ];
    }
}
