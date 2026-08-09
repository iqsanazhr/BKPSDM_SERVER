<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormTamuController;
use App\Http\Middleware\RequireValidQrToken;

Route::get('/api/tamu/search', [FormTamuController::class, 'searchTamu'])->name('form-tamu.search-tamu');

Route::middleware([RequireValidQrToken::class])->group(function () {
    Route::get('/', [FormTamuController::class, 'index'])->name('form-tamu.index');
    Route::post('/', [FormTamuController::class, 'store'])->name('form-tamu.store');
});

Route::get('/success/{kunjungan}', [FormTamuController::class, 'success'])->name('form-tamu.success');
