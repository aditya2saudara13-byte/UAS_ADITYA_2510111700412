@extends('admin.template')
@section('title', 'Detail Menu')
@section('content')
<div class="mt-3">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-5">
                    <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="img-fluid rounded w-100"
                        style="aspect-ratio: 4 / 3; object-fit: cover;">
                </div>
                <div class="col-md-7">
                    <span class="badge bg-success mb-2">{{ $menu->kategori }}</span>
                    <h2 class="fw-bold">{{ $menu->nama_menu }}</h2>
                    <h4 class="mb-3">{{ $menu->harga_rupiah }}</h4>

                    <table class="table table-borderless w-auto mb-3">
                        <tr><td class="text-muted pe-4">ID Menu</td><td>: {{ $menu->kode_menu }}</td></tr>
                        <tr><td class="text-muted pe-4">Dibuat</td><td>: {{ $menu->created_at?->format('d-m-Y H:i') }}</td></tr>
                        <tr><td class="text-muted pe-4">Diperbarui</td><td>: {{ $menu->updated_at?->format('d-m-Y H:i') }}</td></tr>
                    </table>

                    <p style="line-height: 1.8;">{{ $menu->deskripsi }}</p>

                    <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-dark">&larr; Kembali</a>
                    <a href="{{ route('admin.menu.edit', $menu->id_menu) }}" class="btn btn-warning">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection