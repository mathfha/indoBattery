<footer id="kontak" class="site-footer">
    <div class="site-footer__main">
        <div>
            <a class="site-footer__logo" href="{{ route('home') }}">INDOBATTERY</a>
            <p class="site-footer__city">Banjarmasin</p>
        </div>

        <address class="site-footer__details">
            <p><strong>Alamat</strong><span>[ISI DARI KLIEN]</span></p>
            <p><strong>Jam buka</strong><span>[ISI DARI KLIEN]</span></p>
            <p><strong>Telepon dan WhatsApp</strong><span>[ISI DARI KLIEN]</span></p>
        </address>

        <nav class="site-footer__nav" aria-label="Navigasi footer">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('profile') }}">Profil</a>
            <a href="{{ route('products') }}">Produk</a>
            <a href="{{ route('warranty') }}">Cek Garansi</a>
            <a href="{{ route('reviews') }}">Ulasan</a>
        </nav>
    </div>
    <p class="site-footer__copyright">&copy; {{ date('Y') }} INDOBATTERY, Banjarmasin.</p>
</footer>
