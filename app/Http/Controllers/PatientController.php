<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Menampilkan daftar pasien dengan pencarian,
     * filter, sorting, dan pagination.
     */
    public function index(Request $request)
    {
        $query = Patient::query();

        // Pencarian berdasarkan nama atau nomor rekam medis
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere(
                        'medical_record_number',
                        'like',
                        "%{$search}%"
                    );
            });
        }

        // Filter berdasarkan jenis kelamin
        if (in_array($request->gender, ['L', 'P'], true)) {
            $query->where('gender', $request->gender);
        }

        // Sorting
        $allowedSorts = ['name', 'created_at'];

        $sort = in_array($request->sort, $allowedSorts, true)
            ? $request->sort
            : 'name';

        $direction = $request->direction === 'desc'
            ? 'desc'
            : 'asc';

        $patients = $query
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('pasien.index', compact('patients'));
    }

    /**
     * Menampilkan form tambah pasien.
     */
    public function create()
    {
        return view('pasien.create');
    }

    /**
     * Menyimpan data pasien baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'medical_record_number' => 'required|string|max:50|unique:patients,medical_record_number',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
        ]);

        Patient::create($validated);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pasien.
     */
    public function show(Patient $pasien)
    {
        return redirect()->route('pasien.edit', $pasien->id);
    }

    /**
     * Menampilkan form edit pasien.
     */
    public function edit(Patient $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    /**
     * Memperbarui data pasien.
     */
    public function update(Request $request, Patient $pasien)
    {
        $validated = $request->validate([
            'medical_record_number' => 'required|string|max:50|unique:patients,medical_record_number,' . $pasien->id,
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
        ]);

        $pasien->update($validated);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    /**
     * Menghapus data pasien.
     */
    public function destroy(Patient $pasien)
    {
        $pasien->delete();

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}
