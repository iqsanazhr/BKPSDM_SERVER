<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Kunjungan Tamu - {{ $kunjungan->tamu->nama }}</title>
    <style>
        @page {
            size: 80mm 120mm;
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 72mm;
            margin: 0 auto;
            padding: 5mm 0;
            text-align: center;
            font-size: 11px;
            color: #000;
            line-height: 1.4;
        }
        .header {
            border-bottom: 1px dashed #000;
            padding-bottom: 4px;
            margin-bottom: 8px;
        }
        .title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 9px;
            margin-top: 2px;
        }
        .card-title {
            font-size: 13px;
            font-weight: bold;
            background-color: #000;
            color: #fff;
            padding: 4px;
            margin: 8px 0;
            text-transform: uppercase;
        }
        .details {
            text-align: left;
            margin-bottom: 10px;
        }
        .details table {
            width: 100%;
            border-collapse: collapse;
        }
        .details td {
            vertical-align: top;
            padding: 3px 0;
        }
        .details td.label {
            width: 35%;
            font-weight: bold;
        }
        .details td.val {
            width: 65%;
        }
        .footer {
            border-top: 1px dashed #000;
            margin-top: 12px;
            padding-top: 6px;
            font-size: 9px;
        }
        .qrcode {
            margin: 10px 0;
            display: inline-block;
            border: 1px solid #000;
            padding: 5px;
            font-size: 10px;
            font-weight: bold;
        }
        .no-print-btn {
            margin-top: 20px;
            padding: 6px 12px;
            background: #000;
            color: #fff;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">BKPSDM</div>
        <div class="subtitle">KABUPATEN BANJARNEGARA</div>
        <div class="subtitle">Jl. Selamanik No. 12 Banjarnegara</div>
    </div>

    <div class="card-title">KARTU TAMU</div>
    @if($kunjungan->appointment && $kunjungan->appointment->pengaduan_id)
        <div style="font-weight: bold; font-size: 14px; margin-top: 5px;">[ ADUAN ASN ]</div>
    @else
        <div style="font-weight: bold; font-size: 14px; margin-top: 5px;">[ KONSULTASI ]</div>
    @endif

    <div class="qrcode">
        <!-- Placeholder barcode/QR -->
        *{{ $kunjungan->id }}-{{ Carbon\Carbon::parse($kunjungan->waktu_checkin)->format('Ymd') }}*
    </div>

    <div class="details">
        <table>
            <tr>
                <td class="label">Nomor Tiket</td>
                <td class="val">: <strong>{{ $kunjungan->appointment->nomor_tiket ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td class="label">Nama Tamu</td>
                <td class="val">: {{ $kunjungan->tamu->nama }}</td>
            </tr>
            <tr>
                <td class="label">Instansi</td>
                <td class="val">: {{ $kunjungan->tamu->instansi_opd ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Bidang</td>
                <td class="val">: {{ $kunjungan->bidangTujuan->nama_bidang ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Pegawai</td>
                <td class="val">: {{ $kunjungan->pegawai->nama ?? 'Semua Pegawai' }}</td>
            </tr>
            <tr>
                <td class="label">Keperluan</td>
                <td class="val">: {{ $kunjungan->keperluan }}</td>
            </tr>
            <tr>
                <td class="label">Waktu Masuk</td>
                <td class="val">: {{ \Carbon\Carbon::parse($kunjungan->waktu_checkin)->format('d-m-Y H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Harap selalu mengenakan kartu ini<br>
        selama berada di lingkungan BKPSDM.<br>
        Kembalikan kartu ke Resepsionis<br>
        saat melakukan Check-Out.<br>
        <br>
        Terima kasih.
    </div>

    <div class="no-print">
        <button class="no-print-btn" onclick="window.print()">Cetak Kartu</button>
        <br>
        <a href="javascript:window.close()" style="font-size:10px; color:#555; display:inline-block; margin-top:10px;">Tutup Halaman</a>
    </div>

    <script>
        // Auto trigger print window
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
