<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StaffApiController;

/*
|--------------------------------------------------------------------------
| API Routes - BKPSDM Staff Mobile App (Data Tamu dan Aduan)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Public Auth
    Route::post('/login', [StaffApiController::class, 'login']);

    // Protected Routes (Sanctum Auth)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [StaffApiController::class, 'me']);
        Route::post('/logout', [StaffApiController::class, 'logout']);
        Route::post('/fcm-token', [StaffApiController::class, 'updateFcmToken']);

        // Dashboard Stats
        Route::get('/dashboard-stats', [StaffApiController::class, 'getDashboardStats']);

        // Buku Tamu Digital
        Route::get('/tamu', [StaffApiController::class, 'getTamu']);

        // Kalender Janji Temu & Pertemuan
        Route::get('/calendar-events', [StaffApiController::class, 'getCalendarEvents']);

        // Konsultasi Online List & Detail
        Route::get('/staff-list', [StaffApiController::class, 'getStaffList']);
        Route::get('/konsultasi', [StaffApiController::class, 'getKonsultasi']);
        Route::get('/konsultasi/{id}/messages', [StaffApiController::class, 'getMessages']);
        Route::post('/konsultasi/{id}/messages', [StaffApiController::class, 'sendMessage']);
        Route::post('/konsultasi/{id}/schedule', [StaffApiController::class, 'setSchedule']);
        Route::post('/konsultasi/{id}/close', [StaffApiController::class, 'closeKonsultasi']);
        Route::post('/konsultasi/{id}/transfer', [StaffApiController::class, 'transferKonsultasi']);

        // Rekap & Pelaporan
        Route::get('/laporan', [StaffApiController::class, 'getLaporan']);
        Route::get('/laporan/export/excel', [StaffApiController::class, 'exportExcel']);
        Route::get('/laporan/export/pdf', [StaffApiController::class, 'exportPdf']);

        // Buat Kunjungan & Aduan Baru (Resepsionis / Super Admin)
        Route::get('/masalah', [StaffApiController::class, 'getMasalah']);
        Route::get('/bidangs', [StaffApiController::class, 'getBidangs']);
        Route::get('/bidangs/{id}/pegawai', [StaffApiController::class, 'getPegawaiByBidang']);
        Route::get('/kategori-pengaduan', [StaffApiController::class, 'getKategoriPengaduan']);
        Route::get('/tamu/search', [StaffApiController::class, 'searchTamu']);
        Route::get('/database-tamu', [StaffApiController::class, 'getDatabaseTamu']);
        Route::post('/checkin', [StaffApiController::class, 'storeCheckin']);
        Route::post('/tamu/{id}/checkout', [StaffApiController::class, 'checkoutTamu']);
    });
});
