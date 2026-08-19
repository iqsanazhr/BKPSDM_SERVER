# 📊 Modul Survei IKM (Indeks Kepuasan Masyarakat)

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL_8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=black)

</div>

---

Portal web publik untuk pengumpulan kuesioner **Survei Kepuasan Masyarakat (SKM / IKM)** atas 16 jenis layanan kepegawaian di Badan Kepegawaian dan Pengembangan Sumber Daya Manusia (BKPSDM) Kabupaten Banjarnegara sesuai PermenPAN-RB.

---

## 📌 Fitur Utama

1. **Pengisian Kuesioner IKM Publik:**
   - Kuesioner interaktif 9 unsur pelayanan publik dengan skala Likert 1–4.
   - Pilihan penilaian atas 16 layanan spesifik di 4 bidang BKPSDM.
2. **Kalkulasi & Analisis Nilai IKM Otomatis:**
   - Perhitungan Nilai Rata-rata Tertimbang (NRR) per unsur pelayanan.
   - Konversi skor ke Mutu Pelayanan (**A: Sangat Baik**, **B: Baik**, **C: Kurang Baik**, **D: Tidak Baik**).
3. **Kritik, Saran & Aduan Terbuka:**
   - Formulir aspirasi masyarakat/ASN untuk perbaikan kualitas layanan.
4. **Sinkronisasi Database Terpusat:**
   - Data survei tersimpan langsung di database `bkpsdm_tamu_aduan` untuk diolah pada laporan statistik Admin.

---

## ⚙️ Persyaratan Sistem

- **PHP:** `^8.2` atau `^8.3`
- **Composer:** `^2.x`
- **Node.js & NPM:** Node `v20+` / `v24+` & NPM
- **Database:** MySQL `bkpsdm_tamu_aduan` (Port `3306`)
- **Port Layanan:** `8001`

---

## 🚀 Panduan Menjalankan

### 1. Masuk ke Direktori Modul
```powershell
cd "D:\lokal bkpsdm\survey"
```

### 2. Instalasi Dependensi
```powershell
composer install
npm install
npm run build
```

### 3. Konfigurasi Environment (`.env`)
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
php artisan serve --port=8001
```

Akses portal melalui browser: [http://localhost:8001](http://localhost:8001)

---

## 📂 Struktur Direktori Utama

```text
survey/
├── app/
│   ├── Http/Controllers/
│   │   └── SurveyController.php     # Logika Pengisian & Perhitungan IKM
│   └── Models/
│       ├── SurveyResponse.php       # Model Jawaban Responden
│       ├── SurveyQuestion.php       # Model Butir Pertanyaan IKM
│       └── SurveyService.php        # Model 16 Jenis Layanan BKPSDM
├── resources/
│   └── views/                       # Blade Template Kuesioner & Hasil Survei
└── routes/
    └── web.php                      # Routing Survei Publik
```
