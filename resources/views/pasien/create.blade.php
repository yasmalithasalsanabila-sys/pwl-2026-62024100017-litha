@extends('layouts.app')

@section('title', 'Tambah Pasien')

@section('content')
<div class="page-heading">
    <div>
        <h1>Tambah Pasien</h1>
        <p class="page-subtitle">Tambahkan data pasien baru ke sistem klinik.</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('pasien.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nomor Rekam Medis</label>
                    <input type="text" name="medical_record_number"
                        class="form-control @error('medical_record_number') is-invalid @enderror"
                        value="{{ old('medical_record_number') }}" required>
                    @error('medical_record_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Pasien</label>
                    <input type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" @selected(old('gender') == 'L')>Laki-laki</option>
                        <option value="P" @selected(old('gender') == 'P')>Perempuan</option>
                    </select>
                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="birth_date"
                        class="form-control @error('birth_date') is-invalid @enderror"
                        value="{{ old('birth_date') }}" required>
                    @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Foto Pasien</label>
                    <input type="file" name="photo" id="photo"
                        class="form-control @error('photo') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png">
                    <small class="text-secondary">Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
                    @error('photo')<div class="text-danger small">{{ $message }}</div>@enderror
                    <div class="mt-3">
                        <img id="preview" src="" alt="Preview foto"
                            style="display:none;width:130px;height:130px;object-fit:cover;border-radius:10px;">
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" rows="3"
                        class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Pasien
            </button>
            <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
document.getElementById('photo').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');

    if (!file) {
        preview.style.display = 'none';
        preview.src = '';
        return;
    }

    preview.src = URL.createObjectURL(file);
    preview.style.display = 'block';
});
</script>
@endsection