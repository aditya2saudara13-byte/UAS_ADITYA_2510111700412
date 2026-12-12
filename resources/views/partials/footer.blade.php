<style>
    .site-footer { background: #4a4a4a; color: #fff; }
    .site-footer a { color: #fff; text-decoration: none; }
    .site-footer a:hover { text-decoration: underline; }
    .footer-brand { font-family: Georgia, 'Times New Roman', serif; font-style: italic; font-size: 1.7rem; }
    .footer-sep { color: rgba(255, 255, 255, 0.5); margin: 0 0.75rem; }
    .footer-social a {
        width: 38px; height: 38px; border: 1.5px solid rgba(255, 255, 255, 0.7);
        border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
    }
    .footer-social a:hover { background: #fff; color: #4a4a4a; text-decoration: none; }
</style>

<footer class="site-footer mt-5 py-4">
    <div class="container">

        <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
             <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 me-2">
                <img src="{{ asset('images/mangkuto.jpg') }}" alt="Mangkuto" width="65" height="42"
                    class="rounded p-1 bg-white object-fit-contain">
                <span class="footer-brand">Mangkuto Minang</span>
            </a>
            <div class="small">
                <a href="{{ url('/') }}">Beranda</a><span class="footer-sep">|</span>
                <a href="{{ url('/katalog') }}">Katalog menu</a><span class="footer-sep">|</span>
                <a href="{{ url('/artikel') }}">Artikel</a><span class="footer-sep">|</span>
                <a href="{{ url('/contact') }}">Kontak</a>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div style="font-size: 0.78rem;">
                <div class="mb-1">&copy; 2026 Resto Nusantara. ADITYA_251011700412. All rights reserved.</div>
                <div>
                    <span>Jl. Raya Serpong, Tangerang Selatan</span><span class="footer-sep">|</span>
                    <span>Senin - Minggu, 10.00 - 22.00 WIB</span>
                </div>
            </div>

            <div class="footer-social d-flex gap-2">
                <a href="https://www.facebook.com/" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com/" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="https://www.youtube.com/" target="_blank" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            </div>
        </div>

    </div>
</footer>