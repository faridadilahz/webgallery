@extends('layouts.public')

@section('title', 'Web Gallery Sekolah')

@section('content')
<div class="gallery-container">

  @forelse ($galeries as $galery)
    <section class="gallery-section mb-5">
      <h2 class="galery-title">{{ $galery->judul }}</h2>

      <div class="gallery-row">
        @forelse ($galery->fotos as $foto)
          <div class="gallery-card">
            <div class="gallery-image">
              <img src="{{ asset('storage/' . $foto->file) }}" alt="{{ $foto->judul }}">
              <div class="overlay">
                <div class="overlay-text">{{ $foto->judul }}</div>
              </div>
            </div>
          </div>
        @empty
          <div class="no-photo">Belum ada foto yang ditampilkan.</div>
        @endforelse
      </div>
    </section>
  @empty
    <div class="text-center no-photo">Belum ada foto yang ditampilkan.</div>
  @endforelse

</div>
@endsection

@push('styles')
<style>

    *{
        box-sizing: border-box;
    }
/* Container */
.gallery-container {
  padding: 0 24px;
  background-color: #f8f9fb;
  width: 100%;
  box-sizing: border-box;
}


/* Section Title */
.galery-title {
  font-size: 24px;
  font-weight: 700;
  color: #111827;
  margin-bottom: 24px;
  position: relative;
}
.galery-title::after {
  content: '';
  position: absolute;
  bottom: -6px;
  left: 0;
  width: 40px;
  height: 3px;
  background: #4f46e5;
  border-radius: 4px;
}

/* Grid Layout */
.gallery-row {
  gap: 20px;
}


/* Card Style (sama kayak versi admin) */
.gallery-card {
  flex: 1 1 calc(25% - 20px);
  max-width: calc(25% - 20px);
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}
.gallery-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

/* Gambar dengan rasio 1:1 */
.gallery-image {
  position: relative;
  aspect-ratio: 1 / 1;
  width: 100%;
}
.gallery-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.3s ease;
  border-radius: 12px;
}
.gallery-card:hover img {
  transform: scale(1.05);
}

/* Overlay efek */
.overlay {
  position: absolute;
  inset: 0;
  background: rgba(17, 24, 39, 0.5);
  opacity: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  backdrop-filter: blur(2px);
  transition: opacity 0.3s ease;
  border-radius: 12px;
}
.gallery-card:hover .overlay {
  opacity: 1;
}

/* Overlay text */
.overlay-text {
  color: #fff;
  font-size: 15px;
  font-weight: 600;
  text-align: center;
  padding: 8px 12px;
}

/* Responsif */
@media (max-width: 1024px) {
  .gallery-card {
    flex: 1 1 calc(50% - 20px);
    max-width: calc(50% - 20px);
  }
}
@media (max-width: 640px) {
  .gallery-card {
    flex: 1 1 100%;
    max-width: 100%;
  }
}

/* No photo */
.no-photo {
  text-align: center;
  background: #fff;
  color: #6b7280;
  padding: 24px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  font-size: 15px;
}
</style>
@endpush
