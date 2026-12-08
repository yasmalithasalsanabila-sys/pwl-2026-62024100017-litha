@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')

@section('content')
<div class="container">

    <div class="page-heading">
        <div>
            <h1>Tambah Pendaftaran Pasien</h1>
            <p class="page-subtitle">
                Daftarkan pasien untuk mendapatkan nomor antrean
            </p>
        </div>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <i class="bi bi-clipboard-plus me-2"></i>
            Form Pendaftaran
        </div>

        <div class="card-body">
            @if ($patients->isEmpty())
                <div class="alert alert-warning">
                    Belum ada data pasien. Tambahkan pasien terlebih dahulu.
                </div>
            @endif

            @if ($doctors->isEmpty())
                <div class="alert alert-warning">
                    Tidak ada dokter aktif yang dapat dipilih.
                </div>
            @endif

            <form method="POST" action="{{ route('pendaftaran.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="patient_id" class="form-label">
                        Pilih Pasien
                    </label>

                    <select name="patient_id" id="patient_id"
                            class="form-select" required>
                        <option value="">-- Pilih Pasien --</option>

                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}"
                                @selected(old('patient_id') == $patient->id)>
                                {{ $patient->name }}
                                ({{ $patient->medical_record_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="doctor_id" class="form-label">
                        Pilih Dokter Aktif
                    </label>

                    <select name="doctor_id" id="doctor_id"
                            class="form-select" required>
                        <option value="">-- Pilih Dokter --</option>

                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}"
                                @selected(old('doctor_id') == $doctor->id)>
                                {{ $doctor->name }} -
                                {{ $doctor->specialization }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="complaint" class="form-label">
                        Keluhan Pasien
                    </label>

                    <textarea name="complaint" id="complaint"
                              class="form-control" rows="3"
                              placeholder="Masukkan keluhan pasien">{{ old('complaint') }}</textarea>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Nomor antrean akan dibuat otomatis oleh sistem.
                    Status awal pendaftaran adalah Menunggu.
                </div>

                <button type="submit" class="btn btn-primary"
                    {{ $patients->isEmpty() || $doctors->isEmpty() ? 'disabled' : '' }}>
                    <i class="bi bi-save me-1"></i>
                    Simpan Pendaftaran
                </button>

                <a href="{{ route('pendaftaran.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection