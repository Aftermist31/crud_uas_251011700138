@extends('admin.template')

@section('title', 'Data Lapangan')

@section('content')

<div class="main-content">

    <div class="d-flex justify-content-between
        align-items-center mb-3">

        <h3>Data Lapangan</h3>

        <div>
            <a href="{{ route('lapangans.create') }}"
            class="btn btn-success">
            Tambah Lapangan
            </a>

            <a href="{{ route('lapangans.pdf') }}"
            class="btn btn-danger" target="_blank">
            Cetak PDF
            </a>
        </div>

    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered"
                    id="tabel_lapangan">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama Lapangan</th>
                            <th>Jenis</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Deskripsi</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($lapangans as $lapangan)

                        <tr>
                            <td>{{ $lapangan->id_lapangan }}</td>

                            <td>

                                @if ($lapangan->gambar && file_exists(public_path('upload/' . $lapangan->gambar)))

                                    <img src="{{ asset('upload/' . $lapangan->gambar) }}"
                                        class="img-thumbnail"
                                        style="max-width: 90px;">

                                @elseif ($lapangan->gambar && file_exists(public_path('images/' . $lapangan->gambar)))

                                    <img src="{{ asset('images/' . $lapangan->gambar) }}"
                                        class="img-thumbnail"
                                        style="max-width: 90px;">

                                @else

                                    <span>No Image</span>

                                @endif

                            </td>

                            <td>{{ $lapangan->nama_lapangan }}</td>
                            <td>{{ $lapangan->jenis }}</td>
                            <td>{{ $lapangan->lokasi }}</td>
                            <td>{{ $lapangan->kondisi }}</td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($lapangan->deskripsi, 60) }}
                            </td>

                            <td>

                                <a href="{{ route('lapangans.edit', $lapangan->id_lapangan) }}"
                                    class="btn btn-sm btn-warning mb-1">
                                    Edit
                                </a>

                                <form action="{{ route('lapangans.destroy', $lapangan->id_lapangan) }}"
                                    method="POST" class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-sm btn-danger mb-1"
                                        onclick="return confirm('Yakin ingin menghapus lapangan ini?')">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection

@section('scripts')

<script>
$(document).ready(function() {
    $('#tabel_lapangan').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
    });
});
</script>

@endsection