@extends('layouts.app')

@section('title', 'Laporan Pendaftaran')

@section('content')
<div class="page-heading">
    <div>
        <h1>Laporan Pendaftaran</h1>
        <p class="page-subtitle">Laporan data pendaftaran pasien berdasarkan periode tanggal.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date" name="start_date" class="form-control"
                        value="{{ $startDate }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control"
                        value="{{ $endDate }}" min="{{ $startDate }}" required>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Tampilkan
                    </button>
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Reset</a>
                    <button type="button" onclick="window.print()" class="btn btn-outline-success">
                        <i class="bi bi-printer me-1"></i> Cetak
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-number">{{ $jumlahPendaftaran }}</div>
                <div class="stat-label">Total Pendaftaran</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-number">{{ $jumlahMenunggu }}</div>
                <div class="stat-label">Menunggu</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-number">{{ $jumlahDiperiksa }}</div>
                <div class="stat-label">Sedang Diperiksa</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-number">{{ $jumlahSelesai }}</div>
                <div class="stat-label">Selesai</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="stat-label">Pendaftaran Dibatalkan</div>
        <div class="stat-number">{{ $jumlahDibatalkan }}</div>
        <hr>
        <strong>Periode laporan:</strong>
        {{ \Carbon\Carbon::parse($startDate)->format('d-m-Y') }}
        sampai
        {{ \Carbon\Carbon::parse($endDate)->format('d-m-Y') }}
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong><i class="bi bi-file-earmark-text me-2"></i>Data Pendaftaran</strong>
        <small class="text-secondary">{{ $registrations->total() }} data</small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>No. Antrean</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $registration)
                    @php
                        $statusLabels = [
                            'waiting' => 'Menunggu',
                            'in_progress' => 'Sedang Diperiksa',
                            'completed' => 'Selesai',
                            'done' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                        ];
                    @endphp
                    <tr>
                        <td>{{ $registrations->firstItem() + $loop->index }}</td>
                        <td>{{ \Carbon\Carbon::parse($registration->registration_date)->format('d-m-Y') }}</td>
                        <td>{{ $registration->queue->queue_number ?? '-' }}</td>
                        <td>{{ $registration->patient->name ?? '-' }}</td>
                        <td>{{ $registration->doctor->name ?? '-' }}</td>
                        <td>{{ $registration->complaint ?? '-' }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $statusLabels[$registration->status] ?? $registration->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            Tidak ada pendaftaran pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-body">
        {{ $registrations->links('pagination::bootstrap-5') }}
    </div>
</div>

<style>
@media print {
    .app-sidebar, .app-topbar, .app-footer,
    form, button, .btn, .card-body nav {
        display: none !important;
    }
    .app-main, .app-content {
        margin: 0 !important;
        padding: 0 !important;
    }
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}
</style>
@endsection