<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KonsultasiOnline;
use App\Models\KonsultasiMessage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class StaffKonsultasiController extends Controller
{
    /**
     * Workspace Staff - Daftar Konsultasi untuk Staff yang sedang login
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $scope = $request->query('scope', 'my'); // Default ke 'my' (Tugas Saya) agar fokus
        
        $query = KonsultasiOnline::with(['asn', 'kategori', 'bidang', 'staff', 'messages' => function($q) {
            $q->latest();
        }]);

        // Filter Scope Hirarki Hak Akses:
        if ($scope === 'my') {
            // Khusus tiket yang ditangani oleh user yang sedang login atau default kategori
            $query->where(function($q) use ($user) {
                $q->where('staff_id', $user->id)
                  ->orWhere(function($sub) use ($user) {
                      $sub->whereNull('staff_id')
                          ->whereHas('kategori', function($k) use ($user) {
                              $k->where('default_staff_id', $user->id);
                          });
                  });
            });
        } elseif ($scope === 'bidang') {
            // Semua tiket di bidang user (untuk Admin Bidang & Super Admin)
            if ($user->bidang_id) {
                $query->where('bidang_id', $user->bidang_id);
            }
        } elseif ($scope === 'all' && ($user->hasRole('Super Admin') || $user->hasRole('Kepala BKPSDM'))) {
            // Semua bidang
        } else {
            // Fallback
            if ($user->hasRole('Super Admin') || $user->hasRole('Kepala BKPSDM')) {
                // Semua
            } elseif ($user->hasRole('Admin Bidang')) {
                $query->where('bidang_id', $user->bidang_id);
            } else {
                $query->where('staff_id', $user->id);
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $konsultasis = $query->latest()->paginate(15)->withQueryString();

        // Hitung counter untuk Scope Tabs
        $myCount = KonsultasiOnline::where('staff_id', $user->id)->count();
        $bidangCount = $user->bidang_id ? KonsultasiOnline::where('bidang_id', $user->bidang_id)->count() : 0;
        $allCount = ($user->hasRole('Super Admin') || $user->hasRole('Kepala BKPSDM')) ? KonsultasiOnline::count() : 0;

        return view('staff.konsultasi.index', compact('konsultasis', 'scope', 'myCount', 'bidangCount', 'allCount'));
    }

    /**
     * Workspace Staff - Detail & Live Chat Room
     */
    public function show(KonsultasiOnline $konsultasi)
    {
        $user = Auth::user();

        // Otorisasi Hak Akses (Role Check per Staf vs Admin Bidang)
        if (!$user->hasRole('Super Admin') && !$user->hasRole('Kepala BKPSDM')) {
            if ($user->hasRole('Admin Bidang')) {
                if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                    return redirect()->route('staff.konsultasi.index')->with('error', 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka permohonan konsultasi milik Bidang lain.');
                }
            } else {
                // Staf biasa boleh melihat jika:
                // 1. Sedang ditugaskan padanya (staff_id == user->id)
                // 2. ATAU merupakan default staff kategorinya
                // 3. ATAU tiket tersebut berstatus 'transferred' dan staf ini pernah mengirim pesan di riwayat chat (Histori Dialihkan)
                $isDefaultStaff = $konsultasi->kategori && $konsultasi->kategori->default_staff_id == $user->id;
                $hasMessageHistory = $konsultasi->messages()->where('sender_id', $user->id)->exists();

                if ($konsultasi->staff_id !== $user->id && !$isDefaultStaff && !$hasMessageHistory) {
                    return redirect()->route('staff.konsultasi.index')->with('error', 'Akses Ditolak: Anda tidak memiliki wewenang membuka permohonan ini.');
                }
            }
        }

        // Klaim staf jika belum ada staf penanggung jawab (hanya jika dari bidang yang sesuai)
        if (!$konsultasi->staff_id) {
            if ($user->hasRole('Super Admin') || !$konsultasi->bidang_id || $konsultasi->bidang_id == $user->bidang_id) {
                $konsultasi->update([
                    'staff_id' => $user->id,
                    'bidang_id' => $konsultasi->bidang_id ?? $user->bidang_id,
                    'status' => $konsultasi->status === 'submitted' ? 'in_chat' : $konsultasi->status
                ]);
            }
        }

        // Tandai pesan ASN sebagai sudah dibaca
        KonsultasiMessage::where('konsultasi_id', $konsultasi->id)
            ->where('sender_type', 'asn')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Jika dibuka oleh Staf lama (Staf A yang telah mengalihkan tiket ke Staf B),
        // filter pesan hanya sampai pada pesan pengalihan sistem agar pesan baru dari Staf B / ASN tidak bocor
        if ($konsultasi->staff_id !== $user->id && !$user->hasRole('Super Admin') && !$user->hasRole('Kepala BKPSDM') && !$user->hasRole('Admin Bidang')) {
            $transferMsg = $konsultasi->messages()->where('message', 'like', '%PENANGANAN KONSULTASI DIALIHKAN%')->first();
            if ($transferMsg) {
                $messages = $konsultasi->messages()->where('id', '<=', $transferMsg->id)->with('sender')->oldest()->get();
            } else {
                $messages = $konsultasi->messages()->with('sender')->oldest()->get();
            }
        } else {
            $messages = $konsultasi->messages()->with('sender')->oldest()->get();
        }

        $allStaff = User::where('is_active', true)->where('id', '!=', Auth::id())->with('bidang')->get();

        return view('staff.konsultasi.chat_room', compact('konsultasi', 'messages', 'allStaff'));
    }

    /**
     * Alihkan Penanganan Konsultasi ke Staf Lain
     */
    public function transfer(Request $request, KonsultasiOnline $konsultasi)
    {
        $user = Auth::user();

        if (!$user->hasRole('Super Admin')) {
            if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }
        }

        $request->validate([
            'target_staff_id' => 'required|exists:users,id',
        ]);

        $oldStaffName = $user->name;
        $newStaff = User::with('bidang')->findOrFail($request->target_staff_id);

        $konsultasi->update([
            'staff_id' => $newStaff->id,
            'bidang_id' => $newStaff->bidang_id ?? $konsultasi->bidang_id,
            'status' => 'transferred',
        ]);

        // Buat pesan sistem pada riwayat chat
        $transferText = "🔄 *PENANGANAN KONSULTASI DIALIHKAN*\nPenanganan konsultasi ini telah dialihkan dari *" . $oldStaffName . "* ke *" . $newStaff->name . "* (" . ($newStaff->bidang->nama_bidang ?? 'Staf BKPSDM') . ").";

        KonsultasiMessage::create([
            'konsultasi_id' => $konsultasi->id,
            'sender_id' => $user->id,
            'sender_type' => 'staff',
            'message' => $transferText,
        ]);

        // Kirim notifikasi WA ke Staf Baru
        if ($newStaff->no_hp) {
            try {
                $targetPhone = preg_replace('/[^0-9]/', '', $newStaff->no_hp);
                if (str_starts_with($targetPhone, '0')) {
                    $targetPhone = '62' . substr($targetPhone, 1);
                }

                $baseUrl = rtrim(config('services.wa_bot.url', 'http://127.0.0.1:3000'), '/');
                $waUrl = "{$baseUrl}/send";
                $waText = "🔔 *PENGALIHAN KONSULTASI BARU*\n\n" .
                    "Yth. " . $newStaff->name . ",\n" .
                    "Penanganan permohonan konsultasi *" . $konsultasi->kode_tiket . "* (" . $konsultasi->judul . ") telah dialihkan kepada Anda oleh " . $oldStaffName . ".\n\n" .
                    "Mohon segera ditindaklanjuti melalui Dashboard Admin.";

                Http::timeout(8)->post($waUrl, [
                    'target' => $targetPhone,
                    'message' => $waText,
                ]);
            } catch (\Exception $e) {
                \Log::warning("Gagal kirim WA pengalihan: " . $e->getMessage());
            }
        }


        return redirect()->route('staff.konsultasi.index')->with('success', 'Penanganan konsultasi berhasil dialihkan ke ' . $newStaff->name . '.');
    }

    /**
     * Polling AJAX Messages
     */
    public function getMessages(KonsultasiOnline $konsultasi)
    {
        $user = Auth::user();

        // Otorisasi Polling per Bidang & Penanggung Jawab
        if (!$user->hasRole('Super Admin') && !$user->hasRole('Kepala BKPSDM')) {
            if ($user->hasRole('Admin Bidang')) {
                if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                    return response()->json(['status' => false, 'error' => 'Akses ditolak.'], 403);
                }
            } else {
                if ($konsultasi->staff_id !== $user->id) {
                    return response()->json(['status' => false, 'error' => 'Akses ditolak: Permohonan telah dialihkan.'], 403);
                }
            }
        }

        KonsultasiMessage::where('konsultasi_id', $konsultasi->id)
            ->where('sender_type', 'asn')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $konsultasi->messages()->with('sender')->oldest()->get();
        
        return response()->json([
            'status' => true,
            'messages' => $messages,
            'konsultasi_status' => $konsultasi->status,
        ]);
    }

    /**
     * Kirim Pesan dari Staff ke ASN
     */
    public function sendMessage(Request $request, KonsultasiOnline $konsultasi)
    {
        $user = Auth::user();

        // Otorisasi Pengiriman Pesan
        if (!$user->hasRole('Super Admin')) {
            if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['status' => false, 'error' => 'Akses ditolak untuk bidang ini.'], 403);
                }
                return redirect()->back()->with('error', 'Akses ditolak.');
            }
        }

        $request->validate([
            'message' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpeg,jpg,png,webp,mp4,webm,pdf,doc,docx|max:51200',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|mimes:jpeg,jpg,png,webp,mp4,webm,pdf,doc,docx|max:51200',
        ]);

        $hasAttachments = $request->hasFile('attachment') || $request->hasFile('attachments');
        if (!$request->filled('message') && !$hasAttachments) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => false, 'error' => 'Pesan atau lampiran tidak boleh kosong'], 422);
            }
            return redirect()->back()->with('error', 'Pesan atau lampiran tidak boleh kosong.');
        }

        $disk = (env('AWS_ACCESS_KEY_ID') || env('AWS_ENDPOINT') || config('filesystems.default') === 's3') ? 's3' : config('filesystems.default', 'public');

        $files = [];
        if ($request->hasFile('attachments')) {
            $files = $request->file('attachments');
        } elseif ($request->hasFile('attachment')) {
            $files = [$request->file('attachment')];
        }

        $createdMessages = [];
        $textMessage = $request->message;

        if (!empty($files)) {
            foreach ($files as $index => $file) {
                $mime = $file->getMimeType();
                if (str_contains($mime, 'image')) {
                    $attachmentType = 'image';
                } elseif (str_contains($mime, 'video')) {
                    $attachmentType = 'video';
                } else {
                    $attachmentType = 'document';
                }
                $path = $file->store('layanan_online/attachments', $disk);

                // Taruh teks pesan pada item pertama
                $msgText = ($index === 0) ? $textMessage : null;

                $createdMessages[] = KonsultasiMessage::create([
                    'konsultasi_id' => $konsultasi->id,
                    'sender_id' => Auth::id(),
                    'sender_type' => 'staff',
                    'message' => $msgText,
                    'attachment_path' => $path,
                    'attachment_type' => $attachmentType,
                ]);
            }
        } elseif ($request->filled('message')) {
            $createdMessages[] = KonsultasiMessage::create([
                'konsultasi_id' => $konsultasi->id,
                'sender_id' => Auth::id(),
                'sender_type' => 'staff',
                'message' => $textMessage,
                'attachment_path' => null,
                'attachment_type' => null,
            ]);
        }

        if ($konsultasi->status === 'submitted' || $konsultasi->status === 'transferred') {
            $konsultasi->update(['status' => 'in_chat']);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => true,
                'messages' => $createdMessages,
            ]);
        }

        return redirect()->back()->with('success', 'Pesan berhasil terkirim.');
    }

    /**
     * Atur Penanganan / Jadwal (Tatap Muka atau GMeet)
     */
    public function setSchedule(Request $request, KonsultasiOnline $konsultasi)
    {
        $user = Auth::user();

        if (!$user->hasRole('Super Admin')) {
            if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }
        }

        $request->validate([
            'metode_penanganan' => 'required|in:tatap_muka,gmeet,chat_only',
            'jadwal_pertemuan' => 'required_if:metode_penanganan,tatap_muka,gmeet|nullable|date',
            'link_gmeet' => 'required_if:metode_penanganan,gmeet|nullable|url',
            'catatan_staff' => 'nullable|string',
        ]);

        $newStatus = match ($request->metode_penanganan) {
            'tatap_muka' => 'scheduled_office',
            'gmeet' => 'scheduled_gmeet',
            default => 'in_chat',
        };

        $konsultasi->update([
            'metode_penanganan' => $request->metode_penanganan,
            'jadwal_pertemuan' => $request->jadwal_pertemuan,
            'link_gmeet' => $request->link_gmeet,
            'catatan_staff' => $request->catatan_staff,
            'status' => $newStatus,
        ]);

        // Buat otomatis pesan konfirmasi jadwal di chat
        $scheduleText = "📅 *INFORMASI PENANGANAN KONSULTASI*\n";
        if ($request->metode_penanganan === 'tatap_muka') {
            $scheduleText .= "Silakan datang langsung ke Kantor BKPSDM pada:\n" .
                "• Tanggal & Jam: " . date('d-m-Y H:i', strtotime($request->jadwal_pertemuan)) . " WIB\n" .
                "• Catatan: " . ($request->catatan_staff ?? 'Membawa berkas kelengkapan.');
        } elseif ($request->metode_penanganan === 'gmeet') {
            $scheduleText .= "Konsultasi akan dilaksanakan secara Online via Google Meet:\n" .
                "• Tanggal & Jam: " . date('d-m-Y H:i', strtotime($request->jadwal_pertemuan)) . " WIB\n" .
                "• Link Google Meet: " . $request->link_gmeet . "\n" .
                "• Catatan: " . ($request->catatan_staff ?? 'Mohon hadir 5 menit sebelum jadwal.');
        }

        KonsultasiMessage::create([
            'konsultasi_id' => $konsultasi->id,
            'sender_id' => Auth::id(),
            'sender_type' => 'staff',
            'message' => $scheduleText,
        ]);

        return redirect()->back()->with('success', 'Jadwal dan metode penanganan berhasil diperbarui.');
    }

    /**
     * Tutup / Selesaikan Konsultasi
     */
    public function closeKonsultasi(Request $request, KonsultasiOnline $konsultasi)
    {
        $user = Auth::user();

        if (!$user->hasRole('Super Admin')) {
            if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }
        }

        $request->validate([
            'catatan_staff' => 'nullable|string',
        ]);

        $konsultasi->update([
            'status' => 'closed',
            'closed_at' => now(),
            'catatan_staff' => $request->catatan_staff ?? $konsultasi->catatan_staff,
        ]);

        KonsultasiMessage::create([
            'konsultasi_id' => $konsultasi->id,
            'sender_id' => Auth::id(),
            'sender_type' => 'staff',
            'message' => "✅ *KONSULTASI TELAH SELESAI*\nTerima kasih telah menggunakan Layanan Online BKPSDM. Mohon kesediaannya untuk mengisi survei kepuasan layanan kami.",
        ]);

        return redirect()->back()->with('success', 'Konsultasi berhasil ditutup dan diselesaikan.');
    }

    /**
     * Helper Notifikasi WA Bot
     */
    public static function notifyStaffViaWa(KonsultasiOnline $konsultasi)
    {
        try {
            $staff = $konsultasi->staff;
            if (!$staff || !$staff->no_hp) return;

            $baseUrl = rtrim(config('services.wa_bot.url', 'http://127.0.0.1:3000'), '/');
            $waUrl = "{$baseUrl}/send";

            $message = "🔔 *LAYANAN ONLINE BKPSDM - TIKET BARU*\n\n" .
                "Halo " . $staff->name . ",\n" .
                "Terdapat permohonan konsultasi baru:\n" .
                "• Kode Tiket: *" . $konsultasi->kode_tiket . "*\n" .
                "• Judul: " . $konsultasi->judul . "\n" .
                "• Kategori: " . ($konsultasi->kategori?->nama_kategori ?? '-') . "\n\n" .
                "Silakan buka Dashboard Admin BKPSDM untuk merespon.";

            Http::timeout(3)->post($waUrl, [
                'target' => $staff->no_hp,
                'message' => $message,
            ]);
        } catch (\Exception $e) {
            \Log::warning("Gagal mengirim WA notif ke staff: " . $e->getMessage());
        }
    }
}
