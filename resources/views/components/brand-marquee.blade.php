@props([
    'brands' => [],
    'compact' => false,
])

@if ($brands !== [])
    <div
        {{ $attributes->merge(['class' => 'brand-marquee overflow-hidden']) }}
        role="region"
        aria-label="Daftar merek aki yang tersedia"
    >
        <div class="brand-marquee__track flex w-max">
            @for ($copy = 0; $copy < 2; $copy++)
                <ul
                    @class([
                        'brand-marquee__group flex shrink-0 items-center',
                        'gap-6 pr-6 sm:gap-10 sm:pr-10' => $compact,
                        'items-stretch gap-3 pr-3 sm:gap-4 sm:pr-4' => ! $compact,
                    ])
                    @if ($copy === 1) aria-hidden="true" @endif
                >
                    @foreach ($brands as $brand)
                        @if ($compact)
                            <li class="flex shrink-0 items-center py-1">
                                <img
                                    class="h-9 w-auto object-contain sm:h-10"
                                    src="{{ asset($brand['logo_dark'] ?? $brand['logo']) }}"
                                    alt="{{ $copy === 0 ? $brand['alt'] : '' }}"
                                    width="180"
                                    height="56"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </li>
                        @else
                            <li class="flex w-[196px] shrink-0 flex-col gap-3 rounded-[12px] border border-line bg-surface p-4 sm:w-[216px]">
                                <img
                                    class="h-10 w-auto self-start object-contain"
                                    src="{{ asset($brand['logo']) }}"
                                    alt="{{ $copy === 0 ? $brand['alt'] : '' }}"
                                    width="180"
                                    height="56"
                                    loading="lazy"
                                    decoding="async"
                                >
                                <div>
                                    <p class="text-sm font-bold text-ink">{{ $brand['name'] }}</p>
                                    <p class="mt-0.5 text-xs leading-snug text-ink-muted">{{ $brand['category'] }}</p>
                                </div>
                            </li>
                        @endif
                    @endforeach
                </ul>
            @endfor
        </div>
    </div>
@endif
