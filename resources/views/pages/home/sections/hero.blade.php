@php
    $heroVariant = $variant ?? 'photo';
@endphp

<section id="beranda" class="hero-panel w-full bg-brand text-surface" aria-labelledby="hero-heading">
    @if ($heroVariant === 'photo')
        <picture class="hero-photo">
            <source
                media="(min-width: 640px)"
                srcset="{{ asset('images/storefront/hero-interior-desktop.webp') }}"
                width="1365"
                height="768"
            >
            <img
                class="hero-photo__image"
                src="{{ asset('images/storefront/hero-interior-mobile.webp') }}"
                alt="Bagian dalam toko INDOBATTERY dengan rak aki dan area pelayanan"
                width="768"
                height="960"
                fetchpriority="high"
            >
        </picture>
        <div class="hero-shade" aria-hidden="true"></div>
    @endif
    <x-hero-pattern :variant="$heroVariant" />
    <div class="hero-content mx-auto w-full max-w-[1200px] px-5 pt-[108px] pb-12 lg:px-6 lg:pt-[132px] lg:pb-[70px]">
        <h1 id="hero-heading">
            Aki mobil soak di Banjarmasin? <span>Kami siap datang 24 jam</span>
        </h1>
        <p>{!! str_replace('100% original', '<strong class="whitespace-nowrap font-bold text-white underline decoration-alert decoration-[3px] underline-offset-4">100% original</strong>', e($site['home']['hero_description'])) !!}</p>
        <div class="hero-actions">
            <a class="action-button action-button--blue hero-actions__button w-full gap-3 sm:w-auto" href="{{ route('warranty') }}">
                <svg class="h-6 w-6 shrink-0 text-accent" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
                <span>Cek Garansi</span>
            </a>
            <a class="action-button action-button--outline-light hero-actions__button w-full gap-3 sm:w-auto" href="{{ route('products') }}">
                <svg class="h-6 w-6 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                </svg>
                <span>Lihat Layanan &amp; Produk</span>
            </a>
        </div>
    </div>
</section>
