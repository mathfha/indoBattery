<x-section
    id="cek-garansi"
    class="warranty-panel"
    bg="brand"
    :pattern="true"
    inner-class="flex flex-col items-center text-center"
    aria-labelledby="warranty-heading"
>
    <div class="ribbon-copy">
        <h2 id="warranty-heading">Cek Garansi</h2>
        <p>{{ $site['home']['warranty_description'] }}</p>
        <a class="action-button action-button--yellow" href="{{ route('warranty') }}">Buka halaman Cek Garansi</a>
    </div>
</x-section>
