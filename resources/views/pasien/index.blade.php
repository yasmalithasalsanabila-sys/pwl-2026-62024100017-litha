@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="page-heading">
    <div>
        <h1>Data Pasien</h1>
        <p class="page-subtitle">Kelola informasi dan data rekam medis pasien.</p>
    </div>
    <a href="{{ route('pasien.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pasien
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form method="GET" action="{{ route('pasien.index') }}" class="card mb-4">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Pencarian</label>
                <input type="text" name="search" class="form-control"
                    value="{{ request('search') }}" placeholder="Nama / Nomor RM">
            </div>
            <div class="col-md-2">
                <label class="form-label">Jenis Kelamin</label>
                <select name="gender" class="form-select">
                    <option value="">Semua</option>
                    <option value="L" @selected(request('gender')==='L')>Laki-laki</option>
                    <option value="P" @selected(request('gender')==='P')>Perempuan</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Urutkan</label>
                <select name="sort" class="form-select">
                    <option value="name" @selected(request('sort','name')==='name')>Nama</option>
                    <option value="created_at" @selected(request('sort')==='created_at')>Tanggal Input</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Arah</label>
                <select name="direction" class="form-select">
                    <option value="asc" @selected(request('direction','asc')==='asc')>Naik</option>
                    <option value="desc" @selected(request('direction')==='desc')>Turun</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1">Cari</button>
                <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <strong>Daftar Pasien</strong>
        <small class="text-secondary">{{ $patients->total() }} pasien</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Foto</th>
                    <th>Nomor RM</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                <tr>
                    <td>{{ $patients->firstItem() + $loop->index }}</td>
                    <td>
                        @if($patient->photo)
                            <img src="{{ asset('storage/'.$patient->photo) }}"
                                alt="Foto {{ $patient->name }}"
                                width="55" height="55"
                                style="object-fit:cover;border-radius:50%;">
                        @else
                            <div class="rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center"
                                style="width:55px;height:55px;">
                                <i class="bi bi-person fs-3"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $patient->medical_record_number }}</td>
                    <td class="fw-semibold">{{ $patient->name }}</td>
                    <td>{{ $patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ $patient->address ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route('pasien.edit', $patient->id) }}"
                            class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('pasien.destroy', $patient->id) }}"
                            method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus pasien ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">Data pasien tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body">
        {{ $patients->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection