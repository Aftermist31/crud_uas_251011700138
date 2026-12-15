@extends('admin.template')

@section('title', 'Edit Lapangan')

@section('content')

<div class="card shadow-sm">
    <div class="card-body p-4">

        <h3 class="mb-4">Edit Lapangan</h3>

        <form action="{{ route('lapangans.update', $lapangan->id_lapangan) }}"
            method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.lapangans.form')

            <button type="submit" class="btn btn-success">
                Ubah
            </button>

            <a href="{{ route('lapangans.index') }}"
                class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>
</div>

@endsection