@extends('admin.template')
@section('title', 'Data Event')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Event</h3>
    <a href="{{ route('events.create') }}" class="btn btn-success">Tambah Event</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="tabel_event">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Event</th>
                        <th>Jenis Olahraga</th>
                        <th>Lokasi</th>
                        <th>Tanggal Event</th>
                        <th>Deskripsi</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                    <tr>
                        <td>{{ $event->id }}</td>
                        <td>
@if ($event->gambar && file_exists(public_path('upload/' . $event->gambar)))
    <img src="{{ asset('upload/' . $event->gambar) }}" class="img-thumbnail" style="max-width: 90px;" alt="{{ $event->nama_event }}">
@elseif ($event->gambar && file_exists(public_path('images/' . $event->gambar)))
    <img src="{{ asset('images/' . $event->gambar) }}" class="img-thumbnail" style="max-width: 90px;" alt="{{ $event->nama_event }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
                        </td>
                        <td>{{ $event->nama_event }}</td>
                        <td>{{ $event->jenis_olahraga }}</td>
                        <td>{{ $event->lokasi }}</td>
                        <td>{{ $event->tanggal->format('d-m-Y') }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($event->deskripsi, 60) }}</td>
                        <td>
                            <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a>
                            <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#tabel_event').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50]
        });
    });
</script>
@endsection
