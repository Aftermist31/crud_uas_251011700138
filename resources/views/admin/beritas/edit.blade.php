@extends('admin.template')
@section('title', 'Edit Berita')
@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h3 class="mb-4">Edit Berita</h3>
        <form action="{{ route('beritas.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.beritas.form')
            <button type="submit" class="btn btn-success">Ubah</button>
            <a href="{{ route('beritas.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
