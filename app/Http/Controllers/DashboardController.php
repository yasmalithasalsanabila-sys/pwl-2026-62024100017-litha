<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Poli;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahPasien = Patient::count();

        $jumlahDokter = Doctor::where('is_active', true)->count();

        $jumlahPoli = Poli::where('is_active', true)->count();

        $pendaftaranHariIni = Registration::whereDate(
            'registration_date',
            today()
        )->count();

        $pendaftaranTerbaru = Registration::with([
            'patient',
            'doctor',
            'queue',
        ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'jumlahPasien',
            'jumlahDokter',
            'jumlahPoli',
            'pendaftaranHariIni',
            'pendaftaranTerbaru'
        ));
    }
}