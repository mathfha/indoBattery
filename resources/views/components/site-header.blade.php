@php
    $isOverlay = $overlay ?? false;
@endphp

<header @class(['site-header w-full', 'site-header--overlay' => $isOverlay]) data-site-header>
    <div class="site-header__backdrop" aria-hidden="true">
        <picture class="site-header__photo">
            <source
                media="(min-width: 640px)"
                srcset="{{ asset('images/storefront/hero-interior-desktop.webp') }}"
                width="1365"
                height="768"
            >
            <img
                src="{{ asset('images/storefront/hero-interior-mobile.webp') }}"
                alt=""
                width="768"
                height="960"
            >
        </picture>
        <div class="site-header__shade"></div>
    </div>
    <div class="site-header__inner mx-auto w-full max-w-[1200px] px-5 lg:px-6">
        <a class="site-logo" href="{{ route('home') }}" aria-label="INDOBATTERY, beranda">
            <x-brand-logo />
        </a>

        <nav class="site-nav" aria-label="Navigasi utama">
            <a href="{{ route('profile') }}" @if (request()->routeIs('profile')) aria-current="page" @endif>Profil</a>
            <a href="{{ route('products') }}" @if (request()->routeIs('products')) aria-current="page" @endif>Layanan &amp; Produk</a>
            <a href="{{ route('warranty') }}" @if (request()->routeIs('warranty')) aria-current="page" @endif>Cek Garansi</a>
            <a href="{{ route('reviews') }}" @if (request()->routeIs('reviews')) aria-current="page" @endif>Ulasan</a>
        </nav>

        <div class="site-header__actions">
            <a
                class="header-chat gap-1.5"
                href="{{ $site['store']['whatsapp_url'] }}"
                target="_blank"
                rel="noopener noreferrer"
            >
                <x-whatsapp-icon size="h-[18px] w-[18px] lg:h-5 lg:w-5" />
                <span>Chat WhatsApp</span>
            </a>
            <button
                class="menu-open"
                type="button"
                aria-controls="menu-ponsel"
                aria-expanded="false"
                aria-label="Buka menu"
                data-mobile-menu-open
            >
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </div>
</header>

<dialog id="menu-ponsel" class="menu-dialog" aria-label="Menu navigasi" data-mobile-menu>
    <div class="menu-dialog__header">
        <a class="site-logo" href="{{ route('home') }}" aria-label="INDOBATTERY, beranda">
            <x-brand-logo />
        </a>
        <button class="menu-close" type="button" aria-label="Tutup menu" data-mobile-menu-close>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
    <nav class="menu-dialog__nav" aria-label="Navigasi ponsel">
        <a href="{{ route('profile') }}" @if (request()->routeIs('profile')) aria-current="page" @endif>Profil</a>
        <a href="{{ route('products') }}" @if (request()->routeIs('products')) aria-current="page" @endif>Layanan &amp; Produk</a>
        <a href="{{ route('warranty') }}" @if (request()->routeIs('warranty')) aria-current="page" @endif>Cek Garansi</a>
        <a href="{{ route('reviews') }}" @if (request()->routeIs('reviews')) aria-current="page" @endif>Ulasan</a>
        <a
            class="menu-dialog__chat gap-2"
            href="{{ $site['store']['whatsapp_url'] }}"
            target="_blank"
            rel="noopener noreferrer"
        >
            <x-whatsapp-icon size="h-[18px] w-[18px]" />
            <span>Chat WhatsApp</span>
        </a>
    </nav>
</dialog>
