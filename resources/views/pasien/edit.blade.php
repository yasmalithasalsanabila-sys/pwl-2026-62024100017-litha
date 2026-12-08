@extends('layouts.app')

@section('title', 'Edit Pasien')

@section('content')
<div class="page-heading">
    <div>
        <h1>Edit Pasien</h1>
        <p class="page-subtitle">Perbarui informasi dan foto pasien.</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('pasien.update', $pasien->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nomor Rekam Medis</label>
                    <input type="text" name="medical_record_number"
                        class="form-control @error('medical_record_number') is-invalid @enderror"
                        value="{{ old('medical_record_number', $pasien->medical_record_number) }}" required>
                    @error('medical_record_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Pasien</label>
                    <input type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $pasien->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="gender" class="form-select" required>
                        <option value="L" @selected(old('gender', $pasien->gender) == 'L')>Laki-laki</option>
                        <option value="P" @selected(old('gender', $pasien->gender) == 'P')>Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="birth_date"
                        class="form-control"
                        value="{{ old('birth_date', $pasien->birth_date) }}" required>
                    @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ old('phone', $pasien->phone) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Foto Pasien Baru</label>
                    <input type="file" name="photo" id="photo"
                        class="form-control @error('photo') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png">
                    <small class="text-secondary">Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.</small>
                    @error('photo')<div class="text-danger small">{{ $message }}</div>@enderror

                    <div class="mt-3">
                        <img id="preview"
                            src="{{ $pasien->photo ? asset('storage/'.$pasien->photo) : '' }}"
                            alt="Foto pasien"
                            style="width:130px;height:130px;object-fit:cover;border-radius:10px;{{ $pasien->photo ? '' : 'display:none;' }}">
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" rows="3" class="form-control">{{ old('address', $pasien->address) }}</textarea>
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
            <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
document.getElementById('photo').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
});
</script>
@endsection