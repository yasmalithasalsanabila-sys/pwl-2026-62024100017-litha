@extends('layouts.app')
@section('title', 'Data Dokter')
@section('content')
    <h1>Data Dokter</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <p>Jumlah dokter: {{ $doctors->total() }}</p>

    <p>
        <a href="{{ route('dokter.create') }}">+ Tambah Dokter</a>
    </p>

    {{-- Form pencarian dan filter --}}
    <form action="{{ route('dokter.index') }}" method="GET">

        <input
            type="text"
            name="search"
            placeholder="Cari nama atau kode dokter..."
            value="{{ request('search') }}"
        >

        <select name="poli_id">
            <option value="">Semua Poli</option>

            @foreach ($polis as $poli)
                <option
                    value="{{ $poli->id }}"
                    @selected(request('poli_id') == $poli->id)
                >
                    {{ $poli->name }}
                </option>
            @endforeach
        </select>

        <select name="status">
            <option value="">Semua Status</option>
            <option value="1" @selected(request('status') === '1')>
                Aktif
            </option>
            <option value="0" @selected(request('status') === '0')>
                Tidak Aktif
            </option>
        </select>

        <select name="sort">
            <option value="name" @selected(request('sort', 'name') === 'name')>
                Nama Dokter
            </option>
            <option value="doctor_code" @selected(request('sort') === 'doctor_code')>
                Kode Dokter
            </option>
            <option value="created_at" @selected(request('sort') === 'created_at')>
                Tanggal Input
            </option>
        </select>

        <select name="direction">
            <option value="asc" @selected(request('direction', 'asc') === 'asc')>
                A-Z / Terlama
            </option>
            <option value="desc" @selected(request('direction') === 'desc')>
                Z-A / Terbaru
            </option>
        </select>

        <button type="submit">Terapkan</button>

        <a href="{{ route('dokter.index') }}">Reset</a>
    </form>

    <br>

    <div style="overflow-x: auto;">
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Dokter</th>
                    <th>Nama</th>
                    <th>Spesialisasi</th>
                    <th>Poli</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($doctors as $doctor)
                    <tr>
                        <td>
                            {{ $doctors->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $doctor->doctor_code }}</td>

                        <td>{{ $doctor->name }}</td>

                        <td>{{ $doctor->specialization }}</td>

                        <td>{{ $doctor->poli?->name ?? '-' }}</td>

                        <td>{{ $doctor->phone ?? '-' }}</td>

                        <td>
                            @if ($doctor->is_active)
                                Aktif
                            @else
                                Tidak Aktif
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('dokter.edit', $doctor) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('dokter.destroy', $doctor) }}"
                                method="POST"
                                style="display: inline;"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus dokter ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" align="center">
                            Data dokter tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <br>

    {{-- Pagination --}}
    {{ $doctors->links() }}

@endsection
