function setupReviewFilter() {
    const root = document.querySelector('[data-review-list]');
    if (!root) {
        return;
    }

    const buttons = [...root.querySelectorAll('[data-review-filter]')];
    const cards = [...root.querySelectorAll('[data-review-card]')];
    const emptyState = root.querySelector('[data-review-filter-empty]');

    if (buttons.length === 0 || cards.length === 0) {
        return;
    }

    const applyFilter = (category) => {
        let visibleCount = 0;

        cards.forEach((card) => {
            const match = category === 'semua' || card.dataset.reviewCategory === category;
            card.classList.toggle('hidden', !match);
            if (match) {
                visibleCount += 1;
            }
        });

        buttons.forEach((button) => {
            const isActive = button.dataset.reviewFilter === category;
            button.classList.toggle('is-active', isActive);
            if (isActive) {
                button.setAttribute('aria-current', 'true');
            } else {
                button.removeAttribute('aria-current');
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    };

    buttons.forEach((button) => {
        button.addEventListener('click', (event) => {
            const category = button.dataset.reviewFilter || 'semua';
            event.preventDefault();
            applyFilter(category);

            const targetUrl = new URL(window.location.href);
            if (category === 'semua') {
                targetUrl.searchParams.delete('kategori');
            } else {
                targetUrl.searchParams.set('kategori', category);
            }
            window.history.replaceState({}, '', targetUrl);
        });
    });
}

setupReviewFilter();
