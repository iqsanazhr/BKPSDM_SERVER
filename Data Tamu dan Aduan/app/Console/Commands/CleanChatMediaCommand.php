<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\KonsultasiOnline;
use App\Models\KonsultasiMessage;
use App\Models\AppSetting;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CleanChatMediaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storage:clean-chat-media {--force : Paksa eksekusi tanpa mengecek status aktif pengaturan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bersihkan berkas media gambar & video chatroom konsultasi berstatus SELESAI yang melewati batas waktu retensi.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $autoEnabled = AppSetting::getValue('chat_cleanup_auto_enabled', '0') === '1';

        if (!$autoEnabled && !$this->option('force')) {
            $this->info('Pembersihan otomatis media chat sedang non-aktif di AppSetting.');
            return 0;
        }

        $retentionDays = (int) AppSetting::getValue('chat_cleanup_retention_days', '30');
        $fileTypes = AppSetting::getValue('chat_cleanup_file_types', 'all');

        $cutoffDate = Carbon::now()->subDays($retentionDays);

        $this->info("Menjalankan pembersihan media chat (Retensi: {$retentionDays} hari, Batas: {$cutoffDate->format('Y-m-d H:i:s')})...");

        $query = KonsultasiMessage::whereNotNull('attachment_path')
            ->where('attachment_path', '!=', '')
            ->whereHas('konsultasi', function ($q) use ($cutoffDate) {
                $q->where('status', 'selesai')
                  ->where(function($sub) use ($cutoffDate) {
                      $sub->whereDate('closed_at', '<=', $cutoffDate)
                          ->orWhereDate('updated_at', '<=', $cutoffDate);
                  });
            });

        $messages = $query->get();
        $disk = Storage::disk('public');

        $deletedCount = 0;
        $freedBytes = 0;

        foreach ($messages as $msg) {
            $path = $msg->attachment_path;
            $type = strtolower($msg->attachment_type ?? pathinfo($path, PATHINFO_EXTENSION));

            // Check file type filter
            if ($fileTypes === 'video_only' && !in_array($type, ['mp4', 'mkv', 'avi', 'mov', 'webm', 'video'])) {
                continue;
            }
            if ($fileTypes === 'image_video' && !in_array($type, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'image', 'mp4', 'mkv', 'avi', 'mov', 'webm', 'video'])) {
                continue;
            }

            $fileSize = 0;
            if ($disk->exists($path)) {
                $fileSize = $disk->size($path);
                $disk->delete($path);
            } elseif (file_exists(public_path('storage/' . ltrim($path, '/')))) {
                $fileSize = filesize(public_path('storage/' . ltrim($path, '/')));
                @unlink(public_path('storage/' . ltrim($path, '/')));
            }

            $deletedCount++;
            $freedBytes += $fileSize;

            $msg->update([
                'attachment_path' => null,
                'attachment_type' => null,
                'message' => $msg->message ? $msg->message . ' [Lampiran media telah dibersihkan oleh sistem]' : '[Lampiran media telah dibersihkan oleh sistem]',
            ]);
        }

        $freedMb = round($freedBytes / 1048576, 2);

        $this->info("SELESAI! {$deletedCount} berkas media berhasil dihapus, {$freedMb} MB ruang penyimpanan berhasil dihemat.");

        return 0;
    }
}
