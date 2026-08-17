<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kunjungan;
use App\Models\Pengaduan;
use App\Models\Laporan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;
use Illuminate\Routing\Controllers\HasMiddleware;

class LaporanController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function ($request, $next) {
                $user = auth()->user();
                if (!$user || !$user->hasAnyRole(['Super Admin', 'Kepala BKPSDM', 'Admin Bidang', 'Pegawai'])) {
                    abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman laporan.');
                }
                return $next($request);
            },
        ];
    }

    public function index(Request $request)
    {
        $jenis_laporan = $request->get('jenis_laporan', 'semua');
        $periode_mulai = $request->get('periode_mulai', Carbon::today()->startOfMonth()->toDateString());
        $periode_selesai = $request->get('periode_selesai', Carbon::today()->toDateString());

        // Merge defaults so validation doesn't fail on initial load
        $request->merge([
            'jenis_laporan' => $jenis_laporan,
            'periode_mulai' => $periode_mulai,
            'periode_selesai' => $periode_selesai,
        ]);

        $records = collect();
        $konsultasiRecords = collect();

        // Validasi input
        $request->validate([
            'jenis_laporan' => 'required|in:semua,all,tamu,pengaduan,konsultasi',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
        ]);

        $start = Carbon::parse($periode_mulai)->startOfDay();
        $end = Carbon::parse($periode_selesai)->endOfDay();
        $user = auth()->user();

        // Base Tamu Query
        $tamuQuery = Kunjungan::with(['tamu', 'bidangTujuan', 'pegawai', 'resepsionis', 'appointment.kategoriMasalah.defaultStaff', 'appointment.pengaduan.kategori', 'appointment.pegawai'])
            ->whereBetween('waktu_checkin', [$start, $end]);
            
        if ($user->hasRole('Admin Bidang')) {
            $tamuQuery->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) {
                $tamuQuery->where('pegawai_id', $pegawai->id);
            } else {
                $tamuQuery->where('id', 0);
            }
        }

        // Base Konsultasi Query
        $konsulQuery = \App\Models\KonsultasiOnline::with(['kategori', 'bidang', 'staff', 'asn'])
            ->whereBetween('created_at', [$start, $end]);

        if ($user->hasRole('Admin Bidang')) {
            $konsulQuery->where('bidang_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $konsulQuery->where(function($q) use ($user) {
                $q->where('staff_id', $user->id)
                  ->orWhere('bidang_id', $user->bidang_id);
            });
        }

        // Stats Summary
        $countTamu = (clone $tamuQuery)->count();
        $countKonsultasi = (clone $konsulQuery)->count();
        $countPengaduan = Pengaduan::whereBetween('created_at', [$start, $end])->count();
        $totalAll = $countTamu + $countKonsultasi;

        if ($jenis_laporan === 'semua' || $jenis_laporan === 'all') {
            $records = $tamuQuery->latest()->paginate(10, ['*'], 'tamu_page');
            $konsultasiRecords = $konsulQuery->latest()->paginate(10, ['*'], 'konsul_page');
        } elseif ($jenis_laporan === 'tamu') {
            $records = $tamuQuery->latest()->paginate(15);
        } elseif ($jenis_laporan === 'pengaduan') {
            $query = Pengaduan::with(['kategori', 'bidang'])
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
                
            $records = $query->latest()->paginate(15);
        } else {
            $records = $konsulQuery->latest()->paginate(15);
        }

        return view('laporan.index', compact('records', 'konsultasiRecords', 'jenis_laporan', 'periode_mulai', 'periode_selesai', 'countTamu', 'countKonsultasi', 'countPengaduan', 'totalAll'));
    }

    public function exportExcel(Request $request)
    {
        $jenis_laporan = $request->get('jenis_laporan', 'semua');
        $periode_mulai = $request->get('periode_mulai', Carbon::today()->startOfMonth()->toDateString());
        $periode_selesai = $request->get('periode_selesai', Carbon::today()->toDateString());

        $start = Carbon::parse($periode_mulai)->startOfDay();
        $end = Carbon::parse($periode_selesai)->endOfDay();
        $user = auth()->user();

        // Catat di log laporan
        Laporan::create([
            'jenis_laporan' => $jenis_laporan,
            'periode_mulai' => $periode_mulai,
            'periode_selesai' => $periode_selesai,
            'generated_by' => auth()->id(),
        ]);

        $filename = "Laporan_" . ucfirst($jenis_laporan) . "_{$periode_mulai}_s_d_{$periode_selesai}.csv";
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        if ($jenis_laporan === 'semua' || $jenis_laporan === 'all') {
            $columns = ['No', 'Kanal Layanan', 'Nomor / Kode Tiket', 'Tipe Layanan', 'Nama Pemohon / Tamu', 'NIK / NIP', 'No. HP', 'Instansi / OPD', 'Topik / Kategori', 'Bidang Penanggung Jawab', 'Petugas / Staff', 'Detail Keperluan / Rincian', 'Waktu Masuk / Diajukan', 'Status'];
            
            $callback = function() use($start, $end, $user, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                $no = 1;

                // 1. Data Tamu & Kunjungan Tatap Muka
                $tamuQuery = Kunjungan::with(['tamu', 'bidangTujuan', 'pegawai', 'appointment.kategoriMasalah.bidang', 'appointment.pengaduan.kategori'])
                    ->whereBetween('waktu_checkin', [$start, $end]);
                    
                if ($user->hasRole('Admin Bidang')) {
                    $tamuQuery->where('bidang_tujuan_id', $user->bidang_id);
                } elseif ($user->hasRole('Pegawai')) {
                    $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                    if ($pegawai) $tamuQuery->where('pegawai_id', $pegawai->id);
                    else $tamuQuery->where('id', 0);
                }

                foreach ($tamuQuery->get() as $row) {
                    $topikNama = '-';
                    $kategoriAduanNama = '-';
                    $bidangNama = $row->bidangTujuan->nama_bidang ?? '-';

                    if ($row->appointment && $row->appointment->kategoriMasalah) {
                        $topikNama = $row->appointment->kategoriMasalah->nama_kategori;
                        if ($row->appointment->kategoriMasalah->bidang) {
                            $bidangNama = $row->appointment->kategoriMasalah->bidang->nama_bidang;
                        }
                    }
                    if ($row->appointment && $row->appointment->pengaduan && $row->appointment->pengaduan->kategori) {
                        $kategoriAduanNama = $row->appointment->pengaduan->kategori->nama_kategori;
                        if ($topikNama === '-') $topikNama = $kategoriAduanNama;
                    }

                    $rincianTeks = ($row->appointment && $row->appointment->pengaduan) ? $row->appointment->pengaduan->isi_aduan : $row->keperluan;

                    fputcsv($file, [
                        $no++,
                        'Buku Tamu / Tatap Muka',
                        $row->appointment->nomor_tiket ?? '-',
                        ($row->appointment && $row->appointment->pengaduan_id) ? 'Aduan Tatap Muka' : 'Konsultasi Tatap Muka',
                        $row->tamu->nama ?? '-',
                        $row->tamu->nip ?? $row->tamu->nik ?? '-',
                        $row->tamu->no_hp ?? '-',
                        $row->tamu->instansi_opd ?? '-',
                        $topikNama,
                        $bidangNama,
                        $row->pegawai->nama ?? 'Semua Pegawai',
                        $rincianTeks,
                        $row->waktu_checkin,
                        $row->status
                    ]);
                }

                // 2. Data Layanan Online ASN
                $konsulQuery = \App\Models\KonsultasiOnline::with(['kategori', 'bidang', 'staff'])
                    ->whereBetween('created_at', [$start, $end]);

                if ($user->hasRole('Admin Bidang')) {
                    $konsulQuery->where('bidang_id', $user->bidang_id);
                } elseif ($user->hasRole('Pegawai')) {
                    $konsulQuery->where(function($q) use ($user) {
                        $q->where('staff_id', $user->id)
                          ->orWhere('bidang_id', $user->bidang_id);
                    });
                }

                foreach ($konsulQuery->get() as $row) {
                    fputcsv($file, [
                        $no++,
                        'Layanan Online ASN',
                        $row->kode_tiket,
                        'Konsultasi Online',
                        $row->nama_pemohon,
                        $row->nip_pemohon ?? '-',
                        $row->no_hp_pemohon ?? '-',
                        $row->instansi_pemohon ?? '-',
                        $row->kategori->nama_kategori ?? '-',
                        $row->bidang->nama_bidang ?? 'Umum',
                        $row->staff->name ?? 'Belum Ditentukan',
                        $row->judul,
                        $row->created_at,
                        $row->status
                    ]);
                }

                fclose($file);
            };
        } elseif ($jenis_laporan === 'tamu') {
            $columns = ['No', 'Nomor Tiket', 'Tipe', 'Nama Tamu', 'NIK/NIP', 'No. HP', 'Instansi', 'Topik Masalah', 'Kategori Aduan', 'Bidang Tujuan', 'Pegawai Tujuan', 'Keperluan / Rincian Aduan', 'Tanggal Checkin', 'Tanggal Checkout', 'Status'];
            $callback = function() use($start, $end, $user, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                
                $query = Kunjungan::with(['tamu', 'bidangTujuan', 'pegawai', 'appointment.kategoriMasalah.bidang', 'appointment.pengaduan.kategori'])
                    ->whereBetween('waktu_checkin', [$start, $end]);
                    
                if ($user->hasRole('Admin Bidang')) {
                    $query->where('bidang_tujuan_id', $user->bidang_id);
                } elseif ($user->hasRole('Pegawai')) {
                    $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                    if ($pegawai) $query->where('pegawai_id', $pegawai->id);
                    else $query->where('id', 0);
                }
                
                $records = $query->get();

                foreach ($records as $index => $row) {
                    $topikNama = '-';
                    $kategoriAduanNama = '-';
                    $bidangNama = $row->bidangTujuan->nama_bidang ?? '-';

                    if ($row->appointment && $row->appointment->kategoriMasalah) {
                        $topikNama = $row->appointment->kategoriMasalah->nama_kategori;
                        if ($row->appointment->kategoriMasalah->bidang) {
                            $bidangNama = $row->appointment->kategoriMasalah->bidang->nama_bidang;
                        }
                    }
                    if ($row->appointment && $row->appointment->pengaduan && $row->appointment->pengaduan->kategori) {
                        $kategoriAduanNama = $row->appointment->pengaduan->kategori->nama_kategori;
                        if ($topikNama === '-') {
                            $topikNama = $kategoriAduanNama;
                        }
                    }

                    $rincianTeks = ($row->appointment && $row->appointment->pengaduan) ? $row->appointment->pengaduan->isi_aduan : $row->keperluan;

                    fputcsv($file, [
                        $index + 1,
                        $row->appointment->nomor_tiket ?? '-',
                        ($row->appointment && $row->appointment->pengaduan_id) ? 'Aduan' : 'Konsultasi',
                        $row->tamu->nama ?? '-',
                        $row->tamu->nip ?? $row->tamu->nik ?? '-',
                        $row->tamu->no_hp ?? '-',
                        $row->tamu->instansi_opd ?? '-',
                        $topikNama,
                        $kategoriAduanNama,
                        $bidangNama,
                        $row->pegawai->nama ?? 'Semua Pegawai',
                        $rincianTeks,
                        $row->waktu_checkin,
                        $row->waktu_checkout ?? '-',
                        $row->status
                    ]);
                }
                fclose($file);
            };
        } elseif ($jenis_laporan === 'pengaduan') {
            $columns = ['No', 'Nomor Tiket', 'Nama Pelapor', 'Kontak Pelapor', 'Kategori', 'Bidang Penanggung Jawab', 'Isi Pengaduan', 'Status', 'Tanggal Lapor'];
            $callback = function() use($start, $end, $user, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);

                $query = Pengaduan::with(['kategori', 'bidang'])
                    ->whereBetween('created_at', [$start, $end]);
                    
                if ($user->hasRole('Admin Bidang')) {
                    $query->where('bidang_tujuan_id', $user->bidang_id);
                } elseif ($user->hasRole('Pegawai')) {
                    $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                    if ($pegawai) {
                        $query->whereHas('appointment', function($q) use ($pegawai) {
                            $q->where('pegawai_id', $pegawai->id);
                        });
                    } else $query->where('id', 0);
                }
                
                $records = $query->get();

                foreach ($records as $index => $row) {
                    fputcsv($file, [
                        $index + 1,
                        $row->nomor_tiket,
                        $row->pelapor_nama,
                        $row->pelapor_kontak,
                        $row->kategori->nama_kategori ?? '-',
                        $row->bidang->nama_bidang ?? 'Belum Didisposisi',
                        $row->isi_aduan,
                        $row->status,
                        $row->created_at
                    ]);
                }
                fclose($file);
            };
        } else {
            $columns = ['No', 'Kode Tiket', 'Nama Pemohon ASN', 'NIP Pemohon', 'No. HP', 'Instansi', 'Kategori Layanan', 'Bidang Penanggung Jawab', 'Petugas Staff', 'Judul Konsultasi', 'Metode Penanganan', 'Status', 'Tanggal Pengajuan'];
            $callback = function() use($start, $end, $user, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);

                $query = \App\Models\KonsultasiOnline::with(['kategori', 'bidang', 'staff'])
                    ->whereBetween('created_at', [$start, $end]);

                if ($user->hasRole('Admin Bidang')) {
                    $query->where('bidang_id', $user->bidang_id);
                } elseif ($user->hasRole('Pegawai')) {
                    $query->where(function($q) use ($user) {
                        $q->where('staff_id', $user->id)
                          ->orWhere('bidang_id', $user->bidang_id);
                    });
                }

                $records = $query->get();

                foreach ($records as $index => $row) {
                    fputcsv($file, [
                        $index + 1,
                        $row->kode_tiket,
                        $row->nama_pemohon,
                        $row->nip_pemohon ?? '-',
                        $row->no_hp_pemohon ?? '-',
                        $row->instansi_pemohon ?? '-',
                        $row->kategori->nama_kategori ?? '-',
                        $row->bidang->nama_bidang ?? 'Umum',
                        $row->staff->name ?? 'Belum Ditentukan',
                        $row->judul,
                        $row->metode_penanganan ?? 'Chat',
                        $row->status,
                        $row->created_at
                    ]);
                }
                fclose($file);
            };
        }

        return Response::stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $jenis_laporan = $request->get('jenis_laporan', 'semua');
        $periode_mulai = $request->get('periode_mulai', Carbon::today()->startOfMonth()->toDateString());
        $periode_selesai = $request->get('periode_selesai', Carbon::today()->toDateString());

        $start = Carbon::parse($periode_mulai)->startOfDay();
        $end = Carbon::parse($periode_selesai)->endOfDay();

        Laporan::create([
            'jenis_laporan' => $jenis_laporan,
            'periode_mulai' => $periode_mulai,
            'periode_selesai' => $periode_selesai,
            'generated_by' => auth()->id(),
        ]);

        $user = auth()->user();
        $records = collect();
        $konsultasiRecords = collect();

        // 1. Kunjungan Tamu
        $tamuQuery = Kunjungan::with(['tamu', 'bidangTujuan', 'pegawai', 'appointment.kategoriMasalah.defaultStaff', 'appointment.pengaduan.kategori', 'appointment.pegawai'])
            ->whereBetween('waktu_checkin', [$start, $end]);
            
        if ($user->hasRole('Admin Bidang')) {
            $tamuQuery->where('bidang_tujuan_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
            if ($pegawai) $tamuQuery->where('pegawai_id', $pegawai->id);
            else $tamuQuery->where('id', 0);
        }

        // 2. Konsultasi Online
        $konsulQuery = \App\Models\KonsultasiOnline::with(['kategori', 'bidang', 'staff'])
            ->whereBetween('created_at', [$start, $end]);

        if ($user->hasRole('Admin Bidang')) {
            $konsulQuery->where('bidang_id', $user->bidang_id);
        } elseif ($user->hasRole('Pegawai')) {
            $konsulQuery->where(function($q) use ($user) {
                $q->where('staff_id', $user->id)
                  ->orWhere('bidang_id', $user->bidang_id);
            });
        }

        if ($jenis_laporan === 'semua' || $jenis_laporan === 'all') {
            $records = $tamuQuery->latest()->get();
            $konsultasiRecords = $konsulQuery->latest()->get();
        } elseif ($jenis_laporan === 'tamu') {
            $records = $tamuQuery->latest()->get();
        } elseif ($jenis_laporan === 'pengaduan') {
            $query = Pengaduan::with(['kategori', 'bidang'])
                ->whereBetween('created_at', [$start, $end]);
                
            if ($user->hasRole('Admin Bidang')) {
                $query->where('bidang_tujuan_id', $user->bidang_id);
            } elseif ($user->hasRole('Pegawai')) {
                $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                if ($pegawai) {
                    $query->whereHas('appointment', function($q) use ($pegawai) {
                        $q->where('pegawai_id', $pegawai->id);
                    });
                } else $query->where('id', 0);
            }
            
            $records = $query->latest()->get();
        } else {
            $records = $konsulQuery->latest()->get();
        }

        return view('laporan.pdf', compact('records', 'konsultasiRecords', 'jenis_laporan', 'periode_mulai', 'periode_selesai'));
    }
}
