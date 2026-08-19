# 🏢 Modul Form Tamu Onsite (Kios Digital Lobi BKPSDM)

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL_8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Camera API](https://img.shields.io/badge/HTML5_Webcam-Snapshot-FF6F00?style=for-the-badge&logo=html5&logoColor=white)

</div>

---

Aplikasi web *self-service kiosk* yang dipasang pada tablet/komputer layar sentuh di **Lobi Depan BKPSDM Kabupaten Banjarnegara** untuk pencatatan mandiri tamu/pengunjung fisik, pengambilan foto wajah, dan pencetakan tiket antrean.

---

## 📌 Fitur Utama

1. **Check-In Mandiri Tamu (*Self Check-In*):**
   - Input identitas tamu (Nama, NIP/NIK, Asal Instansi/OPD, No HP WhatsApp).
   - Pemilihan Bidang dan Pegawai yang dituju.
2. **Kamera & Snapshot Wajah Pengunjung:**
   - Fitur integrasi webcam/kamera tablet untuk verifikasi kehadiran fisik.
3. **Pencetakan Tiket / QR Code Kunjungan:**
   - Menghasilkan bukti tanda masuk digital / cetak struk tiket kunjungan.
4. **Trigger Push Notifikasi Otomatis:**
   - Setelah check-in berhasil, sistem secara instan mengirimkan notifikasi WhatsApp ke pengunjung dan **Push Notifikasi FCM** ke HP Staf PIC terkait.

---

## ⚙️ Persyaratan Sistem

- **PHP:** `^8.2` atau `^8.3`
- **Composer:** `^2.x`
- **Node.js & NPM:** Node `v20+` / `v24+` & NPM
- **Database:** MySQL `bkpsdm_tamu_aduan` (Port `3306`)
- **Port Layanan:** `8003`

---

## 🚀 Panduan Menjalankan

### 1. Masuk ke Direktori Modul
```powershell
cd "D:\lokal bkpsdm\Form Tamu"
```

### 2. Instalasi Dependensi
```powershell
composer install
npm install
npm run build
```

### 3. Konfigurasi Environment (`.env`)
```ini
APP_NAME="BKPSDM Form Tamu"
APP_ENV=local
APP_KEY=base64:jHGx/J6wi+04mem0/h73EzLTJkI7f6yQTRRwFU0W0dI=
APP_DEBUG=true
APP_URL=http://localhost:8003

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
php artisan serve --port=8003
```

Akses portal melalui browser: [http://localhost:8003](http://localhost:8003)

---

## 📂 Struktur Direktori Utama

```text
Form Tamu/
├── app/
│   ├── Http/Controllers/
│   │   └── GuestCheckinController.php # Logika Check-In & Simpan Foto Tamu
│   └── Models/
│       └── Appointment.php            # Relasi Database Kunjungan Tamu
├── resources/
│   └── views/                         # Blade Template Kios Layar Sentuh Lobi
└── routes/
    └── web.php                        # Routing Kios Tamu Onsite
```
