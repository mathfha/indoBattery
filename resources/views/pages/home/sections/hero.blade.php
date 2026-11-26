<section id="beranda" class="hero-panel w-full" aria-labelledby="hero-heading">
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
    <div class="hero-content mx-auto w-full max-w-[1200px] px-5 pt-[104px] pb-12 lg:px-6 lg:pt-[120px] lg:pb-[70px]">
        <h1 id="hero-heading">
            Jual aki mobil dan motor di <span>Banjarmasin</span>
        </h1>
        <p>{{ $site['home']['hero_description'] }}</p>
        <div class="hero-actions">
            <a
                class="action-button action-button--whatsapp gap-2"
                href="{{ $site['store']['whatsapp_url'] }}"
                target="_blank"
                rel="noopener noreferrer"
            >
                <x-whatsapp-icon size="h-[18px] w-[18px]" />
                <span>Chat WhatsApp</span>
            </a>
            <a class="action-button action-button--outline-light" href="#produk">Lihat Produk</a>
        </div>
        <p class="hero-details">
            <span>Antar pasang gratis 24 jam</span>
            <span>Toko: {{ $site['store']['store_hours'] }}</span>
            <span>Pemurus Dalam, Banjarmasin Selatan</span>
        </p>
    </div>
</section>
