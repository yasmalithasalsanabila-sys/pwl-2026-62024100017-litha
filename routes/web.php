<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RegistrationController;

Route::get('/pendaftaran', [RegistrationController::class, 'index'])
    ->name('pendaftaran.index');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('pasien', PatientController::class);

Route::resource('dokter', DoctorController::class)
    ->parameters(['dokter' => 'doctor'])
    ->except(['show']);

Route::resource('poli', PoliController::class);

Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/{hari}', [ScheduleController::class, 'show']);