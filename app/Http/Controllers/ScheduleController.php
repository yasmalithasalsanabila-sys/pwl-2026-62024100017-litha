<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorSchedule;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $judul = 'Jadwal Dokter';

        $query = DoctorSchedule::with('doctor');

        if ($request->filled('hari')) {
            $query->where('day', $request->hari);
        }

        $jadwals = $query
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('start_time')
            ->get();

        return view('jadwal.index', compact('judul', 'jadwals'));
    }

    public function show($hari)
    {
        $jadwals = DoctorSchedule::with('doctor')
            ->where('day', $hari)
            ->orderBy('start_time')
            ->get();

        $judul = 'Jadwal Dokter Hari ' . $hari;

        return view('jadwal.index', compact('judul', 'jadwals'));
    }
}
