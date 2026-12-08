@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <h1>Dashboard</h1>
        <p class="page-subtitle">Ringkasan data Sistem Informasi Klinik.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-number">{{ $jumlahPasien }}</div>
                <div class="stat-label">Jumlah Pasien</div>
                @if(in_array(auth()->user()->role, ['admin','registration']))
                    <a href="{{ route('pasien.index') }}" class="d-inline-block mt-3">Lihat pasien <i class="bi bi-arrow-right"></i></a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-icon"><i class="bi bi-person-badge-fill"></i></div>
                <div class="stat-number">{{ $jumlahDokter }}</div>
                <div class="stat-label">Dokter Aktif</div>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('dokter.index') }}" class="d-inline-block mt-3">Lihat dokter <i class="bi bi-arrow-right"></i></a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-icon"><i class="bi bi-hospital-fill"></i></div>
                <div class="stat-number">{{ $jumlahPoli }}</div>
                <div class="stat-label">Poli Aktif</div>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('poli.index') }}" class="d-inline-block mt-3">Lihat poli <i class="bi bi-arrow-right"></i></a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-icon"><i class="bi bi-clipboard-check-fill"></i></div>
                <div class="stat-number">{{ $pendaftaranHariIni }}</div>
                <div class="stat-label">Pendaftaran Hari Ini</div>
                <a href="{{ route('pendaftaran.index') }}" class="d-inline-block mt-3">Lihat pendaftaran <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <strong><i class="bi bi-clock-history me-2"></i>5 Pendaftaran Terbaru</strong>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>No. Antrean</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftaranTerbaru as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item->registration_date)->format('d-m-Y') }}</td>
                        <td>{{ $item->patient->name ?? '-' }}</td>
                        <td>{{ $item->doctor->name ?? '-' }}</td>
                        <td>{{ $item->queue->queue_number ?? '-' }}</td>
                        <td>
                            @php
                                $labels = [
                                    'waiting' => 'Menunggu',
                                    'in_progress' => 'Sedang Diperiksa',
                                    'completed' => 'Selesai',
                                    'done' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                ];
                            @endphp
                            <span class="badge bg-secondary">
                                {{ $labels[$item->status] ?? $item->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">Belum ada pendaftaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection