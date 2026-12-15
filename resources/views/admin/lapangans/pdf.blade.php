<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Lapangan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h1, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #555;
            padding: 8px;
        }

        th {
            background-color: #183f32;
            color: white;
        }
    </style>
</head>

<body>

    <h1>RuangGerak</h1>

    <p>Laporan Data Lapangan Olahraga</p>

    <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Lapangan</th>
                <th>Jenis</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($lapangans as $lapangan)

            <tr>

                <td>{{ $lapangan->id_lapangan }}</td>

                <td>

                    @if ($lapangan->gambar && file_exists(public_path('upload/' . $lapangan->gambar)))

                        <img src="{{ public_path('upload/' . $lapangan->gambar) }}"
                            width="75">

                    @elseif ($lapangan->gambar && file_exists(public_path('images/' . $lapangan->gambar)))

                        <img src="{{ public_path('images/' . $lapangan->gambar) }}"
                            width="75">

                    @else

                        No Image

                    @endif

                </td>

                <td>{{ $lapangan->nama_lapangan }}</td>
                <td>{{ $lapangan->jenis }}</td>
                <td>{{ $lapangan->lokasi }}</td>
                <td>{{ $lapangan->kondisi }}</td>
                <td>{{ $lapangan->deskripsi }}</td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <p>Jumlah Data: {{ $lapangans->count() }} Lapangan</p>

</body>
</html>