<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KonsultasiOnline;
use App\Models\KonsultasiMessage;
use App\Models\AppSetting;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ChatStorageAdminController extends Controller
{
    public function index(Request $request)
    {
        // 1. Fetch Auto-Cleanup Settings from AppSetting
        $autoEnabled = AppSetting::getValue('chat_cleanup_auto_enabled', '0') === '1';
        $retentionDays = (int) AppSetting::getValue('chat_cleanup_retention_days', '30');
        $fileTypes = AppSetting::getValue('chat_cleanup_file_types', 'all');

        // 2. Query Messages with Attachments from Completed Consultations ('selesai')
        $query = KonsultasiMessage::whereNotNull('attachment_path')
            ->where('attachment_path', '!=', '')
            ->whereHas('konsultasi', function ($q) {
                $q->whereIn('status', ['closed', 'selesai', 'completed']);
            });

        $completedMessages = $query->with('konsultasi')->get();

        // 3. Compute Attachment Stats
        $disk = Storage::disk('public');
        $totalFiles = 0;
        $totalBytes = 0;
        $imageFiles = 0;
        $imageBytes = 0;
        $videoFiles = 0;
        $videoBytes = 0;
        $otherFiles = 0;
        $otherBytes = 0;

        foreach ($completedMessages as $msg) {
            $path = $msg->attachment_path;
            $size = 0;

            if ($disk->exists($path)) {
                $size = $disk->size($path);
            } elseif (file_exists(public_path('storage/' . ltrim($path, '/')))) {
                $size = filesize(public_path('storage/' . ltrim($path, '/')));
            }

            $type = strtolower($msg->attachment_type ?? pathinfo($path, PATHINFO_EXTENSION));

            $totalFiles++;
            $totalBytes += $size;

            if (in_array($type, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'image'])) {
                $imageFiles++;
                $imageBytes += $size;
            } elseif (in_array($type, ['mp4', 'mkv', 'avi', 'mov', 'webm', 'video'])) {
                $videoFiles++;
                $videoBytes += $size;
            } else {
                $otherFiles++;
                $otherBytes += $size;
            }
        }

        // 4. Compute Cleanable Items Older than Selected Retention Period
        $cutoffDate = Carbon::now()->subDays($retentionDays);
        $cleanableQuery = KonsultasiMessage::whereNotNull('attachment_path')
            ->where('attachment_path', '!=', '')
            ->whereHas('konsultasi', function ($q) use ($cutoffDate) {
                $q->whereIn('status', ['closed', 'selesai', 'completed'])
                  ->where(function($sub) use ($cutoffDate) {
                      $sub->whereDate('closed_at', '<=', $cutoffDate)
                          ->orWhereDate('updated_at', '<=', $cutoffDate);
                  });
            });

        $cleanableMessages = $cleanableQuery->get();
        $cleanableCount = 0;
        $cleanableBytes = 0;

        foreach ($cleanableMessages as $msg) {
            $path = $msg->attachment_path;
            $size = 0;
            if ($disk->exists($path)) {
                $size = $disk->size($path);
            } elseif (file_exists(public_path('storage/' . ltrim($path, '/')))) {
                $size = filesize(public_path('storage/' . ltrim($path, '/')));
            }
            $cleanableCount++;
            $cleanableBytes += $size;
        }

        // 5. Recent Completed Tickets List with Attachments
        $recentTickets = KonsultasiOnline::whereIn('status', ['closed', 'selesai', 'completed'])
            ->whereHas('messages', function ($q) {
                $q->whereNotNull('attachment_path')->where('attachment_path', '!=', '');
            })
            ->withCount(['messages as media_count' => function ($q) {
                $q->whereNotNull('attachment_path')->where('attachment_path', '!=', '');
            }])
            ->latest()
            ->take(15)
            ->get();

        return view('admin.chat_storage.index', compact(
            'autoEnabled',
            'retentionDays',
            'fileTypes',
            'totalFiles',
            'totalBytes',
            'imageFiles',
            'imageBytes',
            'videoFiles',
            'videoBytes',
            'otherFiles',
            'otherBytes',
            'cleanableCount',
            'cleanableBytes',
            'recentTickets'
        ));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'chat_cleanup_retention_days' => 'required|integer|in:7,14,30,90,180,365',
            'chat_cleanup_file_types' => 'required|in:all,image_video,video_only',
        ]);

        AppSetting::setValue('chat_cleanup_auto_enabled', $request->has('chat_cleanup_auto_enabled') ? '1' : '0');
        AppSetting::setValue('chat_cleanup_retention_days', $request->input('chat_cleanup_retention_days'));
        AppSetting::setValue('chat_cleanup_file_types', $request->input('chat_cleanup_file_types'));

        return redirect()->back()->with('success', 'Pengaturan pembersihan otomatis media chat berhasil diperbarui.');
    }

    public function manualClean(Request $request)
    {
        $request->validate([
            'scope' => 'required|in:retention_only,all_completed',
            'retention_days' => 'nullable|integer',
            'file_types' => 'nullable|in:all,image_video,video_only',
        ]);

        $scope = $request->input('scope', 'retention_only');
        $retentionDays = (int) $request->input('retention_days', 30);
        $fileTypes = $request->input('file_types', 'all');

        $query = KonsultasiMessage::whereNotNull('attachment_path')
            ->where('attachment_path', '!=', '')
            ->whereHas('konsultasi', function ($q) use ($scope, $retentionDays) {
                $q->whereIn('status', ['closed', 'selesai', 'completed']);
                if ($scope === 'retention_only') {
                    $cutoff = Carbon::now()->subDays($retentionDays);
                    $q->where(function($sub) use ($cutoff) {
                        $sub->whereDate('closed_at', '<=', $cutoff)
                            ->orWhereDate('updated_at', '<=', $cutoff);
                    });
                }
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
                'message' => $msg->message ? $msg->message . ' [Lampiran media telah dibersihkan]' : '[Lampiran media telah dibersihkan]',
            ]);
        }

        $freedMb = round($freedBytes / 1048576, 2);

        return redirect()->back()->with('success', "Pembersihan berhasil! {$deletedCount} berkas media telah dihapus dan {$freedMb} MB ruang penyimpanan telah dihemat.");
    }
}
