<x-section
    bg="brand"
    padding="compact"
    inner-class="grid items-center gap-7 sm:grid-cols-2 lg:gap-16"
    aria-labelledby="profile-heading"
>
    <div class="page-heading">
        <h1 id="profile-heading">Tentang INDOBATTERY</h1>
        <p>{!! str_replace('100% original', '<strong class="whitespace-nowrap font-bold text-white underline decoration-alert decoration-[3px] underline-offset-4">100% original</strong>', e($store['profile'])) !!}</p>
        <p class="mt-4">{{ $store['story'] }}</p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <a class="action-button action-button--yellow w-full sm:w-auto" href="{{ route('products') }}">Lihat layanan &amp; produk</a>
            <a class="action-button action-button--outline-light w-full sm:w-auto" href="#lokasi">Lokasi toko</a>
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
