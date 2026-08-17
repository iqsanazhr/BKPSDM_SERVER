<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - BKPSDM Banjarnegara</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #000;
            background-color: #fff;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0;
            text-transform: uppercase;
        }
        .header h2 {
            font-size: 14px;
            margin: 5px 0 0 0;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 11px;
            font-style: italic;
        }
        .report-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-title h3 {
            font-size: 14px;
            margin: 0;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .report-title p {
            margin: 5px 0 0 0;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 15px;
        }
        .meta-table td {
            padding: 3px 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }
        .footer {
            width: 100%;
            margin-top: 30px;
        }
        .footer table {
            width: 100%;
        }
        .footer td {
            text-align: center;
            width: 50%;
        }
        .footer .signature {
            margin-top: 60px;
            font-weight: bold;
        }
        @media print {
            @page {
                size: A4 landscape;
                margin: 15mm;
            }
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Top Action for Manual Trigger if needed -->
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 6px 12px; background-color: #4f46e5; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
            Cetak Dokumen
        </button>
        <button onclick="window.close()" style="padding: 6px 12px; background-color: #ef4444; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-left: 5px;">
            Tutup Halaman
        </button>
    </div>

    <!-- Kop Surat (Resmi Pemerintah Kabupaten Banjarnegara dengan Tabel Simetris) -->
    <div style="border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px;">
        <table style="width: 100%; border: none; border-collapse: collapse;">
            <tr>
                <td style="width: 90px; text-align: left; vertical-align: middle; padding: 0;">
                    <img src="{{ asset('logobanjarnegara.png') }}" alt="Logo Banjarnegara" style="width: 70px; height: auto; display: block;">
                </td>
                <td style="text-align: center; vertical-align: middle; padding: 0;">
                    <h1 style="font-size: 16px; margin: 0; text-transform: uppercase; font-weight: bold; line-height: 1.2;">Pemerintah Kabupaten Banjarnegara</h1>
                    <h2 style="font-size: 14px; margin: 4px 0 0 0; text-transform: uppercase; font-weight: bold; line-height: 1.2;">Badan Kepegawaian dan Pengembangan Sumber Daya Manusia</h2>
                    <p style="margin: 4px 0 0 0; font-size: 11px; font-style: italic; line-height: 1.2;">Jl. Dipayuda No. 22 Banjarnegara, Telp: (0286) 594972, Kode Pos 53411</p>
                </td>
                <td style="width: 90px; padding: 0;"></td> <!-- Balancing Spacer -->
            </tr>
        </table>
    </div>

    <!-- Judul Laporan -->
    <div class="report-title">
        <h3>Laporan Rekapitulasi {{ ($jenis_laporan === 'semua' || $jenis_laporan === 'all') ? 'Semua Jenis Layanan (Buku Tamu & Layanan Online ASN)' : ($jenis_laporan === 'tamu' ? 'Kunjungan Tamu' : ($jenis_laporan === 'pengaduan' ? 'Pengaduan ASN' : 'Layanan Online ASN (Konsultasi)')) }}</h3>
        <p>Periode: {{ \Carbon\Carbon::parse($periode_mulai)->format('d-m-Y') }} s.d. {{ \Carbon\Carbon::parse($periode_selesai)->format('d-m-Y') }}</p>
    </div>

    <!-- Meta Informasi -->
    <table class="meta-table">
        <tr>
            <td style="width: 15%;">Dicetak Oleh</td>
            <td style="width: 2%;">:</td>
            <td>{{ auth()->user()->name }}</td>
            <td style="text-align: right; width: 30%;">Tanggal Cetak: {{ now()->translatedFormat('d F Y H:i') }} WIB</td>
        </tr>
    </table>

    @if($jenis_laporan === 'semua' || $jenis_laporan === 'all')
        <!-- BAGIAN 1: BUKU TAMU & KUNJUNGAN -->
        <h4 style="margin: 15px 0 8px 0; font-size: 12px; text-transform: uppercase; border-bottom: 1px solid #000; padding-bottom: 4px;">
            1. Rekapitulasi Buku Tamu & Kunjungan Tatap Muka (Total: {{ $records->count() }} Data)
        </h4>
        @if($records->isEmpty())
            <p style="text-align: center; padding: 10px; border: 1px dashed #999; font-size: 11px; margin-bottom: 15px;">Tidak ada data buku tamu pada periode ini.</p>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 3%;">No</th>
                        <th style="width: 11%;">No. Tiket</th>
                        <th style="width: 6%;">Tipe</th>
                        <th style="width: 14%;">Nama Tamu</th>
                        <th style="width: 11%;">Instansi/OPD</th>
                        <th style="width: 14%;">Topik Masalah</th>
                        <th style="width: 12%;">Bidang Tujuan</th>
                        <th style="width: 11%;">Petugas Tujuan</th>
                        <th style="width: 10%;">Waktu Check-In/Out</th>
                        <th style="width: 8%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="font-weight: bold; font-family: monospace;">{{ $row->appointment->nomor_tiket ?? '-' }}</td>
                            <td>{{ ($row->appointment && $row->appointment->pengaduan_id) ? 'Aduan' : 'Konsultasi' }}</td>
                            <td style="font-weight: bold;">{{ $row->tamu->nama }}</td>
                            <td>{{ $row->tamu->instansi_opd ?? '-' }}</td>
                            @php
                                $topikNamaPdf = '-';
                                if ($row->appointment && $row->appointment->kategoriMasalah) {
                                    $topikNamaPdf = $row->appointment->kategoriMasalah->nama_kategori;
                                } elseif ($row->appointment && $row->appointment->pengaduan && $row->appointment->pengaduan->kategori) {
                                    $topikNamaPdf = $row->appointment->pengaduan->kategori->nama_kategori;
                                }
                            @endphp
                            <td style="font-weight: bold; color: #1e3b8a;">{{ $topikNamaPdf }}</td>
                            <td>{{ $row->bidangTujuan->nama_bidang ?? '-' }}</td>
                            <td>{{ $row->pegawai->nama ?? ($row->appointment->pegawai->nama ?? 'Semua Petugas') }}</td>
                            <td style="font-size: 10px;">
                                In: {{ \Carbon\Carbon::parse($row->waktu_checkin)->format('d-m-Y H:i') }}
                                @if($row->waktu_checkout)
                                    <br><span style="color: #059669;">Out: {{ \Carbon\Carbon::parse($row->waktu_checkout)->format('d-m-Y H:i') }}</span>
                                @endif
                            </td>
                            <td>{{ strtoupper($row->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- BAGIAN 2: LAYANAN ONLINE ASN -->
        <h4 style="margin: 20px 0 8px 0; font-size: 12px; text-transform: uppercase; border-bottom: 1px solid #000; padding-bottom: 4px;">
            2. Rekapitulasi Layanan Online ASN (Total: {{ $konsultasiRecords->count() }} Data)
        </h4>
        @if($konsultasiRecords->isEmpty())
            <p style="text-align: center; padding: 10px; border: 1px dashed #999; font-size: 11px; margin-bottom: 15px;">Tidak ada data layanan online ASN pada periode ini.</p>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 4%;">No</th>
                        <th style="width: 12%;">Kode Tiket</th>
                        <th style="width: 16%;">Nama ASN & NIP</th>
                        <th style="width: 12%;">Instansi</th>
                        <th style="width: 14%;">Kategori Layanan</th>
                        <th style="width: 12%;">Bidang</th>
                        <th style="width: 12%;">Petugas Staff</th>
                        <th style="width: 12%;">Judul Konsultasi</th>
                        <th style="width: 8%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($konsultasiRecords as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="font-weight: bold; font-family: monospace;">{{ $row->kode_tiket }}</td>
                            <td>
                                <strong>{{ $row->nama_pemohon }}</strong><br>
                                <span style="font-size: 10px; color: #555;">NIP: {{ $row->nip_pemohon ?? '-' }}</span>
                            </td>
                            <td>{{ $row->instansi_pemohon ?? '-' }}</td>
                            <td>{{ $row->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $row->bidang->nama_bidang ?? 'Umum' }}</td>
                            <td>{{ $row->staff->name ?? 'Belum Ditentukan' }}</td>
                            <td>{{ $row->judul }}</td>
                            <td style="text-transform: uppercase; font-weight: bold; font-size: 9px;">{{ str_replace('_', ' ', $row->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    @else
        <!-- Tabel Data Single Mode -->
        @if($records->isEmpty())
            <p style="text-align: center; padding: 20px; border: 1px solid #000;">Tidak ada data pada periode ini.</p>
        @else
            <table class="data-table">
                <thead>
                    @if($jenis_laporan === 'tamu')
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: 11%;">No. Tiket</th>
                            <th style="width: 6%;">Tipe</th>
                            <th style="width: 13%;">Nama Tamu</th>
                            <th style="width: 10%;">Instansi/OPD</th>
                            <th style="width: 15%;">Tipe Masalah</th>
                            <th style="width: 12%;">Bidang Tujuan</th>
                            <th style="width: 11%;">Petugas Tujuan</th>
                            <th style="width: 11%;">Waktu Check-In/Out</th>
                            <th style="width: 8%;">Status</th>
                        </tr>
                    @elseif($jenis_laporan === 'pengaduan')
                        <tr>
                            <th style="width: 4%;">No</th>
                            <th style="width: 14%;">Nomor Tiket</th>
                            <th style="width: 14%;">Nama Pelapor</th>
                            <th style="width: 11%;">Kontak</th>
                            <th style="width: 14%;">Tipe Masalah</th>
                            <th style="width: 14%;">Bidang Jawab</th>
                            <th style="width: 21%;">Isi Pengaduan</th>
                            <th style="width: 8%;">Status</th>
                        </tr>
                    @else
                        <tr>
                            <th style="width: 4%;">No</th>
                            <th style="width: 12%;">Kode Tiket</th>
                            <th style="width: 15%;">Nama ASN / NIP</th>
                            <th style="width: 14%;">Tipe Masalah</th>
                            <th style="width: 12%;">Bidang Jawab</th>
                            <th style="width: 12%;">Petugas Staff</th>
                            <th style="width: 16%;">Judul & Metode</th>
                            <th style="width: 8%;">Status</th>
                            <th style="width: 7%;">Tanggal</th>
                        </tr>
                    @endif
                </thead>
                <tbody>
                    @foreach($records as $index => $row)
                        @if($jenis_laporan === 'tamu')
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="font-weight: bold; font-family: monospace;">{{ $row->appointment->nomor_tiket ?? '-' }}</td>
                                <td>{{ ($row->appointment && $row->appointment->pengaduan_id) ? 'Aduan' : 'Konsultasi' }}</td>
                                <td style="font-weight: bold;">{{ $row->tamu->nama }}</td>
                                <td>{{ $row->tamu->instansi_opd ?? '-' }}</td>
                                @php
                                    $topikNamaPdf = '-';
                                    if ($row->appointment && $row->appointment->kategoriMasalah) {
                                        $topikNamaPdf = $row->appointment->kategoriMasalah->nama_kategori;
                                    } elseif ($row->appointment && $row->appointment->pengaduan && $row->appointment->pengaduan->kategori) {
                                        $topikNamaPdf = $row->appointment->pengaduan->kategori->nama_kategori;
                                    }
                                @endphp
                                <td style="font-weight: bold; color: #4f46e5;">{{ $topikNamaPdf }}</td>
                                @php
                                    $petugasNamaPdf = null;
                                    if ($row->appointment && $row->appointment->kategoriMasalah && $row->appointment->kategoriMasalah->defaultStaff) {
                                        $petugasNamaPdf = $row->appointment->kategoriMasalah->defaultStaff->name;
                                    } elseif ($row->pegawai) {
                                        $petugasNamaPdf = $row->pegawai->nama;
                                    } elseif ($row->appointment && $row->appointment->pegawai) {
                                        $petugasNamaPdf = $row->appointment->pegawai->nama;
                                    }
                                @endphp
                                <td>{{ $row->bidangTujuan->nama_bidang ?? '-' }}</td>
                                <td>{{ $petugasNamaPdf ?? 'Semua Petugas' }}</td>
                                <td>
                                    In: {{ \Carbon\Carbon::parse($row->waktu_checkin)->format('d-m-Y H:i') }}
                                    @if($row->waktu_checkout)
                                        <br><span style="color: #059669;">Out: {{ \Carbon\Carbon::parse($row->waktu_checkout)->format('d-m-Y H:i') }}</span>
                                    @endif
                                </td>
                                <td>{{ strtoupper($row->status) }}</td>
                            </tr>
                        @elseif($jenis_laporan === 'pengaduan')
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="font-weight: bold; font-family: monospace;">{{ $row->nomor_tiket }}</td>
                                <td>{{ $row->pelapor_nama }}</td>
                                <td>{{ $row->pelapor_kontak }}</td>
                                <td>{{ $row->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $row->bidang->nama_bidang ?? 'Belum Didisposisi' }}</td>
                                <td>{{ $row->isi_aduan }}</td>
                                <td style="text-transform: uppercase; font-weight: bold;">{{ $row->status }}</td>
                            </tr>
                        @else
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="font-weight: bold; font-family: monospace;">{{ $row->kode_tiket }}</td>
                                <td>
                                    <strong>{{ $row->nama_pemohon }}</strong><br>
                                    <span style="font-size: 10px; color: #555;">NIP: {{ $row->nip_pemohon ?? '-' }}</span>
                                </td>
                                <td>{{ $row->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $row->bidang->nama_bidang ?? 'Umum' }}</td>
                                <td>{{ $row->staff->name ?? 'Belum Ditentukan' }}</td>
                                <td>
                                    <strong>{{ $row->judul }}</strong><br>
                                    <span style="font-size: 9px; text-transform: uppercase; color: #666;">Metode: {{ str_replace('_', ' ', $row->metode_penanganan ?? 'Chat') }}</span>
                                </td>
                                <td style="text-transform: uppercase; font-weight: bold; font-size: 9px;">{{ str_replace('_', ' ', $row->status) }}</td>
                                <td style="font-size: 10px;">{{ \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        @endif
    @endif

    <!-- Tanda Tangan -->
    <div class="footer">
        <table>
            <tr>
                <td>&nbsp;</td>
                <td>
                    Banjarnegara, {{ now()->translatedFormat('d F Y') }}<br>
                    Petugas BKPSDM Banjarnegara,
                    <div class="signature">
                        {{ auth()->user()->name }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Auto Print Script -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Trigger browser print dialog
            window.print();
        });
    </script>
</body>
</html>
