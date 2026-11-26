@props([
    'bg' => 'surface',
    'padding' => 'default',
    'innerClass' => '',
])

@php
    $backgrounds = [
        'surface' => 'bg-surface text-ink',
        'surface-alt' => 'bg-surface-alt text-ink',
        'ink' => 'section-band--dark bg-ink text-white',
        'brand' => 'section-band--dark bg-brand text-white',
        'brand-dark' => 'section-band--dark bg-brand-dark text-white',
        'brand-red' => 'section-band--dark bg-brand-red text-white',
        'brand-red-dark' => 'section-band--dark bg-brand-red-dark text-white',
        'brand-tint' => 'bg-brand-tint text-ink',
        'accent' => 'bg-accent text-ink',
        'accent-tint' => 'bg-accent-tint text-ink',
    ];

    $paddings = [
        'default' => 'py-12 lg:py-20',
        'compact' => 'py-8 lg:py-12',
        'intro' => 'pt-12 pb-8 lg:pt-20 lg:pb-12',
        'none' => '',
    ];

    $backgroundClass = $backgrounds[$bg] ?? $backgrounds['surface'];
    $paddingClass = $paddings[$padding] ?? $paddings['default'];
@endphp

<section {{ $attributes->merge(['class' => "w-full {$backgroundClass}"]) }}>
    <div class="{{ trim("mx-auto w-full max-w-[1200px] px-5 lg:px-6 {$paddingClass} {$innerClass}") }}">
        {{ $slot }}
    </div>
    @isset($bleed)
        {{ $bleed }}
    @endisset
</section>
