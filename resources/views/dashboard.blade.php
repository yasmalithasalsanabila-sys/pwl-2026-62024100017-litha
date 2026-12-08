@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-heading">
 <div><h1>Dashboard</h1><p class="page-subtitle">Ringkasan data Sistem Informasi Klinik</p></div>
</div>
<div class="row g-4">
 <div class="col-xl-4 col-md-6"><div class="card stat-card h-100"><div class="card-body"><div class="stat-icon"><i class="bi bi-people-fill"></i></div><div class="stat-number">{{ $jumlahPasien }}</div><div class="stat-label">Jumlah Pasien</div><a class="d-inline-block mt-3" href="{{ route('pasien.index') }}">Lihat data pasien <i class="bi bi-arrow-right"></i></a></div></div></div>
 <div class="col-xl-4 col-md-6"><div class="card stat-card h-100"><div class="card-body"><div class="stat-icon" style="background:#e8f8f1;color:#159765"><i class="bi bi-person-badge-fill"></i></div><div class="stat-number">{{ $jumlahDokter }}</div><div class="stat-label">Jumlah Dokter</div><a class="d-inline-block mt-3" href="{{ route('dokter.index') }}">Lihat data dokter <i class="bi bi-arrow-right"></i></a></div></div></div>
 <div class="col-xl-4 col-md-6"><div class="card stat-card h-100"><div class="card-body"><div class="stat-icon" style="background:#fff4e5;color:#d97706"><i class="bi bi-hospital-fill"></i></div><div class="stat-number">{{ $jumlahPoli }}</div><div class="stat-label">Jumlah Poli</div><a class="d-inline-block mt-3" href="{{ route('poli.index') }}">Lihat data poli <i class="bi bi-arrow-right"></i></a></div></div></div>
</div>
<div class="card mt-4"><div class="card-body"><h5 class="fw-bold mb-2">Selamat datang!</h5><p class="text-secondary mb-0">Gunakan menu di sebelah kiri untuk mengelola data pasien, dokter, poli, pendaftaran, dan jadwal dokter.</p></div></div>
@endsection
