@extends('admin.template')
@section('title', 'Edit Artikel')
@section('content')
<div class="mt-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3>Edit Artikel</h3>
            <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.articles._form', ['article' => $article])
                <button type="submit" class="btn btn-primary">Ubah</button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection