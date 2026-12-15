@extends('layouts.app')

@section('title', 'Home - RuangGerak')

@section('content')

<section class="container py-5">

    <div class="row align-items-center g-4">

        <div class="col-md-6">

            <h1 class="fw-bold text-forest">
                Selamat Datang di RuangGerak!
            </h1>

            <h5 class="text-muted mt-3">
                Ruang untuk bergerak, tempat untuk berkembang.
            </h5>

            <p class="mt-3">
                RuangGerak merupakan website informasi fasilitas
                olahraga yang berada di kawasan Sentul dan
                Pakansari, Kabupaten Bogor.
            </p>

            <p>
                Temukan berbagai lapangan olahraga, informasi
                kegiatan, berita, serta dokumentasi olahraga
                dalam satu website.
            </p>

            <a href="{{ route('lapangan.index') }}"
                class="btn btn-forest">
                Lihat Lapangan
            </a>

        </div>

        <div class="col-md-6">

            <img src="{{ asset('images/banner.jpg') }}"
                alt="RuangGerak"
                class="hero-image rounded shadow-sm">

        </div>

    </div>

</section>

<section class="bg-white py-5">

    <div class="container">

        <div class="d-flex justify-content-between
            align-items-center mb-4">

            <h3 class="fw-bold text-forest">
                Lapangan Olahraga
            </h3>

            <a href="{{ route('lapangan.index') }}"
                class="btn btn-outline-success btn-sm">
                Lihat Semua
            </a>

        </div>

        @include('partials.etalase-lapangan')

    </div>

</section>

<!-- Artikel dan Berita -->

<section class="py-5">

    <div class="container">

        <div class="d-flex justify-content-between
            align-items-center mb-4">

            <h3 class="fw-bold text-forest">
                Artikel & Berita
            </h3>

            <a href="{{ route('berita.index') }}"
                class="btn btn-outline-success btn-sm">
                Lihat Semua
            </a>

        </div>

        @include('partials.etalase-berita')

    </div>

</section>


<!-- Galeri -->

<section class="bg-white py-5">

    <div class="container">

        <div class="d-flex justify-content-between
            align-items-center mb-4">

            <h3 class="fw-bold text-forest">
                Galeri Olahraga
            </h3>

            <a href="{{ route('galeri.index') }}"
                class="btn btn-outline-success btn-sm">
                Lihat Semua
            </a>

        </div>

        @include('partials.etalase-galeri')

    </div>

</section>


<!-- Event -->

<section class="py-5">

    <div class="container">

        <div class="d-flex justify-content-between
            align-items-center mb-4">

            <h3 class="fw-bold text-forest">
                Event Olahraga
            </h3>

            <a href="{{ route('event.index') }}"
                class="btn btn-outline-success btn-sm">
                Lihat Semua
            </a>

        </div>

        @include('partials.etalase-event')

    </div>

</section>

@endsection