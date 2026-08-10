<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Tamu;
use App\Models\Kunjungan;
use App\Models\Appointment;
use App\Models\Pengaduan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $kunjunganAktifQuery = Kunjungan::where('status', 'active');
        $janjiHariIniQuery = Appointment::whereDate('waktu_diajukan', Carbon::today())->whereIn('status', ['disetujui', 'diproses']);
        $aduanPendingQuery = Pengaduan::where('status', 'pending');
        $recentActiveQuery = Appointment::with(['tamu', 'bidangTujuan'])
            ->whereDate('waktu_diajukan', Carbon::today())
            ->whereIn('status', ['disetujui', 'diproses']);

        if ($user->hasRole('Admin Bidang')) {
            $kunjunganAktifQuery->where('bidang_tujuan_id', $user->bidang_id);
            $janjiHariIniQuery->where('bidang_tujuan_id', $user->bidang_id);
            $aduanPendingQuery->where('bidang_tujuan_id', $user->bidang_id);
            $recentActiveQuery->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $kunjunganAktifQuery->where('pegawai_id', $pegawai->id);
                $janjiHariIniQuery->where('pegawai_id', $pegawai->id);
                // Aduan biasanya diurus level Bidang, namun Pegawai tetap bisa melihat aduan untuk bidangnya
                $aduanPendingQuery->where('bidang_tujuan_id', $user->bidang_id);
                $recentActiveQuery->where('pegawai_id', $pegawai->id);
            } else {
                $kunjunganAktifQuery->where('id', 0);
                $janjiHariIniQuery->where('id', 0);
                $aduanPendingQuery->where('id', 0);
                $recentActiveQuery->where('id', 0);
            }
        }

        $stats = [
            'total_tamu' => Tamu::count(), // Total tamu sifatnya global/master data
            'kunjungan_aktif' => $kunjunganAktifQuery->count(),
            'janji_hari_ini' => $janjiHariIniQuery->count(),
            'aduan_pending' => $aduanPendingQuery->count(),
        ];

        // Fetch recent active visits (Appointments today that are disetujui or diproses)
        $recentActive = $recentActiveQuery->orderBy('waktu_diajukan', 'asc')
            ->limit(10)
            ->get();

        // 1. Data Tren Kunjungan 7 Hari Terakhir (Optimized: Single aggregated query)
        $startDate = Carbon::today()->subDays(6)->startOfDay();
        $endDate = Carbon::today()->endOfDay();

        $rawTrend = Kunjungan::whereBetween('waktu_checkin', [$startDate, $endDate])
            ->selectRaw('DATE(waktu_checkin) as date_val, COUNT(*) as total')
            ->groupBy('date_val')
            ->pluck('total', 'date_val')
            ->toArray();

        $kunjunganTrend = [];
        $kunjunganLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $dateObj = Carbon::today()->subDays($i);
            $dateKey = $dateObj->toDateString();
            $kunjunganLabels[] = $dateObj->translatedFormat('d M');
            $kunjunganTrend[] = $rawTrend[$dateKey] ?? 0;
        }

        // 2. Data Pengaduan per Kategori
        $kategoriStats = \App\Models\KategoriPengaduan::withCount('pengaduans')->get();
        $kategoriLabels = $kategoriStats->pluck('nama_kategori')->toArray();
        $kategoriData = $kategoriStats->pluck('pengaduans_count')->toArray();

        return view('dashboard', compact('stats', 'recentActive', 'kunjunganTrend', 'kunjunganLabels', 'kategoriLabels', 'kategoriData'));
    }

    public function markAllNotificationsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    public function getUnreadNotifications()
    {
        $user = auth()->user();
        $unread = $user->unreadNotifications()->take(10)->get()->map(function($notification) {
            $data = $notification->data ?? [];
            $type = $data['type'] ?? 'info';
            
            $link = '#';
            if ($type === 'disposisi') {
                $link = route('pengaduan.show', $data['pengaduan_id'] ?? 1);
            } elseif ($type === 'appointment') {
                $link = route('appointments.index');
            } elseif ($type === 'konsultasi') {
                $link = route('staff.konsultasi.index');
            }

            return [
                'id' => $notification->id,
                'title' => $data['title'] ?? 'Notifikasi Baru',
                'message' => $data['message'] ?? '',
                'type' => $type,
                'type_label' => ucfirst($type),
                'link' => $link,
                'created_at_human' => $notification->created_at->diffForHumans(),
            ];
        });

        return response()->json([
            'count' => $user->unreadNotifications()->count(),
            'notifications' => $unread,
        ]);
    }
}
