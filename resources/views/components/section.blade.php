@props([
    'bg' => 'surface',
    'padding' => 'default',
    'innerClass' => '',
    'pattern' => null,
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
        'intro' => 'pt-8 pb-8 lg:pt-10 lg:pb-12',
        'none' => '',
    ];

    $coloredBandVariants = [
        'brand' => 'solid',
        'brand-dark' => 'solid',
        'brand-red' => 'solid',
        'brand-red-dark' => 'solid',
        'ink' => 'solid',
        'accent' => 'accent',
    ];

    $hasContourPattern = $pattern === null ? array_key_exists($bg, $coloredBandVariants) : ($pattern && array_key_exists($bg, $coloredBandVariants));
    $hasLightTexture = ($pattern === null || $pattern === true) && in_array($bg, ['surface', 'surface-alt'], true);
    $patternVariant = $coloredBandVariants[$bg] ?? 'solid';

    $backgroundClass = $backgrounds[$bg] ?? $backgrounds['surface'];
    $paddingClass = $paddings[$padding] ?? $paddings['default'];
    $sectionPatternClass = $hasContourPattern ? 'relative isolate overflow-hidden' : ($hasLightTexture ? 'light-hatch-pattern' : '');
    $layerClass = $hasContourPattern ? 'relative z-10' : '';
@endphp

<section {{ $attributes->merge(['class' => trim("w-full {$backgroundClass} {$sectionPatternClass}")]) }}>
    @if ($hasContourPattern)
        <x-hero-pattern :variant="$patternVariant" aspect="xMidYMin slice" />
    @endif
    @isset($topBleed)
        @if ($hasContourPattern)
            <div class="relative z-10">
                {{ $topBleed }}
            </div>
        @else
            {{ $topBleed }}
        @endif
    @endisset
    <div class="{{ trim("{$layerClass} mx-auto w-full max-w-[1200px] px-5 lg:px-6 {$paddingClass} {$innerClass}") }}">
        {{ $slot }}
    </div>
    @isset($bleed)
        @if ($hasContourPattern)
            <div class="relative z-10">
                {{ $bleed }}
            </div>
        @else
            {{ $bleed }}
        @endif
    @endisset
</section>
