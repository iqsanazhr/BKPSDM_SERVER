# 🏛️ Sistem Informasi BKPSDM Kabupaten Banjarnegara (Server Lokal)

Sistem Informasi terintegrasi untuk **Badan Kepegawaian dan Pengembangan Sumber Daya Manusia (BKPSDM)** Kabupaten Banjarnegara. Mencakup pengelolaan buku tamu digital, pengaduan masyarakat, survei kepuasan (IKM), layanan konsultasi online ASN, serta aplikasi mobile Android untuk staf.

---

## 📐 Arsitektur Sistem & Environment Lokal

Sistem ini dikembangkan dengan arsitektur **multi-application monorepo** yang dijalankan **100% di Server Lokal / Localhost** (menggunakan Laragon MySQL dan Local Public File Storage).

```
BKPSDM TAMU DAN ADUAN/
├── Data Tamu dan Aduan/    # 🖥️  Portal Admin & API Mobile (Laravel) — Port 8000
│   ├── wa-bot/             # 🤖 WhatsApp Bot Gateway (Node.js) — Port 3000
│   └── ...
├── survey/                 # 📊 Platform Survei Publik IKM (Laravel) — Port 8001
├── Layanan Online/         # 💬 Layanan Konsultasi Online ASN (Laravel) — Port 8002
├── Form Tamu/              # 📋 Form Registrasi Tamu Digital Onsite (Laravel) — Port 8003
├── android app/            # 📱 Aplikasi Mobile Staf ASN (Flutter)
├── shared_storage/         # 📂 Penyimpanan bersama lokal (storage/app/public)
├── jalankan_semua.bat      # 🚀 Script otomatisasi 7 layanan lokal
└── README.md
```

---

## 💡 Fitur Utama & Logika Bisnis Terbaru

### 1. Master Data "Kelola Masalah" Terpusat
* Master data kategori layanan disatukan dalam **"Kelola Masalah"** (tabel `layanan_online_kategori`).
* Digunakan bersama oleh **Web Data Tamu & Aduan**, **Layanan Online ASN**, dan **Aplikasi Mobile Android**.
* Setiap data masalah sudah terhubung langsung ke **Bidang Tujuan** dan **Staf Penanggung Jawab Default**.

### 2. Form Pendaftaran Kunjungan / Aduan Langsung "Pilih Masalah"
* **Penyederhanaan Form**: Pengunjung/Resepsionis **tidak perlu lagi memilih Bidang dan Pegawai secara manual**.
* Pengunjung cukup memilih **Topik Masalah / Kategori Layanan**.
* System backend secara otomatis (*auto-assign*) menentukan `bidang_tujuan_id` dan `pegawai_id` berdasarkan masalah yang dipilih.

### 3. Fitur Alihkan Penanganan Konsultasi (Transfer Staf)
* Staf ASN maupun Admin Bidang dapat mengalihkan permohonan konsultasi aktif ke staf lain melalui tombol **"Alihkan Penanganan"** (di Web Admin & Mobile App).
* **Catatan Sistem Otomatis**: Riwayat chat otomatis menampilkan pengumuman pengalihan:  
  `🔄 PENANGANAN KONSULTASI DIALIHKAN dari [Nama Staf A] ke [Nama Staf B]`
* **Notifikasi WhatsApp**: Sistem secara otomatis mengirim pesan WA ke nomor Staf penerima bahwa permohonan telah dialihkan kepadanya.
* Penanganan staf lama berhenti, dan tiket secara penuh diteruskan ke staf baru.

### 4. Hak Akses & Privasi (Admin Bidang & Staff)
* **Admin Bidang**: Dapat membuka, membaca, dan merespon seluruh percakapan/chat staf yang berada dalam bidang yang sama.
* **Super Admin**: Memiliki akses penuh membuka chat di seluruh bidang.
* **Resepsionis**: Memiliki akses melihat daftar permohonan tanpa bisa membaca percakapan pribadi chat konsultasi.

### 5. Local Storage & Local Database
* Database MySQL Lokal Laragon: `bkpsdm_tamu_aduan` (`127.0.0.1:3306`).
* File Storage: Menggunakan `FILESYSTEM_DISK=public` (Lokal `storage/app/public` / `public/storage`), tanpa menggunakan S3 Cloud / Supabase.

---

## 🗂️ Rincian Modul Aplikasi

### 1. Portal Admin — Data Tamu & Pengaduan (`/Data Tamu dan Aduan`)
* **Port**: `http://127.0.0.1:8000`
* **Fitur**: Check-in Tamu Digital (QR Code/Form Pilih Masalah), Manajemen Pengaduan, Janji Temu, **Kelola Masalah**, Rekap Laporan PDF, WhatsApp Gateway (`:3000`), REST API Sanctum untuk Mobile App.
* **Tech Stack**: Laravel 12, Tailwind CSS, Vite, Livewire, Laravel Sanctum, DomPDF.

### 2. Platform Survei Publik (`/survey`)
* **Port**: `http://127.0.0.1:8001`
* **Fitur**: Form Survei Kepuasan Masyarakat (IKM - 9 unsur Permenpan-RB), Kalkulasi IKM Real-Time, Grafik Tren & Toggle Tampilan IKM.
* **Tech Stack**: Laravel 12, Tailwind CSS.

### 3. Layanan Konsultasi Online ASN (`/Layanan Online`)
* **Port**: `http://127.0.0.1:8002`
* **Fitur**: Portal Konsultasi Publik berbasis nomor tiket unik, Live Chat Real-Time dengan Staf ASN, Unggah Lampiran, Penjadwalan Pertemuan / Google Meet, Fitur Alihkan Penanganan.
* **Tech Stack**: Laravel 12, Tailwind CSS, Livewire.

### 4. Aplikasi Mobile ASN (`/android app`)
* **Platform**: Android App (Flutter 3.x)
* **Fitur**: Login Sanctum, Monitoring Buku Tamu & Konsultasi Online, Form Kunjungan Baru via *Pilih Masalah*, Live Chat Room dengan fitur *Alihkan Penanganan*, Rekap Statistics & Kalender.
* **Tech Stack**: Flutter 3.x, Dart, Provider State Management, HTTP API (`http://10.0.2.2:8000/api/v1/`).

---

## ⚙️ Persyaratan Lingkungan Lokal

| Software | Versi Minimum | Keterangan |
|---|---|---|
| **Laragon / XAMPP** | Rekomendasi Laragon | Apache/Nginx + MySQL 8.0/10.x |
| **PHP** | ≥ 8.2 | Ekstensi pdo, mysqli, mbstring, gd |
| **Composer** | ≥ 2.x | Manajer paket PHP |
| **Node.js & npm** | ≥ 18.x / ≥ 9.x | Untuk Vite & WA Bot |
| **Flutter SDK** | ≥ 3.x | Untuk kompilasi aplikasi mobile Android |

---

## 🚀 Cara Menjalankan di Server Lokal

### 1. Pengaturan Database & Storage (Sekali Saja)
1. Buat database baru bernama **`bkpsdm_tamu_aduan`** di MySQL Laragon (`127.0.0.1:3306`).
2. Pastikan file `.env` di seluruh folder aplikasi mengarah ke database lokal tersebut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bkpsdm_tamu_aduan
   DB_USERNAME=root
   DB_PASSWORD=
   FILESYSTEM_DISK=public
   ```
3. Jalankan migrasi dan seeder awal di folder `Data Tamu dan Aduan`:
   ```bash
   cd "Data Tamu dan Aduan"
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

### 2. Menjalankan Semua Layanan dengan `jalankan_semua.bat`
Klik dua kali file **`jalankan_semua.bat`** di direktori utama. Script batch ini akan membuka **6 jendela terminal CMD** secara otomatis:

| # | Service Terminal | URL Lokal | Perintah |
|---|---|---|---|
| 1 | **Server Utama (Admin)** | http://127.0.0.1:8000 | `php artisan serve` |
| 2 | **Vite Frontend Assets** | — | `npm run dev` |
| 3 | **Queue Worker** | — | `php artisan queue:work` |
| 4 | **WhatsApp Bot** | http://127.0.0.1:3000 | `npm start` |
| 5 | **Server Survei Publik** | http://127.0.0.1:8001 | `php artisan serve --port=8001` |
| 6 | **Server Layanan Online** | http://127.0.0.1:8002 | `php artisan serve --port=8002` |

> **⚠️ Catatan:** Biarkan terminal-terminal tersebut tetap terbuka selama aplikasi digunakan.

### 3. Menjalankan Aplikasi Mobile Android
```bash
cd "android app"
flutter run
```
> Gunakan `http://10.0.2.2:8000` jika dijalankan melalui Android Emulator.

---

## 🔐 Hak Akses (RBAC)

1. **Super Admin**: Akses penuh ke seluruh modul, bidang, dan percakapan.
2. **Admin Bidang**: Pengelolaan data bidang, membaca & merespon chat konsultasi seluruh staf di bidangnya, serta mengalihkan penanganan permohonan.
3. **Staf ASN**: Menerima dan merespon permohonan konsultasi yang ditugaskan kepadanya.
4. **Resepsionis**: Pengelolaan buku tamu & check-in tamu digital.

---

<p align="center">
  Dikembangkan untuk <strong>BKPSDM Kabupaten Banjarnegara</strong><br>
  <strong>© 2026 — Lingkungan Server Lokal</strong>
</p>
