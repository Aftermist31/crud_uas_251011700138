@extends('admin.template')

@section('title', 'Dashboard Admin')

@section('content')

<h3 class="mb-3">Admin Dashboard</h3>

<p>Selamat datang, {{ Auth::user()->name }}!</p>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Data Lapangan</h6>
                <h2 class="text-success">
                    {{ \App\Models\Lapangan::count() }}
                </h2>
                <a href="{{ route('lapangans.index') }}"
                    class="btn btn-outline-success btn-sm">
                    Kelola Data
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Data Berita</h6>
                <h2 class="text-success">
                    {{ \App\Models\Berita::count() }}
                </h2>
                <a href="{{ route('beritas.index') }}"
                    class="btn btn-outline-success btn-sm">
                    Kelola Data
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Data Galeri</h6>
                <h2 class="text-success">
                    {{ \App\Models\Galeri::count() }}
                </h2>
                <a href="{{ route('galeris.index') }}"
                    class="btn btn-outline-success btn-sm">
                    Kelola Data
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Data Event</h6>
                <h2 class="text-success">
                    {{ \App\Models\Event::count() }}
                </h2>
                <a href="{{ route('events.index') }}"
                    class="btn btn-outline-success btn-sm">
                    Kelola Data
                </a>
            </div>
        </div>
    </div>

</div>

<div class="card shadow-sm">
    <div class="card-body p-4">

        <h4>Selamat Datang di RuangGerak</h4>

        <p>
            Kelola informasi fasilitas olahraga,
            berita, galeri, dan event olahraga
            melalui halaman administrator.
        </p>

        <a href="{{ route('home') }}"
            class="btn btn-success">
            Lihat Website
        </a>

    </div>
</div>

@endsection