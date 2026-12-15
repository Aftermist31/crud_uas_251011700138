<div id="carouselEvent" class="carousel slide" data-bs-interval="false">
    <div class="carousel-inner">
        @forelse ($events->chunk(5) as $kelompok)
            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                <div class="row row-cols-2 row-cols-lg-5 g-3 flex-nowrap overflow-auto">
                    @foreach ($kelompok as $event)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
@if ($event->gambar && file_exists(public_path('upload/' . $event->gambar)))
    <img src="{{ asset('upload/' . $event->gambar) }}" class="card-img-top"  alt="{{ $event->nama_event }}">
@elseif ($event->gambar && file_exists(public_path('images/' . $event->gambar)))
    <img src="{{ asset('images/' . $event->gambar) }}" class="card-img-top"  alt="{{ $event->nama_event }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
                            <div class="card-body">
                                <h6 class="fw-bold">{{ $event->nama_event }}</h6>
                        <p class="small text-muted mb-1">{{ $event->jenis_olahraga }}</p>
                        <p class="small text-muted mb-1">{{ $event->lokasi }}</p>
                        <p class="small text-muted mb-1">{{ $event->tanggal->format('d-m-Y') }}</p>
                                <p class="small">{{ \Illuminate\Support\Str::limit($event->deskripsi, 70) }}</p>
                                <a href="{{ route('event.show', $event->id) }}" class="btn btn-forest btn-sm">Lihat Event</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada data event.</p>
        @endforelse
    </div>
    @if ($events->count() > 5)
        <div class="d-flex justify-content-center gap-2 mt-4">
            <button class="btn btn-outline-success" type="button" data-bs-target="#carouselEvent" data-bs-slide="prev">&larr; Sebelumnya</button>
            <button class="btn btn-forest" type="button" data-bs-target="#carouselEvent" data-bs-slide="next">Selanjutnya &rarr;</button>
        </div>
    @endif
</div>
