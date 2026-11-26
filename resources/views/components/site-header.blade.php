<header class="site-header">
    <div class="site-header__inner">
        <a class="site-logo" href="{{ route('home') }}" aria-label="INDOBATTERY, beranda">
            <x-brand-logo />
        </a>

        <nav class="site-nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('profile') }}" @if (request()->routeIs('profile')) aria-current="page" @endif>Profil</a>
            <a href="{{ route('products') }}" @if (request()->routeIs('products')) aria-current="page" @endif>Layanan &amp; Produk</a>
            <a href="{{ route('warranty') }}" @if (request()->routeIs('warranty')) aria-current="page" @endif>Cek Garansi</a>
            <a href="{{ route('reviews') }}" @if (request()->routeIs('reviews')) aria-current="page" @endif>Ulasan</a>
        </nav>

        <div class="site-header__actions">
            <a class="header-chat" href="#kontak">Chat WhatsApp</a>
        </div>
    </div>
</header>
