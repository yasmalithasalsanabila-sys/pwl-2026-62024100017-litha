<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $sorts = ['name', 'medical_record_number', 'birth_date'];
        $sort = in_array($request->sort, $sorts) ? $request->sort : 'name';
        $direction = $request->direction === 'desc' ? 'desc' : 'asc';

        $patients = Patient::query()
            ->when($request->search, function ($q, $search) {
                $q->where(function ($w) use ($search) {
                    $w->where('name', 'like', "%{$search}%")
                      ->orWhere('medical_record_number', 'like', "%{$search}%");
                });
            })
            ->when($request->gender, fn ($q, $gender) => $q->where('gender', $gender))
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('pasien.index', compact('patients'));
    }

    public function create()
    {
        return view('pasien.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medical_record_number' => ['required', 'string', 'max:20', 'unique:patients,medical_record_number'],
            'name'                  => ['required', 'string', 'max:100'],
            'gender'                => ['required', Rule::in(['L', 'P'])],
            'birth_date'            => ['required', 'date'],
            'address'               => ['nullable', 'string'],
            'phone'                 => ['nullable', 'string', 'max:20'],
        ]);

        Patient::create($validated);

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pasien = Patient::findOrFail($id);

        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, $id)
    {
        $pasien = Patient::findOrFail($id);

        $validated = $request->validate([
            'medical_record_number' => ['required', 'string', 'max:20',
                Rule::unique('patients', 'medical_record_number')->ignore($pasien->id)],
            'name'                  => ['required', 'string', 'max:100'],
            'gender'                => ['required', Rule::in(['L', 'P'])],
            'birth_date'            => ['required', 'date'],
            'address'               => ['nullable', 'string'],
            'phone'                 => ['nullable', 'string', 'max:20'],
        ]);

        $pasien->update($validated);

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Patient::findOrFail($id)->delete();

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}