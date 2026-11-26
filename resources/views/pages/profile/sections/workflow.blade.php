<x-section bg="brand-red" aria-labelledby="workflow-heading">
    <div class="max-w-[68ch]">
        <h2 id="workflow-heading">Cara kerja layanan di toko &amp; 24 jam</h2>
        <p class="mt-3 text-white/90">
            Proses transparan mulai dari pengecekan kondisi aki hingga penerbitan kode garansi resmi.
        </p>
    </div>

    <ol class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($store['workflow'] as $step)
            <li class="border-t-2 border-accent pt-4">
                <span class="font-heading text-3xl leading-none font-extrabold text-accent">{{ $step['step'] }}</span>
                <h3 class="mt-3 text-white">{{ $step['title'] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-white/90">{{ $step['description'] }}</p>
            </li>
        @endforeach
    </ol>
</x-section>
