@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Penulis</label>
    <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $berita->penulis ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Tanggal Publikasi</label>
    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', isset($berita) ? $berita->tanggal->format('Y-m-d') : '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Isi Artikel</label>
    <textarea name="isi" class="form-control" rows="5" required>{{ old('isi', $berita->isi ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Gambar</label>
    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg" {{ isset($berita) ? '' : 'required' }}>
    <small class="text-muted">Format JPG, maksimal 2 MB.</small>
    @if (isset($berita) && $berita->gambar)
        <div class="mt-2">
@if ($berita->gambar && file_exists(public_path('upload/' . $berita->gambar)))
    <img src="{{ asset('upload/' . $berita->gambar) }}" class="img-thumbnail" width="120" alt="{{ $berita->judul }}">
@elseif ($berita->gambar && file_exists(public_path('images/' . $berita->gambar)))
    <img src="{{ asset('images/' . $berita->gambar) }}" class="img-thumbnail" width="120" alt="{{ $berita->judul }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
            <p class="small text-muted">Kosongkan jika tidak ingin mengganti gambar.</p>
        </div>
    @endif
</div>
