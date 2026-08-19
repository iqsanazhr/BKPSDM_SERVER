# 🏛️ Ekosistem Aplikasi BKPSDM Kabupaten Banjarnegara

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Flutter](https://img.shields.io/badge/Flutter_3.x-02569B?style=for-the-badge&logo=flutter&logoColor=white)
![Dart](https://img.shields.io/badge/Dart_3.x-0175C2?style=for-the-badge&logo=dart&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL_8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Node.js](https://img.shields.io/badge/Node.js-339933?style=for-the-badge&logo=node.js&logoColor=white)
![Firebase](https://img.shields.io/badge/Firebase_FCM-FFCA28?style=for-the-badge&logo=firebase&logoColor=black)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![WhatsApp](https://img.shields.io/badge/WhatsApp_API-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)

</div>

---

Repositori monorepo resmi untuk seluruh sistem digital terpadu pada **Badan Kepegawaian dan Pengembangan Sumber Daya Manusia (BKPSDM)** Pemerintah Kabupaten Banjarnegara.

Sistem ini mengintegrasikan Buku Tamu Digital, Pengaduan Masyarakat, Survei Kepuasan Masyarakat (IKM), Konsultasi Online ASN, Gateway Notifikasi WhatsApp, Push Notification Firebase (FCM), serta Aplikasi Mobile Android **SAPA BKPSDM**.

---

## 🗺️ Peta Arsitektur Ekosistem

```text
D:\lokal bkpsdm\
├── 📂 Data Tamu dan Aduan/   # 🖥️  Portal Admin, Backend Utama & API Gateway (Laravel 13) — Port 8000
│   ├── 📂 wa-bot/            # 🤖 WhatsApp Gateway Bot Microservice (Node.js/Baileys) — Port 3000
│   └── 📄 README.md          # 📘 Dokumentasi Backend & API
├── 📂 android app/           # 📱 SAPA BKPSDM: Mobile App Staf & Pimpinan (Flutter)
│   └── 📄 README.md          # 📘 Dokumentasi Mobile App Flutter
├── 📂 Layanan Online/        # 🌐 Portal Konsultasi Online & Live Chat ASN (Laravel 13) — Port 8002
│   └── 📄 README.md          # 📘 Dokumentasi Layanan Online
├── 📂 survey/                # 📊 Portal Survei Indeks Kepuasan Masyarakat / IKM (Laravel 13) — Port 8001
│   └── 📄 README.md          # 📘 Dokumentasi Survei IKM
├── 📂 Form Tamu/             # 🏢 Kios Self-Service Check-In Tamu Lobi (Laravel 13) — Port 8003
│   └── 📄 README.md          # 📘 Dokumentasi Kios Form Tamu
├── 📂 shared_storage/        # 🗄️ Penyimpanan file bersama (lampiran chat, bukti berkas)
├── 📄 jalankan_semua.bat     # 🚀 Script otomatisasi menjalankan 7 layanan bersamaan
├── 📄 PANDUAN_IMPLEMENTASI.md# 📖 Panduan lengkap instalasi, Firebase FCM & Domain Lokal
└── 📄 README.md              # 📄 Panduan Utama Repositori
```

---

## 🌐 Ringkasan Modul & Port Layanan

| No | Modul / Folder | Port | URL Akses Default | Dokumentasi Teknis |
|:---:|---|:---:|---|---|
| **1** | **Server Utama & Admin** | `8000` | `http://localhost:8000` | [Baca README Data Tamu](file:///d:/lokal%20bkpsdm/Data%20Tamu%20dan%20Aduan/README.md) |
| **2** | **SAPA BKPSDM (Mobile)** | Mobile | APK Android | [Baca README Android App](file:///d:/lokal%20bkpsdm/android%20app/README.md) |
| **3** | **Layanan Online ASN** | `8002` | `http://localhost:8002` | [Baca README Layanan Online](file:///d:/lokal%20bkpsdm/Layanan%20Online/README.md) |
| **4** | **Survei IKM Publik** | `8001` | `http://localhost:8001` | [Baca README Survey](file:///d:/lokal%20bkpsdm/survey/README.md) |
| **5** | **Form Tamu Onsite Lobi** | `8003` | `http://localhost:8003` | [Baca README Form Tamu](file:///d:/lokal%20bkpsdm/Form%20Tamu/README.md) |
| **6** | **WhatsApp Gateway Bot** | `3000` | `http://localhost:3000` | [Baca README WhatsApp Bot](file:///d:/lokal%20bkpsdm/Data%20Tamu%20dan%20Aduan/wa-bot/README.md) |

---

## ⚡ Cara Menjalankan Cepat (*Quick Start*)

### 1. Jalankan Seluruh Server Sekaligus
Cukup klik dua kali (*double click*) file **`jalankan_semua.bat`** di folder utama atau jalankan via terminal:
```powershell
.\jalankan_semua.bat
```

### 2. Jalankan Aplikasi Mobile (Flutter)
```powershell
cd "android app"
flutter run
```

---

## 🔐 Akun Akses Default

| Peran (*Role*) | Nama Pengguna | NIP / Username | Password |
|---|---|---|---|
| **Super Admin** | Super Administrator | `admin@bkpsdm.local` / `admin` | `password123` |
| **Kepala BKPSDM** | ESTI WIDODO, S.STP., M.Si | `197508151996031001` / `esti.widodo` | `password123` |
| **Admin Bidang I (Sekretariat)** | Juwariyah, S.E. | `198801012015030103` / `juwariyah` | `password123` |
| **Admin Bidang II (Pengadaan & Bangkom)** | Noviar Bagus Sulistyanto, S.Kom | `198801012015030115` / `noviar` | `password123` |
| **Admin Bidang III (Mutasi & Promosi)** | HERMY DWI UTAMI, SH, M.Hum | `198801012015030123` / `hermy` | `password123` |
| **Admin Bidang IV (Kinerja & Penghargaan)** | SEPTA IMINDIA LUSIANI, SE | `198801012015030130` / `septa` | `password123` |
| **Staf PIC / Pegawai (Bidang II)** | Haris Widodo, S.Kom | `198801012015030118` / `haris` | `password123` |

---

## 📘 Panduan Deployment & Konfigurasi Lanjutan

Untuk petunjuk teknis lebih detail mengenai:
- Penyiapan database dan symlink storage
- Konfigurasi **Firebase Cloud Messaging (FCM)**
- Pengaturan domain server lokal / intranet LAN pada aplikasi mobile Android

👉 **Silakan baca panduan lengkap di [PANDUAN_IMPLEMENTASI.md](file:///d:/lokal%20bkpsdm/PANDUAN_IMPLEMENTASI.md)**.
