<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Appointment;
use App\Models\Bidang;
use App\Models\Tamu;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AppointmentBaruNotification;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $user = auth()->user();
        
        $query = Appointment::with(['tamu', 'bidangTujuan', 'pegawai'])
            ->where('status', $status);
            
        if ($user->hasRole('Admin Bidang')) {
            $query->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $query->where('pegawai_id', $pegawai->id);
            } else {
                $query->where('id', 0); // No access
            }
        }
        
        $appointments = $query->orderBy('waktu_diajukan', 'asc')->paginate(15);

        return view('appointments.index', compact('appointments', 'status'));
    }

    public function calendarEvents(Request $request)
    {
        $user = auth()->user();
        $query = Appointment::with(['tamu', 'bidangTujuan', 'pegawai']);
        
        if ($user->hasRole('Admin Bidang')) {
            $query->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $query->where('pegawai_id', $pegawai->id);
            } else {
                $query->where('id', 0);
            }
        }
        
        $appointments = $query->get();

        $events = $appointments->map(function ($appt) {
            $isPast = \Carbon\Carbon::parse($appt->waktu_diajukan)->startOfDay()->isBefore(\Carbon\Carbon::today());
            $isMissed = $isPast && in_array($appt->status, ['pending', 'disetujui', 'diproses']);

            $color = match($appt->status) {
                'pending' => '#f59e0b', // amber-500
                'disetujui' => '#10b981', // emerald-500
                'diproses' => '#3b82f6', // blue-500
                'selesai' => '#6b7280', // gray-500
                'ditolak' => '#ef4444', // red-500
                default => '#6366f1',
            };

            if ($isMissed) {
                $color = '#ef4444';
            }
            
            $titlePrefix = $isMissed ? '[TERLEWAT] ' : '';

            return [
                'id' => 'appt-' . $appt->id,
                'title' => $titlePrefix . '[Buku Tamu] ' . $appt->tamu->nama . ' - ' . ($appt->bidangTujuan->nama_bidang ?? 'Belum Ditentukan'),
                'start' => \Carbon\Carbon::parse($appt->waktu_diajukan)->toIso8601String(),
                'end' => \Carbon\Carbon::parse($appt->waktu_diajukan)->addHours(1)->toIso8601String(),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'tamu' => $appt->tamu->nama,
                    'nip' => $appt->tamu->nip ?? '-',
                    'instansi' => $appt->tamu->instansi_opd ?? '-',
                    'bidang' => $appt->bidangTujuan->nama_bidang ?? 'Menunggu Disposisi',
                    'pegawai' => $appt->pegawai->nama ?? 'Semua Pegawai',
                    'keperluan' => $appt->keperluan,
                    'status' => $appt->status,
                    'nomor_tiket' => $appt->nomor_tiket ?? '-',
                    'is_pengaduan' => $appt->pengaduan_id ? true : false,
                    'tipe' => 'buku_tamu',
                ]
            ];
        });

        // Ambil Jadwal Konsultasi Online (Tatap Muka & Google Meet)
        $konsultasiQuery = \App\Models\KonsultasiOnline::with(['asn', 'bidang', 'staff'])
            ->whereNotNull('jadwal_pertemuan')
            ->whereIn('status', ['scheduled_office', 'scheduled_gmeet', 'closed']);

        if ($user->hasRole('Admin Bidang')) {
            $konsultasiQuery->where('bidang_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $konsultasiQuery->where('staff_id', $user->id);
        }

        $konsultasiScheduled = $konsultasiQuery->get();

        $onlineEvents = $konsultasiScheduled->map(function ($konsul) {
            $isGMeet = $konsul->metode_penanganan === 'gmeet' || $konsul->status === 'scheduled_gmeet';
            $color = $isGMeet ? '#0284c7' : '#7c3aed'; // Sky blue for GMeet, Purple for Office Visit
            $tipeLabel = $isGMeet ? '[GMeet Online] ' : '[Tatap Muka Online] ';
            
            $namaPemohon = $konsul->nama_pemohon ?? ($konsul->asn->name ?? 'ASN');

            return [
                'id' => 'online-' . $konsul->id,
                'title' => $tipeLabel . $namaPemohon . ' - ' . ($konsul->judul),
                'start' => \Carbon\Carbon::parse($konsul->jadwal_pertemuan)->toIso8601String(),
                'end' => \Carbon\Carbon::parse($konsul->jadwal_pertemuan)->addHours(1)->toIso8601String(),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'tamu' => $namaPemohon,
                    'nip' => $konsul->nip_pemohon ?? ($konsul->asn->nip ?? '-'),
                    'instansi' => $konsul->instansi_pemohon ?? '-',
                    'bidang' => $konsul->bidang->nama_bidang ?? 'Umum',
                    'pegawai' => $konsul->staff->name ?? 'Staff BKPSDM',
                    'keperluan' => $konsul->judul . ' - ' . $konsul->deskripsi,
                    'status' => $konsul->status,
                    'nomor_tiket' => $konsul->kode_tiket,
                    'link_gmeet' => $konsul->link_gmeet ?? '-',
                    'tipe' => 'layanan_online',
                ]
            ];
        });

        $mergedEvents = $events->concat($onlineEvents);

        return response()->json($mergedEvents);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tamu_id' => 'required|exists:tamus,id',
            'bidang_tujuan_id' => 'required|exists:bidangs,id',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'keperluan' => 'required|string',
            'waktu_diajukan' => 'required|date|after:now',
        ]);

        $bidangTujuanId = $request->bidang_tujuan_id;
        $pegawaiId = $request->pegawai_id;

        if ($request->filled('masalah_id') && is_numeric($request->masalah_id)) {
            $masalah = \App\Models\LayananOnlineKategori::find($request->masalah_id);
            if ($masalah) {
                $bidangTujuanId = $masalah->bidang_id;
                $pegawaiModel = \App\Models\Pegawai::where('user_id', $masalah->default_staff_id)->first();
                $pegawaiId = $pegawaiModel ? $pegawaiModel->id : $masalah->default_staff_id;
            }
        }

        $nomorTiket = 'KNS-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $appointment = Appointment::create([
            'tamu_id' => $request->tamu_id,
            'nomor_tiket' => $nomorTiket,
            'masalah_id' => $request->masalah_id,
            'bidang_tujuan_id' => $bidangTujuanId,
            'pegawai_id' => $pegawaiId,
            'keperluan' => $request->keperluan,
            'waktu_diajukan' => $request->waktu_diajukan,
            'status' => 'pending',
        ]);

        // Kirim Notifikasi ke semua Admin Bidang / Pegawai di bidang tujuan
        $usersToNotify = User::where('bidang_id', $request->bidang_tujuan_id)->get();
        if ($usersToNotify->isNotEmpty()) {
            Notification::send($usersToNotify, new AppointmentBaruNotification($appointment));
        }

        return redirect()->back()->with('success', 'Janji temu berhasil diajukan.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole('Super Admin');
        $isCorrectBidang = $appointment->bidang_tujuan_id == $user->bidang_id;

        if (!$isSuperAdmin && !($isCorrectBidang && $user->hasRole('Admin Bidang'))) {
            abort(403, 'Anda tidak memiliki hak akses untuk menyetujui janji temu ini.');
        }

        $request->validate([
            'status' => 'required|in:disetujui,ditolak,pending',
        ]);

        $appointment->update([
            'status' => $request->status,
        ]);

        if ($appointment->pengaduan_id) {
            $appointment->pengaduan->update([
                'status' => $request->status == 'ditolak' ? 'ditolak' : 'pending' // if disetujui, aduan should be pending until check-in (diproses)
            ]);
        }

        if (in_array($request->status, ['disetujui', 'ditolak'])) {
            $usersToNotify = \App\Models\User::role('Resepsionis')->get();
            if ($appointment->pegawai_id) {
                $pegawai = \App\Models\Pegawai::find($appointment->pegawai_id);
                if ($pegawai) {
                    $pegawaiUser = \App\Models\User::where('nip', $pegawai->nip)->orWhere('id', $pegawai->user_id)->first();
                    if ($pegawaiUser) {
                        $usersToNotify->push($pegawaiUser);
                    }
                }
            }
            if ($usersToNotify->isNotEmpty()) {
                \Illuminate\Support\Facades\Notification::send($usersToNotify, new \App\Notifications\JanjiTemuStatusNotification($appointment));
            }
        }

        return redirect()->back()->with('success', "Status janji temu berhasil diperbarui menjadi {$request->status}.");
    }

    public function reschedule(Request $request, Appointment $appointment)
    {
        if (!auth()->user()->hasRole('Resepsionis') && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Hanya Resepsionis atau Super Admin yang dapat mengatur ulang jadwal.');
        }

        $request->validate([
            'waktu_diajukan' => 'required|date',
        ]);

        $waktuLama = \Carbon\Carbon::parse($appointment->waktu_diajukan);
        $waktuBaru = \Carbon\Carbon::parse($request->waktu_diajukan);

        $appointment->update([
            'waktu_diajukan' => $request->waktu_diajukan,
        ]);

        // Kirim Notifikasi WA ke Tamu jika ada nomor HP
        if ($appointment->tamu->no_hp) {
            $dummyUser = new class($appointment->tamu->no_hp) {
                public $no_hp;
                public function __construct($no_hp) { $this->no_hp = $no_hp; }
                public function routeNotificationForWhatsApp() { return $this->no_hp; }
            };
            
            try {
                \Illuminate\Support\Facades\Notification::send($dummyUser, new \App\Notifications\JanjiTemuRescheduleNotification($appointment, $waktuLama, $waktuBaru));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to send reschedule WA: " . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Jadwal kunjungan berhasil diatur ulang.');
    }
}
