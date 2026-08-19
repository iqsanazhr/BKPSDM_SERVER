# 🏛️ Modul Data Tamu, Aduan & Server Utama (Laravel Backend)

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL_8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Firebase](https://img.shields.io/badge/Firebase_FCM-FFCA28?style=for-the-badge&logo=firebase&logoColor=black)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire_3-FB70A9?style=for-the-badge&logo=livewire&logoColor=white)

</div>

---

Portal backend utama dan administrasi terpadu untuk pengelolaan **Buku Tamu Digital**, **Pengaduan Masyarakat**, **Workspace Konsultasi Online ASN**, **API Gateway Mobile App**, serta **Engine Push Notifikasi Firebase (FCM)** BKPSDM Kabupaten Banjarnegara.

---

## 📌 Fitur Utama

1. **Dashboard & Monitoring Terpadu:**
   - Rekapitulasi statistik kehadiran tamu harian, mingguan, dan bulanan.
   - Grafik kunjungan per bidang dan status penanganan permohonan.
2. **Buku Tamu Digital & Janji Temu (*Appointments*):**
   - Check-in & Check-out tamu onsite dengan verifikasi foto & tanda tangan digital.
   - Manajemen janji temu masa depan (*future appointments*) dengan sistem notifikasi staf.
3. **Workspace Konsultasi Online Staf:**
   - Tab navigasi berbasis peran (*Tugas Saya*, *Staf Bidang*, *Semua Bidang*).
   - Pengalihan tiket (*transfer konsultasi*) antar-bidang atau antar-staf.
   - Live chat interaktif dengan ASN pemohon.
4. **Push Notification Engine (Firebase Cloud Messaging - FCM):**
   - Push notifikasi otomatis ke HP staf saat tamu check-in, ada chat masuk, konsultasi dialihkan, atau ada janji temu baru.
5. **RESTful API Gateway (Sanctum Auth):**
   - Endpoint backend untuk aplikasi mobile **SAPA BKPSDM (Flutter)**.
6. **Integrasi WhatsApp Gateway:**
   - Webhook penerima pesan WhatsApp dan trigger notifikasi otomatis via WhatsApp Bot.

---

## ⚙️ Persyaratan Sistem

- **PHP:** `^8.2` atau `^8.3` (Ekstensi: `pdo_mysql`, `curl`, `openssl`, `mbstring`, `fileinfo`, `gd`)
- **Composer:** `^2.x`
- **Node.js & NPM:** Node `v20+` / `v24+` & NPM
- **Database:** MySQL / MariaDB (Port default `3306`)

---

## 🚀 Panduan Instalasi & Menjalankan

### 1. Masuk ke Direktori Modul
```powershell
cd "D:\lokal bkpsdm\Data Tamu dan Aduan"
```

### 2. Instalasi Dependensi
```powershell
composer install
npm install
npm run build
```

### 3. Konfigurasi Environment (`.env`)
Salin file konfigurasi dan generate application key jika diperlukan:
```powershell
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

Konfigurasi database utama pada `.env`:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bkpsdm_tamu_aduan
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Konfigurasi Firebase FCM
Letakkan file Google Service Account `firebase-auth.json` pada folder storage:
```text
storage/app/firebase-auth.json
```

### 5. Migrasi & Seeding Database
```powershell
php artisan migrate --seed
```

### 6. Menjalankan Server
```powershell
# Jalankan web server Laravel pada port 8000
php artisan serve --port=8000

# Jalankan Queue Worker (Terminal Terpisah)
php artisan queue:work
```



---

## 📂 Struktur Direktori Penting

```text
Data Tamu dan Aduan/
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/
│   │   │   └── StaffApiController.php   # REST API untuk Aplikasi Mobile Flutter
│   │   ├── StaffKonsultasiController.php# Controller Workspace Konsultasi Web
│   │   └── GuestController.php          # Controller Manajemen Buku Tamu
│   ├── Models/
│   │   ├── Appointment.php              # Model Kunjungan / Tamu
│   │   ├── KonsultasiOnline.php         # Model Tiket Konsultasi
│   │   ├── KonsultasiMessage.php        # Model Pesan Live Chat
│   │   └── User.php                     # Model Pengguna & Relasi Role/Bidang
│   └── Services/
│       └── FcmService.php               # Service Pengiriman Push Notifikasi Firebase HTTP v1
├── database/
│   ├── migrations/                      # Skema Tabel Database
│   └── seeders/                         # Seeder Akun, Master Bidang & Kategori
├── resources/
│   └── views/                           # Blade Templates Admin & Staf Web
├── storage/
│   └── app/
│       └── firebase-auth.json           # Firebase Service Account Credentials
└── wa-bot/                              # Sub-modul WhatsApp Gateway Server (Node.js)
```
