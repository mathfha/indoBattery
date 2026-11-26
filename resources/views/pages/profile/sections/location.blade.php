<x-section
    id="lokasi"
    class="profile-detail"
    bg="surface-alt"
    inner-class="grid gap-8 lg:grid-cols-[1.2fr_1fr] lg:items-center lg:gap-14"
    aria-labelledby="location-heading"
>
    <iframe
        class="store-map"
        src="{{ $store['maps_embed_url'] }}"
        title="Peta lokasi INDOBATTERY di Banjar Indah Permai, Banjarmasin"
        width="600"
        height="450"
        loading="lazy"
        referrerpolicy="strict-origin-when-cross-origin"
        allowfullscreen
    ></iframe>

    <div class="profile-detail__copy">
        <h2 id="location-heading">Lokasi toko</h2>
        <p class="max-w-[46ch] text-ink-muted">
            Banjar Indah Permai, Pemurus Dalam, Banjarmasin Selatan. Alamat lengkap, jam buka, dan kontak WhatsApp tercantum di bagian bawah halaman.
        </p>
        <a
            class="action-button action-button--blue w-full sm:w-auto sm:self-start"
            href="{{ $store['maps_url'] }}"
            target="_blank"
            rel="noopener noreferrer"
        >
            Buka petunjuk arah di Google Maps
        </a>
    </div>
</x-section>
