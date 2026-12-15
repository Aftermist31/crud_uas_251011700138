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
    <label class="form-label">Judul Foto</label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $galeri->judul ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea name="keterangan" class="form-control" rows="5" required>{{ old('keterangan', $galeri->keterangan ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Gambar</label>
    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg" {{ isset($galeri) ? '' : 'required' }}>
    <small class="text-muted">Format JPG, maksimal 2 MB.</small>
    @if (isset($galeri) && $galeri->gambar)
        <div class="mt-2">
@if ($galeri->gambar && file_exists(public_path('upload/' . $galeri->gambar)))
    <img src="{{ asset('upload/' . $galeri->gambar) }}" class="img-thumbnail" width="120" alt="{{ $galeri->judul }}">
@elseif ($galeri->gambar && file_exists(public_path('images/' . $galeri->gambar)))
    <img src="{{ asset('images/' . $galeri->gambar) }}" class="img-thumbnail" width="120" alt="{{ $galeri->judul }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
            <p class="small text-muted">Kosongkan jika tidak ingin mengganti gambar.</p>
        </div>
    @endif
</div>
