<footer id="kontak" class="site-footer w-full bg-brand-red-dark text-white">
    <div class="mx-auto w-full max-w-[1200px] px-5 pt-12 pb-10 lg:px-6 lg:pt-14 lg:pb-12">
        <div class="grid grid-cols-1 gap-9 sm:grid-cols-2 lg:grid-cols-[1.45fr_0.75fr_0.9fr_0.75fr] lg:gap-10">
            <div class="flex flex-col items-start gap-5">
                <a class="site-footer__logo" href="{{ route('home') }}" aria-label="INDOBATTERY, beranda">
                    <x-brand-logo variant="dark" />
                </a>

                <address class="grid content-start gap-3.5 text-sm not-italic leading-relaxed">
                    <div class="grid gap-1">
                        <p class="font-bold text-accent">Lokasi toko</p>
                        <p class="max-w-[44ch] text-white/95">{{ $site['store']['address'] }}</p>
                    </div>
                    <div class="grid gap-1">
                        <p class="font-bold text-accent">Jam buka</p>
                        <p class="text-white/95">{{ $site['store']['hours'] }}</p>
                    </div>
                    <div class="grid gap-1">
                        <p class="font-bold text-accent">Telepon</p>
                        <p class="text-base font-bold text-white">{{ $site['store']['phone'] }}</p>
                        <p class="text-white/90">{{ $site['store']['contact_note'] }}</p>
                    </div>
                </address>
            </div>

            <nav class="grid content-start gap-2.5 text-sm" aria-label="Navigasi footer">
                <p class="font-bold text-accent">Menu</p>
                <ul class="site-footer__nav grid grid-cols-2 gap-x-4 gap-y-1.5 sm:grid-cols-1">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('profile') }}">Profil</a></li>
                    <li><a href="{{ route('products') }}">Layanan &amp; Produk</a></li>
                    <li><a href="{{ route('warranty') }}">Cek Garansi</a></li>
                    <li><a href="{{ route('reviews') }}">Ulasan</a></li>
                </ul>
            </nav>

            <div class="grid content-start gap-3">
                <p id="footer-payments" class="text-sm font-bold text-accent">Pembayaran</p>
                <ul class="grid w-fit grid-cols-2 gap-2.5" aria-labelledby="footer-payments">
                    @foreach ($site['store']['payments'] as $payment)
                        <li class="flex h-11 w-[76px] items-center justify-center overflow-hidden rounded-[6px] bg-white p-1.5">
                            <img
                                class="h-full w-full object-contain"
                                src="{{ asset($payment['image']) }}"
                                alt="{{ $payment['name'] }}"
                                width="84"
                                height="44"
                                loading="lazy"
                            >
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="grid content-start gap-3">
                <p class="text-sm font-bold text-accent">Ikuti kami</p>
                <div class="grid w-fit grid-cols-2 gap-3">
                    <a
                        class="inline-flex h-11 w-11 items-center justify-center rounded-full transition hover:opacity-85"
                        href="{{ $site['store']['facebook_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Facebook INDOBATTERY"
                    >
                        <img
                            class="h-10 w-10 rounded-full ring-1 ring-white/25"
                            src="{{ asset('images/social/facebook.svg') }}"
                            alt=""
                            width="40"
                            height="40"
                            loading="lazy"
                        >
                    </a>
                    <a
                        class="inline-flex h-11 w-11 items-center justify-center rounded-full transition hover:opacity-85"
                        href="{{ $site['store']['instagram_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram INDOBATTERY"
                    >
                        <img
                            class="h-10 w-10 rounded-full ring-1 ring-white/25"
                            src="{{ asset('images/social/instagram.svg') }}"
                            alt=""
                            width="40"
                            height="40"
                            loading="lazy"
                        >
                    </a>
                    <a
                        class="inline-flex h-11 w-11 items-center justify-center rounded-full transition hover:opacity-85"
                        href="{{ $site['store']['whatsapp_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp INDOBATTERY"
                    >
                        <img
                            class="h-10 w-10 rounded-full ring-1 ring-white/25"
                            src="{{ asset('images/social/whatsapp.svg') }}"
                            alt=""
                            width="40"
                            height="40"
                            loading="lazy"
                        >
                    </a>
                    <a
                        class="inline-flex h-11 w-11 items-center justify-center rounded-full transition hover:opacity-85"
                        href="{{ $site['store']['tiktok_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="TikTok INDOBATTERY"
                    >
                        <img
                            class="h-10 w-10 rounded-full ring-1 ring-white/25"
                            src="{{ asset('images/social/tiktok.svg') }}"
                            alt=""
                            width="40"
                            height="40"
                            loading="lazy"
                        >
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-white/25 pt-5 text-xs text-white/85 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} INDOBATTERY, Banjarmasin.</p>
            <p>Antar pasang gratis 24 jam area Banjarmasin Kota &amp; sekitarnya.</p>
        </div>
    </div>
</footer>
