@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')
<div class="container">

    <div class="page-heading">
        <div>
            <h1>Data Pendaftaran</h1>
            <p class="page-subtitle">
                Daftar pasien, dokter, nomor antrean, dan status pemeriksaan
            </p>
        </div>

        @if(in_array(auth()->user()->role, ['admin', 'registration']))
            <a href="{{ route('pendaftaran.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Pendaftaran Baru
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="GET" action="{{ route('pendaftaran.index') }}"
          class="card card-body mb-4">

        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search"
                       class="form-control"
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
                <input type="date" name="date"
                       class="form-control"
                       value="{{ request('date') }}">
            </div>

            <div class="col-md-2">
                <select name="direction" class="form-select">
                    <option value="desc"
                        @selected(request('direction') !== 'asc')>
                        Terbaru
                    </option>
                    <option value="asc"
                        @selected(request('direction') === 'asc')>
                        Terlama
                    </option>
                </select>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                Terapkan
            </button>

            <a href="{{ route('pendaftaran.index') }}"
               class="btn btn-outline-secondary">
                Reset Filter
            </a>
        </div>
    </form>

    <p class="text-muted">
        Menampilkan {{ $registrations->count() }}
        dari {{ $registrations->total() }} data.
    </p>

    <div class="card table-card">
        <div class="card-header">
            <i class="bi bi-clipboard-check me-2 text-primary"></i>
            Daftar Pendaftaran dan Antrean
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Antrean</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td>
                                {{ $registrations->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $registration->registration_date }}
                            </td>

                            <td>
                                @if ($registration->queue)
                                    <span class="badge bg-primary">
                                        {{ str_pad($registration->queue->queue_number, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $registration->patient?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $registration->doctor?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $registration->complaint ?? '-' }}
                            </td>

                            <td>
                                @php
                                    $status = $registration->status;
                                    $badge = match($status) {
                                        'waiting' => 'bg-warning text-dark',
                                        'in_progress' => 'bg-info text-dark',
                                        'completed', 'done' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp

                                <span class="badge {{ $badge }}">
                                    {{ $statusLabels[$status] ?? $status }}
                                </span>
                            </td>

                            <td>
                                @if (auth()->user()->role === 'doctor')
                                    @if ($registration->status === 'waiting' && $registration->queue)
                                        <form method="POST"
                                              action="{{ route('pendaftaran.start', $registration->id) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-info">
                                                Mulai Periksa
                                            </button>
                                        </form>

                                    @elseif ($registration->status === 'in_progress')
                                        <form method="POST"
                                              action="{{ route('pendaftaran.complete', $registration->id) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-success">
                                                Selesaikan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                Tidak ada data pendaftaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-body px-0">
        {{ $registrations->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection