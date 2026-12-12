@extends('admin.template')
@section('title', 'Tambah Artikel')
@section('content')
<div class="mt-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3>Tambah Artikel</h3>
            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.articles._form', ['article' => null])
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection