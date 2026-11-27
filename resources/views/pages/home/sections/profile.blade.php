<x-section
    id="profil"
    class="profile-panel"
    bg="surface-alt"
    inner-class="grid items-center gap-6 sm:grid-cols-2 lg:gap-16"
    aria-labelledby="profile-heading"
>
    <img
        class="profile-photo-placeholder"
        src="{{ asset('images/storefront/storefront-exterior.webp') }}"
        alt="Tampak depan toko aki INDOBATTERY dengan rak aki dan spanduk toko"
        width="768"
        height="768"
        loading="lazy"
    >
    <div class="ribbon-copy">
        <h2 id="profile-heading">Tentang toko</h2>
        <p>{!! str_replace('100% original', '<strong class="whitespace-nowrap font-bold text-brand-red underline decoration-brand-red/60 decoration-2 underline-offset-4">100% original</strong>', e($site['home']['profile_description'])) !!}</p>
        <a class="action-button action-button--outline-blue" href="{{ route('profile') }}">Lihat profil dan lokasi</a>
    </div>
</x-section>
