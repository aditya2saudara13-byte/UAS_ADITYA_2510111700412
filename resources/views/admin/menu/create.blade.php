@extends('admin.template')
@section('title', 'Tambah Menu')
@section('content')
<div class="mt-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3>Tambah Menu</h3>
            <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.menu._form', ['menu' => null])
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.menu.index') }}" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection