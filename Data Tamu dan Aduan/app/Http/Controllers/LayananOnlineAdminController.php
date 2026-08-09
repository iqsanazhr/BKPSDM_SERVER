<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LayananOnlineKategori;
use App\Models\KonsultasiOnline;
use App\Models\Bidang;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\AppSetting;

class LayananOnlineAdminController extends Controller
{
    /**
     * Master Data Kategori Layanan Online
     */
    public function indexKategori()
    {
        $kategoriList = LayananOnlineKategori::with(['bidang', 'defaultStaff'])->get();
        $bidangList = Bidang::all();
        $staffList = User::role(['Admin Bidang', 'Pegawai', 'Super Admin'])->get();

        if ($staffList->isEmpty()) {
            $staffList = User::all();
        }

        $showKonsultasiStats = AppSetting::getValue('show_konsultasi_stats', '1') === '1';

        return view('admin.layanan_online.kategori', compact('kategoriList', 'bidangList', 'staffList', 'showKonsultasiStats'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'bidang_id' => 'nullable|exists:bidangs,id',
            'default_staff_id' => 'nullable|exists:users,id',
        ]);

        LayananOnlineKategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
            'bidang_id' => $request->bidang_id,
            'default_staff_id' => $request->default_staff_id,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Kategori Layanan Online berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, LayananOnlineKategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'bidang_id' => 'nullable|exists:bidangs,id',
            'default_staff_id' => 'nullable|exists:users,id',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
            'bidang_id' => $request->bidang_id,
            'default_staff_id' => $request->default_staff_id,
        ]);

        return redirect()->back()->with('success', 'Kategori Layanan Online berhasil diperbarui.');
    }

    public function toggleKategori(LayananOnlineKategori $kategori)
    {
        $kategori->update(['is_active' => !$kategori->is_active]);
        return redirect()->back()->with('success', 'Status kategori berhasil diubah.');
    }

    public function destroyKategori(LayananOnlineKategori $kategori)
    {
        $kategori->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Manajemen & Rekap Semua Konsultasi Online (Super Admin / Kabid)
     */
    public function indexKonsultasi(Request $request)
    {
        $query = KonsultasiOnline::with(['asn', 'kategori', 'bidang', 'staff']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('bidang_id')) {
            $query->where('bidang_id', $request->bidang_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_tiket', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('nama_pemohon', 'like', "%{$search}%")
                  ->orWhere('nip_pemohon', 'like', "%{$search}%");
            });
        }

        $konsultasis = $query->latest()->paginate(15);
        $bidangList = Bidang::all();
        $staffList = User::all();

        return view('admin.layanan_online.konsultasi_index', compact('konsultasis', 'bidangList', 'staffList'));
    }

    /**
     * Eskalasi / Re-assign Staff oleh Kabid atau Admin
     */
    public function reassignStaff(Request $request, KonsultasiOnline $konsultasi)
    {
        $request->validate([
            'staff_id' => 'required|exists:users,id',
            'bidang_id' => 'nullable|exists:bidangs,id',
        ]);

        $konsultasi->update([
            'staff_id' => $request->staff_id,
            'bidang_id' => $request->bidang_id ?? $konsultasi->bidang_id,
        ]);

        return redirect()->back()->with('success', 'Konsultasi berhasil dialihkan ke Staff lain.');
    }

    /**
     * Laporan Kinerja Response Time Staff
     */
    public function laporanKinerja()
    {
        $stats = DB::table('konsultasi_onlines')
            ->select('bidang_id', 
                DB::raw('count(*) as total_konsultasi'),
                DB::raw('SUM(CASE WHEN status = "closed" THEN 1 ELSE 0 END) as total_selesai'),
                DB::raw('SUM(CASE WHEN status != "closed" THEN 1 ELSE 0 END) as total_proses')
            )
            ->groupBy('bidang_id')
            ->get();

        $bidangs = Bidang::pluck('nama_bidang', 'id');

        return view('admin.layanan_online.laporan_kinerja', compact('stats', 'bidangs'));
    }

    /**
     * Toggle Tampilan Statistik Konsultasi di Web Layanan Online
     */
    public function toggleKonsultasiStats()
    {
        $current = AppSetting::getValue('show_konsultasi_stats', '1');
        $newValue = $current === '1' ? '0' : '1';
        AppSetting::setValue('show_konsultasi_stats', $newValue);

        $status = $newValue === '1' ? 'Statistik Layanan Konsultasi' : 'Statistik Bidang & Layanan';
        return redirect()->back()->with('success', 'Statistik web Layanan Online berhasil diubah ke mode: ' . $status . '.');
    }
}
