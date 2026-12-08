@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')
<div class="container">
    <div class="page-heading"><div><h1>Data Pendaftaran</h1><p class="page-subtitle">Pantau kunjungan dan status pendaftaran pasien</p></div></div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('pendaftaran.index') }}" class="card card-body mb-4">
        <div class="row g-2">

            <div class="col-md-3">
                <input type="text" name="search" class="form-control"
                       value="{{ request('search') }}"
                       placeholder="Cari nama pasien">
            </div>

            <div class="col-md-3">
                <select name="doctor_id" class="form-select">
                    <option value="">Semua Dokter</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}"
                            @selected(request('doctor_id') == $doctor->id)>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}"
                            @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <input type="date" name="date" class="form-control"
                       value="{{ request('date') }}">
            </div>

            <div class="col-md-2">
                <select name="direction" class="form-select">
                    <option value="desc" @selected(request('direction') !== 'asc')>Terbaru</option>
                    <option value="asc" @selected(request('direction') === 'asc')>Terlama</option>
                </select>
            </div>

        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-secondary">Reset Filter</a>
        </div>
    </form>

    @if (request('search'))
        <p class="mb-1">Hasil pencarian: <strong>{{ request('search') }}</strong></p>
    @endif

    <p class="text-muted">Menampilkan {{ $registrations->count() }} dari {{ $registrations->total() }} data.</p>

    <div class="table-responsive">
        <div class="card table-card"><div class="card-header"><i class="bi bi-clipboard-check me-2 text-primary"></i>Daftar Pendaftaran</div><div class="table-responsive"><table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $registration)
                    <tr>
                        <td>{{ $registrations->firstItem() + $loop->index }}</td>
                        <td>{{ $registration->registration_date }}</td>
                        <td>{{ $registration->patient?->name ?? '-' }}</td>
                        <td>{{ $registration->doctor?->name ?? '-' }}</td>
                        <td>{{ $registration->complaint ?? '-' }}</td>
                        <td>{{ $statusLabels[$registration->status] ?? $registration->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Tidak ada data pendaftaran yang sesuai.
                            <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Reset Filter</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div></div>

    <div class="card-body px-0">{{ $registrations->appends(request()->query())->links('pagination::bootstrap-5') }}</div>
</div>
@endsection