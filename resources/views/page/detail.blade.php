@extends('layouts.app')

@section('title', $lapangan->nama_lapangan . ' - RuangGerak')

@section('content')

<div class="container py-5">

    <a href="{{ route('lapangan.index') }}"
        class="btn btn-outline-success mb-4">
        &larr; Kembali
    </a>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">

                    @if ($lapangan->gambar && file_exists(public_path('upload/' . $lapangan->gambar)))

                        <img src="{{ asset('upload/' . $lapangan->gambar) }}"
                            class="img-fluid rounded w-100"
                            alt="{{ $lapangan->nama_lapangan }}">

                    @elseif ($lapangan->gambar && file_exists(public_path('images/' . $lapangan->gambar)))

                        <img src="{{ asset('images/' . $lapangan->gambar) }}"
                            class="img-fluid rounded w-100"
                            alt="{{ $lapangan->nama_lapangan }}">

                    @else

                        <div class="bg-light text-center py-5">
                            No Image
                        </div>

                    @endif

                </div>

                <div class="col-md-6">

                    <h2 class="fw-bold text-forest">
                        {{ $lapangan->nama_lapangan }}
                    </h2>

                    <hr>

                    <table class="table">

                        <tr>
                            <th>ID Lapangan</th>
                            <td>{{ $lapangan->id_lapangan }}</td>
                        </tr>

                        <tr>
                            <th>Jenis Olahraga</th>
                            <td>{{ $lapangan->jenis }}</td>
                        </tr>

                        <tr>
                            <th>Lokasi</th>
                            <td>{{ $lapangan->lokasi }}</td>
                        </tr>

                        <tr>
                            <th>Kondisi</th>
                            <td>

                                @if ($lapangan->kondisi == 'Baik')

                                    <span class="badge bg-success">
                                        Baik
                                    </span>

                                @elseif ($lapangan->kondisi == 'Perlu Perawatan')

                                    <span class="badge bg-warning text-dark">
                                        Perlu Perawatan
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        {{ $lapangan->kondisi }}
                                    </span>

                                @endif

                            </td>
                        </tr>

                    </table>

                    <h5 class="fw-bold mt-4">Deskripsi</h5>

                    <p>{{ $lapangan->deskripsi }}</p>

                    <small class="text-muted">
                        Informasi kondisi merupakan data simulasi praktikum.
                    </small>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection