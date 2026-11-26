function initPhotoStrip(root) {
    const track = root.querySelector('[data-strip-track]');
    const prevButton = root.querySelector('[data-strip-prev]');
    const nextButton = root.querySelector('[data-strip-next]');

    if (!track) {
        return;
    }

    const updateControls = () => {
        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
        if (prevButton) {
            prevButton.disabled = track.scrollLeft <= 2;
        }
        if (nextButton) {
            nextButton.disabled = track.scrollLeft >= maxScroll - 2;
        }
    };

    const getStep = () => Math.max(240, Math.round(track.clientWidth * 0.72));

    prevButton?.addEventListener('click', () => {
        track.scrollBy({ left: -getStep(), behavior: 'smooth' });
    });

    nextButton?.addEventListener('click', () => {
        track.scrollBy({ left: getStep(), behavior: 'smooth' });
    });

    let isDragging = false;
    let startX = 0;
    let startScrollLeft = 0;

    track.addEventListener('pointerdown', (event) => {
        if (event.pointerType !== 'mouse' || event.button !== 0) {
            return;
        }

        isDragging = true;
        startX = event.clientX;
        startScrollLeft = track.scrollLeft;
        track.classList.add('is-dragging');
        track.setPointerCapture(event.pointerId);
    });

    track.addEventListener('pointermove', (event) => {
        if (!isDragging) {
            return;
        }

        track.scrollLeft = startScrollLeft - (event.clientX - startX);
    });

    const stopDragging = (event) => {
        if (!isDragging) {
            return;
        }

        isDragging = false;
        track.classList.remove('is-dragging');

        if (event.pointerId !== undefined && track.hasPointerCapture(event.pointerId)) {
            track.releasePointerCapture(event.pointerId);
        }
    };

    track.addEventListener('pointerup', stopDragging);
    track.addEventListener('pointercancel', stopDragging);
    track.addEventListener('dragstart', (event) => event.preventDefault());
    track.addEventListener('scroll', updateControls, { passive: true });
    window.addEventListener('resize', updateControls, { passive: true });

    updateControls();
}

document.querySelectorAll('[data-photo-strip]').forEach(initPhotoStrip);
