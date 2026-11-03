@extends('layouts.app')

@section('title', 'Tambah Pasien')

@section('content')
<div class="container">
    <h1 class="mb-3">Tambah Pasien</h1>

    <form action="{{ route('pasien.store') }}" method="POST" class="card card-body">
        @csrf

        <div class="mb-3">
            <label for="medical_record_number" class="form-label">No. Rekam Medis</label>
            <input type="text" name="medical_record_number" id="medical_record_number"
                   class="form-control @error('medical_record_number') is-invalid @enderror"
                   value="{{ old('medical_record_number') }}">
            @error('medical_record_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" name="name" id="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Jenis Kelamin</label>
            <select name="gender" id="gender"
                    class="form-select @error('gender') is-invalid @enderror">
                <option value="">-- Pilih --</option>
                <option value="L" @selected(old('gender') == 'L')>Laki-laki</option>
                <option value="P" @selected(old('gender') == 'P')>Perempuan</option>
            </select>
            @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="birth_date" class="form-label">Tanggal Lahir</label>
            <input type="date" name="birth_date" id="birth_date"
                   class="form-control @error('birth_date') is-invalid @enderror"
                   value="{{ old('birth_date') }}">
            @error('birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <textarea name="address" id="address" rows="3"
                      class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Telepon</label>
            <input type="text" name="phone" id="phone"
                   class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone') }}">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection