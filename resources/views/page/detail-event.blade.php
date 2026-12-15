@extends('layouts.app')
@section('title', $event->nama_event . ' - RuangGerak')
@section('content')
<div class="container py-5">
    <a href="{{ route('event.index') }}" class="btn btn-outline-success mb-4">&larr; Kembali</a>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
@if ($event->gambar && file_exists(public_path('upload/' . $event->gambar)))
    <img src="{{ asset('upload/' . $event->gambar) }}" class="img-fluid rounded w-100"  alt="{{ $event->nama_event }}">
@elseif ($event->gambar && file_exists(public_path('images/' . $event->gambar)))
    <img src="{{ asset('images/' . $event->gambar) }}" class="img-fluid rounded w-100"  alt="{{ $event->nama_event }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
                </div>
                <div class="col-md-6">
                    <h2 class="fw-bold text-forest">{{ $event->nama_event }}</h2>
                    <hr>
                <p><strong>Jenis Olahraga:</strong> {{ $event->jenis_olahraga }}</p>
                <p><strong>Lokasi:</strong> {{ $event->lokasi }}</p>
                <p><strong>Tanggal Event:</strong> {{ $event->tanggal->format('d-m-Y') }}</p>
                    <p style="white-space: pre-line;">{{ $event->deskripsi }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
