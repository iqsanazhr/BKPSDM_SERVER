<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tamu;
use App\Models\Appointment;
use App\Models\Kunjungan;
use App\Models\Pengaduan;
use App\Models\KategoriPengaduan;
use App\Models\LayananOnlineKategori;
use App\Helpers\QrTokenHelper;
use App\Models\AppSetting;
use Carbon\Carbon;
use Illuminate\Support\Str;

class FormTamuController extends Controller
{
    public function index(Request $request)
    {
        $token = $request->get('token');
        $interval = (int) ($request->get('int') ?? $request->get('interval') ?? 300);

        if (!QrTokenHelper::isValidToken($token, $interval)) {
            return view('form_tamu.expired');
        }

        $masalahs = LayananOnlineKategori::where('is_active', true)->with('bidang')->get();
        $kategoris = KategoriPengaduan::all();
        $enableAutofill = AppSetting::getValue('enable_autofill_tamu', '1') === '1';

        return view('form_tamu.index', compact('token', 'interval', 'masalahs', 'kategoris', 'enableAutofill'));
    }

    public function store(Request $request)
    {
        $token = $request->input('token');
        $interval = (int) ($request->input('int') ?? $request->input('interval') ?? 300);

        if (!QrTokenHelper::isValidToken($token, $interval, true)) {
            return redirect()->route('form-tamu.index')
                ->withInput()
                ->with('error', 'Sesi QR Code sudah kadaluarsa. Silakan scan ulang QR Code terbaru pada layar resepsionis.');
        }

        if ($request->input('masalah_id') === 'lainnya') {
            $request->merge(['masalah_id' => null]);
        }

        if ($request->input('kategori_id') === 'lainnya') {
            $request->merge(['kategori_id' => null]);
        }

        if ($request->input('jenis_kunjungan') === 'pengaduan' && $request->filled('isi_aduan')) {
            $request->merge(['keperluan' => $request->input('isi_aduan')]);
        }

        $request->validate([
            'jenis_tamu' => 'required|in:asn,umum',
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'instansi_opd' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'masalah_id' => 'nullable',
            'keperluan' => 'required|string',
            'jenis_kunjungan' => 'required|in:konsultasi,pengaduan',
            'kategori_id' => 'required_if:jenis_kunjungan,pengaduan|nullable|exists:kategori_pengaduans,id',
            'isi_aduan' => 'required_if:jenis_kunjungan,pengaduan|nullable|string',
        ]);

        // Auto-resolve Bidang & Staff dari Masalah yang dipilih
        $bidangTujuanId = null;
        $pegawaiId = null;

        if ($request->filled('masalah_id') && is_numeric($request->masalah_id)) {
            $masalah = LayananOnlineKategori::find($request->masalah_id);
            if ($masalah) {
                $bidangTujuanId = $masalah->bidang_id;
                $pegawaiId = $masalah->default_staff_id;
            }
        }

        // 1. Get or Resolve Tamu via AppSetting save_tamu_asn / save_tamu_umum settings
        $tamu = Tamu::resolveGuestForVisit($request->all(), $request->jenis_tamu ?? 'umum');

        $modeKunjungan = AppSetting::getValue('mode_kunjungan', 'checkin_checkout');
        $isHanyaCheckin = $modeKunjungan === 'hanya_checkin';

        // 2. Create Pengaduan if jenis_kunjungan is pengaduan
        $pengaduanId = null;
        if ($request->jenis_kunjungan === 'pengaduan') {
            $dateStr = Carbon::now()->format('Ymd');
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
                'status' => $isHanyaCheckin ? 'selesai' : 'diproses',
            ]);

            $pengaduanId = $pengaduan->id;
        }

        // 3. Create Appointment (Waktu Otomatis = now())
        $now = Carbon::now();
        $nomorTiketKns = 'KNS-' . $now->format('Ymd') . '-' . strtoupper(Str::random(4));
        $appointment = Appointment::create([
            'tamu_id' => $tamu->id,
            'nomor_tiket' => $nomorTiketKns,
            'pengaduan_id' => $pengaduanId,
            'bidang_tujuan_id' => $bidangTujuanId,
            'pegawai_id' => $pegawaiId,
            'keperluan' => $request->keperluan,
            'waktu_diajukan' => $now,
            'status' => $isHanyaCheckin ? 'selesai' : 'diproses',
        ]);

        // 4. Create Check-In Kunjungan (Waktu Otomatis = now())
        $kunjungan = Kunjungan::create([
            'tamu_id' => $tamu->id,
            'appointment_id' => $appointment->id,
            'bidang_tujuan_id' => $bidangTujuanId,
            'pegawai_id' => $pegawaiId,
            'resepsionis_id' => null, // Self Check-In via QR Code
            'waktu_checkin' => $now,
            'waktu_checkout' => $isHanyaCheckin ? $now : null,
            'status' => $isHanyaCheckin ? 'completed' : 'active',
        ]);

        // Kirim Notifikasi Tamu Check-In ke User Bidang
        if ($bidangTujuanId) {
            $usersToNotify = \App\Models\User::where('bidang_id', $bidangTujuanId)->get();
            if ($usersToNotify->isNotEmpty()) {
                \Illuminate\Support\Facades\Notification::send($usersToNotify, new \App\Notifications\TamuCheckInNotification($kunjungan));
            }
        }

        return redirect()->route('form-tamu.success', ['kunjungan' => $kunjungan->id]);
    }

    public function success(Kunjungan $kunjungan)
    {
        $kunjungan->load(['tamu', 'bidangTujuan', 'pegawai', 'appointment']);
        return view('form_tamu.success', compact('kunjungan'));
    }

    public function searchTamu(Request $request)
    {
        $term = trim($request->get('q', ''));
        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $cleanTerm = str_replace(' ', '', $term);

        $tamus = Tamu::where(function($query) use ($term, $cleanTerm) {
            $query->where('nama', 'like', "%{$term}%")
                  ->orWhere('nip', 'like', "%{$term}%")
                  ->orWhere('nip', 'like', "%{$cleanTerm}%")
                  ->orWhere('instansi_opd', 'like', "%{$term}%")
                  ->orWhere('no_hp', 'like', "%{$term}%");
        })
        ->orderBy('nama', 'asc')
        ->limit(15)
        ->get(['id', 'nama', 'nip', 'instansi_opd']);

        return response()->json($tamus);
    }
}
