<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingOnlineController;
use App\Http\Controllers\AsnAuthController;

// Landing Page & Hero Section
Route::get('/', [LandingOnlineController::class, 'index'])->name('landing');
Route::post('/check-tiket', [LandingOnlineController::class, 'checkTiket'])->name('check.tiket');

// Autentikasi ASN & Dashboard
Route::get('/login', [AsnAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AsnAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AsnAuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [AsnAuthController::class, 'dashboard'])->name('asn.dashboard');

// Rute Pengajuan Konsultasi (Dikerjakan di Controller dengan Cek Sesi ASN)
Route::get('/pilih-masalah', [LandingOnlineController::class, 'pilihMasalah'])->name('konsultasi.pilih');
Route::get('/form', [LandingOnlineController::class, 'showForm'])->name('konsultasi.form');
Route::post('/form', [LandingOnlineController::class, 'storeForm'])->name('konsultasi.store');

// Live Chat Room ASN
Route::get('/chat/{kodeTiket}', [LandingOnlineController::class, 'chatRoom'])->name('konsultasi.chat');
Route::get('/chat/{kodeTiket}/messages', [LandingOnlineController::class, 'getMessages'])->name('konsultasi.messages');
Route::post('/chat/{kodeTiket}/send', [LandingOnlineController::class, 'sendMessage'])->name('konsultasi.send');
