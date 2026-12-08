<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReportController;

// LOGIN
Route::get('/login', [LoginController::class, 'create'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', function () {
    return redirect()->route('login');
});

// SEMUA PENGGUNA YANG SUDAH LOGIN
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // JADWAL
    Route::get('/jadwal', [ScheduleController::class, 'index'])
        ->name('jadwal.index');

    Route::get('/jadwal/{hari}', [ScheduleController::class, 'show']);

    // PASIEN: ADMIN DAN PETUGAS
    Route::middleware('role:admin,registration')->group(function () {

        Route::resource('pasien', PatientController::class);

        // Membuat pendaftaran
        Route::get('/pendaftaran/create', [RegistrationController::class, 'create'])
            ->name('pendaftaran.create');

        Route::post('/pendaftaran', [RegistrationController::class, 'store'])
            ->name('pendaftaran.store');
    });

    // DAFTAR PENDAFTARAN DAPAT DILIHAT ADMIN,
    // PETUGAS, DAN DOKTER
    Route::get('/pendaftaran', [RegistrationController::class, 'index'])
        ->middleware('role:admin,registration,doctor')
        ->name('pendaftaran.index');

    // AKSI PEMERIKSAAN: KHUSUS DOKTER
    Route::middleware('role:doctor')->group(function () {

        Route::patch('/pendaftaran/{registration}/mulai',
            [RegistrationController::class, 'start'])
            ->name('pendaftaran.start');

        Route::patch('/pendaftaran/{registration}/selesai',
            [RegistrationController::class, 'complete'])
            ->name('pendaftaran.complete');
    });

    // KHUSUS ADMIN
    Route::middleware('role:admin')->group(function () {

        Route::resource('dokter', DoctorController::class)
            ->parameters(['dokter' => 'doctor'])
            ->except(['show']);

        Route::resource('poli', PoliController::class);
    });

// LAPORAN: ADMIN DAN PETUGAS PENDAFTARAN
    Route::middleware('role:admin,registration')->group(function () {
        Route::get('/laporan', [ReportController::class, 'index'])
            ->name('laporan.index');
    });
});