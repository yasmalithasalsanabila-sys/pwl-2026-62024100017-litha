@extends('layouts.app')

@section('title', 'Detail Poli')

@section('content')
<div class="container">
    <h1 class="mb-3">Detail {{ $poli->name }}</h1>

    <div class="card card-body mb-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">Kode</dt>
            <dd class="col-sm-9">{{ $poli->code }}</dd>

            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{{ $poli->description ?? '-' }}</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9 mb-0">
                @if ($poli->is_active)
                    <span class="badge text-bg-success">Aktif</span>
                @else
                    <span class="badge text-bg-secondary">Tidak Aktif</span>
                @endif
            </dd>
        </dl>
    </div>

    <h2 class="h4 mb-3">
        Daftar Dokter pada Poli Ini
        <span class="badge text-bg-primary">{{ $poli->doctors->count() }}</span>
    </h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-success">
                <tr>
                    <th>No.</th>
                    <th>Kode Dokter</th>
                    <th>Nama</th>
                    <th>Spesialisasi</th>
                    <th>Telepon</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($poli->doctors as $doctor)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $doctor->doctor_code }}</td>
                        <td>{{ $doctor->name }}</td>
                        <td>{{ $doctor->specialization }}</td>
                        <td>{{ $doctor->phone ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada dokter pada poli ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('poli.index') }}" class="btn btn-outline-secondary">← Kembali ke Data Poli</a>
    <a href="{{ route('poli.edit', $poli->id) }}" class="btn btn-warning">Edit</a>
</div>
@endsection