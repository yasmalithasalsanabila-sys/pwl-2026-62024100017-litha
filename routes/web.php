<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RegistrationController;

// ================= LOGIN & LOGOUT =================

Route::get('/login', [LoginController::class, 'create'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ================= HALAMAN UTAMA =================

Route::get('/', function () {
    return redirect()->route('login');
});

// ================= ROUTE TERPROTEKSI =================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data Pasien
    Route::resource('pasien', PatientController::class);

    // Data Dokter
    Route::resource('dokter', DoctorController::class)
        ->parameters(['dokter' => 'doctor'])
        ->except(['show']);

    // Data Poli
    Route::resource('poli', PoliController::class);

    // Pendaftaran
    Route::get('/pendaftaran', [RegistrationController::class, 'index'])
        ->name('pendaftaran.index');

    // Jadwal Dokter
    Route::get('/jadwal', [ScheduleController::class, 'index'])
        ->name('jadwal.index');

    Route::get('/jadwal/{hari}', [ScheduleController::class, 'show']);

});
