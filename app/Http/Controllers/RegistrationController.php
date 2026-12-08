<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $statusLabels = [
            'waiting' => 'Menunggu',
            'in_progress' => 'Sedang Diperiksa',
            'completed' => 'Selesai',
            'done' => 'Selesai (Data Lama)',
            'cancelled' => 'Dibatalkan',
        ];

        $allowedSorts = ['registration_date', 'created_at'];

        $sort = in_array($request->sort, $allowedSorts, true)
            ? $request->sort
            : 'registration_date';

        $direction = $request->direction === 'asc' ? 'asc' : 'desc';

        $query = Registration::with([
            'patient',
            'doctor',
            'queue',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('status') &&
            array_key_exists($request->status, $statusLabels)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('registration_date', $request->date);
        }

        $registrations = $query
            ->orderBy($sort, $direction)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $doctors = Doctor::orderBy('name')->get();

        return view('pendaftaran.index', compact(
            'registrations',
            'doctors',
            'statusLabels'
        ));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();

        $doctors = Doctor::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('pendaftaran.create', compact(
            'patients',
            'doctors'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'complaint' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $registration = DB::transaction(function () use ($validated) {

                // Periksa kembali dokter di dalam transaksi.
                $doctor = Doctor::whereKey($validated['doctor_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $doctor->is_active) {
                    throw ValidationException::withMessages([
                        'doctor_id' => 'Dokter sedang tidak aktif dan tidak dapat dipilih.',
                    ]);
                }

                $today = now()->toDateString();

                // Nomor antrean ditentukan aplikasi, bukan pengguna.
                $lastNumber = Queue::where('queue_date', $today)
                    ->lockForUpdate()
                    ->max('queue_number');

                $nextNumber = ($lastNumber ?? 0) + 1;

                // Operasi pertama: membuat pendaftaran.
                $registration = Registration::create([
                    'patient_id' => $validated['patient_id'],
                    'doctor_id' => $validated['doctor_id'],
                    'registration_date' => $today,
                    'complaint' => $validated['complaint'] ?? null,
                    'status' => 'waiting',
                ]);

                // Operasi kedua: membuat antrean.
                Queue::create([
                    'registration_id' => $registration->id,
                    'queue_number' => $nextNumber,
                    'queue_date' => $today,
                    'status' => 'waiting',
                ]);

                return $registration;
            }, 3);

        } catch (ValidationException $e) {
            throw $e;

        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Pendaftaran gagal diproses. Silakan coba kembali.')
                ->withInput();
        }

        return redirect()
            ->route('pendaftaran.index')
            ->with(
                'success',
                'Pendaftaran berhasil. Nomor antrean: ' .
                $registration->queue->queue_number
            );
    }

    // Mulai pemeriksaan: waiting -> in_progress
    public function start(Registration $registration)
    {
        DB::transaction(function () use ($registration) {

            $registration = Registration::whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'waiting') {
                abort(422, 'Pendaftaran tidak dapat mulai diperiksa karena statusnya bukan waiting.');
            }

            if (! $registration->queue) {
                abort(422, 'Data antrean tidak ditemukan.');
            }

            $registration->update([
                'status' => 'in_progress',
            ]);

            $registration->queue()->update([
                'status' => 'in_progress',
            ]);
        });

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pemeriksaan berhasil dimulai.');
    }

    // Selesaikan pemeriksaan: in_progress -> completed
    public function complete(Registration $registration)
    {
        DB::transaction(function () use ($registration) {

            $registration = Registration::whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'in_progress') {
                abort(422, 'Pemeriksaan hanya dapat diselesaikan jika status in_progress.');
            }

            if (! $registration->queue) {
                abort(422, 'Data antrean tidak ditemukan.');
            }

            $registration->update([
                'status' => 'completed',
            ]);

            $registration->queue()->update([
                'status' => 'completed',
            ]);
        });

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pemeriksaan berhasil diselesaikan.');
    }
}