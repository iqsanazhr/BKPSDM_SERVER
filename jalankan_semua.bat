@echo off
echo Memulai semua 7 layanan BKPSDM Tamu, Aduan, Survei, Layanan Online ^& Form Tamu...

echo 1/7 - Menjalankan Server Utama (Admin - Port 8000)...
start "Server Utama (Admin)" cmd /k "cd /d "%~dp0Data Tamu dan Aduan" && php artisan serve"

echo 2/7 - Menjalankan Vite (Frontend Assets)...
start "Vite (Frontend)" cmd /k "cd /d "%~dp0Data Tamu dan Aduan" && npm run dev"

echo 3/7 - Menjalankan Queue Worker (Background Jobs)...
start "Queue Worker" cmd /k "cd /d "%~dp0Data Tamu dan Aduan" && php artisan queue:work"

echo 4/7 - Menjalankan WhatsApp Bot...
start "WhatsApp Bot" cmd /k "cd /d "%~dp0Data Tamu dan Aduan\wa-bot" && npm start"

echo 5/7 - Menjalankan Server Survei Publik (Port 8001)...
start "Server Survei (Publik)" cmd /k "cd /d "%~dp0survey" && php artisan serve --port=8001"

echo 6/7 - Menjalankan Server Layanan Online ASN (Port 8002)...
start "Layanan Online ASN (Port 8002)" cmd /k "cd /d "%~dp0Layanan Online" && php artisan serve --port=8002"

echo 7/7 - Menjalankan Server Form Tamu Onsite (Port 8003)...
start "Server Form Tamu (Port 8003)" cmd /k "cd /d "%~dp0Form Tamu" && php artisan serve --port=8003"

echo.
echo SEMUA 7 LAYANAN BERHASIL DIJALANKAN!
echo Tujuh (7) jendela terminal baru telah terbuka:
echo 1. Admin Server (http://127.0.0.1:8000)
echo 2. Vite Assets
echo 3. Queue Worker
echo 4. WhatsApp Bot (http://127.0.0.1:3000)
echo 5. Server Survei (http://127.0.0.1:8001)
echo 6. Layanan Online ASN (http://127.0.0.1:8002)
echo 7. Form Tamu Digital (http://127.0.0.1:8003)
echo.
echo Mohon jangan tutup jendela-jendela tersebut selama aplikasi digunakan.
echo.
pause
