<x-section
    bg="surface-alt"
    inner-class="grid gap-8 lg:grid-cols-[1fr_1.45fr] lg:items-start lg:gap-16"
    aria-labelledby="advantages-heading"
>
    <div class="lg:sticky lg:top-24">
        <h2 id="advantages-heading">Mengapa ganti aki di INDOBATTERY</h2>
        <p class="mt-4 max-w-[42ch] text-ink-muted">
            Bukan sekadar menjual aki, kami memeriksa kondisi kelistrikan terlebih dahulu agar Anda hanya mengganti aki saat memang diperlukan.
        </p>
    </div>

    <ol class="profile-advantages">
        @foreach ($store['advantages'] as $item)
            <li class="profile-advantage-item">
                <span class="profile-advantage-item__num font-heading" aria-hidden="true">{{ $item['number'] }}</span>
                <div>
                    <h3>{{ $item['title'] }}</h3>
                    <p>{{ $item['description'] }}</p>
                </div>
            </li>
        @endforeach
    </ol>
</x-section>
