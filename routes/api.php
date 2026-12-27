<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DoctorController;

Route::apiResource('doctors', DoctorController::class);