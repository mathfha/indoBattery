<x-section
    id="produk"
    class="products-panel"
    bg="surface"
    inner-class="grid items-center gap-6 sm:grid-cols-2 lg:gap-16"
    aria-labelledby="products-heading"
>
    <img
        class="products-photo-placeholder"
        src="{{ asset('images/products/products-showcase.webp') }}"
        alt="Rak stok aki mobil, motor, dan komersial Furukawa Battery, GS, Solite, G-Force, Massiv XP, dan Faster di toko INDOBATTERY"
        width="680"
        height="680"
        loading="lazy"
    >
    <div class="ribbon-copy">
        <h2 id="products-heading">Layanan &amp; Produk</h2>
        <p>{{ $site['home']['product_description'] }}</p>
        <a class="action-button action-button--blue" href="{{ route('products') }}">Buka layanan &amp; produk</a>
    </div>
</x-section>
