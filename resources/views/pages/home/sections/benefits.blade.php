<x-section id="keuntungan" bg="surface-alt" aria-labelledby="benefits-heading">
    <div class="mx-auto max-w-[66ch] text-center">
        <h2 id="benefits-heading">Keuntungan Memakai Produk &amp; Jasa Kami</h2>
        <p class="mt-3 text-ink-muted">
            Pemeriksaan kondisi aki dilakukan transparan di toko maupun layanan panggilan 24 jam di Banjarmasin.
        </p>
    </div>

    <div class="mt-9 grid gap-7 lg:grid-cols-[0.95fr_1.15fr] lg:items-center lg:gap-10">
        <figure class="relative overflow-hidden rounded-[12px] bg-ink">
            <img
                class="aspect-[4/3] w-full object-cover object-[50%_20%] sm:aspect-[5/4] lg:aspect-[4/4]"
                src="{{ asset('images/storefront/intro-technician.webp') }}"
                alt="Teknisi INDOBATTERY Banjarmasin siap melakukan pengecekan dan pemasangan aki"
                width="800"
                height="640"
                loading="lazy"
            >
            <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink/90 via-ink/55 to-transparent px-6 pt-12 pb-5 text-white">
                <p class="font-heading text-xl font-bold leading-snug sm:text-2xl">
                    Kepuasan Pelanggan Utama
                </p>
                <p class="mt-1 text-sm text-white/90">
                    Cek digital jujur, pemasangan rapi di tempat.
                </p>
            </figcaption>
        </figure>

        <ol class="grid gap-3.5" aria-label="Keuntungan layanan INDOBATTERY">
            @foreach ($site['home']['benefits'] as $benefit)
                <li class="flex items-start gap-4 rounded-[12px] border border-line bg-surface p-4 sm:items-center sm:p-5">
                    <span
                        class="font-heading grid h-10 w-10 shrink-0 place-items-center rounded-full bg-brand text-base font-bold text-white"
                        aria-hidden="true"
                    >
                        {{ $benefit['number'] }}
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-ink sm:text-lg">{{ $benefit['title'] }}</h3>
                        <p class="mt-0.5 text-sm text-ink-muted">{{ $benefit['description'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</x-section>
