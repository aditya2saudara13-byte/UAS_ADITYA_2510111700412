@extends('admin.template')
@section('title', 'Edit Menu')
@section('content')
<div class="mt-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3>Edit Menu <small class="text-muted">({{ $menu->kode_menu }})</small></h3>
            <form action="{{ route('admin.menu.update', $menu->id_menu) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.menu._form', ['menu' => $menu])
                <button type="submit" class="btn btn-primary">Ubah</button>
                <a href="{{ route('admin.menu.index') }}" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection