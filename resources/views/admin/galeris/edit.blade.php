@extends('admin.template')
@section('title', 'Edit Galeri')
@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h3 class="mb-4">Edit Galeri</h3>
        <form action="{{ route('galeris.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.galeris.form')
            <button type="submit" class="btn btn-success">Ubah</button>
            <a href="{{ route('galeris.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
