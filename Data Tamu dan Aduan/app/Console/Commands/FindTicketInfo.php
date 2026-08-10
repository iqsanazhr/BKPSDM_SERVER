<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pengaduan;
use App\Models\KonsultasiOnline;

class FindTicketInfo extends Command
{
    protected $signature = 'ticket:find {code}';
    protected $description = 'Cari informasi detail tiket aduan/kunjungan/konsultasi';

    public function handle()
    {
        $code = trim($this->argument('code'));

        $aduan = Pengaduan::where('nomor_tiket', 'like', "%{$code}%")->first();
        if ($aduan) {
            $this->info("=== DETAIL TIKET PENGADUAN ===");
            $this->line("Modul           : Form Tamu & Pengaduan (Pelaporan Masalah/Aduan Publik & ASN)");
            $this->line("Nomor Tiket     : {$aduan->nomor_tiket}");
            $this->line("Nama Pelapor    : {$aduan->pelapor_nama}");
            $this->line("NIP Pelapor     : " . ($aduan->pelapor_nip ?? '-'));
            $this->line("Instansi        : " . ($aduan->pelapor_instansi ?? '-'));
            $this->line("Isi Aduan       : {$aduan->isi_aduan}");
            $this->line("Status          : {$aduan->status}");
            $this->line("Tanggal Buat    : {$aduan->created_at}");
            return;
        }

        $konsultasi = KonsultasiOnline::where('kode_tiket', 'like', "%{$code}%")->first();
        if ($konsultasi) {
            $this->info("=== DETAIL TIKET KONSULTASI ONLINE ===");
            $this->line("Modul           : Layanan Online (Konsultasi & Tanya Jawab ASN via Chat/GMeet)");
            $this->line("Kode Tiket      : {$konsultasi->kode_tiket}");
            $this->line("Nama Pemohon    : {$konsultasi->nama_pemohon}");
            $this->line("NIP Pemohon     : " . ($konsultasi->nip_pemohon ?? '-'));
            $this->line("Instansi        : " . ($konsultasi->instansi_pemohon ?? '-'));
            $this->line("Judul/Masalah   : {$konsultasi->judul}");
            $this->line("Deskripsi       : {$konsultasi->deskripsi}");
            $this->line("Status          : {$konsultasi->status}");
            $this->line("Tanggal Buat    : {$konsultasi->created_at}");
            return;
        }

        $this->error("Tiket dengan kode '{$code}' tidak ditemukan.");
    }
}
