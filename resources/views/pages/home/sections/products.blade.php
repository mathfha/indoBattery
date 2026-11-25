<section id="produk" class="home-panel products-panel" aria-labelledby="products-heading">
    <img
        class="products-photo-placeholder"
        src="{{ asset('images/dummy/battery-products.svg') }}"
        alt="FOTO DUMMY, ilustrasi aki mobil dan aki industri"
        width="1000"
        height="800"
        loading="lazy"
    >
    <div class="ribbon-copy">
        <h2 id="products-heading">Produk</h2>
        <p>{{ $site['home']['product_description'] }}</p>
        <a class="action-button action-button--blue" href="{{ route('products') }}">Buka halaman Produk</a>
    </div>
</section>
