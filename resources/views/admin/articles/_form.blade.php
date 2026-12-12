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
        <label for="title" class="form-label">Judul</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $article?->title) }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="author" class="form-label">Penulis</label>
        <input type="text" class="form-control" id="author" name="author" value="{{ old('author', $article?->author) }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="image" class="form-label">Gambar</label>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
        @if ($article && $article->image_url)
        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="img-thumbnail mt-2" style="max-width: 150px;">
        <div><small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small></div>
        @endif
    </div>
    <div class="col-md-12 mb-3">
        <label for="content" class="form-label">Isi Artikel</label>
        <textarea class="form-control" id="content" name="content" rows="6">{{ old('content', $article?->content) }}</textarea>
    </div>
</div>