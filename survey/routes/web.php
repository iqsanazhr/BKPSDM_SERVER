<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/form', [SurveyController::class, 'index'])->name('survey.index');
Route::post('/form', [SurveyController::class, 'store'])->name('survey.store');
Route::get('/success', [SurveyController::class, 'success'])->name('survey.success');
