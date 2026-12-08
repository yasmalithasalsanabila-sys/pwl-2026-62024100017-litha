@extends('layouts.app')

@section('title', 'Jadwal Dokter')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Jadwal Dokter</h2>
            <p class="text-muted mb-0">
                Informasi jadwal praktik dokter klinik.
            </p>
        </div>

        <span class="badge bg-primary p-2">
            Total: {{ $jadwals->count() }} Jadwal
        </span>
    </div>

    {{-- Filter Hari --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('jadwal.index') }}" method="GET"
                  class="row align-items-end g-3">

                <div class="col-md-5">
                    <label class="form-label fw-semibold">
                        Filter Hari Praktik
                    </label>

                    <select name="hari" class="form-select">
                        <option value="">Semua Hari</option>
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                            <option value="{{ $hari }}"
                                {{ request('hari') == $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cari Jadwal
                    </button>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('jadwal.index') }}"
                       class="btn btn-outline-secondary w-100">
                        Reset Filter
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Tabel Jadwal --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Daftar Praktik Dokter</h5>
        </div>

        <div class="card-body">
            @if($jadwals->count() > 0)

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Dokter</th>
                                <th>Spesialisasi</th>
                                <th>Hari</th>
                                <th>Jam Praktik</th>
                                <th>Ruang</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($jadwals as $jadwal)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="fw-semibold">
                                        {{ optional($jadwal->doctor)->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ optional($jadwal->doctor)->specialization ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $jadwal->day }}
                                        </span>
                                    </td>

                                    <td>
                                        <i class="bi bi-clock text-primary"></i>
                                        {{ substr($jadwal->start_time, 0, 5) }}
                                        -
                                        {{ substr($jadwal->end_time, 0, 5) }}
                                    </td>

                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $jadwal->room ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <div class="text-center py-5">
                    <h5 class="text-muted">Jadwal tidak ditemukan</h5>
                    <p class="text-muted">
                        Belum ada jadwal praktik pada hari tersebut.
                    </p>
                    <a href="{{ route('jadwal.index') }}"
                       class="btn btn-primary">
                        Tampilkan Semua Jadwal
                    </a>
                </div>
            @endif
        </div>
    </div>

</div>

@endsection
