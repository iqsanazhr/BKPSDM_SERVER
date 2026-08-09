<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Kunjungan;
use App\Models\Tamu;
use App\Models\Bidang;
use App\Models\Pegawai;
use App\Models\Appointment;
use App\Models\User;
use App\Models\KategoriPengaduan;
use App\Models\Pengaduan;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AppointmentBaruNotification;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $appointmentsQuery = \App\Models\Appointment::with(['tamu', 'bidangTujuan', 'pegawai', 'kunjungans' => function($q) {
                $q->latest();
            }])
            ->whereDate('waktu_diajukan', '<=', Carbon::today())
            ->whereIn('status', ['disetujui', 'diproses']);

        $riwayatQuery = \App\Models\Kunjungan::with(['tamu', 'bidangTujuan', 'pegawai', 'appointment'])
            ->whereDate('waktu_checkin', Carbon::today())
            ->where('status', 'completed');

        if ($user->hasRole('Admin Bidang')) {
            $appointmentsQuery->where('bidang_tujuan_id', $user->bidang_id);
            $riwayatQuery->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $appointmentsQuery->where('pegawai_id', $pegawai->id);
                $riwayatQuery->where('pegawai_id', $pegawai->id);
            } else {
                $appointmentsQuery->where('id', 0);
                $riwayatQuery->where('id', 0);
            }
        }

        $allAppointments = $appointmentsQuery->orderBy('waktu_diajukan', 'asc')->get();
        
        $todayAppointments = $allAppointments->filter(function ($appointment) {
            return \Carbon\Carbon::parse($appointment->waktu_diajukan)->startOfDay()->equalTo(\Carbon\Carbon::today());
        });
        
        $missedAppointments = $allAppointments->filter(function ($appointment) {
            return \Carbon\Carbon::parse($appointment->waktu_diajukan)->startOfDay()->isBefore(\Carbon\Carbon::today());
        });

        $riwayat = $riwayatQuery->latest()->get();

        return view('kunjungan.index', compact('todayAppointments', 'missedAppointments', 'riwayat'));
    }

    public function instantCheckin(Request $request, \App\Models\Appointment $appointment)
    {
        if (!auth()->user()->hasRole('Resepsionis') && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Hanya Resepsionis atau Super Admin yang dapat melakukan tindakan ini.');
        }

        // Pastikan appointment belum punya kunjungan aktif
        $activeKunjungan = $appointment->kunjungans()->where('status', 'active')->first();
        if ($activeKunjungan) {
            return redirect()->back()->with('error', 'Tamu ini sudah melakukan Check-In.');
        }

        // Pastikan jadwal appointment tidak di masa depan (bukan besok)
        if (\Carbon\Carbon::parse($appointment->waktu_diajukan)->startOfDay()->isAfter(\Carbon\Carbon::today())) {
            return redirect()->back()->with('error', 'Check-In tidak dapat dilakukan untuk jadwal di masa depan (besok/lusa).');
        }

        // Jika ini pengaduan, ubah status pengaduan menjadi diproses (walaupun mungkin sudah)
        if ($appointment->pengaduan_id) {
            $appointment->pengaduan->update(['status' => 'diproses']);
        }
        
        // Ubah status Janji Temu menjadi diproses karena tamu sudah datang
        $appointment->update(['status' => 'diproses']);

        // Buat Kunjungan baru
        $kunjungan = \App\Models\Kunjungan::create([
            'tamu_id' => $appointment->tamu_id,
            'appointment_id' => $appointment->id,
            'bidang_tujuan_id' => $appointment->bidang_tujuan_id,
            'pegawai_id' => $appointment->pegawai_id,
            'resepsionis_id' => auth()->id(),
            'waktu_checkin' => Carbon::now(),
            'status' => 'active',
        ]);

        // Kirim Notifikasi Tamu Check-In
        $usersToNotify = \App\Models\User::where('bidang_id', $kunjungan->bidang_tujuan_id)->get();
        if ($usersToNotify->isNotEmpty()) {
            \Illuminate\Support\Facades\Notification::send($usersToNotify, new \App\Notifications\TamuCheckInNotification($kunjungan));
        }

        return redirect()->back()->with('success', 'Tamu berhasil di-Check-In.');
    }

    public function checkin(Request $request)
    {
        if (!auth()->user()->hasRole('Resepsionis') && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Hanya Resepsionis atau Super Admin yang dapat melakukan tindakan ini.');
        }

        $bidangs = Bidang::where('is_active', true)->get();
        $kategoris = KategoriPengaduan::all();
        
        $selectedAppointment = null;
        if ($request->has('appointment_id')) {
            $selectedAppointment = Appointment::with('tamu')->find($request->get('appointment_id'));
        }

        return view('kunjungan.checkin', compact('bidangs', 'kategoris', 'selectedAppointment'));
    }

    public function storeCheckin(Request $request)
    {
        if (!auth()->user()->hasRole('Resepsionis') && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Hanya Resepsionis atau Super Admin yang dapat melakukan tindakan ini.');
        }

        $request->validate([
            // Input Mode Tamu
            'jenis_tamu' => 'nullable|in:terdaftar,asn,umum',
            // Tamu validation
            'tamu_id' => 'required_if:jenis_tamu,terdaftar|nullable|exists:tamus,id',
            'nama' => 'required_if:jenis_tamu,asn|required_if:jenis_tamu,umum|nullable|string|max:255',
            'nip' => 'nullable|string|max:50',
            'no_hp' => 'nullable|string|max:20',
            'instansi_opd' => 'required_if:jenis_tamu,asn|nullable|string|max:255',
            // Kunjungan validation
            'bidang_tujuan_id' => 'required|exists:bidangs,id',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'keperluan' => 'required|string',
            'appointment_id' => 'nullable|exists:appointments,id',
            'jenis_kunjungan' => 'required_without:appointment_id|in:konsultasi,pengaduan',
            'waktu_diajukan' => [
                'required_without:appointment_id',
                'date',
                'after_or_equal:today',
            ],
            'kategori_id' => 'required_if:jenis_kunjungan,pengaduan|nullable|exists:kategori_pengaduans,id',
            'isi_aduan' => 'required_if:jenis_kunjungan,pengaduan|nullable|string',
        ]);

        // 1. Get or Create Guest (Tamu)
        if (($request->jenis_tamu === 'terdaftar' || !$request->has('jenis_tamu')) && $request->tamu_id) {
            $tamu = Tamu::find($request->tamu_id);
            
            // Update on the fly (jika diubah di form Check-In)
            $isTamuUpdated = false;
            if ($request->filled('instansi_opd') && $tamu->instansi_opd !== $request->instansi_opd) {
                $tamu->instansi_opd = $request->instansi_opd;
                $isTamuUpdated = true;
            }
            if ($request->filled('no_hp') && $tamu->no_hp !== $request->no_hp) {
                $tamu->no_hp = $request->no_hp;
                $isTamuUpdated = true;
            }
            if ($isTamuUpdated) {
                $tamu->save();
            }
        } else {
            // Create New Tamu (Mode: Baru Umum atau Baru ASN)
            $tamu = Tamu::create([
                'nama' => $request->nama,
                'nip' => $request->jenis_tamu === 'asn' ? $request->nip : null,
                'instansi_opd' => $request->instansi_opd,
                'no_hp' => $request->no_hp,
                'alamat' => '-', // Default kosong
            ]);
        }

        // 3. Handle Appointment & Pengaduan (if no appointment_id)
        $appointmentId = $request->appointment_id;
        
        if (!$appointmentId) {
            $pengaduanId = null;
            
            // Create Pengaduan if needed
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
                    'bidang_tujuan_id' => $request->bidang_tujuan_id,
                    'isi_aduan' => $request->isi_aduan,
                    'status' => 'diproses',
                ]);
                
                $pengaduanId = $pengaduan->id;
            }

            $nomorTiketKns = 'KNS-' . Carbon::parse($request->waktu_diajukan)->format('Ymd') . '-' . strtoupper(Str::random(4));

            // Create Appointment
            $appointment = Appointment::create([
                'tamu_id' => $tamu->id,
                'nomor_tiket' => $nomorTiketKns,
                'pengaduan_id' => $pengaduanId,
                'bidang_tujuan_id' => $request->bidang_tujuan_id,
                'pegawai_id' => $request->pegawai_id,
                'keperluan' => $request->keperluan,
                'waktu_diajukan' => $request->waktu_diajukan,
                'status' => 'diproses',
            ]);
            
            $appointmentId = $appointment->id;
        } else {
            // Update Existing Appointment Status
            $appointment = Appointment::find($appointmentId);
            if ($appointment) {
                $appointment->update(['status' => 'diproses']);
                
                // Jika Janji Temu ini berasal dari Pengaduan, otomatis ubah status pengaduan jadi 'diproses'
                if ($appointment->pengaduan_id) {
                    $appointment->pengaduan->update(['status' => 'diproses']);
                }
            }
        }

        // 4. Logika Check-In (Auto vs Manual later)
        $shouldAutoCheckIn = true;
        if (!$request->appointment_id) {
            $waktuDiajukan = Carbon::parse($request->waktu_diajukan);
            // Boleh auto check-in jika waktu diajukan sudah lewat atau <= 5 menit ke depan dari sekarang
            $shouldAutoCheckIn = $waktuDiajukan->isPast() || $waktuDiajukan->copy()->subMinutes(5)->isPast();
        }

        if ($shouldAutoCheckIn) {
            // Create Kunjungan & Check-in right now
            $kunjungan = Kunjungan::create([
                'tamu_id' => $tamu->id,
                'appointment_id' => $appointmentId,
                'bidang_tujuan_id' => $request->bidang_tujuan_id,
                'pegawai_id' => $request->pegawai_id,
                'resepsionis_id' => auth()->id(),
                'waktu_checkin' => Carbon::now(),
                'status' => 'active',
            ]);

            // Kirim Notifikasi Tamu Check-In
            $usersToNotify = \App\Models\User::where('bidang_id', $kunjungan->bidang_tujuan_id)->get();
            if ($usersToNotify->isNotEmpty()) {
                \Illuminate\Support\Facades\Notification::send($usersToNotify, new \App\Notifications\TamuCheckInNotification($kunjungan));
            }

            return redirect()->route('kunjungan.index')->with('success', "Tamu {$tamu->nama} berhasil check-in.");
        } else {
            // Future schedule: Don't check in yet. Set appointment status to disetujui
            $appointment = Appointment::find($appointmentId);
            if ($appointment) {
                $appointment->update(['status' => 'disetujui']);
                
                // Kirim notifikasi WA ke Pegawai / Bidang Tujuan tentang jadwal masa depan
                $usersToNotify = \App\Models\User::where('bidang_id', $appointment->bidang_tujuan_id)->get();
                if ($usersToNotify->isNotEmpty()) {
                    \Illuminate\Support\Facades\Notification::send($usersToNotify, new \App\Notifications\AppointmentBaruNotification($appointment));
                }
            }
            
            return redirect()->route('appointments.index')->with('success', "Jadwal temu untuk {$tamu->nama} berhasil dibuat. Karena waktu masih di masa depan, silakan Check-In tamu tersebut pada saat mereka tiba nanti.");
        }
    }

    public function checkout(Request $request, Kunjungan $kunjungan)
    {
        if (!auth()->user()->hasRole('Resepsionis') && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Hanya Resepsionis atau Super Admin yang dapat melakukan tindakan ini.');
        }

        $request->validate([
            'checkout_status' => 'required|in:selesai,pertemuan_lanjutan',
            // Next appointment validation (if follow-up)
            'waktu_pertemuan_selanjutnya' => 'required_if:checkout_status,pertemuan_lanjutan|nullable|date|after:now',
            'keperluan_selanjutnya' => 'required_if:checkout_status,pertemuan_lanjutan|nullable|string',
            'bidang_selanjutnya_id' => 'required_if:checkout_status,pertemuan_lanjutan|nullable|exists:bidangs,id',
            'pegawai_selanjutnya_id' => 'nullable|exists:pegawais,id',
        ]);

        // 1. Update Kunjungan to Completed
        $kunjungan->update([
            'waktu_checkout' => Carbon::now(),
            'status' => 'completed',
        ]);

        // Kirim Notifikasi Tamu Check-Out ke Pegawai/Bidang Tujuan
        $usersToNotifyCheckout = User::where('bidang_id', $kunjungan->bidang_tujuan_id)->get();
        if ($usersToNotifyCheckout->isNotEmpty()) {
            Notification::send($usersToNotifyCheckout, new \App\Notifications\TamuCheckOutNotification($kunjungan));
        }

        // 1.5 Update Appointment and Pengaduan Status
        if ($kunjungan->appointment) {
            $kunjungan->appointment->update(['status' => 'selesai']);
            
            if ($kunjungan->appointment->pengaduan && $request->checkout_status === 'selesai') {
                $kunjungan->appointment->pengaduan->update(['status' => 'selesai']);
            }
        }

        // 2. Handle Follow-up Appointment creation
        if ($request->checkout_status === 'pertemuan_lanjutan') {
            $appointment = Appointment::create([
                'tamu_id' => $kunjungan->tamu_id,
                'pengaduan_id' => $kunjungan->appointment ? $kunjungan->appointment->pengaduan_id : null,
                'bidang_tujuan_id' => $request->bidang_selanjutnya_id,
                'pegawai_id' => $request->pegawai_selanjutnya_id,
                'keperluan' => $request->keperluan_selanjutnya,
                'waktu_diajukan' => $request->waktu_pertemuan_selanjutnya,
                'status' => 'disetujui', // Auto-approved because created by Resepsionis
            ]);

            // Kirim Notifikasi ke semua Admin Bidang / Pegawai di bidang tujuan
            $usersToNotify = User::where('bidang_id', $request->bidang_selanjutnya_id)->get();
            if ($usersToNotify->isNotEmpty()) {
                Notification::send($usersToNotify, new AppointmentBaruNotification($appointment));
            }

            return redirect()->route('kunjungan.index')->with('success', 'Tamu berhasil check-out & pertemuan selanjutnya telah dijadwalkan.');
        }

        return redirect()->route('kunjungan.index')->with('success', 'Tamu berhasil check-out.');
    }

    public function printCard(Kunjungan $kunjungan)
    {
        if (!auth()->user()->hasRole('Resepsionis') && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Hanya Resepsionis atau Super Admin yang dapat mencetak kartu kunjungan.');
        }

        $kunjungan->load(['tamu', 'bidangTujuan', 'pegawai']);
        return view('kunjungan.print', compact('kunjungan'));
    }
}
