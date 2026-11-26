<x-section
    bg="surface"
    padding="compact"
    inner-class="grid items-center gap-7 sm:grid-cols-2 lg:gap-16"
    aria-labelledby="profile-heading"
>
    <div class="page-heading">
        <h1 id="profile-heading">Tentang INDOBATTERY</h1>
        <p>{{ $store['profile'] }}</p>
        <p class="mt-4 text-ink-muted">{{ $store['story'] }}</p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <a class="action-button action-button--blue w-full sm:w-auto" href="{{ route('products') }}">Lihat layanan &amp; produk</a>
            <a class="action-button action-button--outline-blue w-full sm:w-auto" href="#lokasi">Lokasi toko</a>
        </div>
    </div>

    <figure class="profile-hero-photo">
        <img
            src="{{ asset('images/storefront/storefront-exterior.webp') }}"
            alt="Tampak depan toko aki INDOBATTERY di Banjar Indah Permai, Banjarmasin"
            width="768"
            height="768"
        >
    </figure>
</x-section>
