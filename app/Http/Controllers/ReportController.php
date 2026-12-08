<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $defaultStart = now()->startOfMonth()->toDateString();
        $defaultEnd = now()->endOfMonth()->toDateString();

        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? $defaultStart;
        $endDate = $validated['end_date'] ?? $defaultEnd;

        $baseQuery = Registration::query()
            ->whereBetween('registration_date', [$startDate, $endDate]);

        $jumlahPendaftaran = (clone $baseQuery)->count();

        $jumlahMenunggu = (clone $baseQuery)
            ->where('status', 'waiting')
            ->count();

        $jumlahDiperiksa = (clone $baseQuery)
            ->where('status', 'in_progress')
            ->count();

        $jumlahSelesai = (clone $baseQuery)
            ->whereIn('status', ['completed', 'done'])
            ->count();

        $jumlahDibatalkan = (clone $baseQuery)
            ->where('status', 'cancelled')
            ->count();

        $registrations = (clone $baseQuery)
            ->with(['patient', 'doctor', 'queue'])
            ->orderByDesc('registration_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', compact(
            'startDate',
            'endDate',
            'jumlahPendaftaran',
            'jumlahMenunggu',
            'jumlahDiperiksa',
            'jumlahSelesai',
            'jumlahDibatalkan',
            'registrations'
        ));
    }
}