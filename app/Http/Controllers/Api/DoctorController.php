<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorResource;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('poli');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('doctor_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        $doctors = $query->orderBy('name')->paginate(10);

        return DoctorResource::collection($doctors);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_code' => ['required', 'string', 'max:255', 'unique:doctors,doctor_code'],
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'poli_id' => ['required', 'exists:polis,id'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $doctor = Doctor::create($validated);
        $doctor->load('poli');

        return response()->json([
            'success' => true,
            'message' => 'Dokter berhasil ditambahkan.',
            'data' => new DoctorResource($doctor),
        ], 201);
    }

    public function show(Doctor $doctor)
    {
        return new DoctorResource($doctor->load('poli'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'doctor_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('doctors', 'doctor_code')->ignore($doctor->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'poli_id' => ['required', 'exists:polis,id'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $doctor->update($validated);
        $doctor->load('poli');

        return response()->json([
            'success' => true,
            'message' => 'Dokter berhasil diperbarui.',
            'data' => new DoctorResource($doctor),
        ], 200);
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->registrations()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Dokter tidak dapat dihapus karena memiliki riwayat pendaftaran.',
            ], 409);
        }

        $doctor->delete();

        return response()->noContent();
    }
}