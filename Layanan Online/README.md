# 🌐 Modul Layanan Online ASN (Portal Konsultasi Kepegawaian)

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL_8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire_3-FB70A9?style=for-the-badge&logo=livewire&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=black)

</div>

---

Portal web mandiri bagi ASN (Aparatur Sipil Negara) di lingkungan Pemerintah Kabupaten Banjarnegara untuk mengajukan konsultasi kepegawaian, verifikasi data SIMPEG/SKP, mutasi, kenaikan pangkat, dan berinteraksi melalui **Live Chat Realtime** dengan Staf PIC BKPSDM.

---

## 📌 Fitur Utama

1. **Pengajuan Konsultasi Online Mandiri:**
   - Formulir pengajuan konsultasi cepat berdasarkan kategori layanan kepegawaian.
   - Unggah lampiran berkas pendukung (PDF, JPG, PNG).
2. **Sistem Tiket & Tracking Transparan:**
   - Setiap pengajuan mendapatkan **Kode Tiket Unik** (contoh: `KNS-20260819-SIMPEG`).
   - ASN dapat melacak progress tiket tanpa perlu datang langsung ke kantor.
3. **Ruang Chat Interaktif ASN ↔ Staf:**
   - Obrolan langsung dengan staf bidang yang menangani permasalahan.
   - Dukungan link Google Meet otomatis jika dialihkan ke konsultasi daring/tatap muka.
4. **Shared Database & Multi-Tenant:**
   - Terkoneksi secara *seamless* ke database terpusat `bkpsdm_tamu_aduan` bersama modul Data Tamu dan aplikasi Mobile SAPA BKPSDM.

---

## ⚙️ Persyaratan Sistem

- **PHP:** `^8.2` atau `^8.3`
- **Composer:** `^2.x`
- **Database:** MySQL `bkpsdm_tamu_aduan` (Port `3306`)
- **Port Layanan:** `8002`

---

## 🚀 Panduan Menjalankan

### 1. Masuk ke Direktori Modul
```powershell
cd "D:\lokal bkpsdm\Layanan Online"
```

### 2. Instalasi Dependensi PHP
```powershell
composer install
```

### 3. Konfigurasi Environment (`.env`)
Pastikan file `.env` mengarah ke database bersama:
```ini
APP_NAME="BKPSDM Layanan Online"
APP_ENV=local
APP_KEY=base64:kGu2ikrbz6lWjM+5x7+0KGWEe0N5wqxZmGXT19S/Qm0=
APP_DEBUG=true
APP_URL=http://localhost:8002

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bkpsdm_tamu_aduan
DB_USERNAME=root
DB_PASSWORD=

DATATAMU_APP_URL=http://localhost:8000
LAYANANONLINE_APP_URL=http://localhost:8002
SURVEY_APP_URL=http://localhost:8001
WA_BOT_URL=http://localhost:3000
```

### 4. Storage Link
```powershell
php artisan storage:link
```

### 5. Menjalankan Server
```powershell
php artisan serve --port=8002
```

Akses portal melalui browser: [http://localhost:8002](http://localhost:8002)

---

## 📂 Struktur Direktori Utama

```text
Layanan Online/
├── app/
│   ├── Http/Controllers/
│   │   └── KonsultasiController.php  # Pengajuan & Chat Konsultasi ASN
│   └── Models/
│       ├── KonsultasiOnline.php      # Relasi Tiket Konsultasi
│       └── KonsultasiMessage.php     # Relasi Pesan Chat
├── resources/
│   └── views/                        # Blade Templates Portal ASN
└── routes/
    └── web.php                       # Routing Layanan Online ASN
```
