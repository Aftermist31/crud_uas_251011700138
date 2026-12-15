<div id="carouselGaleri" class="carousel slide" data-bs-interval="false">
    <div class="carousel-inner">
        @forelse ($galeris->chunk(5) as $kelompok)
            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                <div class="row row-cols-2 row-cols-lg-5 g-3 flex-nowrap overflow-auto">
                    @foreach ($kelompok as $galeri)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
@if ($galeri->gambar && file_exists(public_path('upload/' . $galeri->gambar)))
    <img src="{{ asset('upload/' . $galeri->gambar) }}" class="card-img-top"  alt="{{ $galeri->judul }}">
@elseif ($galeri->gambar && file_exists(public_path('images/' . $galeri->gambar)))
    <img src="{{ asset('images/' . $galeri->gambar) }}" class="card-img-top"  alt="{{ $galeri->judul }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
                            <div class="card-body">
                                <h6 class="fw-bold">{{ $galeri->judul }}</h6>

                                <p class="small">{{ \Illuminate\Support\Str::limit($galeri->keterangan, 70) }}</p>
                                <a href="{{ route('galeri.show', $galeri->id) }}" class="btn btn-forest btn-sm">Lihat Foto</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada data galeri.</p>
        @endforelse
    </div>
    @if ($galeris->count() > 5)
        <div class="d-flex justify-content-center gap-2 mt-4">
            <button class="btn btn-outline-success" type="button" data-bs-target="#carouselGaleri" data-bs-slide="prev">&larr; Sebelumnya</button>
            <button class="btn btn-forest" type="button" data-bs-target="#carouselGaleri" data-bs-slide="next">Selanjutnya &rarr;</button>
        </div>
    @endif
</div>
