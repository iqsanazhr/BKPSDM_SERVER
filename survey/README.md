# 🏢 BKPSDM: Sistem Informasi Tamu, Janji Temu & Pengaduan ASN

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-77C1D2?style=for-the-badge&logo=alpine.js)](https://alpinejs.dev)
[![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.4-38B2AC?style=for-the-badge&logo=tailwind-css)](https://tailwindcss.com)
[![Node.js](https://img.shields.io/badge/Node.js-20.x-339933?style=for-the-badge&logo=nodedotjs)](https://nodejs.org)
[![PHP Version](https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

**Sistem Informasi BKPSDM** adalah platform e-Government terpadu skala enterprise yang dirancang khusus untuk Badan Kepegawaian dan Pengembangan Sumber Daya Manusia Kabupaten Banjarnegara. Dibangun dengan **Laravel 11**, sistem ini menghadirkan alur birokrasi digital yang transparan untuk manajemen buku tamu, pengaturan janji temu, dan penanganan pengaduan ASN yang didukung oleh integrasi notifikasi WhatsApp berbasis Microservice.

---

## 🏗️ Arsitektur Aplikasi & Infrastruktur

Sistem ini memisahkan logika antarmuka pengguna, *business logic* manajemen data, dan *microservice* pihak ketiga untuk pengiriman notifikasi agar server utama tetap ringan.

```mermaid
graph TB
    subgraph "Frontend Layer"
        A["Blade Templates"]
        B["Alpine.js (Reactivity)"]
        C["Tailwind CSS (Glassmorphism)"]
    end

    subgraph "Backend Core (Laravel)"
        D["Controllers (Appointments, Pengaduan)"]
        E["Spatie Permission (RBAC)"]
        F["Models & Database"]
        G["WhatsAppWebhookController"]
        H["WhatsApp Channel (Custom Notif)"]
    end

    subgraph "Microservice (Node.js)"
        I["whatsapp-web.js (Engine)"]
        J["Express.js Bridge"]
    end

    subgraph "Database"
        K["MySQL / MariaDB"]
    end

    A --> D
    D --> E
    D --> F
    D --> H
    F --> K
    H -->|HTTP Post| J
    J -->|WhatsApp Native API| I
    I -->|HTTP Post (Webhook)| G
```

### 🧩 Pola Arsitektur Utama
- **Microservice Architecture**: Engine bot WhatsApp dipisahkan ke lingkungan Node.js secara mandiri untuk menghindari *blocking* pada antrean aplikasi utama Laravel.
- **Role-Based Authorization**: Perlindungan otorisasi level kontroler dan *view* menggunakan Spatie Laravel-Permission.
- **Custom Notification Channel**: Menggunakan ekstensi Laravel Notification (`WhatsAppChannel.php`) yang mendeteksi `wa_id` untuk menghindari permasalahan enkripsi `@lid` dari Meta.

---

## 🔄 Alur Interaksi Bot WhatsApp (Webhook Flow)

Sistem memiliki bot interaktif yang melayani notifikasi dan perintah teks secara dua arah dengan perlindungan privasi yang ketat.

```mermaid
sequenceDiagram
    participant ASN as ASN/Pegawai (WA)
    participant Bot as Node.js Bot
    participant Core as Laravel Webhook
    participant DB as Database

    ASN->>Bot: Kirim Pesan (misal: "jadwal")
    Bot->>Core: POST /api/wa-webhook (Payload)
    Core->>DB: Cari User (by wa_id / no_hp)
    
    alt User Tidak Dikenali / Belum Binding
        Core-->>Bot: Return "Ketik TAUTKAN <No> <Password>"
        Bot-->>ASN: Balas: "Sistem mendeteksi perangkat baru..."
    else Autentikasi Binding (TAUTKAN)
        ASN->>Bot: "TAUTKAN 0812xx password123"
        Bot->>Core: POST Webhook
        Core->>DB: Hash::check(password) & Cek Single-Bind
        Core->>DB: Update wa_id = @lid
        Core-->>Bot: Return "Berhasil ditautkan"
        Bot-->>ASN: Balas: "Perangkat berhasil ditautkan!"
    else User Valid (Jadwal)
        Core->>DB: Fetch Appointment Hari Ini
        Core-->>Bot: Format Data Text
        Bot-->>ASN: Balas Daftar Jadwal
    end
```

---

## 🌟 Fitur Unggulan

### 1. 🤖 Self-Hosted WhatsApp Microservice
Tidak lagi bergantung pada kuota vendor atau limitasi API Meta resmi.
*   **Zero-Cost Routing**: Node.js microservice (`whatsapp-web.js`) menjembatani notifikasi langsung via web-socket WhatsApp.
*   **Device Binding Security**: Keamanan tingkat tinggi (MFA) menggunakan **Password Web** untuk menautkan perangkat. Menutup celah pembajakan nomor oleh orang tak bertanggung jawab.
*   **Interactive Commands**: Dukungan perintah teks seperti `info`, `jadwal`, dan sinkronisasi otomatis status server.

### 2. 🎛️ Glassmorphism Premium Dashboard
Mengadopsi desain visual Next-Gen yang interaktif.
*   **Real-time Config UI**: Halaman Konfigurasi WhatsApp menampilkan status (Connecting, Loading, QR Code) secara seketika (*polling*) berdesain efek kaca (*backdrop-blur*) ala iOS/macOS.
*   **Animated Splash Screen**: Transisi mulus *Device Mockup* ala iPhone yang memutar animasi loading sebelum pengguna mengakses sistem di desktop, memberikan kesan enterprise yang elegan.

### 3. 🛡️ Multi-Tier RBAC & Data Privacy
Akses kontrol berbasis peran yang sangat granular.
*   **Isolasi Data**: Admin Bidang hanya dapat melihat pengaduan yang diarahkan ke bidang mereka. Pegawai hanya bisa mengakses jadwal dan data miliknya sendiri.
*   **Workflow Disposisi**: Kepala BKPSDM dapat mendisposisikan janji temu atau pengaduan secara *seamless* ke Admin Bidang.

### 4. 📅 Manajemen Kunjungan & Antrean Terpadu
*   **Buku Tamu Digital**: Memfasilitasi resepsionis untuk mendata tamu masuk dan keluar dengan pencatatan instansi yang akurat.
*   **Janji Temu (Appointment)**: ASN dapat membuat janji temu sebelumnya, lengkap dengan notifikasi WhatsApp ketika jadwal telah disetujui, di-reschedule, atau ditolak.

---

## 🗄️ Skema Database & Entitas Relasional (ERD)

Sistem BKPSDM ini memiliki relasi antar entitas yang kokoh untuk menunjang kebutuhan birokrasi dan rekam jejak (*audit trail*).

```mermaid
erDiagram
    User ||--o| Role : "has (Spatie)"
    User ||--o{ Appointment : "hosts/creates"
    User ||--o{ Pengaduan : "submits"
    
    Tamu ||--o{ Kunjungan : "performs"
    Tamu ||--o{ Appointment : "requests"
    
    Appointment }o--|| Bidang : "routed to"
    Appointment ||--o{ Disposisi : "tracks history"
    
    Pengaduan }o--|| Bidang : "routed to"
    Pengaduan ||--o{ Disposisi : "tracks history"
    
    User }|..|{ MasterASN : "references (NIP)"
```

- **Sistem Disposisi (Tracking)**: Tabel `disposisi` bertindak sebagai riwayat pergerakan suatu dokumen/pengajuan (Janji Temu/Pengaduan) dari satu otoritas ke otoritas lainnya beserta catatannya.
- **Single-Bind Security**: Tabel `users` memiliki atribut unik `wa_id` yang hanya boleh diikat pada 1 perangkat terenkripsi pada satu waktu.

---

## 🔐 Role-Based Access Control (RBAC)

Akses diatur sangat ketat dengan **Spatie Permission** (Hierarki Peran):
1. **Super Admin**: Akses sistem kontrol menyeluruh, manajemen master data, konfigurasi WhatsApp, dan kendali server.
2. **Kepala BKPSDM**: Pengawas utama, membaca analitik/laporan, dan melakukan *Approval* tingkat akhir atau Disposisi.
3. **Admin Bidang** (Mutasi, Pengadaan, dll): Menangani tiket pengaduan dan penjadwalan yang secara spesifik didisposisikan ke wilayah wewenangnya.
4. **Resepsionis**: Akses *front-desk* untuk mengelola Buku Tamu Harian dan memverifikasi janji tamu di lokasi.
5. **Pegawai**: Akses personal untuk membuat janji temu lintas bidang, menyampaikan pengaduan internal, dan menerima notifikasi terkait akunnya.

---

## 🚀 Panduan Instalasi & Startup Lokal

### 📋 Prasyarat
*   **PHP >= 8.3** (Ekstensi PDO, MySQL, OpenSSL)
*   **Composer**
*   **Node.js >= 20.x** & **NPM**
*   **MySQL Server** (Atau MariaDB)

### 🛠️ Langkah-langkah

1.  **Clone Repositori**:
    ```bash
    # Clone atau ekstrak source code ke direktori pilihan Anda
    cd laravel_temp
    ```

2.  **Pasang Dependensi & Konfigurasi Utama**:
    ```bash
    composer install
    npm install
    cp .env.example .env
    php artisan key:generate
    ```

3.  **Pengaturan Database (`.env`)**:
    Pastikan Anda mengatur konfigurasi database lokal Anda:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=bkpsdm_db
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  **Jalankan Migrasi & Seeder**:
    ```bash
    # Command ini akan menjalankan migrasi sekaligus mengisi data akun dummy
    php artisan migrate --seed
    ```

### 🏃♂️ Menjalankan Aplikasi (Dual Engine)

Sistem ini membutuhkan **dua server** yang berjalan beriringan (Backend Laravel + Microservice Node.js). 

**Terminal 1 (Laravel & Frontend Build):**
```bash
# Buka di root direktori proyek (laravel_temp)
php artisan serve
# Buka tab baru di direktori yang sama untuk Vite
npm run dev
```

**Terminal 2 (Microservice Bot WhatsApp):**
```bash
# Masuk ke folder bot
cd wa-bot
npm install
npm start
```

### 📱 Mengkoneksikan Bot
1. Akses web `http://127.0.0.1:8000` dan login sebagai **Super Administrator**.
2. Masuk ke menu **Sistem & Pengaturan > Konfigurasi WhatsApp**.
3. *Scan* layar QR Code yang muncul menggunakan aplikasi WhatsApp di HP Anda (Pilih *Tautkan Perangkat* / *Linked Devices*).
4. Bot siap mengirimkan dan merespons notifikasi secara *real-time*!

---

## 🤝 Dokumentasi Ekstra
*   Untuk daftar kredensial (Email & Password) dari seluruh role dummy, silakan rujuk ke file `user.md` di dalam direktori proyek.
*   Session Login WhatsApp disimpan otomatis dalam folder `wa-bot/.wwebjs_auth`. Jaga folder ini agar Anda tidak perlu berulang kali *scan* QR setelah *restart* komputer/server.
