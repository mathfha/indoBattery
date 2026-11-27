@props([
    'review',
    'featured' => false,
    'hidden' => false,
])

@php
    $authorName = trim((string) ($review['author'] ?? ''));
    $initial = mb_strtoupper(mb_substr($authorName, 0, 1));
    $rating = max(1, min(5, (int) ($review['rating'] ?? 5)));
    $avatarPalette = [
        'bg-brand text-white',
        'bg-ok text-white',
        'bg-brand-red text-white',
        'bg-brand-dark text-white',
        'bg-ink text-white',
    ];
    $avatarClasses = $avatarPalette[abs(crc32($authorName)) % count($avatarPalette)];
@endphp

<article
    @class([
        'flex flex-col gap-4 rounded-[12px] border border-line bg-surface',
        'p-6 sm:p-8' => $featured,
        'p-5' => ! $featured,
        'hidden' => $hidden,
    ])
    data-review-card
    data-review-category="{{ $review['category'] }}"
>
    @if (! $featured)
        <div class="flex items-center gap-3">
            <span
                @class([
                    'font-heading grid h-10 w-10 shrink-0 place-items-center rounded-full text-sm font-bold',
                    $avatarClasses,
                ])
                aria-hidden="true"
            >
                {{ $initial }}
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-bold text-ink">
                    {{ $authorName }}
                    <span class="font-normal text-ink-muted">&middot; {{ $review['area'] }}</span>
                </p>
                <div class="mt-0.5 flex items-center gap-0.5" role="img" aria-label="Rating {{ $rating }} dari 5 bintang">
                    @for ($star = 1; $star <= 5; $star++)
                        <svg
                            @class([
                                'h-4 w-4 shrink-0',
                                'text-accent' => $star <= $rating,
                                'text-line' => $star > $rating,
                            ])
                            aria-hidden="true"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                        >
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                        </svg>
                    @endfor
                </div>
            </div>
        </div>
    @endif

    <div @class([
        'grid gap-5 md:grid-cols-[1.25fr_1fr] md:items-center' => $featured && ! empty($review['image']),
        'flex flex-col gap-3.5' => ! $featured,
    ])>
        <div class="flex flex-col gap-3">
            @if ($featured)
                <div class="flex items-center gap-3.5">
                    <span
                        @class([
                            'font-heading grid h-11 w-11 shrink-0 place-items-center rounded-full text-base font-bold',
                            $avatarClasses,
                        ])
                        aria-hidden="true"
                    >
                        {{ $initial }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-base font-bold text-ink">
                            {{ $authorName }}
                            <span class="font-normal text-ink-muted">&middot; {{ $review['area'] }}</span>
                        </p>
                        <div class="mt-0.5 flex items-center gap-0.5" role="img" aria-label="Rating {{ $rating }} dari 5 bintang">
                            @for ($star = 1; $star <= 5; $star++)
                                <svg
                                    @class([
                                        'h-4 w-4 shrink-0',
                                        'text-accent' => $star <= $rating,
                                        'text-line' => $star > $rating,
                                    ])
                                    aria-hidden="true"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                >
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                </svg>
                            @endfor
                        </div>
                    </div>
                </div>
            @endif

            <span class="text-xs font-bold text-brand">{{ $review['service'] }}</span>

            @if (! empty($review['vehicle']) || ! empty($review['battery']))
                <p class="text-xs font-medium text-ink-muted">
                    {{ collect([$review['vehicle'] ?? null, $review['battery'] ?? null])->filter()->implode(' · ') }}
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
</article>
