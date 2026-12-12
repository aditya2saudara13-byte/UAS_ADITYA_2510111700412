@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

    <!-- Hero Banner -->
    <div class="hero-section mb-5 position-relative rounded shadow-sm overflow-hidden" style="background-image: url('{{ asset('images/bghome.jpg') }}'); background-size: cover; background-position: center; height: 400px;">
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark" style="opacity: 0.6;"></div>
        <div class="position-relative w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center text-white p-4">
            <h1 class="fw-bold display-5 mb-3">Nikmati Hidangan Terbaik<br>di Resto Nusantara</h1>
            <p class="lead mb-4">Cita rasa Minang autentik: rendang, gulai, ayam pop, dan aneka lauk pilihan untuk menemani makan Anda.</p>            <a class="btn btn-outline-light btn-lg px-4 rounded-pill" href="{{ url('/katalog') }}">Lihat Katalog Menu</a>
        </div>
    </div>

        <!-- Tiga Kartu Layanan -->
    <div class="row g-4 mt-2 text-center">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 bg-light">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">Bumbu Autentik</h5>
                     <p class="lead mb-4">Cita rasa Minang autentik: rendang, gulai, ayam pop, dan aneka lauk pilihan untuk menemani makan Anda.</p>                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 bg-light">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">Menu Beragam</h5>
                    <p class="card-text text-muted">Dari lauk utama, gulai, sampai paket nasi komplit, ada pilihan untuk semua selera.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 bg-light">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">Harga Bersahabat</h5>
                    <p class="card-text text-muted">Porsi pas dengan harga yang ramah di kantong.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekomendasi -->
    @if ($menus->isNotEmpty())
        @php $pilihan = $menus->first(); @endphp
        <div class="row align-items-center mt-5 mb-5 bg-white p-4 rounded shadow-sm border">
            <div class="col-md-4 text-center">
                <img src="{{ $pilihan->gambar_url }}" alt="{{ $pilihan->nama_menu }}" class="img-fluid rounded shadow" style="max-height: 300px;">
            </div>
            <div class="col-md-8 mt-4 mt-md-0 px-md-4">
                <span class="badge bg-success mb-2 px-3 py-2 rounded-pill">Rekomendasi Chef</span>
                <h2 class="fw-bold mt-2">{{ $pilihan->nama_menu }}</h2>
                <h5 class="text-muted mb-4">{{ $pilihan->kategori }}</h5>
                <p class="text-muted" style="line-height: 1.8;">{{ $pilihan->deskripsi }}</p>
                <a href="{{ route('menu.show', $pilihan->id_menu) }}" class="btn btn-outline-dark mt-3 px-4 rounded-pill">Lihat Detail - {{ $pilihan->harga_rupiah }}</a>
            </div>
        </div>
    @endif

    <!-- Menu Pilihan -->
    <div class="mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <h3 class="fw-bold mb-0">Menu Pilihan</h3>
            <a href="{{ route('menu.index') }}" class="text-decoration-none">Lihat semua &rarr;</a>
        </div>
        <div class="row g-4">
            @forelse ($menus as $menu)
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
                            <button type="button" class="btn btn-outline-dark w-100" data-bs-toggle="modal"
                                data-bs-target="#menuModal" data-nama="{{ $menu->nama_menu }}"
                                data-kategori="{{ $menu->kategori }}" data-harga="{{ $menu->harga_rupiah }}"
                                data-deskripsi="{{ $menu->deskripsi }}" data-gambar="{{ $menu->gambar_url }}">
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Data menu belum tersedia. Jalankan seeder terlebih dahulu.</p>
            @endforelse
        </div>
    </div>

    <!-- Artikel Terbaru -->
    @if ($articles->isNotEmpty())
    <div class="mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <h3 class="fw-bold mb-0">Artikel Terbaru</h3>
            <a href="{{ route('article.index') }}" class="text-decoration-none">Lihat semua &rarr;</a>
        </div>
        <div class="row g-4">
            @foreach ($articles as $article)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                     @if ($article->image_url)
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                            class="card-img-top" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($article->content, 100) }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <small class="text-muted d-block mb-2">{{ $article->author }} &middot; {{ $article->created_at->format('d M Y') }}</small>
                        <a href="{{ route('article.show', $article->id) }}" class="btn btn-outline-dark w-100">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Modal Detail Menu -->
    <div class="modal fade" id="menuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalNama"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <img id="modalGambar" src="" alt="" class="img-fluid rounded w-100"
                                style="aspect-ratio: 4 / 3; object-fit: cover;">
                        </div>
                        <div class="col-md-6">
                            <span class="badge bg-success mb-2" id="modalKategori"></span>
                            <h4 class="fw-bold mb-3" id="modalHarga"></h4>
                            <p class="text-muted" id="modalDeskripsi" style="line-height: 1.8;"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('menuModal').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        document.getElementById('modalNama').textContent = btn.dataset.nama;
        document.getElementById('modalKategori').textContent = btn.dataset.kategori;
        document.getElementById('modalHarga').textContent = btn.dataset.harga;
        document.getElementById('modalDeskripsi').textContent = btn.dataset.deskripsi;
        document.getElementById('modalGambar').src = btn.dataset.gambar;
        document.getElementById('modalGambar').alt = btn.dataset.nama;
    });
</script>
@endpush