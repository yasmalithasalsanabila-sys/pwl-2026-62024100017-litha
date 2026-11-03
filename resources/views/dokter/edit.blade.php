@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')
<div class="container">
    <h1 class="mb-3">Edit Dokter</h1>

    <form action="{{ route('dokter.update', $doctor) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="doctor_code" class="form-label">Kode Dokter</label>
            <input type="text" name="doctor_code" id="doctor_code"
                   class="form-control @error('doctor_code') is-invalid @enderror"
                   value="{{ old('doctor_code', $doctor->doctor_code) }}">
            @error('doctor_code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" name="name" id="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $doctor->name) }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="specialization" class="form-label">Spesialisasi</label>
            <input type="text" name="specialization" id="specialization"
                   class="form-control @error('specialization') is-invalid @enderror"
                   value="{{ old('specialization', $doctor->specialization) }}">
            @error('specialization')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Telepon</label>
            <input type="text" name="phone" id="phone"
                   class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone', $doctor->phone) }}">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="poli_id" class="form-label">Poli</label>
            <select name="poli_id" id="poli_id"
                    class="form-select @error('poli_id') is-invalid @enderror">
                <option value="">-- Pilih Poli --</option>
                @foreach ($polis as $poli)
                    <option value="{{ $poli->id }}"
                        @selected(old('poli_id', $doctor->poli_id) == $poli->id)>
                        {{ $poli->name }}
                    </option>
                @endforeach
            </select>
            @error('poli_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('dokter.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection