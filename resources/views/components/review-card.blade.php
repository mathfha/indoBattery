@props([
    'review',
    'featured' => false,
    'hidden' => false,
])

<article
    @class([
        'flex flex-col justify-between gap-4 rounded-[12px] border border-line bg-surface',
        'p-6 sm:p-8' => $featured,
        'p-5' => ! $featured,
        'hidden' => $hidden,
    ])
    data-review-card
    data-review-category="{{ $review['category'] }}"
>
    <div @class([
        'grid gap-5 md:grid-cols-[1.25fr_1fr] md:items-center' => $featured && ! empty($review['image']),
        'flex flex-col gap-4' => ! $featured,
    ])>
        <div class="flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-bold">
                <span class="text-brand">{{ $review['service'] }}</span>
                @if (! empty($review['time_context']))
                    <span class="text-ink-muted">{{ $review['time_context'] }}</span>
                @endif
            </div>

            @if (! empty($review['vehicle']) || ! empty($review['battery']))
                <p class="text-xs font-medium text-ink-muted">
                    {{ collect([$review['vehicle'] ?? null, $review['battery'] ?? null])->filter()->implode(' · ') }}
                </p>
            @endif

            @if (! empty($review['problem']))
                <p class="border-l-2 border-accent pl-3 text-xs font-bold text-ink">
                    Keluhan: <span class="font-normal text-ink-muted">{{ $review['problem'] }}</span>
                </p>
            @endif

            <blockquote @class([
                'text-ink',
                'max-w-[66ch] text-base leading-relaxed font-medium sm:text-lg' => $featured,
                'text-sm leading-relaxed' => ! $featured,
            ])>
                &ldquo;{{ $review['comment'] }}&rdquo;
            </blockquote>
        </div>

        @if (! empty($review['image']))
            <img
                @class([
                    'aspect-[4/3] w-full rounded-[8px] bg-surface-alt object-cover object-[50%_22%]',
                    'order-first' => ! $featured,
                ])
                src="{{ asset($review['image']) }}"
                alt="{{ $review['image_alt'] ?? $review['service'] }}"
                width="640"
                height="480"
                loading="lazy"
            >
        @endif
    </div>

    <p @class([
        'border-t border-line pt-3 font-bold text-ink',
        'text-sm' => $featured,
        'text-xs' => ! $featured,
    ])>
        {{ $review['author'] }}
        <span class="font-normal text-ink-muted">&middot; {{ $review['area'] }}</span>
    </p>
</article>
