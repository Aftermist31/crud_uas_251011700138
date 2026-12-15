@extends('admin.template')
@section('title', 'Data Berita')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Berita</h3>
    <a href="{{ route('beritas.create') }}" class="btn btn-success">Tambah Berita</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="tabel_berita">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tanggal Publikasi</th>
                        <th>Isi Artikel</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($beritas as $berita)
                    <tr>
                        <td>{{ $berita->id }}</td>
                        <td>
@if ($berita->gambar && file_exists(public_path('upload/' . $berita->gambar)))
    <img src="{{ asset('upload/' . $berita->gambar) }}" class="img-thumbnail" style="max-width: 90px;" alt="{{ $berita->judul }}">
@elseif ($berita->gambar && file_exists(public_path('images/' . $berita->gambar)))
    <img src="{{ asset('images/' . $berita->gambar) }}" class="img-thumbnail" style="max-width: 90px;" alt="{{ $berita->judul }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
                        </td>
                        <td>{{ $berita->judul }}</td>
                        <td>{{ $berita->penulis }}</td>
                        <td>{{ $berita->tanggal->format('d-m-Y') }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($berita->isi, 60) }}</td>
                        <td>
                            <a href="{{ route('beritas.edit', $berita->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a>
                            <form action="{{ route('beritas.destroy', $berita->id) }}" method="POST" class="d-inline">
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
        $('#tabel_berita').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50]
        });
    });
</script>
@endsection
