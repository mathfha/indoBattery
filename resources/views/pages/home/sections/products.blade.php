<x-section
    id="produk"
    class="products-panel"
    bg="surface"
    inner-class="grid items-center gap-6 sm:grid-cols-2 lg:gap-16"
    aria-labelledby="products-heading"
>
    <img
        class="products-photo-placeholder"
        src="{{ asset('images/products/products-showcase-hd.webp') }}"
        alt="Gabungan foto stok rak aki Furukawa Battery, Solite, Faster, G-Force, Massiv XP, GS Calcium, GS Sealed MF motor, Delkor Commercial, dan pengecekan aki digital INDOBATTERY"
        width="1200"
        height="1200"
        loading="lazy"
    >
    <div class="ribbon-copy">
        <h2 id="products-heading">Layanan &amp; Produk</h2>
        <p>{{ $site['home']['product_description'] }}</p>
        <a class="action-button action-button--blue" href="{{ route('products') }}">Buka layanan &amp; produk</a>
    </div>
</x-section>
