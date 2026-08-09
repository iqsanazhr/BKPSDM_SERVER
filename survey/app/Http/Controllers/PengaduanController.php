<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pengaduan;
use App\Models\KategoriPengaduan;
use App\Models\Bidang;
use App\Models\DisposisiPengaduan;
use App\Models\TindakLanjutPengaduan;
use App\Models\LampiranPengaduan;
use App\Models\User;
use App\Models\Tamu;
use App\Models\Appointment;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DisposisiBaruNotification;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = Pengaduan::with(['kategori', 'bidang']);

        // Role-based filtering
        $user = auth()->user();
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

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('nomor_tiket', 'like', "%{$search}%")
                  ->orWhere('pelapor_nama', 'like', "%{$search}%")
                  ->orWhere('isi_aduan', 'like', "%{$search}%");
            });
        }

        $pengaduans = $query->latest()->paginate(15);
        return view('pengaduan.index', compact('pengaduans', 'status'));
    }

    public function create()
    {
        $kategoris = KategoriPengaduan::where('is_active', true)->get();
        $bidangs = Bidang::where('is_active', true)->get();
        return view('pengaduan.create', compact('kategoris', 'bidangs'));
    }

    public function store(Request $request)
    {
        $isDisposisi = $request->bidang_tujuan_id === 'disposisi';

        $request->validate([
            'pelapor_nama' => 'required|string|max:255',
            'pelapor_instansi' => 'nullable|string|max:255',
            'pelapor_kontak' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori_pengaduans,id',
            'bidang_tujuan_id' => $isDisposisi ? 'required' : 'required|exists:bidangs,id',
            'pegawai_id' => $isDisposisi ? 'nullable' : 'required|exists:pegawais,id',
            'waktu_pertemuan' => 'required|date|after:now',
            'isi_aduan' => 'required|string',
            'lampiran.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,docx,xlsx|max:5120',
        ]);

        if (!$isDisposisi) {
            // Cek Bentrok Jadwal (+/- 1 Jam)
            $waktuPertemuan = Carbon::parse($request->waktu_pertemuan);
            $startTime = $waktuPertemuan->copy()->subMinutes(59);
            $endTime = $waktuPertemuan->copy()->addMinutes(59);

            $isClash = Appointment::where('pegawai_id', $request->pegawai_id)
                ->whereBetween('waktu_diajukan', [$startTime, $endTime])
                ->where('status', '!=', 'ditolak')
                ->exists();

            if ($isClash) {
                return back()->withInput()->withErrors([
                    'waktu_pertemuan' => 'Pegawai yang dipilih sudah memiliki jadwal konsultasi pada rentang waktu ini (Mohon beri jarak minimal 1 jam).'
                ]);
            }
        }

        // Generate tiket number (ADUAN-YYYYMMDD-RANDOM)
        $dateStr = Carbon::now()->format('Ymd');
        $randomStr = strtoupper(Str::random(4));
        $nomorTiket = "ADUAN-{$dateStr}-{$randomStr}";

        $pengaduan = Pengaduan::create([
            'nomor_tiket' => $nomorTiket,
            'pelapor_nama' => $request->pelapor_nama,
            'pelapor_instansi' => $request->pelapor_instansi,
            'pelapor_kontak' => $request->pelapor_kontak,
            'kategori_id' => $request->kategori_id,
            'bidang_tujuan_id' => $isDisposisi ? null : $request->bidang_tujuan_id,
            'isi_aduan' => $request->isi_aduan,
            'status' => $isDisposisi ? 'pending' : 'disetujui',
        ]);

        // Otomatis buat data Tamu jika belum ada
        $tamu = Tamu::firstOrCreate(
            ['no_hp' => $request->pelapor_kontak],
            [
                'nama' => $request->pelapor_nama,
                'instansi_opd' => $request->pelapor_instansi,
            ]
        );

        // Otomatis buat Janji Temu (Appointment)
        Appointment::create([
            'tamu_id' => $tamu->id,
            'pengaduan_id' => $pengaduan->id,
            'bidang_tujuan_id' => $isDisposisi ? null : $request->bidang_tujuan_id,
            'pegawai_id' => $isDisposisi ? null : $request->pegawai_id,
            'keperluan' => 'Tindak Lanjut Aduan: ' . $nomorTiket,
            'waktu_diajukan' => $request->waktu_pertemuan,
            'status' => $isDisposisi ? 'pending' : 'disetujui', 
        ]);

        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $path = $file->store('lampiran_pengaduan', 'public');
                LampiranPengaduan::create([
                    'pengaduan_id' => $pengaduan->id,
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_file' => $file->getClientMimeType(),
                ]);
            }
        }

        if ($pengaduan->bidang_tujuan_id) {
            $adminBidangs = User::where('bidang_id', $pengaduan->bidang_tujuan_id)->role('Admin Bidang')->get();
            if ($adminBidangs->isNotEmpty()) {
                Notification::send($adminBidangs, new \App\Notifications\PengaduanBaruNotification($pengaduan));
            }
        }

        return redirect()->route('pengaduan.index')->with('success', "Pengaduan berhasil dikirim dengan Nomor Tiket: {$nomorTiket}");
    }

    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load(['kategori', 'bidang', 'lampirans', 'disposisis.dariUser', 'disposisis.keBidang', 'tindakLanjuts.user', 'appointment.pegawai']);
        $bidangs = Bidang::where('is_active', true)->get();
        return view('pengaduan.show', compact('pengaduan', 'bidangs'));
    }

    public function disposisi(Request $request, Pengaduan $pengaduan)
    {
        if (!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Kepala BKPSDM')) {
            abort(403, 'Anda tidak memiliki hak akses untuk disposisi aduan ini.');
        }

        $request->validate([
            'ke_bidang_id' => 'required|exists:bidangs,id',
            'pegawai_id' => 'required|exists:pegawais,id',
            'waktu_pertemuan' => 'required|date|after:now',
            'catatan' => 'required|string',
        ]);

        // Cek Bentrok Jadwal (+/- 1 Jam)
        $waktuPertemuan = Carbon::parse($request->waktu_pertemuan);
        $startTime = $waktuPertemuan->copy()->subMinutes(59);
        $endTime = $waktuPertemuan->copy()->addMinutes(59);

        $isClash = Appointment::where('pegawai_id', $request->pegawai_id)
            ->whereBetween('waktu_diajukan', [$startTime, $endTime])
            ->where('status', '!=', 'ditolak')
            ->exists();

        if ($isClash) {
            return back()->withInput()->withErrors([
                'waktu_pertemuan' => 'Pegawai yang dipilih sudah memiliki jadwal konsultasi pada rentang waktu ini (Mohon beri jarak minimal 1 jam).'
            ]);
        }

        // Create Disposisi record
        $disposisi = DisposisiPengaduan::create([
            'pengaduan_id' => $pengaduan->id,
            'dari_user_id' => auth()->id(),
            'ke_bidang_id' => $request->ke_bidang_id,
            'catatan' => $request->catatan,
        ]);

        // Update Pengaduan
        $pengaduan->update([
            'bidang_tujuan_id' => $request->ke_bidang_id,
            'status' => 'disetujui',
        ]);

        // Update Appointment (set bidang, pegawai, waktu, dan status)
        if ($pengaduan->appointment) {
            $pengaduan->appointment->update([
                'bidang_tujuan_id' => $request->ke_bidang_id,
                'pegawai_id' => $request->pegawai_id,
                'waktu_diajukan' => $request->waktu_pertemuan,
                'status' => 'disetujui',
            ]);
        }

        // Kirim Notifikasi ke Pegawai terkait
        $userPegawai = User::where('nip', $pengaduan->appointment->pegawai->nip ?? '')->first();
        if ($userPegawai) {
            Notification::send($userPegawai, new DisposisiBaruNotification($disposisi));
        }

        return redirect()->route('pengaduan.show', $pengaduan)->with('success', 'Aduan berhasil didisposisikan dan Janji Temu telah disetujui.');
    }

    public function tindakLanjut(Request $request, Pengaduan $pengaduan)
    {
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole('Super Admin');
        $isCorrectBidang = $pengaduan->bidang_tujuan_id == $user->bidang_id;

        $hasAccess = false;
        if ($isSuperAdmin) {
            $hasAccess = true;
        } elseif ($isCorrectBidang) {
            if ($user->hasRole('Admin Bidang')) {
                $hasAccess = true;
            } elseif ($user->hasRole('Pegawai')) {
                $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                if ($pegawai && $pengaduan->appointment && $pengaduan->appointment->pegawai_id === $pegawai->id) {
                    $hasAccess = true;
                }
            }
        }

        if (!$hasAccess) {
            abort(403, 'Anda tidak memiliki hak akses untuk menindaklanjuti aduan ini.');
        }

        // Only allow tindak lanjut if status is diproses
        if ($pengaduan->status !== 'diproses') {
            return back()->with('error', 'Aduan belum dapat ditindaklanjuti karena tamu belum check-in (Status belum diproses).');
        }

        $request->validate([
            'catatan_tindakan' => 'required|string',
            'status_baru' => 'required|in:selesai,ditolak',
        ]);

        TindakLanjutPengaduan::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => auth()->id(),
            'catatan_tindakan' => $request->catatan_tindakan,
            'status_baru' => $request->status_baru,
        ]);

        $pengaduan->update([
            'status' => $request->status_baru,
        ]);

        if ($pengaduan->appointment) {
            $pengaduan->appointment->update([
                'status' => $request->status_baru == 'ditolak' ? 'ditolak' : 'selesai'
            ]);
        }

        $adminBidangs = User::where('bidang_id', $pengaduan->bidang_tujuan_id)->role('Admin Bidang')->get();
        if ($adminBidangs->isNotEmpty()) {
            Notification::send($adminBidangs, new \App\Notifications\TindakLanjutSelesaiNotification($pengaduan));
        }

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
