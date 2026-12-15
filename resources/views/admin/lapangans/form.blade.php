@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Nama Lapangan</label>

        <input type="text" name="nama_lapangan"
            class="form-control"
            value="{{ old('nama_lapangan', $lapangan->nama_lapangan ?? '') }}"
            required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Jenis Olahraga</label>

        <input type="text" name="jenis"
            class="form-control"
            value="{{ old('jenis', $lapangan->jenis ?? '') }}"
            required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Lokasi</label>

        <input type="text" name="lokasi"
            class="form-control"
            value="{{ old('lokasi', $lapangan->lokasi ?? '') }}"
            required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Kondisi</label>

        <select name="kondisi" class="form-select" required>

            <option value="">Pilih Kondisi</option>

            @foreach (['Baik', 'Perlu Perawatan', 'Dalam Perbaikan'] as $kondisi)

                <option value="{{ $kondisi }}"
                    {{ old('kondisi', $lapangan->kondisi ?? '') == $kondisi ? 'selected' : '' }}>
                    {{ $kondisi }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="col-md-12 mb-3">

        <label class="form-label">Gambar</label>

        <input type="file" name="gambar"
            class="form-control"
            accept=".jpg,.jpeg"
            {{ isset($lapangan) ? '' : 'required' }}>

        <small class="text-muted">
            Format JPG, maksimal 2 MB.
        </small>

        @if (isset($lapangan) && $lapangan->gambar)

            <div class="mt-2">

                @if (file_exists(public_path('upload/' . $lapangan->gambar)))

                    <img src="{{ asset('upload/' . $lapangan->gambar) }}"
                        class="img-thumbnail" width="120">

                @elseif (file_exists(public_path('images/' . $lapangan->gambar)))

                    <img src="{{ asset('images/' . $lapangan->gambar) }}"
                        class="img-thumbnail" width="120">

                @endif

                <p class="small text-muted">
                    Kosongkan jika tidak ingin mengganti gambar.
                </p>

            </div>

        @endif

    </div>

    <div class="col-md-12 mb-3">

        <label class="form-label">Deskripsi</label>

        <textarea name="deskripsi"
            class="form-control"
            rows="4"
            required>{{ old('deskripsi', $lapangan->deskripsi ?? '') }}</textarea>

    </div>

</div>