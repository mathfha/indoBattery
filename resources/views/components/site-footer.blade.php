<footer id="kontak" class="site-footer w-full bg-brand-red-dark text-white">
    <div class="mx-auto w-full max-w-[1200px] px-5 pt-12 pb-10 lg:px-6 lg:pt-14 lg:pb-12">
        <div class="grid grid-cols-1 gap-9 sm:grid-cols-2 lg:grid-cols-[1.15fr_1.4fr_1fr_0.75fr] lg:gap-10">
            <div class="flex flex-col items-start gap-4">
                <a class="site-footer__logo" href="{{ route('home') }}" aria-label="INDOBATTERY, beranda">
                    <x-brand-logo variant="dark" />
                </a>

                <div class="grid gap-2.5">
                    <p class="text-sm font-bold text-accent">Ikuti kami</p>
                    <div class="flex items-center gap-3">
                        <a
                            class="relative inline-flex h-8 w-8 items-center justify-center rounded-[8px] transition hover:opacity-85 after:absolute after:-inset-1.5 after:content-['']"
                            href="{{ $site['store']['instagram_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram INDOBATTERY"
                        >
                            <img
                                class="h-8 w-8 shrink-0"
                                src="{{ asset('images/social/instagram.svg') }}"
                                alt=""
                                width="32"
                                height="32"
                                loading="lazy"
                            >
                        </a>
                        <a
                            class="relative inline-flex h-8 w-8 items-center justify-center rounded-[8px] transition hover:opacity-85 after:absolute after:-inset-1.5 after:content-['']"
                            href="{{ $site['store']['tiktok_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="TikTok INDOBATTERY"
                        >
                            <img
                                class="h-8 w-8 shrink-0"
                                src="{{ asset('images/social/tiktok.svg') }}"
                                alt=""
                                width="32"
                                height="32"
                                loading="lazy"
                            >
                        </a>
                    </div>
                </div>
            </div>

            <address class="grid content-start gap-4 text-sm not-italic leading-relaxed">
                <div class="grid gap-1">
                    <p class="font-bold text-accent">Lokasi toko</p>
                    <p class="text-white/95">{{ $site['store']['address'] }}</p>
                </div>
                <div class="grid gap-1">
                    <p class="font-bold text-accent">Jam buka</p>
                    <p class="text-white/95">{{ $site['store']['hours'] }}</p>
                </div>
            </address>

            <div class="grid content-start gap-2 text-sm leading-relaxed">
                <p class="font-bold text-accent">Telepon</p>
                <p class="text-base font-bold text-white">{{ $site['store']['phone'] }}</p>
                <p class="text-white/90">{{ $site['store']['contact_note'] }}</p>
            </div>

            <nav class="grid content-start gap-2 text-sm" aria-label="Navigasi footer">
                <p class="mb-1 font-bold text-accent">Menu</p>
                <ul class="site-footer__nav grid grid-cols-2 gap-x-4 gap-y-1 sm:grid-cols-1">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('profile') }}">Profil</a></li>
                    <li><a href="{{ route('products') }}">Layanan &amp; Produk</a></li>
                    <li><a href="{{ route('warranty') }}">Cek Garansi</a></li>
                    <li><a href="{{ route('reviews') }}">Ulasan</a></li>
                </ul>
            </nav>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-white/25 pt-5 text-xs text-white/85 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} INDOBATTERY, Banjarmasin.</p>
            <p>Antar pasang gratis 24 jam area Banjarmasin Kota &amp; sekitarnya.</p>
        </div>
    </div>
</footer>
