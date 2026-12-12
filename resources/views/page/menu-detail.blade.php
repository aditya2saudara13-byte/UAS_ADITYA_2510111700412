@extends('layouts.app')

@section('title', 'Detail Menu - ' . $menu->nama_menu)

@section('content')
<div class="mb-4">
    <a href="{{ route('menu.index') }}" class="btn btn-outline-dark btn-sm">
        &larr; Kembali ke Katalog Menu
    </a>
</div>
<div class="row justify-content-center g-4">

    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm border-0">
            <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="img-fluid w-100"
                style="aspect-ratio: 4 / 3; object-fit: cover;">
        </div>
    </div>
    <div class="col-md-7 col-lg-6">
        <div class="card-body p-4">
            <div class="mb-2">
                <span class="badge bg-success mb-2">{{ $menu->kategori }}</span>
            </div>
            <div class="mb-2">
                <h2 class="card-title">{{ $menu->nama_menu }}</h2>
                <p class="card-text">{{ $menu->deskripsi }}</p>
            </div>
            <div class="mb-3">
                <small class="text-muted">Kode Menu : {{ $menu->kode_menu }}</small>
            </div>
            <h4 class="fw-bold">{{ $menu->harga_rupiah }}</h4>
        </div>
    </div>
</div>
@endsection