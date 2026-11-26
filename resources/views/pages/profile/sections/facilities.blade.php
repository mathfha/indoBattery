<x-section bg="surface" aria-labelledby="facilities-heading">
    <div class="max-w-[66ch]">
        <h2 id="facilities-heading">Suasana toko &amp; standar pengecekan</h2>
        <p class="mt-3 text-ink-muted">
            Aktivitas pengecekan, pengisian, ruang tunggu, dan pemasangan aki di INDOBATTERY Banjarmasin.
        </p>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach ($store['facilities'] as $facility)
            <figure class="flex flex-col gap-3">
                <img
                    class="aspect-[4/3] w-full rounded-[12px] bg-surface-alt object-cover object-[50%_25%]"
                    src="{{ asset($facility['image']) }}"
                    alt="{{ $facility['alt'] }}"
                    width="640"
                    height="480"
                    loading="lazy"
                >
                <figcaption class="grid gap-1">
                    <h3>{{ $facility['title'] }}</h3>
                    <p class="text-sm leading-relaxed text-ink-muted">{{ $facility['caption'] }}</p>
                </figcaption>
            </figure>
        @endforeach
    </div>
</x-section>
