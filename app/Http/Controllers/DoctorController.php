<?php
namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Poli;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // Menampilkan data dokter dengan search, filter, sorting, pagination
    public function index(Request $request)
    {
        $polis = Poli::orderBy('name')->get();

        $query = Doctor::with('poli');

        // Pencarian nama dan kode dokter
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('doctor_code', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan Poli
        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // Filter berdasarkan status aktif
        if ($request->status === '1') {
            $query->where('is_active', 1);
        } elseif ($request->status === '0') {
            $query->where('is_active', 0);
        }

        // Pengurutan data
        $allowedSorts = [
            'name',
            'doctor_code',
            'created_at'
        ];

        $sort = in_array($request->sort, $allowedSorts, true)
            ? $request->sort
            : 'name';

        $direction = $request->direction === 'desc'
            ? 'desc'
            : 'asc';

        // Pagination 10 data per halaman
        $doctors = $query
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('dokter.index', compact('doctors', 'polis'));
    }

    // Form tambah dokter
    public function create()
    {
        $polis = Poli::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dokter.create', compact('polis'));
    }

    // Menyimpan dokter baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_code' => 'required|string|max:255|unique:doctors,doctor_code',
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'poli_id' => 'required|exists:polis,id',
        ]);

        Doctor::create($validated);

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    // Form edit dokter
    public function edit(Doctor $doctor)
    {
        $polis = Poli::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dokter.edit', compact('doctor', 'polis'));
    }

    // Memperbarui data dokter
    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'doctor_code' => 'required|string|max:255|unique:doctors,doctor_code,' . $doctor->id,
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'poli_id' => 'required|exists:polis,id',
        ]);

        $doctor->update($validated);

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    // Menghapus data dokter
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}
