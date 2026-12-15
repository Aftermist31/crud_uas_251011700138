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
    <label class="form-label">Nama Event</label>
    <input type="text" name="nama_event" class="form-control" value="{{ old('nama_event', $event->nama_event ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Jenis Olahraga</label>
    <input type="text" name="jenis_olahraga" class="form-control" value="{{ old('jenis_olahraga', $event->jenis_olahraga ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $event->lokasi ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Tanggal Event</label>
    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', isset($event) ? $event->tanggal->format('Y-m-d') : '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $event->deskripsi ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Gambar</label>
    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg" {{ isset($event) ? '' : 'required' }}>
    <small class="text-muted">Format JPG, maksimal 2 MB.</small>
    @if (isset($event) && $event->gambar)
        <div class="mt-2">
@if ($event->gambar && file_exists(public_path('upload/' . $event->gambar)))
    <img src="{{ asset('upload/' . $event->gambar) }}" class="img-thumbnail" width="120" alt="{{ $event->nama_event }}">
@elseif ($event->gambar && file_exists(public_path('images/' . $event->gambar)))
    <img src="{{ asset('images/' . $event->gambar) }}" class="img-thumbnail" width="120" alt="{{ $event->nama_event }}">
@else
    <div class="bg-light text-center py-3">No Image</div>
@endif
            <p class="small text-muted">Kosongkan jika tidak ingin mengganti gambar.</p>
        </div>
    @endif
</div>
