<footer id="kontak" class="site-footer w-full bg-brand-red-dark text-white">
    <div class="mx-auto w-full max-w-[1200px] px-5 py-12 lg:px-6 lg:py-14">
        <div class="site-footer__main">
            <div>
                <a class="site-footer__logo inline-flex rounded-[8px] bg-surface px-3 py-1.5" href="{{ route('home') }}" aria-label="INDOBATTERY, beranda">
                    <x-brand-logo />
                </a>
                <p class="site-footer__city">{{ $site['store']['city'] }}</p>
            </div>

            <address class="site-footer__details">
                <p><strong>Alamat</strong><span>{{ $site['store']['address'] }}</span></p>
                <p><strong>Jam buka</strong><span>{{ $site['store']['hours'] }}</span></p>
                <p>
                    <strong>Telepon dan WhatsApp</strong>
                    <span><a class="underline decoration-white/40 underline-offset-4 hover:text-accent" href="tel:+6282395128078">{{ $site['store']['phone'] }}</a></span>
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
    </div>
</footer>
