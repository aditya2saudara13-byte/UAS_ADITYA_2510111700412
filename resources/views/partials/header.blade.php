<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 mb-4">
    <div class="container d-flex flex-column align-items-center">
        <!-- Logo dan Nama Restoran di Tengah -->
        <a class="navbar-brand d-flex flex-column align-items-center mx-0 mb-3" href="{{ url('/') }}">
            <img src="{{ asset('images/mangkuto.jpg') }}" alt="Logo" width="120" height="80" class="mb-2 rounded object-fit-contain">            <span class="fs-4 fw-bold text-uppercase text-dark tracking-wide">Mangkuto Minanng</span>
        </a>

        <button class="navbar-toggler mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Navigasi di Tengah -->
        <div class="collapse navbar-collapse w-100 justify-content-center" id="navbarNav">
            <ul class="navbar-nav gap-4 align-items-lg-center">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link text-dark {{ Request::is('/') ? 'active fw-bold' : '' }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/katalog') }}" class="nav-link text-dark {{ Request::is('katalog*') ? 'active fw-bold' : '' }}">Katalog Menu</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/artikel') }}" class="nav-link text-dark {{ Request::is('artikel*') ? 'active fw-bold' : '' }}">Artikel</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/about') }}" class="nav-link text-dark {{ Request::is('about') ? 'active fw-bold' : '' }}">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/contact') }}" class="nav-link text-dark {{ Request::is('contact') ? 'active fw-bold' : '' }}">Kontak</a>
                </li>
                <li class="nav-item">
                    @auth
                        <a href="{{ route('admin.home') }}" class="btn btn-dark rounded-pill px-4">
                            <i class="bi bi-speedometer2"></i> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-dark rounded-pill px-4">
                            <i class="bi bi-box-arrow-in-right"></i> Login Admin
                        </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>