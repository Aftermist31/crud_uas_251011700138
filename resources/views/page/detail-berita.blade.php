@extends('layouts.app')
@section('title', $berita->judul . ' - RuangGerak')
@section('content')
<div class="container py-5">
    <a href="{{ route('berita.index') }}" class="btn btn-outline-success mb-4">&larr; Kembali</a>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
@if ($berita->gambar && file_exists(public_path('upload/' . $berita->gambar)))
    <img src="{{ asset('upload/' . $berita->gambar) }}" class="img-fluid rounded w-100"  alt="{{ $berita->judul }}">
@elseif ($berita->gambar && file_exists(public_path('images/' . $berita->gambar)))
    <img src="{{ asset('images/' . $berita->gambar) }}" class="img-fluid rounded w-100"  alt="{{ $berita->judul }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
                </div>
                <div class="col-md-6">
                    <h2 class="fw-bold text-forest">{{ $berita->judul }}</h2>
                    <hr>
                <p><strong>Penulis:</strong> {{ $berita->penulis }}</p>
                <p><strong>Tanggal Publikasi:</strong> {{ $berita->tanggal->format('d-m-Y') }}</p>
                    <p style="white-space: pre-line;">{{ $berita->isi }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
