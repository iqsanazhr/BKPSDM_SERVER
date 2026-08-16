<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LayananOnlineKategori;
use App\Models\KonsultasiOnline;
use App\Models\KonsultasiMessage;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\AppSetting;
use App\Models\Bidang;

class LandingOnlineController
{
    /**
     * Landing Page Utama (Government Light Theme)
     */
    public function index()
    {
        $kategoriList = LayananOnlineKategori::where('is_active', true)->get();

        // Top Ranking Masalah Konsultasi Terbanyak
        $leaderboardStats = DB::table('konsultasi_onlines')
            ->join('layanan_online_kategori', 'konsultasi_onlines.kategori_id', '=', 'layanan_online_kategori.id')
            ->select('layanan_online_kategori.nama_kategori', DB::raw('count(*) as total'))
            ->groupBy('layanan_online_kategori.id', 'layanan_online_kategori.nama_kategori')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $totalKonsultasi = KonsultasiOnline::count();
        $totalSelesai = KonsultasiOnline::where('status', 'closed')->count();
        $totalProses = KonsultasiOnline::where('status', '!=', 'closed')->count();

        $showKonsultasiStats = AppSetting::getValue('show_konsultasi_stats', '1') === '1';

        $totalBidang = 0;
        $totalLayananOnline = 0;
        $totalStaff = 0;

        if (!$showKonsultasiStats) {
            $totalBidang = Bidang::where('is_active', true)->count();
            $totalLayananOnline = LayananOnlineKategori::where('is_active', true)->count();
            $totalStaff = User::count(); // Simple count of all users (staff)
        }

        return view('landing', compact(
            'kategoriList', 'leaderboardStats', 'totalKonsultasi', 'totalSelesai', 'totalProses',
            'showKonsultasiStats', 'totalBidang', 'totalLayananOnline', 'totalStaff'
        ));
    }

    /**
     * Cek Kode Tiket Publik (Dengan Identitas Ter-Sensor)
     */
    public function checkTiket(Request $request)
    {
        $request->validate([
            'kode_tiket' => 'required|string',
        ]);

        $kode = trim($request->kode_tiket);
        $tiket = KonsultasiOnline::with(['kategori', 'messages'])
            ->where(DB::raw('LOWER(kode_tiket)'), strtolower($kode))
            ->first();

        if (!$tiket) {
            return redirect()->to(url('/#cek-tiket'))->with('error', 'Kode Tiket [' . $kode . '] tidak ditemukan. Silakan periksa kembali.');
        }

        return view('tiket_result', compact('tiket'));
    }

    /**
     * Halaman Pilih Kategori Masalah (Wajib Login ASN)
     */
    /**
     * Halaman Pilih Kategori Masalah (Wajib Login ASN)
     */
    public function pilihMasalah()
    {
        if (!session()->has('asn_auth')) {
            return redirect()->route('login')->with('info', 'Silakan login terlebih dahulu menggunakan NIP dan Password Anda untuk mengajukan konsultasi & mencegah spam.');
        }

        $asnUser = session('asn_auth');
        $nip = $asnUser['nip'] ?? null;
        $noHp = $asnUser['no_hp'] ?? null;

        $activeKategoriIds = KonsultasiOnline::where(function($q) use ($nip, $noHp) {
                if (!empty($nip)) {
                    $q->where('nip_pemohon', $nip);
                } else if (!empty($noHp)) {
                    $q->where('no_hp_pemohon', $noHp);
                }
            })
            ->where('status', '!=', 'closed')
            ->pluck('kategori_id')
            ->toArray();

        $kategoriList = LayananOnlineKategori::where('is_active', true)->get();
        return view('konsultasi.pilih_masalah', compact('kategoriList', 'activeKategoriIds'));
    }

    /**
     * Form Pengajuan Konsultasi (Wajib Login ASN, Pre-filled dari Sesi Login)
     */
    public function showForm(Request $request)
    {
        if (!session()->has('asn_auth')) {
            return redirect()->route('login')->with('info', 'Silakan login terlebih dahulu menggunakan NIP dan Password Anda untuk mengajukan konsultasi & mencegah spam.');
        }

        $kategoriId = $request->query('kategori_id');
        $selectedKategori = LayananOnlineKategori::find($kategoriId);

        $asnUser = session('asn_auth');
        $nip = $asnUser['nip'] ?? null;
        $noHp = $asnUser['no_hp'] ?? null;

        if ($selectedKategori) {
            $existingActive = KonsultasiOnline::where(function($q) use ($nip, $noHp) {
                    if (!empty($nip)) {
                        $q->where('nip_pemohon', $nip);
                    } else if (!empty($noHp)) {
                        $q->where('no_hp_pemohon', $noHp);
                    }
                })
                ->where('kategori_id', $selectedKategori->id)
                ->where('status', '!=', 'closed')
                ->first();

            if ($existingActive) {
                return redirect()->route('konsultasi.pilih')
                    ->with('error', "Gagal Pengajuan: Anda masih memiliki permohonan aktif (Tiket: {$existingActive->kode_tiket}) untuk kategori '{$selectedKategori->nama_kategori}'. Harap selesaikan permohonan aktif tersebut terlebih dahulu. (Pengajuan untuk kategori lain tetap BISA dilakukan).");
            }
        }

        $kategoriList = LayananOnlineKategori::where('is_active', true)->get();

        return view('konsultasi.form', compact('selectedKategori', 'kategoriList', 'asnUser'));
    }

    /**
     * Proses Kirim Form Konsultasi (Wajib Login ASN)
     */
    public function storeForm(Request $request)
    {
        if (!session()->has('asn_auth')) {
            return redirect()->route('login')->with('info', 'Silakan login terlebih dahulu menggunakan NIP dan Password Anda.');
        }

        $asnUser = session('asn_auth');

        $request->validate([
            'kategori_id' => 'required|exists:layanan_online_kategori,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpeg,jpg,png,webp,mp4,webm,pdf,doc,docx|max:10240',
        ], [
            'attachment.mimes' => 'Format berkas tidak didukung! Gunakan format foto (JPG, PNG, WEBP), video (MP4, WEBM), atau dokumen (PDF, DOC, DOCX).',
            'attachment.max' => 'Ukuran berkas terlalu besar! Maksimal 10 MB.',
        ]);

        $kategori = LayananOnlineKategori::findOrFail($request->kategori_id);

        $namaPemohon = $asnUser['nama'] ?? $request->nama_pemohon;
        $nipPemohon = $asnUser['nip'] ?? $request->nip_pemohon;
        $instansiPemohon = $asnUser['instansi'] ?? $request->instansi_pemohon;
        $noHpPemohon = $asnUser['no_hp'] ?? $request->no_hp_pemohon;

        // Validasi 1 Akun Maksimal 1 Permohonan Aktif per Kategori
        $existingActive = KonsultasiOnline::where(function($q) use ($nipPemohon, $noHpPemohon) {
                if (!empty($nipPemohon)) {
                    $q->where('nip_pemohon', $nipPemohon);
                } else if (!empty($noHpPemohon)) {
                    $q->where('no_hp_pemohon', $noHpPemohon);
                }
            })
            ->where('kategori_id', $kategori->id)
            ->where('status', '!=', 'closed')
            ->first();

        if ($existingActive) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Gagal Pengajuan: Anda masih memiliki permohonan aktif (Tiket: {$existingActive->kode_tiket}) untuk kategori '{$kategori->nama_kategori}'. Selesaikan permohonan aktif tersebut terlebih dahulu sebelum mengajukan kembali pada kategori yang sama. (Pengajuan untuk kategori lain tetap BISA dilakukan).");
        }

        $kodeTiket = 'LKN-' . date('Ym') . '-' . strtoupper(Str::random(4));

        $bidangId = $kategori->bidang_id;
        $staffId = $kategori->default_staff_id;

        $konsultasi = KonsultasiOnline::create([
            'kode_tiket' => $kodeTiket,
            'nama_pemohon' => $namaPemohon,
            'nip_pemohon' => $nipPemohon,
            'instansi_pemohon' => $instansiPemohon,
            'no_hp_pemohon' => $noHpPemohon,
            'kategori_id' => $kategori->id,
            'bidang_id' => $bidangId,
            'staff_id' => $staffId,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => 'submitted',
        ]);

        $attachmentPath = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $mime = $file->getMimeType();

            if (str_contains($mime, 'image')) {
                $attachmentType = 'image';
            } elseif (str_contains($mime, 'video')) {
                $attachmentType = 'video';
            } else {
                $attachmentType = 'document';
            }

            $disk = config('filesystems.default', 'public');
            $attachmentPath = $file->store('layanan_online/attachments', $disk);
        }

        KonsultasiMessage::create([
            'konsultasi_id' => $konsultasi->id,
            'sender_type' => 'asn',
            'message' => $request->deskripsi,
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
        ]);

        self::sendWaNotificationToStaff($konsultasi);

        return redirect()->route('asn.dashboard', ['tiket' => $konsultasi->kode_tiket]);
    }

    /**
     * Ruang Live Chat ASN (Dengan Auto Redirect ke Web Survey saat Selesai & Validasi Kepemilikan)
     */
    public function chatRoom($kodeTiket)
    {
        if (!session()->has('asn_auth')) {
            return redirect()->route('login')->with('info', 'Silakan login terlebih dahulu menggunakan NIP dan Password Anda untuk mengakses Ruang Chat Live.');
        }


        if (!$konsultasi) {
            return redirect()->route('asn.dashboard')
                ->with('error', 'Akses ditolak: Tiket [' . $kodeTiket . '] tidak ditemukan atau bukan milik akun Anda.');
        }

        $surveyUrl = config('app.survey_url', 'http://localhost:8001/form');

        return view('konsultasi.chat', compact('konsultasi', 'surveyUrl'));
    }

    /**
     * Polling AJAX Messages ASN (Validasi Kepemilikan)
     */
    public function getMessages($kodeTiket)
    {
        if (!session()->has('asn_auth')) {
            return response()->json(['status' => false, 'error' => 'Unauthenticated'], 401);
        }

        $asnUser = session('asn_auth');
        $nip = $asnUser['nip'] ?? null;

        $konsultasi = KonsultasiOnline::where('kode_tiket', $kodeTiket)
            ->where('nip_pemohon', $nip)
            ->first();

        if (!$konsultasi) {
            return response()->json(['status' => false, 'error' => 'Akses ditolak: Tiket bukan milik Anda'], 403);
        }

        $messages = $konsultasi->messages()->oldest()->get();

        return response()->json([
            'status' => true,
            'konsultasi_status' => $konsultasi->status,
            'messages' => $messages,
        ]);
    }

    /**
     * Kirim Pesan dari ASN di Live Chat (Validasi Kepemilikan)
     */
    public function sendMessage(Request $request, $kodeTiket)
    {
        if (!session()->has('asn_auth')) {
            return response()->json(['status' => false, 'error' => 'Unauthenticated'], 401);
        }

        $asnUser = session('asn_auth');
        $nip = $asnUser['nip'] ?? null;

        $request->validate([
            'message' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpeg,jpg,png,webp,mp4,webm,pdf,doc,docx|max:10240',
        ], [
            'attachment.mimes' => 'Format berkas tidak didukung!',
            'attachment.max' => 'Ukuran berkas terlalu besar! Maksimal 10 MB.',
        ]);

        $konsultasi = KonsultasiOnline::where('kode_tiket', $kodeTiket)
            ->where('nip_pemohon', $nip)
            ->first();

        if (!$konsultasi) {
            return response()->json(['status' => false, 'error' => 'Akses ditolak: Tiket bukan milik Anda'], 403);
        }

        if ($konsultasi->status === 'closed') {
            return response()->json(['status' => false, 'error' => 'Konsultasi telah ditutup'], 400);
        }

        $attachmentPath = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $mime = $file->getMimeType();

            if (str_contains($mime, 'image')) {
                $attachmentType = 'image';
            } elseif (str_contains($mime, 'video')) {
                $attachmentType = 'video';
            } else {
                $attachmentType = 'document';
            }

            $disk = (env('AWS_ACCESS_KEY_ID') || env('AWS_ENDPOINT') || config('filesystems.default') === 's3') ? 's3' : config('filesystems.default', 'public');
            $attachmentPath = $file->store('layanan_online/attachments', $disk);
        }

        $msg = KonsultasiMessage::create([
            'konsultasi_id' => $konsultasi->id,
            'sender_type' => 'asn',
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
        ]);

        return response()->json([
            'status' => true,
            'message' => $msg,
        ]);
    }

    /**
     * Helper Notifikasi WA (Hanya ke Staff)
     */
    private static function sendWaNotificationToStaff($konsultasi)
    {
        try {
            $staff = User::find($konsultasi->staff_id);
            if (!$staff) {
                $kategori = LayananOnlineKategori::find($konsultasi->kategori_id);
                if ($kategori && $kategori->default_staff_id) {
                    $staff = User::find($kategori->default_staff_id);
                }
            }
            if (!$staff) return;

            // Utamakan wa_id (LID) jika ada, atau fallback ke no_hp
            $target = !empty($staff->wa_id) ? $staff->wa_id : $staff->no_hp;
            if (!$target) return;

            if (!str_contains($target, '@')) {
                $target = preg_replace('/[^0-9]/', '', $target);
                if (str_starts_with($target, '0')) {
                    $target = '62' . substr($target, 1);
                }
            }

            $botUrl = env('WA_BOT_URL', 'http://127.0.0.1:3000');
            $waUrl = rtrim($botUrl, '/') . '/send';

            $kategoriName = '-';
            if ($konsultasi->kategori_id) {
                $kat = LayananOnlineKategori::find($konsultasi->kategori_id);
                if ($kat) $kategoriName = $kat->nama_kategori;
            }

            $text = "🔔 *LAYANAN ONLINE - TIKET KONSULTASI BARU*\n\n" .
                "Yth. " . $staff->name . ",\n" .
                "Permohonan konsultasi baru telah dibuat oleh ASN:\n" .
                "• Kode Tiket: *" . $konsultasi->kode_tiket . "*\n" .
                "• Pemohon: " . ($konsultasi->nama_pemohon ?? 'ASN') . "\n" .
                "• Judul: " . $konsultasi->judul . "\n" .
                "• Kategori: " . $kategoriName . "\n\n" .
                "Mohon segera ditinjau via Dashboard Admin.";

            Http::timeout(8)->post($waUrl, [
                'target' => $target,
                'message' => $text,
            ]);
        } catch (\Exception $e) {
            \Log::warning("Gagal mengirim notif WA ke staff: " . $e->getMessage());
        }
    }
}

