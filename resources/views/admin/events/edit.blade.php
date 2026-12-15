@extends('admin.template')
@section('title', 'Edit Event')
@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h3 class="mb-4">Edit Event</h3>
        <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.events.form')
            <button type="submit" class="btn btn-success">Ubah</button>
            <a href="{{ route('events.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
