@extends('admin.template')
@section('title', 'Tambah Berita')
@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h3 class="mb-4">Tambah Berita</h3>
        <form action="{{ route('beritas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.beritas.form')
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('beritas.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
