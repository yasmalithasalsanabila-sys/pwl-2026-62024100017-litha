@extends('layouts.app')

@section('title', 'Data Poli')

@section('content')
<div class="container">
    <h1 class="mb-3">Data Poli</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('poli.create') }}" class="btn btn-primary mb-3">+ Tambah Poli</a>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-success">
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
    </table>
</div>
@endsection