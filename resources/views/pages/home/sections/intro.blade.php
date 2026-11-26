<x-section
    id="pengantar"
    class="intro-panel"
    bg="ink"
    padding="intro"
    aria-label="Pengantar INDOBATTERY"
>
    <p>{{ $site['store']['intro'] }}</p>

    <x-slot:bleed>
        <div class="grid w-full grid-cols-2 gap-1.5 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($site['home']['intro_gallery'] as $photo)
                <img
                    class="aspect-[4/5] w-full bg-brand-dark object-cover"
                    src="{{ asset($photo['image']) }}"
                    alt="{{ $photo['alt'] }}"
                    width="640"
                    height="800"
                    loading="lazy"
                >
            @endforeach
        </div>
    </x-slot:bleed>
</x-section>
