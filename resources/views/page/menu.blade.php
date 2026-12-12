@extends('layouts.app')

@section('title', 'Katalog Menu')

@section('content')

<div class="mb-4 text-center">
    <h2 class="fw-bold">Katalog Menu</h2>
    <p class="text-muted">Hidangan khas Minang: lauk utama, gulai, lauk pendamping, paket nasi, dan minuman</p></div>

<div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
    <a href="{{ route('menu.index') }}"
        class="btn rounded-pill px-4 {{ $kategoriAktif ? 'btn-outline-dark' : 'btn-dark' }}">Semua</a>
    @foreach ($kategoriList as $kategori)
        <a href="{{ route('menu.index', ['kategori' => $kategori]) }}"
            class="btn rounded-pill px-4 {{ $kategoriAktif === $kategori ? 'btn-dark' : 'btn-outline-dark' }}">{{ $kategori }}</a>
    @endforeach
</div>

<div class="row g-4">
    @foreach ($menus as $menu)
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm border-0">
            <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="card-img-top"
                style="aspect-ratio: 4 / 3; object-fit: cover;">
            <div class="card-body">
                <span class="badge bg-success mb-2">{{ $menu->kategori }}</span>
                <h5 class="card-title">{{ $menu->nama_menu }}</h5>
                <p class="card-text text-muted small">{{ Str::limit($menu->deskripsi, 70) }}</p>
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <div class="fw-bold mb-2">{{ $menu->harga_rupiah }}</div>
                <a href="{{ route('menu.show', $menu->id_menu) }}" class="btn btn-outline-dark w-100">Lihat Detail</a>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if ($menus->isEmpty())
    <p class="text-center text-muted mt-4">Data menu belum tersedia. Jalankan seeder terlebih dahulu.</p>
@endif

<div class="d-flex justify-content-center mt-5">
    {{ $menus->links('pagination::bootstrap-5') }}
</div>
@endsection