# Panduan Implementasi & Deployment Ekosistem Aplikasi BKPSDM (Lokal & Jaringan)

Dokumen ini berisi panduan teknis langkah demi langkah (*step-by-step*) untuk melakukan instalasi, konfigurasi lingkungan (*environment*), pengaturan **Firebase Cloud Messaging (FCM) Push Notification**, penyesuaian **Domain / IP Server Lokal pada Android App**, hingga menjalankan seluruh ekosistem layanan BKPSDM secara bersamaan.

---

## 📋 Prasyarat Sistem (*Prerequisites*)

Sebelum memulai, pastikan perangkat server lokal Anda telah terpasang software berikut:
- **Git** (versi terbaru)
- **PHP** (minimal v8.2 / v8.3) dengan ekstensi `gd`, `pdo_mysql`, `curl`, `openssl`, `mbstring`, `fileinfo`
- **Composer** (minimal v2.x)
- **Node.js** (minimal v20.x atau v24.x) & **NPM**
- **Flutter SDK** (minimal v3.19.x s.d. v3.24.x) & **Android SDK**
- **Laragon / XAMPP** (dengan MySQL / MariaDB Server aktif pada port `3306`)

---

## 🛠️ Alur Implementasi dari Awal s.d. Running

### **Langkah 1: Clone / Pull Repositori GitHub**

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
> - **Jika menyalin file `.env` yang sudah terisi `APP_KEY`:** Anda **tidak perlu** generate key lagi.
> - **Jika membuat `.env` baru dari `.env.example`:** Anda **wajib** menjalankan perintah `php artisan key:generate` di setiap folder modul.
> - **Storage Symlink:** Pastikan menjalankan `php artisan storage:link` di setiap folder modul agar file dokumen/foto yang diunggah dapat diakses publik.

#### **Penyesuaian untuk Akses Jaringan Lokal (LAN / Wi-Fi / Domain Lokal):**
Jika server ingin diakses dari komputer/HP lain di dalam jaringan kantor:
1. Cari IP Address komputer server (misal: `192.168.1.50` melalui perintah `ipconfig` di CMD / PowerShell) atau nama domain lokal (misal: `http://bkpsdm-server.local:8000`).
2. Sesuaikan nilai variabel URL di file `.env` modul-modul berikut.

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

Jalankan perintah berikut di PowerShell untuk mengunduh semua paket dependensi:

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

Jalankan file batch `jalankan_semua.bat` yang terletak pada direktori utama (`D:\lokal bkpsdm`):
```powershell
.\jalankan_semua.bat
```

---

## 🔥 Langkah 6: Konfigurasi Firebase Cloud Messaging (FCM Push Notification)

Push Notifikasi realtime memungkinkan staf/admin menerima notifikasi status bar di HP Android saat ada:
* **Tamu Check-In** di lobi
* **Permohonan Konsultasi Baru** dari ASN
* **Pesan Chat Baru** dari ASN
* **Pengalihan / Transfer Konsultasi**
* **Janji Temu Baru di Masa Datang**

Notifikasi ini bekerja **bahkan ketika aplikasi Android ditutup total (*killed/background*)**.

---

### **A. Menyiapkan Kunci Server Firebase (Backend Laravel)**

1. Buka [Firebase Console](https://console.firebase.google.com/) dan pilih project Anda (`bkpsdm-983f2` atau project baru).
2. Klik ikon **Gear (Project Settings)** ➔ Pilih tab **Service Accounts**.
3. Klik tombol **"Generate new private key"** ➔ Simpan file JSON yang diunduh.
4. Rename file JSON tersebut menjadi **`firebase-auth.json`** dan letakkan pada direktori backend:
   ```text
   D:\lokal bkpsdm\Data Tamu dan Aduan\storage\app\firebase-auth.json
   ```
5. Struktur file `firebase-auth.json` berisi data autentikasi Google Service Account:
   ```json
   {
     "type": "service_account",
     "project_id": "bkpsdm-xxxx",
     "private_key_id": "xxxxxx",
     "private_key": "-----BEGIN PRIVATE KEY-----\n...\n-----END PRIVATE KEY-----\n",
     "client_email": "firebase-adminsdk-xxxx@bkpsdm-xxxx.iam.gserviceaccount.com",
     "client_id": "xxxxxx",
     "auth_uri": "https://accounts.google.com/o/oauth2/auth",
     "token_uri": "https://oauth2.googleapis.com/token",
     "auth_provider_x509_cert_url": "https://www.googleapis.com/oauth2/v1/certs"
   }
   ```

---

### **B. Menyiapkan Konfigurasi Client Firebase (Android App - Flutter)**

1. Di Firebase Console ➔ **Project Settings** ➔ Tab **General** ➔ Bagian **Your Apps**.
2. Daftarkan aplikasi Android dengan:
   * **Android Package Name:** `com.bkpsdm`
   * **App Nickname:** `BKPSDM Staf App`
3. Unduh file **`google-services.json`**.
4. Letakkan file `google-services.json` tersebut pada direktori:
   ```text
   D:\lokal bkpsdm\android app\android\app\google-services.json
   ```

#### **Verifikasi File Konfigurasi Gradle Android:**
Pastikan file berikut sudah memuat plugin Google Services:
* **`android app/android/build.gradle`**:
  ```groovy
  buildscript {
      dependencies {
          classpath 'com.google.gms:google-services:4.4.2'
      }
  }
  ```
* **`android app/android/app/build.gradle`**:
  ```groovy
  apply plugin: 'com.android.application'
  apply plugin: 'com.google.gms.google-services' // Wajib di bawah plugin android

  android {
      namespace "com.bkpsdm"
      defaultConfig {
          applicationId "com.bkpsdm"
          minSdkVersion 21
          targetSdkVersion 34
          multiDexEnabled true
      }
  }
  ```

---



## 🌐 Langkah 7: Pengaturan API URL & Domain Server Lokal pada Android App

Saat sistem dipindahkan ke komputer server lokal kantor, jaringan LAN kantor, atau server on-premise dengan nama domain khusus, URL API di Android App perlu disesuaikan agar HP staf dapat terhubung ke backend.

---

### **A. Pengaturan URL Default Permanen di Source Code (`api_config.dart`)**

Buka file `android app/lib/config/api_config.dart`:

```dart
class ApiConfig {
  // 1. URL jika dijalankan di Android Emulator (mengarah ke localhost PC)
  static const String defaultEmulatorUrl = 'http://10.0.2.2:8000/api/v1';

  // 2. GANTI DENGAN IP / DOMAIN SERVER LOKAL ANDA
  // Contoh 1 (Menggunakan IP LAN): 'http://192.168.1.50:8000/api/v1'
  // Contoh 2 (Menggunakan Domain Lokal): 'http://bkpsdm.banjarnegara.lan:8000/api/v1'
  // Contoh 3 (Menggunakan HTTPS / Domain Publik): 'https://tamu.bkpsdm.banjarnegarakab.go.id/api/v1'
  static const String defaultLocalUrl = 'http://192.168.1.50:8000/api/v1';

  // Key SharedPreferences untuk override URL dari menu pengaturan dalam aplikasi
  static const String prefBaseUrlKey = 'custom_base_url';
}
```

---

### **B. Penggantian URL Dinamis Tanpa Rebuild (Fitur In-App Server Config)**

Staf atau admin dapat mengganti alamat server backend **langsung dari aplikasi HP tanpa perlu meng-install ulang APK**:

#### **Metode 1: Dari Halaman Login (Sebelum Masuk Akun)**
1. Buka aplikasi **BKPSDM Staf** di HP.
2. Di pojok kanan atas halaman Login, klik ikon **⚙️ (Pengaturan Server)** atau tombol *"Ubah Alamat Server"*.
3. Masukkan URL Server lokal baru, contoh:
   * `http://192.168.1.50:8000`
   * `http://bkpsdm-server.local:8000`
4. Klik **"Simpan & Hubungkan"**. Aplikasi akan memverifikasi koneksi ke server dan menyimpan URL ke memori HP (*SharedPreferences*).

#### **Metode 2: Dari Menu Pengaturan (Setelah Login)**
1. Masuk ke tab **Pengaturan** (*Settings*).
2. Pilih menu **"Konfigurasi Server Backend"**.
3. Masukkan IP/Domain baru ➔ Klik **Simpan**.

---

### **C. Pengaturan Keamanan Jaringan Android (HTTP Cleartext Traffic)**

Secara default, Android versi 9 ke atas (API 28+) memblokir request HTTP biasa (non-HTTPS). Aplikasi ini telah dikonfigurasi agar mengizinkan akses ke IP lokal dan domain intranet HTTP.

Pastikan file `android app/android/app/src/main/AndroidManifest.xml` memuat baris:
```xml
<application
    android:label="BKPSDM Staf"
    android:name="${applicationName}"
    android:icon="@mipmap/ic_launcher"
    android:usesCleartextTraffic="true"> <!-- WAJIB true untuk mendukung HTTP LAN lokal -->
```

Jika server kantor menggunakan HTTPS dengan sertifikat SSL Self-Signed, Anda dapat menambahkan file konfigurasi `network_security_config.xml` pada `android/app/src/main/res/xml/`.

---

### **D. Mengunduh Dependensi & Build APK Android Siap Pakai**

Jalankan perintah berikut di PowerShell untuk membuat file APK Installer Android:

```powershell
cd "D:\lokal bkpsdm\android app"

# 1. Unduh package Flutter terbaru
flutter pub get

# 2. Jalankan Mode Debug di HP / Emulator yang terhubung
flutter run

# 3. Buat File APK Release Siap Distribusi ke Seluruh Staf BKPSDM
flutter build apk --release
```

*File APK hasil kompilasi siap install berada di:*
```text
D:\lokal bkpsdm\android app\build\app\outputs\flutter-apk\app-release.apk
```

---

## 📊 Daftar Layanan & Port Akses

Setelah `jalankan_semua.bat` dijalankan, layanan akan aktif pada port berikut:

| No | Modul Layanan | Port Akses | URL Default | Deskripsi Fungsi |
|---|---|---|---|---|
| **1** | **Server Utama (Admin Data Tamu)** | `8000` | `http://localhost:8000` | Portal Admin Data Tamu, Aduan, API Mobile Staf & Manajemen PIC |
| **2** | **Vite Frontend Assets** | *(Background)* | `http://localhost:5173` | Hot Module Replacement (HMR) styling Tailwind/CSS |
| **3** | **Queue Worker** | *(Background)* | `-` | Pemrosesan background job database & push notification |
| **4** | **WhatsApp Bot Gateway** | `3000` | `http://localhost:3000` | Gateway Notifikasi WhatsApp otomatis ke Tamu & Staf |
| **5** | **Server Survei IKM** | `8001` | `http://localhost:8001` | Portal Pengisian Survei Indeks Kepuasan Masyarakat (IKM) Publik |
| **6** | **Server Layanan Online ASN** | `8002` | `http://localhost:8002` | Portal Konsultasi Online & Live Chat Interaktif untuk ASN |
| **7** | **Server Form Tamu Onsite** | `8003` | `http://localhost:8003` | Kios Self-Service Check-in & Cetak Tiket Tamu di Lobi Kantor |
| **8** | **SAPA BKPSDM (Mobile Flutter)** | Mobile | APK Android | Aplikasi Mobile Pegawai & Pimpinan untuk Monitoring Tamu & Live Chat Konsultasi |

---

## 🔐 Akun Default untuk Login Sistem

| Role / Jabatan | Nama Pengguna | NIP / Username | Password |
| :--- | :--- | :--- | :--- |
| **Super Admin** | Super Administrator | `admin@bkpsdm.local` / `admin` | `password123` |
| **Kepala BKPSDM** | ESTI WIDODO, S.STP., M.Si | `197508151996031001` / `esti.widodo` | `password123` |
| **Admin Bidang I (Sekretariat)** | Juwariyah, S.E. | `198801012015030103` / `juwariyah` | `password123` |
| **Admin Bidang II (Pengadaan & Bangkom)** | Noviar Bagus Sulistyanto, S.Kom | `198801012015030115` / `noviar` | `password123` |
| **Admin Bidang III (Mutasi & Promosi)** | HERMY DWI UTAMI, SH, M.Hum | `198801012015030123` / `hermy` | `password123` |
| **Admin Bidang IV (Kinerja & Penghargaan)** | SEPTA IMINDIA LUSIANI, SE | `198801012015030130` / `septa` | `password123` |
| **Staf PIC / Pegawai (Bidang II)** | Haris Widodo, S.Kom | `198801012015030118` / `haris` | `password123` |
