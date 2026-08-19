<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Tamu;
use App\Models\Bidang;
use App\Models\Pegawai;
use App\Models\Appointment;
use App\Models\Kunjungan;
use App\Models\Pengaduan;
use App\Models\KategoriPengaduan;
use App\Models\KonsultasiOnline;
use App\Models\KonsultasiMessage;

class StaffApiController extends Controller
{
    /**
     * Staf Login (NIP / Email / Username & Password)
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($request->login);

        $user = User::where('email', $loginInput)
            ->orWhere('username', $loginInput)
            ->orWhere('nip', $loginInput)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'NIP/Email atau kata sandi tidak sesuai.',
            ], 401);
        }

        if (isset($user->is_active) && !$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Staf Anda sedang tidak aktif. Hubungi Administrator.',
            ], 403);
        }

        $token = $user->createToken('staff_mobile_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'nip' => $user->nip,
                'bidang_id' => $user->bidang_id,
                'bidang_name' => $user->bidang->nama_bidang ?? 'Semua Bidang',
                'roles' => $user->getRoleNames(),
                'is_super_admin' => $user->hasRole('Super Admin'),
            ],
        ]);
    }

    /**
     * Get Authenticated Profile
     */
    public function me(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'nip' => $user->nip,
                'bidang_id' => $user->bidang_id,
                'bidang_name' => $user->bidang->nama_bidang ?? 'Semua Bidang',
                'roles' => $user->getRoleNames(),
                'is_super_admin' => $user->hasRole('Super Admin'),
            ]
        ]);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Berhasil keluar dari akun.',
        ]);
    }

    /**
     * Update FCM Token untuk Push Notifikasi Firebase
     */
    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user();
        $user->update(['fcm_token' => $request->fcm_token]);

        return response()->json([
            'success' => true,
            'message' => 'FCM Token berhasil diperbarui.',
        ]);
    }

    /**
     * Dashboard Statistics
     */
    public function getDashboardStats(Request $request)
    {
        $user = $request->user();
        $isGlobalRole = $user->hasRole('Super Admin') || $user->hasRole('Resepsionis');
        $todayStr = \Carbon\Carbon::today()->toDateString();

        // Buku Tamu Digital Hari Ini (Hitung Kunjungan Fisik Berdasarkan waktu_checkin Hari Ini)
        $kunjunganHariIniQuery = \App\Models\Kunjungan::query()
            ->whereDate('waktu_checkin', $todayStr);

        if (!$isGlobalRole) {
            if ($user->hasRole('Admin Bidang') && $user->bidang_id) {
                $kunjunganHariIniQuery->where('bidang_tujuan_id', $user->bidang_id);
            } elseif ($user->hasRole('Pegawai')) {
                $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                if ($pegawai) {
                    $kunjunganHariIniQuery->where('pegawai_id', $pegawai->id);
                } else {
                    $kunjunganHariIniQuery->where('id', 0);
                }
            }
        }

        $tamuHariIni = $kunjunganHariIniQuery->count();
        $totalTamu = Tamu::count();

        $konsultasiQuery = KonsultasiOnline::query();
        if ($user->hasRole('Super Admin') || $user->hasRole('Kepala BKPSDM') || $user->hasRole('Resepsionis')) {
            // Super Admin/Kepala BKPSDM/Resepsionis melihat semua
        } elseif ($user->hasRole('Admin Bidang')) {
            $konsultasiQuery->where(function($q) use ($user) {
                $q->where('bidang_id', $user->bidang_id)
                  ->orWhere('staff_id', $user->id);
            });
        } elseif ($user->hasRole('Pegawai')) {
            $konsultasiQuery->where(function($q) use ($user) {
                $q->where('staff_id', $user->id)
                  ->orWhere(function($sub) use ($user) {
                      $sub->whereNull('staff_id')
                          ->whereHas('kategori', function($k) use ($user) {
                              $k->where('default_staff_id', $user->id);
                          });
                  });
            });
        }

        $stats = [
            'tamu_hari_ini' => $tamuHariIni,
            'total_tamu' => $totalTamu,
            'konsultasi_submitted' => (clone $konsultasiQuery)->where('status', 'submitted')->count(),
            'konsultasi_in_chat' => (clone $konsultasiQuery)->where('status', 'in_chat')->count(),
            'konsultasi_scheduled' => (clone $konsultasiQuery)->whereIn('status', ['scheduled_gmeet', 'scheduled_office'])->count(),
            'konsultasi_transferred' => (clone $konsultasiQuery)->where('status', 'transferred')->count(),
            'konsultasi_closed' => (clone $konsultasiQuery)->where('status', 'closed')->count(),
            'total_konsultasi' => (clone $konsultasiQuery)->count(),
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }

    /**
     * List Buku Tamu Digital (Janji Temu / Kunjungan / Aduan)
     */
    public function getTamu(Request $request)
    {
        $search = $request->query('search');
        $filter = $request->query('filter', 'today'); // 'today', 'terlewat', 'all'
        $user = $request->user();
        $isGlobalRole = $user->hasRole('Super Admin') || $user->hasRole('Resepsionis');

        $query = \App\Models\Appointment::with(['tamu', 'bidangTujuan', 'pegawai'])->orderBy('waktu_diajukan', 'desc');

        if ($user->hasRole('Admin Bidang') && $user->bidang_id) {
            $query->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $query->where('pegawai_id', $pegawai->id);
            } else {
                $query->where('id', 0);
            }
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('tamu', function($t) use ($search) {
                    $t->where('nama', 'like', "%{$search}%")
                      ->orWhere('instansi_opd', 'like', "%{$search}%")
                      ->orWhere('no_hp', 'like', "%{$search}%");
                })->orWhere('keperluan', 'like', "%{$search}%")
                  ->orWhere('nomor_tiket', 'like', "%{$search}%");
            });
        }

        $todayStr = \Carbon\Carbon::today()->toDateString();

        if ($filter === 'today') {
            $query->whereDate('waktu_diajukan', $todayStr)
                  ->whereIn('status', ['disetujui', 'diproses']);
        } elseif ($filter === 'terlewat') {
            $query->whereDate('waktu_diajukan', '<', $todayStr)
                  ->whereIn('status', ['pending', 'disetujui', 'diproses']);
        }

        $data = $query->get();

        // Calculate Stats Count for Badges
        $baseQuery = \App\Models\Appointment::query();
        if ($user->hasRole('Admin Bidang') && $user->bidang_id) {
            $baseQuery->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $baseQuery->where('pegawai_id', $pegawai->id);
            } else {
                $baseQuery->where('id', 0);
            }
        }

        $todayCount = (clone $baseQuery)->whereDate('waktu_diajukan', $todayStr)
            ->whereIn('status', ['disetujui', 'diproses'])->count();
        $terlewatCount = (clone $baseQuery)->whereDate('waktu_diajukan', '<', $todayStr)
            ->whereIn('status', ['pending', 'disetujui', 'diproses'])->count();
        $allCount = (clone $baseQuery)->count();

        return response()->json([
            'success' => true,
            'data' => $data,
            'stats' => [
                'today' => $todayCount,
                'terlewat' => $terlewatCount,
                'all' => $allCount,
            ]
        ]);
    }

    /**
     * List Konsultasi Online
     */
    public function getKonsultasi(Request $request)
    {
        $user = $request->user();
        $status = $request->query('status', 'all');
        $scope = $request->query('scope', 'auto'); // auto, my, bidang, all
        $search = $request->query('search');

        $query = KonsultasiOnline::with(['kategori', 'bidang', 'staff'])->latest();

        // 1. Filter Scope & Hirarki Hak Akses
        if ($scope === 'my') {
            // Khusus tiket yang ditangani user ATAU permohonan baru yang menjadi tanggung jawab default kategorinya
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
            // Khusus semua tiket dalam bidang user yang sedang login
            if ($user->bidang_id) {
                $query->where('bidang_id', $user->bidang_id);
            }
        } elseif ($scope === 'all' && ($user->hasRole('Super Admin') || $user->hasRole('Kepala BKPSDM') || $user->hasRole('Resepsionis'))) {
            // Melihat seluruh bidang (khusus pimpinan & super admin)
        } else {
            // Mode Auto (Default berdasarkan Role)
            if ($user->hasRole('Super Admin') || $user->hasRole('Kepala BKPSDM') || $user->hasRole('Resepsionis')) {
                // Super Admin / Kepala / Resepsionis melihat semua secara default
            } elseif ($user->hasRole('Admin Bidang')) {
                // Admin Bidang melihat seluruh tiket di bidangnya atau yang di-assign padanya
                $query->where(function($q) use ($user) {
                    $q->where('bidang_id', $user->bidang_id)
                      ->orWhere('staff_id', $user->id);
                });
            } elseif ($user->hasRole('Pegawai')) {
                // Pegawai / Staf biasa melihat tiket miliknya sendiri atau permohonan baru pada kategorinya
                $query->where(function($q) use ($user) {
                    $q->where('staff_id', $user->id)
                      ->orWhere(function($sub) use ($user) {
                          $sub->whereNull('staff_id')
                              ->whereHas('kategori', function($k) use ($user) {
                                  $k->where('default_staff_id', $user->id);
                              });
                      });
                });
            }
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('kode_tiket', 'like', "%{$search}%")
                  ->orWhere('nama_pemohon', 'like', "%{$search}%")
                  ->orWhere('nip_pemohon', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%");
            });
        }

        // Hitung Counter Aktual untuk Tab Badges berdasarkan Scope & Filter yang aktif
        $baseQuery = clone $query;
        $tabCounts = [
            'all' => (clone $baseQuery)->count(),
            'submitted' => (clone $baseQuery)->where('status', 'submitted')->count(),
            'in_chat' => (clone $baseQuery)->where('status', 'in_chat')->count(),
            'scheduled' => (clone $baseQuery)->whereIn('status', ['scheduled_gmeet', 'scheduled_office'])->count(),
            'transferred' => (clone $baseQuery)->where('status', 'transferred')->count(),
            'closed' => (clone $baseQuery)->where('status', 'closed')->count(),
        ];

        if ($status !== 'all') {
            if ($status === 'scheduled') {
                $query->whereIn('status', ['scheduled_gmeet', 'scheduled_office']);
            } else {
                $query->where('status', $status);
            }
        }

        $konsultasi = $query->paginate(20);

        if ($user->hasRole('Resepsionis') && !$user->hasRole('Super Admin')) {
            $konsultasi->getCollection()->transform(function ($item) {
                $item->makeHidden(['deskripsi', 'messages', 'last_message']);
                $item->deskripsi = '-';
                return $item;
            });
        }

        return response()->json([
            'success' => true,
            'data' => $konsultasi,
            'counts' => $tabCounts,
        ]);
    }

    /**
     * Get Detail Konsultasi & Messages
     */
    public function getMessages(Request $request, $id)
    {
        $user = $request->user();
        $konsultasi = KonsultasiOnline::with(['kategori', 'bidang', 'staff'])->findOrFail($id);

        if ($user->hasRole('Resepsionis') && !$user->hasRole('Super Admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Akses Ditolak: Role Resepsionis hanya diperbolehkan melihat data permohonan konsultasi, tidak dapat membaca isi pesan/chat.',
            ], 403);
        }

        if (!$user->hasRole('Super Admin') && $user->bidang_id) {
            if ($konsultasi->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses Ditolak: Permohonan milik Bidang lain.',
                ], 403);
            }
        }

        if (!$konsultasi->staff_id) {
            $konsultasi->update([
                'staff_id' => $user->id,
                'bidang_id' => $konsultasi->bidang_id ?? $user->bidang_id,
                'status' => $konsultasi->status === 'submitted' ? 'in_chat' : $konsultasi->status,
            ]);
        }

        KonsultasiMessage::where('konsultasi_id', $konsultasi->id)
            ->where('sender_type', 'asn')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Jika dibuka oleh Staf lama (Staf A yang telah mengalihkan tiket ke Staf B),
        // filter pesan hanya sampai pada pesan pengalihan sistem agar pesan baru dari Staf B / ASN tidak bocor
        if ($konsultasi->staff_id !== $user->id && !$user->hasRole('Super Admin') && !$user->hasRole('Kepala BKPSDM') && !$user->hasRole('Admin Bidang')) {
            $transferMsg = KonsultasiMessage::where('konsultasi_id', $konsultasi->id)->where('message', 'like', '%PENANGANAN KONSULTASI DIALIHKAN%')->first();
            if ($transferMsg) {
                $messages = KonsultasiMessage::where('konsultasi_id', $konsultasi->id)->where('id', '<=', $transferMsg->id)->with('sender')->oldest()->get();
            } else {
                $messages = KonsultasiMessage::where('konsultasi_id', $konsultasi->id)->with('sender')->oldest()->get();
            }
        } else {
            $messages = KonsultasiMessage::where('konsultasi_id', $konsultasi->id)->with('sender')->oldest()->get();
        }

        return response()->json([
            'success' => true,
            'konsultasi' => $konsultasi,
            'messages' => $messages,
        ]);
    }

    /**
     * Send Message (With Text & Image Attachments + Auto Compress)
     */
    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:png,jpg,jpeg,webp,gif,pdf,doc,docx|max:2048',
        ], [
            'attachments.*.mimes' => 'Format salah satu berkas tidak didukung! Harap unggah foto (PNG, JPG, WEBP, GIF) atau dokumen (PDF, DOC, DOCX). Video tidak diizinkan.',
            'attachments.*.max' => 'Ukuran berkas terlalu besar! Maksimal 2 MB per berkas.',
        ]);

        $user = $request->user();
        $konsultasi = KonsultasiOnline::findOrFail($id);

        if ($user->hasRole('Resepsionis') && !$user->hasRole('Super Admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Akses Ditolak: Role Resepsionis tidak diperbolehkan mengirim pesan konsultasi.',
            ], 403);
        }

        if ($user && !$user->hasRole('Super Admin')) {
            if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses Ditolak.',
                ], 403);
            }
        }

        $messageText = trim((string)$request->message);
        $files = $request->file('attachments');
        if (!is_array($files) && $files) {
            $files = [$files];
        }

        if ($messageText === '' && empty($files)) {
            return response()->json([
                'success' => false,
                'message' => 'Pesan atau lampiran tidak boleh kosong.',
            ], 422);
        }

        if (!empty($files)) {
            foreach ($files as $idx => $file) {
                $attachmentPath = null;
                $attachmentType = null;

                try {
                    $mime = $file->getMimeType();
                    if (str_contains($mime, 'image')) {
                        $attachmentType = 'image';
                        $attachmentPath = $this->compressAndStoreImage($file);
                    } else {
                        $attachmentType = 'document';
                        $disk = (env('AWS_ACCESS_KEY_ID') || env('AWS_ENDPOINT') || config('filesystems.default') === 's3') ? 's3' : config('filesystems.default', 'public');
                        $attachmentPath = $file->store('layanan_online/attachments', $disk);
                    }
                } catch (\Throwable $e) {
                    continue;
                }

                $msgContent = ($idx === 0) ? $messageText : '';

                KonsultasiMessage::create([
                    'konsultasi_id' => $konsultasi->id,
                    'sender_id' => $user->id,
                    'sender_type' => 'staff',
                    'message' => $msgContent,
                    'attachment_path' => $attachmentPath,
                    'attachment_type' => $attachmentType,
                ]);
            }
        } else {
            KonsultasiMessage::create([
                'konsultasi_id' => $konsultasi->id,
                'sender_id' => $user->id,
                'sender_type' => 'staff',
                'message' => $messageText,
                'attachment_path' => null,
                'attachment_type' => null,
            ]);
        }

        if ($konsultasi->status === 'submitted' || $konsultasi->status === 'transferred') {
            $konsultasi->update([
                'status' => 'in_chat',
                'staff_id' => $konsultasi->staff_id ?? $user->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim.',
        ]);
    }

    /**
     * Set Penanganan / Schedule
     */
    public function setSchedule(Request $request, $id)
    {
        $request->validate([
            'metode_penanganan' => 'required|in:tatap_muka,gmeet,chat_only',
            'jadwal_pertemuan' => 'required_if:metode_penanganan,tatap_muka,gmeet|nullable',
            'link_gmeet' => 'required_if:metode_penanganan,gmeet|nullable|url',
            'catatan_staff' => 'nullable|string',
        ]);

        $user = $request->user();
        $konsultasi = KonsultasiOnline::findOrFail($id);

        if (!$user->hasRole('Super Admin') && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
            return response()->json(['success' => false, 'message' => 'Akses Ditolak.'], 403);
        }

        $newStatus = match ($request->metode_penanganan) {
            'tatap_muka' => 'scheduled_office',
            'gmeet' => 'scheduled_gmeet',
            default => 'in_chat',
        };

        $konsultasi->update([
            'metode_penanganan' => $request->metode_penanganan,
            'jadwal_pertemuan' => $request->jadwal_pertemuan ? date('Y-m-d H:i:s', strtotime($request->jadwal_pertemuan)) : null,
            'link_gmeet' => $request->link_gmeet,
            'catatan_staff' => $request->catatan_staff,
            'status' => $newStatus,
        ]);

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
        } else {
            $scheduleText .= "Konsultasi dilanjutkan via Sesi Chat Online.";
        }

        KonsultasiMessage::create([
            'konsultasi_id' => $konsultasi->id,
            'sender_id' => $user->id,
            'sender_type' => 'staff',
            'message' => $scheduleText,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jadwal penanganan berhasil diperbarui.',
            'status' => $newStatus,
        ]);
    }

    /**
     * Close Consultation
     */
    public function closeKonsultasi(Request $request, $id)
    {
        $user = $request->user();
        $konsultasi = KonsultasiOnline::findOrFail($id);

        if (!$user->hasRole('Super Admin') && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
            return response()->json(['success' => false, 'message' => 'Akses Ditolak.'], 403);
        }

        $konsultasi->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        KonsultasiMessage::create([
            'konsultasi_id' => $konsultasi->id,
            'sender_id' => $user->id,
            'sender_type' => 'staff',
            'message' => "✅ *KONSULTASI TELAH SELESAI*\nTerima kasih telah menggunakan Layanan Online BKPSDM. Mohon kesediaannya untuk mengisi survei kepuasan layanan kami.",
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Konsultasi berhasil ditutup.',
        ]);
    }

    /**
     * Get Daftar Staf untuk Alih Penanganan
     */
    public function getStaffList(Request $request)
    {
        $user = $request->user();
        $staffs = User::where('is_active', true)
            ->where('id', '!=', $user->id)
            ->with('bidang:id,nama_bidang')
            ->get(['id', 'name', 'nip', 'bidang_id']);

        return response()->json([
            'success' => true,
            'data' => $staffs,
        ]);
    }

    /**
     * Alihkan Penanganan Konsultasi ke Staf Lain (API)
     */
    public function transferKonsultasi(Request $request, $id)
    {
        $request->validate([
            'target_staff_id' => 'required|exists:users,id',
        ]);

        $user = $request->user();
        $konsultasi = KonsultasiOnline::findOrFail($id);

        if (!$user->hasRole('Super Admin') && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
            return response()->json(['success' => false, 'message' => 'Akses Ditolak.'], 403);
        }

        $oldStaffName = $user->name;
        $newStaff = User::with('bidang')->findOrFail($request->target_staff_id);

        $konsultasi->update([
            'staff_id' => $newStaff->id,
            'bidang_id' => $newStaff->bidang_id ?? $konsultasi->bidang_id,
            'status' => 'transferred',
        ]);

        // Buat pesan pengalihan pada riwayat chat
        $transferText = "🔄 *PENANGANAN KONSULTASI DIALIHKAN*\nPenanganan konsultasi ini telah dialihkan dari *" . $oldStaffName . "* ke *" . $newStaff->name . "* (" . ($newStaff->bidang->nama_bidang ?? 'Staf BKPSDM') . ").";

        KonsultasiMessage::create([
            'konsultasi_id' => $konsultasi->id,
            'sender_id' => $user->id,
            'sender_type' => 'staff',
            'message' => $transferText,
        ]);

        // Kirim notifikasi WA ke Staf Baru (jika ada nomor / wa_id)
        $targetPhone = $newStaff->wa_id ?? $newStaff->no_hp;
        if ($targetPhone) {
            try {
                if (!str_contains($targetPhone, '@')) {
                    $targetPhone = preg_replace('/[^0-9]/', '', $targetPhone);
                    if (str_starts_with($targetPhone, '0')) {
                        $targetPhone = '62' . substr($targetPhone, 1);
                    }
                }

                $baseUrl = rtrim(config('services.wa_bot.url') ?: env('WA_BOT_URL', 'http://127.0.0.1:3000'), '/');
                $waUrl = "{$baseUrl}/send";
                $waText = "🔔 *PENGALIHAN KONSULTASI BARU*\n\n" .
                    "Yth. " . $newStaff->name . ",\n" .
                    "Penanganan permohonan konsultasi *" . $konsultasi->kode_tiket . "* (" . $konsultasi->judul . ") telah dialihkan kepada Anda oleh " . $oldStaffName . ".\n\n" .
                    "Mohon segera ditindaklanjuti melalui Dashboard Admin BKPSDM.";

                \Illuminate\Support\Facades\Http::timeout(3)->post($waUrl, [
                    'target' => $targetPhone,
                    'message' => $waText,
                ]);
            } catch (\Throwable $e) {
                \Log::warning("Gagal kirim WA pengalihan: " . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Penanganan konsultasi berhasil dialihkan ke ' . $newStaff->name . '.',
        ]);
    }

    /**
     * Get Calendar Events for Mobile Staff App
     * Identik dengan web AppointmentController::calendarEvents()
     */
    public function getCalendarEvents(Request $request)
    {
        $user = $request->user();

        // 1. Appointments (Buku Tamu / Janji Temu)
        $apptQuery = \App\Models\Appointment::with(['tamu', 'bidangTujuan', 'pegawai']);

        if ($user->hasRole('Admin Bidang')) {
            $apptQuery->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $apptQuery->where('pegawai_id', $pegawai->id);
            } else {
                $apptQuery->where('id', 0);
            }
        }

        $appointments = $apptQuery->get();
        $events = [];

        foreach ($appointments as $appt) {
            $isPast = \Carbon\Carbon::parse($appt->waktu_diajukan)->startOfDay()->isBefore(\Carbon\Carbon::today());
            $isMissed = $isPast && in_array($appt->status, ['pending', 'disetujui', 'diproses']);
            $titlePrefix = $isMissed ? '[TERLEWAT] ' : '';

            $events[] = [
                'id' => 'appt-' . $appt->id,
                'title' => $titlePrefix . '[Buku Tamu] ' . ($appt->tamu->nama ?? 'Tamu') . ' - ' . ($appt->bidangTujuan->nama_bidang ?? 'Umum'),
                'nama_pemohon' => $appt->tamu->nama ?? '-',
                'instansi' => $appt->tamu->instansi_opd ?? '-',
                'no_hp' => $appt->tamu->no_hp ?? '-',
                'waktu' => $appt->waktu_diajukan,
                'keperluan' => $appt->keperluan,
                'status' => $appt->status,
                'type' => 'buku_tamu',
                'kode_tiket' => $appt->nomor_tiket ?? '-',
            ];
        }

        // 2. Konsultasi Online (Jadwal Pertemuan GMeet / Office)
        $konsultasiQuery = KonsultasiOnline::with(['kategori', 'bidang', 'staff', 'asn'])
            ->whereNotNull('jadwal_pertemuan');

        if ($user->hasRole('Admin Bidang')) {
            $konsultasiQuery->where('bidang_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $konsultasiQuery->where('staff_id', $user->id);
        }

        $konsultasis = $konsultasiQuery->get();

        foreach ($konsultasis as $kon) {
            $isGMeet = $kon->metode_penanganan === 'gmeet' || $kon->status === 'scheduled_gmeet';
            $tipe = $isGMeet ? 'gmeet' : 'tatap_muka';
            $tipeLabel = $isGMeet ? '[GMeet Online] ' : '[Tatap Muka Online] ';
            $namaPemohon = $kon->nama_pemohon ?? ($kon->asn->name ?? 'ASN');

            $events[] = [
                'id' => 'kon-' . $kon->id,
                'title' => $tipeLabel . $namaPemohon . ' - ' . $kon->judul,
                'nama_pemohon' => $namaPemohon,
                'instansi' => $kon->instansi_pemohon ?? '-',
                'no_hp' => $kon->no_hp_pemohon ?? '-',
                'waktu' => $kon->jadwal_pertemuan,
                'keperluan' => $kon->judul . ($kon->catatan_staff ? ' (' . $kon->catatan_staff . ')' : ''),
                'status' => $kon->status,
                'type' => $tipe,
                'kode_tiket' => $kon->kode_tiket,
                'link_gmeet' => $kon->link_gmeet,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }

    /**
     * Rekap & Pelaporan (Identik dengan Web LaporanController)
     * Role-based filtering:
     * - Super Admin / Kepala BKPSDM: semua data
     * - Admin Bidang: data bidangnya saja
     * - Pegawai: data miliknya saja
     */
    public function getLaporan(Request $request)
    {
        $user = $request->user();

        if (!$user->hasAnyRole(['Super Admin', 'Kepala BKPSDM', 'Admin Bidang', 'Pegawai'])) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses untuk membuka rekap.',
            ], 403);
        }

        $jenisLaporan = $request->query('jenis_laporan', 'semua');
        $periodeMulai = $request->query('periode_mulai', now()->startOfMonth()->toDateString());
        $periodeSelesai = $request->query('periode_selesai', now()->toDateString());

        $start = \Carbon\Carbon::parse($periodeMulai)->startOfDay();
        $end = \Carbon\Carbon::parse($periodeSelesai)->endOfDay();

        $data = [];

        if ($jenisLaporan === 'semua' || $jenisLaporan === 'all') {
            // 1. Fetch Tamu / Kunjungan
            $tamuQuery = \App\Models\Kunjungan::with(['tamu', 'bidangTujuan', 'pegawai', 'appointment.kategoriMasalah.bidang', 'appointment.pengaduan.kategori'])
                ->whereBetween('waktu_checkin', [$start, $end]);

            if ($user->hasRole('Admin Bidang')) {
                $tamuQuery->where('bidang_tujuan_id', $user->bidang_id);
            } elseif ($user->hasRole('Pegawai')) {
                $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                if ($pegawai) $tamuQuery->where('pegawai_id', $pegawai->id);
                else $tamuQuery->where('id', 0);
            }

            foreach ($tamuQuery->latest()->get() as $row) {
                $topikApi = '-';
                $kategoriAduanApi = '-';
                $bidangApi = $row->bidangTujuan->nama_bidang ?? '-';

                if ($row->appointment && $row->appointment->kategoriMasalah) {
                    $topikApi = $row->appointment->kategoriMasalah->nama_kategori;
                    if ($row->appointment->kategoriMasalah->bidang) {
                        $bidangApi = $row->appointment->kategoriMasalah->bidang->nama_bidang;
                    }
                }
                if ($row->appointment && $row->appointment->pengaduan && $row->appointment->pengaduan->kategori) {
                    $kategoriAduanApi = $row->appointment->pengaduan->kategori->nama_kategori;
                    if ($topikApi === '-') $topikApi = $kategoriAduanApi;
                }

                $rincianTeks = ($row->appointment && $row->appointment->pengaduan) ? $row->appointment->pengaduan->isi_aduan : ($row->keperluan ?? '-');

                $data[] = [
                    'kanal' => 'Buku Tamu',
                    'nomor_tiket' => $row->appointment->nomor_tiket ?? '-',
                    'tipe' => ($row->appointment && $row->appointment->pengaduan_id) ? 'Aduan Tatap Muka' : 'Konsultasi Tatap Muka',
                    'nama_tamu' => $row->tamu->nama ?? '-',
                    'nik_nip' => $row->tamu->nip ?? $row->tamu->nik ?? '-',
                    'no_hp' => $row->tamu->no_hp ?? '-',
                    'instansi' => $row->tamu->instansi_opd ?? '-',
                    'topik_masalah' => $topikApi,
                    'kategori_aduan' => $kategoriAduanApi,
                    'bidang_tujuan' => $bidangApi,
                    'pegawai_tujuan' => $row->pegawai->nama ?? 'Semua Petugas',
                    'keperluan' => $rincianTeks,
                    'waktu_checkin' => $row->waktu_checkin,
                    'waktu_checkout' => $row->waktu_checkout,
                    'status' => $row->status ?? '-',
                    'tanggal' => $row->waktu_checkin,
                ];
            }

            // 2. Fetch Konsultasi Online
            $konsulQuery = \App\Models\KonsultasiOnline::with(['kategori', 'bidang', 'staff'])
                ->whereBetween('created_at', [$start, $end]);

            if ($user->hasRole('Admin Bidang')) {
                $konsulQuery->where('bidang_id', $user->bidang_id);
            } elseif ($user->hasRole('Pegawai')) {
                $konsulQuery->where('staff_id', $user->id);
            }

            foreach ($konsulQuery->latest()->get() as $row) {
                $data[] = [
                    'kanal' => 'Layanan Online ASN',
                    'nomor_tiket' => $row->kode_tiket ?? '-',
                    'kode_tiket' => $row->kode_tiket ?? '-',
                    'tipe' => 'Layanan Online ASN',
                    'nama_tamu' => $row->nama_pemohon ?? '-',
                    'nama_pemohon' => $row->nama_pemohon ?? '-',
                    'nik_nip' => $row->nip_pemohon ?? '-',
                    'nip_pemohon' => $row->nip_pemohon ?? '-',
                    'no_hp' => $row->no_hp_pemohon ?? '-',
                    'no_hp_pemohon' => $row->no_hp_pemohon ?? '-',
                    'instansi' => $row->instansi_pemohon ?? '-',
                    'instansi_pemohon' => $row->instansi_pemohon ?? '-',
                    'topik_masalah' => $row->kategori->nama_kategori ?? '-',
                    'kategori' => $row->kategori->nama_kategori ?? '-',
                    'bidang_tujuan' => $row->bidang->nama_bidang ?? 'Umum',
                    'bidang' => $row->bidang->nama_bidang ?? 'Umum',
                    'pegawai_tujuan' => $row->staff->name ?? 'Belum Ditentukan',
                    'staff' => $row->staff->name ?? 'Belum Ditentukan',
                    'keperluan' => $row->judul ?? '-',
                    'judul' => $row->judul ?? '-',
                    'metode_penanganan' => $row->metode_penanganan ?? 'chat_only',
                    'status' => $row->status ?? '-',
                    'tanggal' => $row->created_at?->toDateTimeString(),
                    'waktu_checkin' => $row->created_at?->toDateTimeString(),
                ];
            }
        } elseif ($jenisLaporan === 'tamu') {
            $query = \App\Models\Kunjungan::with(['tamu', 'bidangTujuan', 'pegawai', 'appointment.kategoriMasalah.bidang', 'appointment.pengaduan.kategori'])
                ->whereBetween('waktu_checkin', [$start, $end]);

            // Role-based filter (identik dengan web)
            if ($user->hasRole('Admin Bidang')) {
                $query->where('bidang_tujuan_id', $user->bidang_id);
            } elseif ($user->hasRole('Pegawai')) {
                $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                if ($pegawai) {
                    $query->where('pegawai_id', $pegawai->id);
                } else {
                    $query->where('id', 0); // No results
                }
            }

            $records = $query->latest()->get();

            foreach ($records as $row) {
                $topikApi = '-';
                $kategoriAduanApi = '-';
                $bidangApi = $row->bidangTujuan->nama_bidang ?? '-';

                if ($row->appointment && $row->appointment->kategoriMasalah) {
                    $topikApi = $row->appointment->kategoriMasalah->nama_kategori;
                    if ($row->appointment->kategoriMasalah->bidang) {
                        $bidangApi = $row->appointment->kategoriMasalah->bidang->nama_bidang;
                    }
                }
                if ($row->appointment && $row->appointment->pengaduan && $row->appointment->pengaduan->kategori) {
                    $kategoriAduanApi = $row->appointment->pengaduan->kategori->nama_kategori;
                    if ($topikApi === '-') {
                        $topikApi = $kategoriAduanApi;
                    }
                }

                $rincianTeks = ($row->appointment && $row->appointment->pengaduan) ? $row->appointment->pengaduan->isi_aduan : ($row->keperluan ?? '-');

                $data[] = [
                    'kanal' => 'Buku Tamu',
                    'nomor_tiket' => $row->appointment->nomor_tiket ?? '-',
                    'tipe' => ($row->appointment && $row->appointment->pengaduan_id) ? 'Aduan' : 'Konsultasi',
                    'nama_tamu' => $row->tamu->nama ?? '-',
                    'nik_nip' => $row->tamu->nip ?? $row->tamu->nik ?? '-',
                    'no_hp' => $row->tamu->no_hp ?? '-',
                    'instansi' => $row->tamu->instansi_opd ?? '-',
                    'topik_masalah' => $topikApi,
                    'kategori_aduan' => $kategoriAduanApi,
                    'bidang_tujuan' => $bidangApi,
                    'pegawai_tujuan' => $row->pegawai->nama ?? 'Semua Petugas',
                    'keperluan' => $rincianTeks,
                    'waktu_checkin' => $row->waktu_checkin,
                    'waktu_checkout' => $row->waktu_checkout,
                    'status' => $row->status ?? '-',
                    'tanggal' => $row->waktu_checkin,
                ];
            }
        } elseif ($jenisLaporan === 'pengaduan') {
            $query = \App\Models\Pengaduan::with(['kategori', 'bidang'])
                ->whereBetween('created_at', [$start, $end]);

            if ($user->hasRole('Admin Bidang')) {
                $query->where('bidang_tujuan_id', $user->bidang_id);
            } elseif ($user->hasRole('Pegawai')) {
                $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                if ($pegawai) {
                    $query->whereHas('appointment', function($q) use ($pegawai) {
                        $q->where('pegawai_id', $pegawai->id);
                    });
                } else {
                    $query->where('id', 0);
                }
            }

            $records = $query->latest()->get();

            foreach ($records as $row) {
                $data[] = [
                    'kanal' => 'Pengaduan Masyarakat',
                    'nomor_tiket' => $row->nomor_tiket ?? '-',
                    'nama_pelapor' => $row->pelapor_nama ?? '-',
                    'nama_tamu' => $row->pelapor_nama ?? '-',
                    'kontak_pelapor' => $row->pelapor_kontak ?? '-',
                    'no_hp' => $row->pelapor_kontak ?? '-',
                    'kategori' => $row->kategori->nama_kategori ?? '-',
                    'topik_masalah' => $row->kategori->nama_kategori ?? '-',
                    'bidang' => $row->bidang->nama_bidang ?? 'Belum Didisposisi',
                    'bidang_tujuan' => $row->bidang->nama_bidang ?? 'Belum Didisposisi',
                    'isi_aduan' => $row->isi_aduan ?? '-',
                    'keperluan' => $row->isi_aduan ?? '-',
                    'status' => $row->status ?? '-',
                    'tanggal' => $row->created_at?->toDateTimeString(),
                    'waktu_checkin' => $row->created_at?->toDateTimeString(),
                ];
            }
        } else {
            $query = \App\Models\KonsultasiOnline::with(['kategori', 'bidang', 'staff'])
                ->whereBetween('created_at', [$start, $end]);

            if ($user->hasRole('Admin Bidang')) {
                $query->where('bidang_id', $user->bidang_id);
            } elseif ($user->hasRole('Pegawai')) {
                $query->where('staff_id', $user->id);
            }

            $records = $query->latest()->get();

            foreach ($records as $row) {
                $data[] = [
                    'kanal' => 'Layanan Online ASN',
                    'kode_tiket' => $row->kode_tiket ?? '-',
                    'nomor_tiket' => $row->kode_tiket ?? '-',
                    'nama_pemohon' => $row->nama_pemohon ?? '-',
                    'nama_tamu' => $row->nama_pemohon ?? '-',
                    'nip_pemohon' => $row->nip_pemohon ?? '-',
                    'nik_nip' => $row->nip_pemohon ?? '-',
                    'no_hp_pemohon' => $row->no_hp_pemohon ?? '-',
                    'no_hp' => $row->no_hp_pemohon ?? '-',
                    'instansi_pemohon' => $row->instansi_pemohon ?? '-',
                    'instansi' => $row->instansi_pemohon ?? '-',
                    'kategori' => $row->kategori->nama_kategori ?? '-',
                    'topik_masalah' => $row->kategori->nama_kategori ?? '-',
                    'bidang' => $row->bidang->nama_bidang ?? 'Umum',
                    'bidang_tujuan' => $row->bidang->nama_bidang ?? 'Umum',
                    'staff' => $row->staff->name ?? 'Belum Ditentukan',
                    'pegawai_tujuan' => $row->staff->name ?? 'Belum Ditentukan',
                    'judul' => $row->judul ?? '-',
                    'keperluan' => $row->judul ?? '-',
                    'metode_penanganan' => $row->metode_penanganan ?? 'chat_only',
                    'status' => $row->status ?? '-',
                    'tanggal' => $row->created_at?->toDateTimeString(),
                    'waktu_checkin' => $row->created_at?->toDateTimeString(),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => [
                'total' => count($data),
                'jenis_laporan' => $jenisLaporan,
                'periode_mulai' => $periodeMulai,
                'periode_selesai' => $periodeSelesai,
            ],
        ]);
    }

    /**
     * Export Excel (CSV)
     */
    public function exportExcel(Request $request)
    {
        return app(\App\Http\Controllers\LaporanController::class)->exportExcel($request);
    }

    /**
     * Export PDF
     */
    public function exportPdf(Request $request)
    {
        return app(\App\Http\Controllers\LaporanController::class)->exportPdf($request);
    }

    /**
     * Image Compression Helper (Max 1024px, 65% JPEG)
     */
    private function compressAndStoreImage($file, $pathPrefix = 'layanan_online/attachments')
    {
        $mime = $file->getMimeType();
        $tempPath = $file->getRealPath();
        $extension = strtolower($file->getClientOriginalExtension());

        if (!str_contains($mime, 'image') || !extension_loaded('gd')) {
            return $file->store($pathPrefix, 'public');
        }

        try {
            list($width, $height) = getimagesize($tempPath);
            if (!$width || !$height) {
                return $file->store($pathPrefix, 'public');
            }

            $maxDimension = 1024;
            $newWidth = $width;
            $newHeight = $height;

            if ($width > $maxDimension || $height > $maxDimension) {
                $ratio = min($maxDimension / $width, $maxDimension / $height);
                $newWidth = (int)round($width * $ratio);
                $newHeight = (int)round($height * $ratio);
            }

            $srcImage = match($extension) {
                'jpg', 'jpeg' => @imagecreatefromjpeg($tempPath),
                'png' => @imagecreatefrompng($tempPath),
                'webp' => @imagecreatefromwebp($tempPath),
                'gif' => @imagecreatefromgif($tempPath),
                default => null
            };

            if (!$srcImage) {
                return $file->store($pathPrefix, 'public');
            }

            $dstImage = imagecreatetruecolor($newWidth, $newHeight);

            if (in_array($extension, ['png', 'webp', 'gif'])) {
                imagealphablending($dstImage, false);
                imagesavealpha($dstImage, true);
                $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
                imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparent);
            }

            imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            $filename = Str::random(40) . '.jpg';
            $storageDir = storage_path('app/public/' . $pathPrefix);
            if (!file_exists($storageDir)) {
                mkdir($storageDir, 0755, true);
            }
            $fullPath = $storageDir . '/' . $filename;

            imagejpeg($dstImage, $fullPath, 65);

            imagedestroy($srcImage);
            imagedestroy($dstImage);

            return $pathPrefix . '/' . $filename;
        } catch (\Throwable $e) {
            return $file->store($pathPrefix, 'public');
        }
    }

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Buat Kunjungan & Aduan Baru (Resepsionis / Super Admin)
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

    /**
     * Get Daftar Masalah (LayananOnlineKategori)
     */
    public function getMasalah()
    {
        $masalahs = KonsultasiOnline::class ? \App\Models\LayananOnlineKategori::where('is_active', true)->with('bidang:id,nama_bidang')->get(['id', 'nama_kategori', 'deskripsi', 'bidang_id', 'default_staff_id']) : [];
        return response()->json(['success' => true, 'data' => $masalahs]);
    }

    /**
     * Get Active Bidangs List
     */
    public function getBidangs()
    {
        $bidangs = Bidang::where('is_active', true)->get(['id', 'nama_bidang']);
        return response()->json(['success' => true, 'data' => $bidangs]);
    }

    /**
     * Get Pegawai by Bidang ID
     */
    public function getPegawaiByBidang($bidangId)
    {
        $pegawais = Pegawai::where('bidang_id', $bidangId)->get(['id', 'nama', 'nip', 'jabatan']);
        return response()->json(['success' => true, 'data' => $pegawais]);
    }

    /**
     * Get Kategori Pengaduan
     */
    public function getKategoriPengaduan()
    {
        $kategoris = KategoriPengaduan::where('is_active', true)->get();
        $data = $kategoris->map(function ($k) {
            return [
                'id' => $k->id,
                'nama' => $k->nama_kategori,
                'nama_kategori' => $k->nama_kategori,
            ];
        });
        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Search Tamu (Autocomplete)
     */
    public function searchTamu(Request $request)
    {
        $q = $request->query('q', '');
        $tamus = Tamu::where('nama', 'like', "%{$q}%")
            ->orWhere('nip', 'like', "%{$q}%")
            ->orWhere('no_hp', 'like', "%{$q}%")
            ->limit(10)
            ->get(['id', 'nama', 'nip', 'instansi_opd', 'no_hp', 'alamat']);
        return response()->json(['success' => true, 'data' => $tamus]);
    }

    /**
     * Store Check-In / Kunjungan Baru (Konsultasi / Pengaduan)
     * Replicated from KunjunganController@storeCheckin for mobile API
     */
    public function storeCheckin(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login telah berakhir. Silakan login kembali.',
            ], 401);
        }

        if (!$user->hasRole('Super Admin') && !$user->hasRole('Resepsionis')) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Fitur registrasi kunjungan dan check-in hanya untuk Resepsionis atau Super Admin.',
            ], 403);
        }

        $request->validate([
            'jenis_tamu' => 'required|in:terdaftar,asn,umum',
            'tamu_id' => 'required_if:jenis_tamu,terdaftar|nullable|exists:tamus,id',
            'nama' => 'required_if:jenis_tamu,asn|required_if:jenis_tamu,umum|nullable|string|max:255',
            'nip' => 'nullable|string|max:50',
            'no_hp' => 'nullable|string|max:20',
            'instansi_opd' => 'nullable|string|max:255',
            'masalah_id' => 'nullable|exists:layanan_online_kategori,id',
            'bidang_tujuan_id' => 'nullable|exists:bidangs,id',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'keperluan' => 'required|string',
            'jenis_kunjungan' => 'required|in:konsultasi,pengaduan',
            'waktu_diajukan' => 'required|date',
            'kategori_id' => 'required_if:jenis_kunjungan,pengaduan|nullable|exists:kategori_pengaduans,id',
            'isi_aduan' => 'required_if:jenis_kunjungan,pengaduan|nullable|string',
        ]);

        // Auto-resolve Bidang & Staff dari Masalah yang dipilih
        $bidangTujuanId = $request->bidang_tujuan_id;
        $pegawaiId = $request->pegawai_id;

        if ($request->filled('masalah_id')) {
            $masalah = \App\Models\LayananOnlineKategori::find($request->masalah_id);
            if ($masalah) {
                $bidangTujuanId = $masalah->bidang_id;
                $pegawaiModel = \App\Models\Pegawai::where('user_id', $masalah->default_staff_id)->first();
                $pegawaiId = $pegawaiModel ? $pegawaiModel->id : $masalah->default_staff_id;
            }
        }

        // 1. Get or Resolve Tamu via AppSetting save_tamu_asn / save_tamu_umum settings
        $tamu = Tamu::resolveGuestForVisit($request->all(), $request->jenis_tamu ?? 'umum');

        // 2. Handle Pengaduan if needed
        $pengaduanId = null;
        if ($request->jenis_kunjungan === 'pengaduan') {
            $dateStr = Carbon::parse($request->waktu_diajukan)->format('Ymd');
            $randomStr = strtoupper(Str::random(4));
            $nomorTiket = "ADUAN-{$dateStr}-{$randomStr}";

            $pengaduan = Pengaduan::create([
                'nomor_tiket' => $nomorTiket,
                'pelapor_nip' => $tamu->nip,
                'pelapor_nama' => $tamu->nama,
                'pelapor_instansi' => $tamu->instansi_opd,
                'pelapor_kontak' => $tamu->no_hp,
                'kategori_id' => $request->kategori_id,
                'bidang_tujuan_id' => $bidangTujuanId,
                'isi_aduan' => $request->isi_aduan,
                'status' => 'diproses',
            ]);
            $pengaduanId = $pengaduan->id;
        }

        // 3. Create Appointment
        $nomorTiketKns = 'KNS-' . Carbon::parse($request->waktu_diajukan)->format('Ymd') . '-' . strtoupper(Str::random(4));
        $waktuDiajukan = Carbon::parse($request->waktu_diajukan);
        $shouldAutoCheckIn = $waktuDiajukan->isPast() || $waktuDiajukan->copy()->subMinutes(5)->isPast();

        $appointment = Appointment::create([
            'tamu_id' => $tamu->id,
            'nomor_tiket' => $nomorTiketKns,
            'pengaduan_id' => $pengaduanId,
            'masalah_id' => $request->masalah_id,
            'bidang_tujuan_id' => $bidangTujuanId,
            'pegawai_id' => $pegawaiId,
            'keperluan' => $request->keperluan,
            'waktu_diajukan' => $request->waktu_diajukan,
            'status' => $shouldAutoCheckIn ? 'diproses' : 'disetujui',
        ]);

        // 4. Auto Check-In Logic (Matching Web KunjunganController@storeCheckin)
        if ($shouldAutoCheckIn) {
            $kunjungan = Kunjungan::create([
                'tamu_id' => $tamu->id,
                'appointment_id' => $appointment->id,
                'bidang_tujuan_id' => $bidangTujuanId,
                'pegawai_id' => $pegawaiId,
                'resepsionis_id' => $user->id,
                'waktu_checkin' => Carbon::now(),
                'status' => 'active',
            ]);

            // Kirim Notifikasi Tamu Check-In ke Staf / Bidang Tujuan
            $usersToNotify = \App\Models\User::where('bidang_id', $kunjungan->bidang_tujuan_id)->get();
            if ($usersToNotify->isNotEmpty()) {
                try {
                    \Illuminate\Support\Facades\Notification::send($usersToNotify, new \App\Notifications\TamuCheckInNotification($kunjungan));
                } catch (\Exception $e) {
                    \Log::warning("Gagal kirim notif checkin: " . $e->getMessage());
                }
            }

            $message = 'Tamu ' . $tamu->nama . ' berhasil check-in.';
        } else {
            $message = 'Jadwal temu untuk ' . $tamu->nama . ' berhasil dibuat untuk tanggal ' . $waktuDiajukan->format('d/m/Y H:i') . '. Silakan Check-In saat tamu tiba.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'nomor_tiket' => $nomorTiketKns,
            'is_auto_checkin' => $shouldAutoCheckIn,
        ]);
    }

    /**
     * Check-Out Tamu (Selesai atau Pertemuan Lanjutan)
     */
    public function checkoutTamu(Request $request, $id)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login telah berakhir.',
            ], 401);
        }

        if (!$user->hasRole('Super Admin') && !$user->hasRole('Resepsionis')) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Fitur check-out tamu hanya untuk Resepsionis atau Super Admin.',
            ], 403);
        }

        $request->validate([
            'checkout_status' => 'required|in:selesai,pertemuan_lanjutan',
            'waktu_pertemuan_selanjutnya' => 'required_if:checkout_status,pertemuan_lanjutan|nullable|date',
            'keperluan_selanjutnya' => 'required_if:checkout_status,pertemuan_lanjutan|nullable|string',
            'masalah_selanjutnya_id' => 'nullable',
            'bidang_selanjutnya_id' => 'nullable',
            'pegawai_selanjutnya_id' => 'nullable',
        ]);

        $bidangSelanjutnyaId = $request->bidang_selanjutnya_id;
        $pegawaiSelanjutnyaId = $request->pegawai_selanjutnya_id;

        if ($request->filled('masalah_selanjutnya_id') && is_numeric($request->masalah_selanjutnya_id)) {
            $masalah = \App\Models\LayananOnlineKategori::find($request->masalah_selanjutnya_id);
            if ($masalah) {
                $bidangSelanjutnyaId = $masalah->bidang_id;
                $pegawaiSelanjutnyaId = $masalah->default_staff_id;
            }
        }

        $appointment = Appointment::with(['tamu', 'pengaduan'])->findOrFail($id);

        // Update Kunjungan active if exists or create completed record
        $kunjungan = Kunjungan::where('appointment_id', $appointment->id)->whereNull('waktu_checkout')->first();
        if ($kunjungan) {
            $kunjungan->update([
                'waktu_checkout' => Carbon::now(),
                'status' => 'completed',
            ]);
        } else {
            Kunjungan::create([
                'tamu_id' => $appointment->tamu_id,
                'appointment_id' => $appointment->id,
                'bidang_tujuan_id' => $appointment->bidang_tujuan_id,
                'pegawai_id' => $appointment->pegawai_id,
                'resepsionis_id' => $user->id,
                'waktu_checkin' => $appointment->waktu_diajukan ?? Carbon::now(),
                'waktu_checkout' => Carbon::now(),
                'status' => 'completed',
            ]);
        }

        // Update Appointment status to selesai
        $appointment->update(['status' => 'selesai']);

        // Kirim Notifikasi Tamu Check-Out ke Staf / Bidang Tujuan
        if ($kunjungan) {
            $usersToNotify = \App\Models\User::where('bidang_id', $kunjungan->bidang_tujuan_id)->get();
            if ($usersToNotify->isNotEmpty()) {
                try {
                    \Illuminate\Support\Facades\Notification::send($usersToNotify, new \App\Notifications\TamuCheckOutNotification($kunjungan));
                } catch (\Exception $e) {
                    \Log::warning("Gagal kirim notif checkout: " . $e->getMessage());
                }
            }
        }

        // Update Pengaduan status if applicable and completed
        if ($appointment->pengaduan && $request->checkout_status === 'selesai') {
            $appointment->pengaduan->update(['status' => 'selesai']);
        }

        // Create follow-up appointment if requested
        if ($request->checkout_status === 'pertemuan_lanjutan') {
            $nextNomorTiket = 'KNS-' . Carbon::parse($request->waktu_pertemuan_selanjutnya)->format('Ymd') . '-' . strtoupper(Str::random(4));
            Appointment::create([
                'tamu_id' => $appointment->tamu_id,
                'nomor_tiket' => $nextNomorTiket,
                'pengaduan_id' => $appointment->pengaduan_id,
                'bidang_tujuan_id' => $bidangSelanjutnyaId,
                'pegawai_id' => $pegawaiSelanjutnyaId,
                'keperluan' => $request->keperluan_selanjutnya,
                'waktu_diajukan' => $request->waktu_pertemuan_selanjutnya,
                'status' => 'disetujui',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => $request->checkout_status === 'pertemuan_lanjutan'
                ? 'Check-out berhasil & pertemuan lanjutan telah dijadwalkan.'
                : 'Check-out tamu ' . ($appointment->tamu->nama ?? '') . ' berhasil.',
        ]);
    }

    /**
     * Get Database Tamu (Master Data Tamu)
     */
    public function getDatabaseTamu(Request $request)
    {
        $search = $request->query('search');

        $query = Tamu::withCount(['appointments', 'kunjungans'])->latest();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('instansi_opd', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $tamus = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $tamus,
        ]);
    }
}
