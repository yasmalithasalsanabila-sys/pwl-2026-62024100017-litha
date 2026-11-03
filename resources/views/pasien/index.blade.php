@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="container">
    <h1 class="mb-3">Data Pasien</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('pasien.create') }}" class="btn btn-primary mb-3">+ Tambah Pasien</a>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-success">
            <tr>
                <th>No.</th>
                <th>Nomor RM</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($patients as $patient)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $patient->medical_record_number }}</td>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->address ?? '-' }}</td>
                    <td>
                        <a href="{{ route('pasien.edit', $patient->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('pasien.destroy', $patient->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus pasien ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data pasien.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection