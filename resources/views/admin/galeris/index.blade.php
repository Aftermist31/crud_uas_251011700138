@extends('admin.template')
@section('title', 'Data Galeri')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Galeri</h3>
    <a href="{{ route('galeris.create') }}" class="btn btn-success">Tambah Galeri</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="tabel_galeri">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Judul Foto</th>
                        <th>Keterangan</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($galeris as $galeri)
                    <tr>
                        <td>{{ $galeri->id }}</td>
                        <td>
@if ($galeri->gambar && file_exists(public_path('upload/' . $galeri->gambar)))
    <img src="{{ asset('upload/' . $galeri->gambar) }}" class="img-thumbnail" style="max-width: 90px;" alt="{{ $galeri->judul }}">
@elseif ($galeri->gambar && file_exists(public_path('images/' . $galeri->gambar)))
    <img src="{{ asset('images/' . $galeri->gambar) }}" class="img-thumbnail" style="max-width: 90px;" alt="{{ $galeri->judul }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
                        </td>
                        <td>{{ $galeri->judul }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($galeri->keterangan, 60) }}</td>
                        <td>
                            <a href="{{ route('galeris.edit', $galeri->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a>
                            <form action="{{ route('galeris.destroy', $galeri->id) }}" method="POST" class="d-inline">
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
        $('#tabel_galeri').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50]
        });
    });
</script>
@endsection
