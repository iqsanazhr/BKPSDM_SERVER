<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AsnController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modul Tamu
    Route::resource('tamu', TamuController::class);
    Route::get('/api/tamu/search', [TamuController::class, 'search'])->name('tamu.search');
    Route::post('/tamu/toggle-save-settings', [TamuController::class, 'toggleSaveSettings'])->name('tamu.toggle-save-settings');

    // Modul Kunjungan & QR Tamu
    Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::post('/kunjungan/toggle-mode', [KunjunganController::class, 'toggleMode'])->name('kunjungan.toggle-mode');
    Route::get('/kunjungan/checkin', [KunjunganController::class, 'checkin'])->name('kunjungan.checkin');
    Route::post('/kunjungan/checkin', [KunjunganController::class, 'storeCheckin'])->name('kunjungan.store-checkin');
    Route::post('/kunjungan/{appointment}/instant-checkin', [KunjunganController::class, 'instantCheckin'])->name('kunjungan.instant-checkin');
    Route::post('/kunjungan/{kunjungan}/checkout', [KunjunganController::class, 'checkout'])->name('kunjungan.checkout');
    Route::get('/kunjungan/{kunjungan}/print', [KunjunganController::class, 'printCard'])->name('kunjungan.print');

    // Modul Halaman QR Tamu (Form Check-In Digital Onsite)
    Route::get('/qr-tamu', [\App\Http\Controllers\QrTamuController::class, 'index'])->name('qr-tamu.index');
    Route::get('/qr-tamu/token', [\App\Http\Controllers\QrTamuController::class, 'apiToken'])->name('qr-tamu.token');
    Route::post('/qr-tamu/toggle-autofill', [\App\Http\Controllers\QrTamuController::class, 'toggleAutofill'])->name('qr-tamu.toggle-autofill');

    // Modul Appointment
    Route::get('/appointments/events', [AppointmentController::class, 'calendarEvents'])->name('appointments.events');
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');
    Route::patch('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');

    // Modul Pengaduan
    Route::resource('pengaduan', PengaduanController::class)->except(['destroy', 'edit', 'update']);
    Route::post('/pengaduan/{pengaduan}/disposisi', [PengaduanController::class, 'disposisi'])->name('pengaduan.disposisi');
    Route::post('/pengaduan/{pengaduan}/tindak-lanjut', [PengaduanController::class, 'tindakLanjut'])->name('pengaduan.tindak-lanjut');

    // Notifikasi
    Route::post('/notifications/mark-all-read', [DashboardController::class, 'markAllNotificationsRead'])->name('notifications.mark-all-read');

    // Modul Workspace Staff Layanan Online
    Route::get('/staff/konsultasi', [\App\Http\Controllers\StaffKonsultasiController::class, 'index'])->name('staff.konsultasi.index');
    Route::get('/staff/konsultasi/{konsultasi}', [\App\Http\Controllers\StaffKonsultasiController::class, 'show'])->name('staff.konsultasi.show');
    Route::get('/staff/konsultasi/{konsultasi}/messages', [\App\Http\Controllers\StaffKonsultasiController::class, 'getMessages'])->name('staff.konsultasi.messages');
    Route::post('/staff/konsultasi/{konsultasi}/send', [\App\Http\Controllers\StaffKonsultasiController::class, 'sendMessage'])->name('staff.konsultasi.send');
    Route::post('/staff/konsultasi/{konsultasi}/schedule', [\App\Http\Controllers\StaffKonsultasiController::class, 'setSchedule'])->name('staff.konsultasi.schedule');
    Route::post('/staff/konsultasi/{konsultasi}/close', [\App\Http\Controllers\StaffKonsultasiController::class, 'closeKonsultasi'])->name('staff.konsultasi.close');
    Route::post('/staff/konsultasi/{konsultasi}/transfer', [\App\Http\Controllers\StaffKonsultasiController::class, 'transfer'])->name('staff.konsultasi.transfer');

    // Menu Khusus Super Admin & Admin Pengelola
    Route::middleware(['role:Super Admin|Admin|Admin Bidang|Kepala BKPSDM'])->group(function () {
        Route::resource('users', \App\Http\Controllers\UserController::class)->except(['show']);
        Route::resource('asn-users', \App\Http\Controllers\AsnUserController::class)->except(['show']);
        
        // Manajemen Kategori Layanan Online & Eskalasi Kabid
        Route::get('/admin/layanan-online/kategori', [\App\Http\Controllers\LayananOnlineAdminController::class, 'indexKategori'])->name('admin.layanan-online.kategori.index');
        Route::post('/admin/layanan-online/kategori', [\App\Http\Controllers\LayananOnlineAdminController::class, 'storeKategori'])->name('admin.layanan-online.kategori.store');
        Route::put('/admin/layanan-online/kategori/{kategori}', [\App\Http\Controllers\LayananOnlineAdminController::class, 'updateKategori'])->name('admin.layanan-online.kategori.update');
        Route::patch('/admin/layanan-online/kategori/{kategori}/toggle', [\App\Http\Controllers\LayananOnlineAdminController::class, 'toggleKategori'])->name('admin.layanan-online.kategori.toggle');
        Route::post('/admin/layanan-online/toggle-stats', [\App\Http\Controllers\LayananOnlineAdminController::class, 'toggleKonsultasiStats'])->name('admin.layanan-online.toggle_stats');
        Route::delete('/admin/layanan-online/kategori/{kategori}', [\App\Http\Controllers\LayananOnlineAdminController::class, 'destroyKategori'])->name('admin.layanan-online.kategori.destroy');
        
        Route::get('/admin/layanan-online/konsultasi', [\App\Http\Controllers\LayananOnlineAdminController::class, 'indexKonsultasi'])->name('admin.layanan-online.konsultasi.index');
        Route::post('/admin/layanan-online/konsultasi/{konsultasi}/reassign', [\App\Http\Controllers\LayananOnlineAdminController::class, 'reassignStaff'])->name('admin.layanan-online.konsultasi.reassign');
        Route::get('/admin/layanan-online/kinerja', [\App\Http\Controllers\LayananOnlineAdminController::class, 'laporanKinerja'])->name('admin.layanan-online.kinerja');
        
        // Konfigurasi WhatsApp
        Route::get('/admin/whatsapp', [\App\Http\Controllers\WhatsAppConfigController::class, 'index'])->name('admin.whatsapp.config');
        Route::get('/admin/whatsapp/status', [\App\Http\Controllers\WhatsAppConfigController::class, 'status'])->name('admin.whatsapp.status');
        Route::post('/admin/whatsapp/restart', [\App\Http\Controllers\WhatsAppConfigController::class, 'restart'])->name('admin.whatsapp.restart');
        Route::post('/admin/whatsapp/pairing-code', [\App\Http\Controllers\WhatsAppConfigController::class, 'pairingCode'])->name('admin.whatsapp.pairing-code');
        Route::get('/admin/whatsapp/logs', [\App\Http\Controllers\WhatsAppConfigController::class, 'logs'])->name('admin.whatsapp.logs');
        Route::post('/admin/whatsapp/exec-command', [\App\Http\Controllers\WhatsAppConfigController::class, 'execCommand'])->name('admin.whatsapp.exec-command');
        Route::post('/admin/whatsapp/clear-logs', [\App\Http\Controllers\WhatsAppConfigController::class, 'clearLogs'])->name('admin.whatsapp.clear-logs');


        // Manajemen Survey & Format Pertanyaan
        Route::get('/admin/survey', [\App\Http\Controllers\SurveyAdminController::class, 'index'])->name('survey_admin.index');
        Route::patch('/admin/survey/services/{service}/toggle', [\App\Http\Controllers\SurveyAdminController::class, 'toggleService'])->name('survey_admin.services.toggle');
        Route::post('/admin/survey/questions', [\App\Http\Controllers\SurveyAdminController::class, 'storeQuestion'])->name('survey_admin.questions.store');
        Route::post('/admin/survey/questions/reorder', [\App\Http\Controllers\SurveyAdminController::class, 'reorderQuestions'])->name('survey_admin.questions.reorder');
        Route::put('/admin/survey/questions/{question}', [\App\Http\Controllers\SurveyAdminController::class, 'updateQuestion'])->name('survey_admin.questions.update');
        Route::patch('/admin/survey/questions/{question}/toggle', [\App\Http\Controllers\SurveyAdminController::class, 'toggleQuestion'])->name('survey_admin.questions.toggle');
        Route::delete('/admin/survey/questions/{question}', [\App\Http\Controllers\SurveyAdminController::class, 'destroyQuestion'])->name('survey_admin.questions.destroy');

        // Halaman Baru: Rekap & Analisis Jawaban Survei
        Route::get('/admin/survey/responses', [\App\Http\Controllers\SurveyAdminController::class, 'responses'])->name('survey_admin.responses.index');

        // Manajemen Penyimpanan & Pembersihan Media Chat
        Route::get('/admin/chat-storage', [\App\Http\Controllers\ChatStorageAdminController::class, 'index'])->name('admin.chat-storage.index');
        Route::post('/admin/chat-storage/settings', [\App\Http\Controllers\ChatStorageAdminController::class, 'updateSettings'])->name('admin.chat-storage.settings');
        Route::post('/admin/chat-storage/clean', [\App\Http\Controllers\ChatStorageAdminController::class, 'manualClean'])->name('admin.chat-storage.clean');
        Route::delete('/admin/survey/responses/{response}', [\App\Http\Controllers\SurveyAdminController::class, 'destroyResponse'])->name('survey_admin.responses.destroy');
        Route::get('/admin/survey/responses/export', [\App\Http\Controllers\SurveyAdminController::class, 'exportResponses'])->name('survey_admin.responses.export');
        Route::patch('/admin/survey/responses/{response}/toggle-featured', [\App\Http\Controllers\SurveyAdminController::class, 'toggleFeatured'])->name('survey_admin.responses.toggle_featured');
        Route::post('/admin/survey/toggle-ikm', [\App\Http\Controllers\SurveyAdminController::class, 'toggleIkm'])->name('survey_admin.toggle_ikm');
        // Manajemen Logo Aplikasi
        Route::get('/admin/logo', [\App\Http\Controllers\LogoController::class, 'index'])->name('admin.logo.index');
        Route::post('/admin/logo', [\App\Http\Controllers\LogoController::class, 'update'])->name('admin.logo.update');
        Route::post('/admin/logo/reset', [\App\Http\Controllers\LogoController::class, 'reset'])->name('admin.logo.reset');

        // Manajemen Bidang / Unit Kerja
        Route::get('/admin/bidang', [BidangController::class, 'index'])->name('admin.bidang.index');
        Route::post('/admin/bidang', [BidangController::class, 'store'])->name('admin.bidang.store');
        Route::put('/admin/bidang/{bidang}', [BidangController::class, 'update'])->name('admin.bidang.update');
        Route::put('/admin/bidang/{bidang}/staff', [BidangController::class, 'updateStaff'])->name('admin.bidang.updateStaff');
        Route::get('/admin/bidang/{bidang}/staff-data', [BidangController::class, 'getStaffData'])->name('admin.bidang.staffData');
        Route::patch('/admin/bidang/{bidang}/toggle', [BidangController::class, 'toggle'])->name('admin.bidang.toggle');
        Route::delete('/admin/bidang/{bidang}', [BidangController::class, 'destroy'])->name('admin.bidang.destroy');
    });

    // Modul Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
    Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');

    // API Bidang Pegawai
    Route::get('/api/bidang/{bidang}/pegawai', [BidangController::class, 'getPegawais'])->name('api.bidang.pegawai');
    // API Asn
    Route::get('/api/asn/search', [AsnController::class, 'search'])->name('api.asn.search');
});

require __DIR__.'/auth.php';

// Route Webhook WhatsApp (Diabaikan dari CSRF di bootstrap/app.php)
Route::post('/api/wa-webhook', [\App\Http\Controllers\WhatsAppWebhookController::class, 'handleWebhook']);
