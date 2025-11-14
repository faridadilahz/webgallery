@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">📸 Galeri Sekolah</h2>

    <a href="{{ route('galery.create') }}" class="btn btn-primary mb-3">+ Tambah Foto</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse ($galeries as $galery)
            @foreach ($galery->fotos as $foto)
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm border-0">
                        <img src="{{ asset('storage/' . $foto->file) }}"
     class="card-img-top rounded"
     alt="{{ $foto->judul }}"
     style="aspect-ratio: 1/1; object-fit: cover; width: 100%; height: auto;">

                        <div class="card-body">
                            <h6 class="card-title">{{ $foto->judul }}</h6>


                            <a href="{{ route('galery.edit', $foto->id) }}" class="btn btn-sm btn-primary w-100 mb-1">Edit</a>

                            <form action="{{ route('galery.destroy', $foto->id) }}" method="POST" onsubmit="return confirm('Yakin hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger w-100">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @empty
            <p class="text-center">Belum ada foto yang diupload.</p>
        @endforelse
    </div>
</div>
@endsection
