@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">✏️ Edit Foto</h2>

    <form action="{{ route('galery.update', $foto->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
    <label for="judul" class="form-label">Judul Foto</label>
    <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $foto->judul) }}" required>
</div>

        <div class="mb-3">
            <label for="foto" class="form-label">Ganti Foto (opsional)</label>
            <input type="file" name="foto" id="foto" class="form-control">
            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
        </div>

        <div class="mb-3">
            <img src="{{ asset('storage/' . $foto->file) }}" class="img-thumbnail" width="200" alt="{{ $foto->judul }}">
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="{{ route('dashboard.gallery') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
