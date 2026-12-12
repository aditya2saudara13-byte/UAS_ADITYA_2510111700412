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
        <label for="nama_menu" class="form-label">Nama Menu</label>
        <input type="text" class="form-control @error('nama_menu') is-invalid @enderror" id="nama_menu"
            name="nama_menu" value="{{ old('nama_menu', $menu?->nama_menu) }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="kategori" class="form-label">Kategori</label>
        <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoriList as $kategori)
                <option value="{{ $kategori }}" @selected(old('kategori', $menu?->kategori) === $kategori)>{{ $kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga"
            name="harga" value="{{ old('harga', $menu?->harga) }}" min="0">
    </div>
    <div class="col-md-6 mb-3">
        <label for="gambar" class="form-label">
            Gambar
            @if ($menu)
                <small class="text-muted">(kosongkan jika tidak diganti)</small>
            @endif
        </label>
        <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar"
            name="gambar" accept="image/png, image/jpeg">
        <div class="mt-2">
            @if ($menu)
                <small class="text-muted d-block">Gambar saat ini:</small>
            @endif
            <img id="preview" src="{{ $menu?->gambar_url }}" alt="Preview"
                class="rounded border {{ $menu ? '' : 'd-none' }}" style="max-height: 150px;">
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi"
            name="deskripsi" rows="3">{{ old('deskripsi', $menu?->deskripsi) }}</textarea>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('gambar').addEventListener('change', function () {
        const preview = document.getElementById('preview');
        if (this.files && this.files[0]) {
            preview.src = URL.createObjectURL(this.files[0]);
            preview.classList.remove('d-none');
        }
    });
</script>
@endpush