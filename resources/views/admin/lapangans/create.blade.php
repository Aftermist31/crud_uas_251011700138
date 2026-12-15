@extends('admin.template')

@section('title', 'Tambah Lapangan')

@section('content')

<div class="card shadow-sm">
    <div class="card-body p-4">

        <h3 class="mb-4">Tambah Lapangan</h3>

        <form action="{{ route('lapangans.store') }}"
            method="POST" enctype="multipart/form-data">

            @csrf

            @include('admin.lapangans.form')

            <button type="submit" class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('lapangans.index') }}"
                class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>
</div>

@endsection