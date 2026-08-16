# Panduan Implementasi & Deployment Ekosistem Aplikasi BKPSDM (Lokal)

Dokumen ini berisi panduan teknis langkah demi langkah (*step-by-step*) untuk melakukan **cloning/pulling dari repositori GitHub**, instalasi seluruh dependensi backend & frontend, penyiapan lingkungan (*environment*), hingga menjalankan **7 Layanan BKPSDM** secara bersamaan.

---

## 📋 Prasyarat Sistem (*Prerequisites*)

Sebelum memulai, pastikan perangkat lokal Anda telah terpasang software berikut:
- **Git** (versi terbaru)
- **PHP** (minimal v8.2 / v8.3)
- **Composer** (minimal v2.x)
- **Node.js** (minimal v20.x atau v24.x) & **NPM**
- **Laragon / XAMPP** (dengan MySQL / MariaDB Server aktif pada port `3306`)

---

## 🛠️ Alur Implementasi dari Awal s.d. Running

### **Langkah 1: Clone / Push Repositori GitHub**

Jika Anda mengkloning proyek baru dari repositori GitHub `BKPSDM_SERVER`:
```powershell
git clone https://github.com/iqsanazhr/BKPSDM_SERVER.git "D:\lokal bkpsdm"
cd "D:\lokal bkpsdm"
```

---

### **Langkah 2: Konfigurasi File Environment (`.env`) & Key Generation**

Setiap modul Laravel memerlukan file `.env`. 

> [!IMPORTANT]
> **Apakah harus membuat/generate `APP_KEY`?**
> - **Jika Anda menyalin file `.env` yang sudah terisi nilai `APP_KEY` (seperti di bawah):** Anda **tidak perlu** generate key lagi.
> - **Jika Anda membuat `.env` baru dari `.env.example` (di mana `APP_KEY` masih kosong):** Anda **wajib** menjalankan perintah `php artisan key:generate` di setiap folder modul agar Laravel tidak error *`No application encryption key has been specified`*.
> - **Storage Symlink:** Pastikan juga menjalankan `php artisan storage:link` di setiap folder modul agar file/foto yang diunggah dapat diakses.

#### **Penyesuaian untuk Akses Jaringan Lokal (LAN / Wi-Fi):**
Jika server ingin diakses dari komputer/HP lain di dalam jaringan kantor/lokal:
1. Cari IP Address komputer server (misal: `192.168.1.50` melalui perintah `ipconfig` di Command Prompt).
2. Ganti `localhost` atau `127.0.0.1` pada variabel URL di file `.env` dengan IP server tersebut (contoh: `http://192.168.1.50:8000`).
3. Pastikan **Windows Firewall** mengizinkan port `8000`, `8001`, `8002`, `8003`, dan `3000`.

---

#### **A. File `.env` pada `Data Tamu dan Aduan\.env`**
```ini
APP_NAME="BKPSDM Tamu & Aduan"
APP_ENV=local
APP_KEY=base64:jHGx/J6wi+04mem0/h73EzLTJkI7f6yQTRRwFU0W0dI=
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bkpsdm_tamu_aduan
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public

DATATAMU_APP_URL=http://localhost:8000
LAYANANONLINE_APP_URL=http://localhost:8002
SURVEY_APP_URL=http://localhost:8001
WA_BOT_URL=http://localhost:3000
LARAVEL_WEBHOOK_URL=http://localhost:8000/api/wa-webhook

VITE_APP_NAME="${APP_NAME}"
```

#### **B. File `.env` pada `survey\.env`**
```ini
APP_NAME="BKPSDM Survey"
APP_ENV=local
APP_KEY=base64:hMjVbdAEMIi/Zy1LDSTEEovLr+fS2Zxc4lV5/67VI8o=
APP_DEBUG=true
APP_URL=http://localhost:8001

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bkpsdm_tamu_aduan
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public

DATATAMU_APP_URL=http://localhost:8000
LAYANANONLINE_APP_URL=http://localhost:8002
SURVEY_APP_URL=http://localhost:8001
WA_BOT_URL=http://localhost:3000

VITE_APP_NAME="${APP_NAME}"
```

#### **C. File `.env` pada `Layanan Online\.env`**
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

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public

DATATAMU_APP_URL=http://localhost:8000
LAYANANONLINE_APP_URL=http://localhost:8002
SURVEY_APP_URL=http://localhost:8001
WA_BOT_URL=http://localhost:3000

VITE_APP_NAME="${APP_NAME}"
```

#### **D. File `.env` pada `Form Tamu\.env`**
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

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public

DATATAMU_APP_URL=http://localhost:8000
LAYANANONLINE_APP_URL=http://localhost:8002
SURVEY_APP_URL=http://localhost:8001
WA_BOT_URL=http://localhost:3000

VITE_APP_NAME="${APP_NAME}"
```

---

#### **E. Perintah Cepat Generate Key & Storage Link (Jika Deploy Fresh)**
Jika membuat `.env` dari awal tanpa menyalin key:
```powershell
# 1. Data Tamu dan Aduan
cd "D:\lokal bkpsdm\Data Tamu dan Aduan"
php artisan key:generate
php artisan storage:link

# 2. Survey IKM
cd "D:\lokal bkpsdm\survey"
php artisan key:generate
php artisan storage:link

# 3. Layanan Online
cd "D:\lokal bkpsdm\Layanan Online"
php artisan key:generate
php artisan storage:link

# 4. Form Tamu
cd "D:\lokal bkpsdm\Form Tamu"
php artisan key:generate
php artisan storage:link
```

---

### **Langkah 3: Instalasi Dependensi (PHP & NPM)**

Jalankan perintah berikut di PowerShell / Terminal untuk mengunduh semua paket dependensi:

```powershell
# 1. Modul Data Tamu dan Aduan
cd "D:\lokal bkpsdm\Data Tamu dan Aduan"
composer install
npm install
npm run build

# 2. WhatsApp Bot
cd "D:\lokal bkpsdm\Data Tamu dan Aduan\wa-bot"
npm install

# 3. Modul Survey IKM
cd "D:\lokal bkpsdm\survey"
composer install
npm install
npm run build

# 4. Modul Layanan Online ASN
cd "D:\lokal bkpsdm\Layanan Online"
composer install

# 5. Modul Form Tamu Digital
cd "D:\lokal bkpsdm\Form Tamu"
composer install
npm install
npm run build
```

---

### **Langkah 4: Penyiapan Database MySQL**

1. Pastikan Service **MySQL** di Laragon / XAMPP sudah berjalan (*Started*).
2. Jika database `bkpsdm_tamu_aduan` belum dibuat, jalankan perintah di MySQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS bkpsdm_tamu_aduan;
   ```
3. Jika database baru (kosong), jalankan **Migration & Seeding** dari folder `Data Tamu dan Aduan`:
   ```powershell
   cd "D:\lokal bkpsdm\Data Tamu dan Aduan"
   php artisan migrate:fresh --seed
   ```
   *(Catatan: Jika database lama sudah berisi data, langkah `migrate:fresh` dapat dilewati).*

---

### **Langkah 5: Menjalankan Seluruh Layanan (`jalankan_semua.bat`)**

Jalankan file batch `jalankan_semua.bat` yang terletak pada direktori utama (`D:\lokal bkpsdm`).

Dapat dijalankan melalui klik dua kali (*double click*) pada file `jalankan_semua.bat` atau via terminal:
```powershell
.\jalankan_semua.bat
```

---

### **Langkah 6: Konfigurasi & Pengeluaran Aplikasi Mobile (Android App - Flutter)**

Aplikasi Android (folder `android app`) dikembangkan menggunakan framework **Flutter** untuk monitoring data tamu dan aduan secara real-time via HP/Tablet.

#### **A. Menghubungkan Android App ke Server Backend (IP Configuration)**

Secara default, Android App terkonfigurasi menggunakan URL default:
- **Android Emulator**: `http://10.0.2.2:8000` (terhubung otomatis ke `localhost:8000` PC Anda).
- **Perangkat Fisik HP (via Wi-Fi yang sama)**: Gunakan IP Lokal PC Anda (misal `http://192.168.1.15:8000`).

**Cara Mengubah IP Server di Android App:**
1. **Via Pengaturan di Dalam Aplikasi**:
   - Buka Android App ➔ Pada halaman Login, klik ikon **Pengaturan Server** (atau tombol *Server Config*).
   - Masukkan Alamat IP / Domain Server lokal Anda (Contoh: `192.168.1.15:8000` atau `http://192.168.1.15:8000`).
   - Klik **Simpan**, URL backend akan tersimpan di *SharedPreferences* HP.

2. **Via File Kode (`lib/config/api_config.dart`)**:
   - Jika ingin mengubah IP default secara permanen sebelum di-build, buka file `android app/lib/config/api_config.dart`.
   - Ubah baris berikut sesuai IP komputer/server Anda:
     ```dart
     static const String defaultLocalUrl = 'http://192.168.1.15:8000'; // Ganti dengan IP PC Anda
     ```

#### **B. Mengunduh Dependensi & Build APK Android**

Jalankan perintah berikut di PowerShell / Terminal untuk mengunduh package Flutter dan membuat file APK:

```powershell
cd "D:\lokal bkpsdm\android app"

# 1. Unduh dependensi Flutter
flutter pub get

# 2. Jalankan aplikasi di Emulator / HP tersambung (Mode Debug)
flutter run

# 3. Build file APK Installer siap install (Release APK)
flutter build apk --release
```

*File APK hasil build akan berlokasi di:*
`D:\lokal bkpsdm\android app\build\app\outputs\flutter-apk\app-release.apk`

---

## 🌐 Daftar Layanan & Port Akses

Setelah `jalankan_semua.bat` dieksekusi, **7 jendela terminal baru** akan terbuka secara otomatis:

| No | Layanan / Modul | URL / Port Akses | Deskripsi Fungsi |
|---|---|---|---|
| **1** | **Server Utama (Admin)** | `http://127.0.0.1:8000` | Portal Admin Data Tamu, Pengaduan & Management |
| **2** | **Vite (Frontend Assets)** | *(Background Process)* | Hot Module Replacement (HMR) untuk asset CSS/JS |
| **3** | **Queue Worker** | *(Background Process)* | Pemrosesan background job (email, notifikasi, dll.) |
| **4** | **WhatsApp Bot Server** | `http://127.0.0.1:3000` | Gateway Notifikasi WhatsApp via Baileys/Node.js |
| **5** | **Server Survei Publik** | `http://127.0.0.1:8001` | Halaman Survei Indeks Kepuasan Masyarakat (IKM) |
| **6** | **Server Layanan Online** | `http://127.0.0.1:8002` | Portal Layanan Kepegawaian & Pengajuan ASN |
| **7** | **Server Form Tamu Onsite** | `http://127.0.0.1:8003` | Kios Self-Service Check-in Tamu di Lobi BKPSDM |
| **8** | **Android App (Flutter)** | Backend: `http://10.0.2.2:8000` / IP PC | Aplikasi Mobile Monitoring Data Tamu & Aduan |

> ⚠️ **PENTING**: Jangan menutup 7 jendela terminal yang terbuka agar semua layanan tetap aktif selama aplikasi digunakan.
