<div id="carouselLapangan" class="carousel slide"
    data-bs-interval="false">

    <div class="carousel-inner">

        @forelse ($lapangans->chunk(5) as $kelompok)

            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">

                <div class="row row-cols-2 row-cols-lg-5 g-3 flex-nowrap overflow-auto">

                    @foreach ($kelompok as $lapangan)

                        <div class="col">
                            <div class="card h-100 shadow-sm">

                                @if ($lapangan->gambar && file_exists(public_path('upload/' . $lapangan->gambar)))

                                    <img src="{{ asset('upload/' . $lapangan->gambar) }}"
                                        class="card-img-top"
                                        alt="{{ $lapangan->nama_lapangan }}">

                                @elseif ($lapangan->gambar && file_exists(public_path('images/' . $lapangan->gambar)))

                                    <img src="{{ asset('images/' . $lapangan->gambar) }}"
                                        class="card-img-top"
                                        alt="{{ $lapangan->nama_lapangan }}">

                                @else

                                    <div class="bg-light text-center py-5">
                                        No Image
                                    </div>

                                @endif

                                <div class="card-body">

                                    <small class="text-muted">
                                        {{ $lapangan->jenis }}
                                    </small>

                                    <h6 class="card-title fw-bold mt-2">
                                        {{ $lapangan->nama_lapangan }}
                                    </h6>

                                    <p class="card-text small">
                                        {{ $lapangan->lokasi }}
                                    </p>

                                    <a href="{{ route('lapangan.show', $lapangan->id_lapangan) }}"
                                        class="btn btn-forest btn-sm">
                                        Lihat Detail
                                    </a>

                                </div>
                            </div>
                        </div>

                    @endforeach

                </div>
            </div>

        @empty

            <p class="text-center text-muted">
                Belum ada data lapangan.
            </p>

        @endforelse

    </div>

    @if ($lapangans->count() > 5)

        <div class="d-flex justify-content-center gap-2 mt-4">

            <button class="btn btn-outline-success"
                type="button"
                data-bs-target="#carouselLapangan"
                data-bs-slide="prev">
                &larr; Sebelumnya
            </button>

            <button class="btn btn-forest"
                type="button"
                data-bs-target="#carouselLapangan"
                data-bs-slide="next">
                Selanjutnya &rarr;
            </button>

        </div>

    @endif

</div>