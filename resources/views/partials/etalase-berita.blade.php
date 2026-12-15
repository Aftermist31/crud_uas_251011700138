<div id="carouselBerita" class="carousel slide" data-bs-interval="false">
    <div class="carousel-inner">
        @forelse ($beritas->chunk(5) as $kelompok)
            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                <div class="row row-cols-2 row-cols-lg-5 g-3 flex-nowrap overflow-auto">
                    @foreach ($kelompok as $berita)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
@if ($berita->gambar && file_exists(public_path('upload/' . $berita->gambar)))
    <img src="{{ asset('upload/' . $berita->gambar) }}" class="card-img-top"  alt="{{ $berita->judul }}">
@elseif ($berita->gambar && file_exists(public_path('images/' . $berita->gambar)))
    <img src="{{ asset('images/' . $berita->gambar) }}" class="card-img-top"  alt="{{ $berita->judul }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
                            <div class="card-body">
                                <h6 class="fw-bold">{{ $berita->judul }}</h6>
                        <p class="small text-muted mb-1">{{ $berita->penulis }}</p>
                        <p class="small text-muted mb-1">{{ $berita->tanggal->format('d-m-Y') }}</p>
                                <p class="small">{{ \Illuminate\Support\Str::limit($berita->isi, 70) }}</p>
                                <a href="{{ route('berita.show', $berita->id) }}" class="btn btn-forest btn-sm">Baca Artikel</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada data berita.</p>
        @endforelse
    </div>
    @if ($beritas->count() > 5)
        <div class="d-flex justify-content-center gap-2 mt-4">
            <button class="btn btn-outline-success" type="button" data-bs-target="#carouselBerita" data-bs-slide="prev">&larr; Sebelumnya</button>
            <button class="btn btn-forest" type="button" data-bs-target="#carouselBerita" data-bs-slide="next">Selanjutnya &rarr;</button>
        </div>
    @endif
</div>
