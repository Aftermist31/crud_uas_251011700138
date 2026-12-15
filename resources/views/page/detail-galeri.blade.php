@extends('layouts.app')
@section('title', $galeri->judul . ' - RuangGerak')
@section('content')
<div class="container py-5">
    <a href="{{ route('galeri.index') }}" class="btn btn-outline-success mb-4">&larr; Kembali</a>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
@if ($galeri->gambar && file_exists(public_path('upload/' . $galeri->gambar)))
    <img src="{{ asset('upload/' . $galeri->gambar) }}" class="img-fluid rounded w-100"  alt="{{ $galeri->judul }}">
@elseif ($galeri->gambar && file_exists(public_path('images/' . $galeri->gambar)))
    <img src="{{ asset('images/' . $galeri->gambar) }}" class="img-fluid rounded w-100"  alt="{{ $galeri->judul }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
                </div>
                <div class="col-md-6">
                    <h2 class="fw-bold text-forest">{{ $galeri->judul }}</h2>
                    <hr>

                    <p style="white-space: pre-line;">{{ $galeri->keterangan }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
