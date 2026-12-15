@extends('admin.template')
@section('title', 'Tambah Event')
@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h3 class="mb-4">Tambah Event</h3>
        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.events.form')
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('events.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
