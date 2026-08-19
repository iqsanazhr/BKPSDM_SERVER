# 📱 SAPA BKPSDM (Aplikasi Mobile Flutter)

<div align="center">

![Flutter](https://img.shields.io/badge/Flutter_3.x-02569B?style=for-the-badge&logo=flutter&logoColor=white)
![Dart](https://img.shields.io/badge/Dart_3.x-0175C2?style=for-the-badge&logo=dart&logoColor=white)
![Android](https://img.shields.io/badge/Android_SDK_21+-3DDC84?style=for-the-badge&logo=android&logoColor=white)
![Firebase](https://img.shields.io/badge/Firebase_FCM-FFCA28?style=for-the-badge&logo=firebase&logoColor=black)
![Provider](https://img.shields.io/badge/State_Provider-5856D6?style=for-the-badge&logo=flutter&logoColor=white)
![REST API](https://img.shields.io/badge/REST_API-Sanctum-0052CC?style=for-the-badge&logo=json&logoColor=white)

</div>

---

**SAPA BKPSDM** (*Sistem Akses Pelayanan & Konsultasi Aparatur*) adalah aplikasi mobile resmi berbasis **Flutter** untuk Staf, Admin Bidang, dan Pimpinan (Kepala BKPSDM) Kabupaten Banjarnegara dalam memonitor kehadiran tamu fisik, mengelola janji temu, dan melayani konsultasi online kepegawaian secara *real-time*.

---

## 🌟 Fitur Utama

1. **Dashboard & Statistik Reaktif (*Zero-Flicker*):**
   - Ringkasan realtime jumlah tamu hari ini dan antrean permohonan konsultasi.
   - Status live chat aktif dengan indikator animasi *pulsing live dot*.
2. **Buku Tamu Digital Mobile:**
   - Melihat daftar pengunjung fisik hari ini, riwayat kunjungan, dan status check-out tamu langsung dari HP.
3. **Workspace Konsultasi Berbasis Scope (Peran Pengguna):**
   - **Super Admin / Kepala BKPSDM:** Memiliki 2 tab (*👤 Tugas Saya* dan *🌐 Semua Bidang* untuk monitoring global).
   - **Admin Bidang:** Memiliki 2 tab (*👤 Tugas Saya* dan *👥 Staf Bidang* untuk supervisi tim).
   - **Staf Biasa:** Tampilan terpusat pada tiket yang ditugaskan ke dirinya.
4. **Live Chat Interaktif ASN:**
   - Percakapan dua arah antara Staf BKPSDM dengan ASN pemohon.
   - Fitur kirim lampiran gambar/dokumen dan penjadwalan Google Meet / Tatap Muka.
5. **Push Notification Firebase (FCM):**
   - Notifikasi status bar otomatis saat tamu datang, pesan baru masuk, atau ada permohonan konsultasi baru.
   - Bekerja secara background bahkan ketika aplikasi ditutup.
6. **In-App Server Config Switcher:**
   - Fleksibilitas mengubah alamat IP / Domain server lokal langsung dari halaman Login atau Menu Pengaturan tanpa perlu mengkompilasi ulang APK.

---

## ⚙️ Persyaratan Sistem

- **Flutter SDK:** `^3.19.0` s.d. `^3.24.x`
- **Dart SDK:** `^3.2.3`
- **Android SDK:** API 21+ (Android 5.0 Lollipop) s.d. API 34 (Android 14)
- **Target Device:** Android Emulator atau Smartphone Fisik Android

---

## 🚀 Panduan Menjalankan & Build

### 1. Masuk ke Direktori
```powershell
cd "D:\lokal bkpsdm\android app"
```

### 2. Mengunduh Paket Dependensi Flutter
```powershell
flutter pub get
```

### 3. Konfigurasi URL Server Backend
Buka file `lib/config/api_config.dart`:
```dart
class ApiConfig {
  // Untuk Emulator Android (Otomatis ke localhost PC):
  static const String defaultEmulatorUrl = 'http://10.0.2.2:8000/api/v1';

  // Untuk HP Fisik di Jaringan Wi-Fi Kantor / Server LAN:
  static const String defaultLocalUrl = 'http://192.168.1.50:8000/api/v1';
}
```
*(Catatan: Pengguna juga bisa mengubah URL langsung di aplikasi via tombol Pengaturan Server di halaman Login).*

### 4. Menjalankan di Perangkat / Emulator (Mode Debug)
```powershell
# Jalankan pada emulator aktif
flutter run

# Atau jalankan pada target emulator tertentu
flutter run -d emulator-5554
```

### 5. Kompilasi File APK Siap Distribusi (Release Build)
```powershell
flutter build apk --release
```

*File APK hasil build berada di:*
```text
build/app/outputs/flutter-apk/app-release.apk
```

---

## 📂 Struktur Arsitektur Kode

```text
android app/
├── android/
│   └── app/
│       ├── google-services.json         # Konfigurasi Client Firebase FCM
│       └── src/main/res/
│           ├── mipmap-*/ic_launcher.png # Logo Resmi BKPSDM (Semua DPI)
│           └── drawable/                # Splash Screen Background
├── assets/
│   └── logo.png                         # Logo Resmi BKPSDM High-Resolution
└── lib/
    ├── config/
    │   └── api_config.dart              # Konfigurasi Endpoint & Domain Server
    ├── models/                          # Data Transfer Objects (DTO)
    │   ├── user_model.dart
    │   ├── konsultasi_model.dart
    │   └── message_model.dart
    ├── providers/                       # State Management (Provider Pattern)
    │   ├── auth_provider.dart           # Sesi Login, Token & Hak Akses
    │   ├── konsultasi_provider.dart     # State Chat, Badge Counter & Scope
    │   └── tamu_provider.dart           # State Buku Tamu
    ├── screens/                         # Tampilan Antarmuka (UI Pages)
    │   ├── login_screen.dart            # Halaman Masuk SAPA BKPSDM
    │   ├── main_navigation_screen.dart  # Bottom Navigation Bar Utama
    │   ├── dashboard_screen.dart        # Dashboard Bento Grid & Live Stats
    │   ├── konsultasi_list_screen.dart  # Daftar Tiket & Scope Switcher
    │   ├── chat_detail_screen.dart      # Halaman Obrolan Live Chat
    │   ├── tamu_list_screen.dart        # Monitoring Buku Tamu Digital
    │   └── settings_screen.dart         # Pengaturan Akun & Konfigurasi Server
    ├── services/
    │   ├── api_service.dart             # HTTP Client (REST API)
    │   └── notification_service.dart    # Firebase Messaging & Local Notification
    ├── theme/
    │   └── app_theme.dart               # Royal Blue Design System & Palet Warna
    └── main.dart                        # Entry Point Aplikasi
```
