<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RegistrationController;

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

    // JADWAL DAPAT DILIHAT SEMUA ROLE
    Route::get('/jadwal', [ScheduleController::class, 'index'])
        ->name('jadwal.index');

    Route::get('/jadwal/{hari}', [ScheduleController::class, 'show']);

    // ADMIN DAN PETUGAS PENDAFTARAN
    Route::middleware('role:admin,registration')->group(function () {

        Route::resource('pasien', PatientController::class);

        Route::get('/pendaftaran', [RegistrationController::class, 'index'])
            ->name('pendaftaran.index');
    });

    // KHUSUS ADMIN
    Route::middleware('role:admin')->group(function () {

        Route::resource('dokter', DoctorController::class)
            ->parameters(['dokter' => 'doctor'])
            ->except(['show']);

        Route::resource('poli', PoliController::class);
    });
});