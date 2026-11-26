<section id="profil" class="home-panel profile-panel" aria-labelledby="profile-heading">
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
        <p>{{ $site['home']['profile_description'] }}</p>
        <a class="action-button action-button--outline-blue" href="{{ route('profile') }}">Lihat profil dan lokasi</a>
    </div>
</section>
