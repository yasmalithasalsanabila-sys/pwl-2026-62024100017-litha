<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $statusLabels = [
            'waiting'   => 'Menunggu',
            'done'      => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        // sorting hanya boleh memakai kolom yang diizinkan
        $allowedSorts = ['registration_date', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts)
            ? $request->sort
            : 'registration_date';

        $direction = $request->direction === 'asc' ? 'asc' : 'desc';

        $query = Registration::with(['patient', 'doctor']);

        // search nama pasien (kondisi ada di tabel relasi, jadi pakai whereHas)
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // filter dokter
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // filter status (hanya nilai yang diizinkan)
        if ($request->filled('status') && array_key_exists($request->status, $statusLabels)) {
            $query->where('status', $request->status);
        }

        // filter tanggal pendaftaran
        if ($request->filled('date')) {
            $query->whereDate('registration_date', $request->date);
        }

        $registrations = $query
            ->orderBy($sort, $direction)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $doctors = Doctor::orderBy('name')->get();

        return view('pendaftaran.index', compact('registrations', 'doctors', 'statusLabels'));
    }
}