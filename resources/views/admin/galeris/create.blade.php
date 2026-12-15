@extends('admin.template')
@section('title', 'Tambah Galeri')
@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h3 class="mb-4">Tambah Galeri</h3>
        <form action="{{ route('galeris.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.galeris.form')
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('galeris.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
