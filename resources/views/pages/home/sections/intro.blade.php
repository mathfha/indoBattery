<x-section
    id="pengantar"
    class="intro-panel"
    bg="brand-dark"
    padding="intro"
    :pattern="true"
    inner-class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between"
    data-photo-strip
    aria-label="Pengantar INDOBATTERY"
>
    <x-slot:topBleed>
        <div class="w-full border-b border-white/20 bg-surface/12 py-4 lg:py-5">
            <x-brand-marquee :brands="$site['brands']" :compact="true" />
        </div>
    </x-slot:topBleed>

    <p>{{ $site['store']['intro'] }}</p>

    <div class="flex shrink-0 items-center gap-2" role="group" aria-label="Geser galeri foto">
        <button
            type="button"
            class="inline-grid h-11 w-11 place-items-center rounded-[8px] border border-white/25 bg-white/10 text-white transition hover:bg-white/20 disabled:opacity-35"
            aria-label="Foto sebelumnya"
            data-strip-prev
        >
            <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <button
            type="button"
            class="inline-grid h-11 w-11 place-items-center rounded-[8px] border border-white/25 bg-white/10 text-white transition hover:bg-white/20 disabled:opacity-35"
            aria-label="Foto berikutnya"
            data-strip-next
        >
            <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>

    <x-slot:bleed>
        <div
            class="photo-strip-track flex w-full max-w-full cursor-grab gap-1.5 overflow-x-auto focus-visible:outline-2"
            tabindex="0"
            role="region"
            aria-label="Galeri foto layanan dan toko INDOBATTERY, geser ke kiri atau kanan"
            data-strip-track
        >
            @foreach ($site['home']['intro_gallery'] as $photo)
                <img
                    class="aspect-[4/5] w-[46%] shrink-0 snap-start bg-brand-dark object-cover sm:w-[30%] md:w-[22%] lg:w-[17.5%]"
                    src="{{ asset($photo['image']) }}"
                    alt="{{ $photo['alt'] }}"
                    width="640"
                    height="800"
                    loading="lazy"
                    draggable="false"
                >
            @endforeach
        </div>
    </x-slot:bleed>
</x-section>
