<section id="beranda" class="home-panel hero-panel" aria-labelledby="hero-heading">
    <img
        class="hero-photo-placeholder"
        src="{{ asset('images/dummy/hero-workshop.svg') }}"
        alt="FOTO DUMMY, ilustrasi toko aki dan baterai"
        width="1600"
        height="900"
        fetchpriority="high"
    >
    <div class="hero-shade" aria-hidden="true"></div>
    <span class="hero-photo-label" aria-hidden="true">FOTO DUMMY</span>
    <div class="hero-content">
        <h1 id="hero-heading">
            Jual aki mobil dan motor di <span>Banjarmasin</span>
        </h1>
        <p>{{ $site['home']['hero_description'] }}</p>
        <div class="hero-actions">
            <a class="action-button action-button--yellow" href="#kontak">Chat WhatsApp</a>
            <a class="action-button action-button--outline-light" href="#produk">Lihat Produk</a>
        </div>
        <p class="hero-details">
            <span>Alamat: {{ $site['store']['address'] }}</span>
            <span>Jam buka: {{ $site['store']['hours'] }}</span>
        </p>
    </div>
</section>
