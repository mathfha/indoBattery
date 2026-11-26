<footer id="kontak" class="site-footer">
    <div class="site-footer__main">
        <div>
            <a class="site-footer__logo" href="{{ route('home') }}" aria-label="INDOBATTERY, beranda">
                <x-brand-logo variant="dark" />
            </a>
            <p class="site-footer__city">{{ $site['store']['city'] }}</p>
        </div>

        <address class="site-footer__details">
            <p><strong>Alamat</strong><span>{{ $site['store']['address'] }}</span></p>
            <p><strong>Jam buka</strong><span>{{ $site['store']['hours'] }}</span></p>
            <p>
                <strong>Telepon dan WhatsApp</strong>
                <span>{{ $site['store']['phone'] }}</span>
                <span>{{ $site['store']['contact_note'] }}</span>
            </p>
        </address>

        <nav class="site-footer__nav" aria-label="Navigasi footer">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('profile') }}">Profil</a>
            <a href="{{ route('products') }}">Layanan &amp; Produk</a>
            <a href="{{ route('warranty') }}">Cek Garansi</a>
            <a href="{{ route('reviews') }}">Ulasan</a>
        </nav>
    </div>
    <p class="site-footer__copyright">&copy; {{ date('Y') }} INDOBATTERY, Banjarmasin.</p>
</footer>
