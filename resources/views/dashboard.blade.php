@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="mb-3">Dashboard</h1>

<div class="card card-body">
    <p>Selamat datang di Sistem Informasi Klinik.</p>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card card-body h-100">
                <div class="text-muted">Jumlah Pasien</div>
                <div class="display-6 fw-semibold my-2">{{ $jumlahPasien }}</div>
                <a href="{{ route('pasien.index') }}">Lihat Data Pasien</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-body h-100">
                <div class="text-muted">Jumlah Dokter</div>
                <div class="display-6 fw-semibold my-2">{{ $jumlahDokter }}</div>
                <a href="{{ route('dokter.index') }}">Lihat Data Dokter</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-body h-100">
                <div class="text-muted">Jumlah Poli</div>
                <div class="display-6 fw-semibold my-2">{{ $jumlahPoli }}</div>
                <a href="{{ route('poli.index') }}">Lihat Data Poli</a>
            </div>
        </div>
    </div>
</div>
@endsection