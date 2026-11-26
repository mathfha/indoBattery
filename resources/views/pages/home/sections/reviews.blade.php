<x-section id="ulasan" class="reviews-panel" bg="accent" aria-labelledby="reviews-heading">
    <div class="ribbon-copy">
        <h2 id="reviews-heading">Kata pelanggan</h2>
        <p>{{ $site['home']['review_description'] }}</p>
        <a class="action-button action-button--dark" href="{{ route('reviews') }}">Baca ulasan</a>
    </div>
</x-section>
