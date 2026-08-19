# 🤖 WhatsApp Gateway Bot Server (Node.js & Baileys)

<div align="center">

![Node.js](https://img.shields.io/badge/Node.js_20+-339933?style=for-the-badge&logo=node.js&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript_ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![WhatsApp API](https://img.shields.io/badge/WhatsApp_Baileys-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)
![Express.js](https://img.shields.io/badge/Express.js-000000?style=for-the-badge&logo=express&logoColor=white)
![NPM](https://img.shields.io/badge/NPM_Packages-CB3837?style=for-the-badge&logo=npm&logoColor=white)

</div>

---

Microservice berbasis **Node.js** dan library **Baileys (WhatsApp Web Multi-Device API)** untuk mengirimkan pesan notifikasi WhatsApp otomatis kepada tamu, ASN, dan staf BKPSDM Kabupaten Banjarnegara.

---

## 📌 Fitur Utama

1. **Notifikasi WhatsApp Otomatis:**
   - Kirim bukti tiket kunjungan / nomor antrean ke WhatsApp tamu yang baru check-in.
   - Kirim pengingat jadwal janji temu dan tautan Google Meet ke ASN.
   - Kirim link survei kepuasan masyarakat (IKM) setelah pelayanan selesai.
2. **Koneksi Multi-Device QR Code:**
   - Pairing nomor WhatsApp resmi instansi via scan QR Code di terminal.
   - Manajemen sesi permanen di folder `auth_info_baileys/`.
3. **RESTful HTTP Webhook API:**
   - Endpoint HTTP lokal di port `3000` yang dipanggil langsung oleh modul Laravel via `Http::post()`.

---

## ⚙️ Persyaratan Sistem

- **Node.js:** `v20.x` atau `v24.x`
- **NPM:** `v10.x+`
- **Port Layanan:** `3000`

---

## 🚀 Panduan Menjalankan

### 1. Masuk ke Direktori
```powershell
cd "D:\lokal bkpsdm\Data Tamu dan Aduan\wa-bot"
```

### 2. Instalasi Dependensi Node.js
```powershell
npm install
```

### 3. Menjalankan Gateway Bot
```powershell
node index.js
```

### 4. Menghubungkan Nomor WhatsApp (Pairing)
- Saat bot pertama kali dijalankan, scan **QR Code** yang muncul di terminal menggunakan aplikasi WhatsApp di HP (*Menu WhatsApp Web / Perangkat Tertaut*).
- Setelah status *"WhatsApp Connected!"* muncul, bot siap menerima request pengiriman pesan dari sistem Laravel.

---

## 🔌 Dokumentasi Endpoint API

### **Kirim Pesan WhatsApp:**
- **URL:** `POST http://localhost:3000/send-message`
- **Headers:** `Content-Type: application/json`
- **Body JSON:**
  ```json
  {
    "number": "081234567890",
    "message": "Halo Budi, terima kasih telah berkunjung ke BKPSDM Banjarnegara."
  }
  ```
