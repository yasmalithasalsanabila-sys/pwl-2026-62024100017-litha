@extends('layouts.app')

@section('title', 'Data Poli')

@section('content')
<div class="container">
    <div class="page-heading"><div><h1>Data Poli</h1><p class="page-subtitle">Kelola daftar poli dan status layanan klinik</p></div><a href="{{ route('poli.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Poli</a></div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card table-card"><div class="card-header"><i class="bi bi-hospital me-2 text-primary"></i>Daftar Poli</div><div class="table-responsive"><table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($polis as $poli)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $poli->code }}</td>
                    <td>{{ $poli->name }}</td>
                    <td>{{ $poli->description ?? '-' }}</td>
                    <td>
                        @if ($poli->is_active)
                            <span class="badge text-bg-success">Aktif</span>
                        @else
                            <span class="badge text-bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('poli.show', $poli->id) }}" class="btn btn-info btn-sm">Detail</a>

                        <a href="{{ route('poli.edit', $poli->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('poli.destroy', $poli->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus data poli?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data poli.</td>
                </tr>
            @endforelse
        </tbody>
    </table></div></div>
</div>
@endsection