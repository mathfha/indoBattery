function setupNavbarScroll() {
    const header = document.querySelector('[data-site-header].site-header--overlay');
    if (!(header instanceof HTMLElement)) {
        return;
    }

    const syncState = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 24);
    };

    syncState();
    window.addEventListener('scroll', syncState, { passive: true });
}

setupNavbarScroll();
