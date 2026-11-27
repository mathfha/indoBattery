@php
    $homeReviews = array_slice(\App\Models\Review::publishedForDisplay(), 0, 3);
@endphp

<x-section id="ulasan" class="reviews-panel" bg="accent" aria-labelledby="reviews-heading">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div class="ribbon-copy">
            <h2 id="reviews-heading">Kata pelanggan</h2>
            <p>{{ $site['home']['review_description'] }}</p>
        </div>
        <a class="action-button action-button--dark shrink-0" href="{{ route('reviews') }}">Lihat semua ulasan</a>
    </div>

    @if ($homeReviews !== [])
        <div class="mt-7 grid gap-4 md:grid-cols-3">
            @foreach ($homeReviews as $review)
                <x-review-card :review="$review" />
            @endforeach
        </div>
    @endif
</x-section>
