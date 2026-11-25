function setupMobileMenu() {
    const dialog = document.querySelector('[data-mobile-menu]');
    const openButton = document.querySelector('[data-mobile-menu-open]');

    if (!(dialog instanceof HTMLDialogElement) || !(openButton instanceof HTMLButtonElement)) {
        return;
    }

    const closeButton = dialog.querySelector('[data-mobile-menu-close]');

    const restoreMenuTrigger = () => {
        openButton.setAttribute('aria-expanded', 'false');
        openButton.focus();
    };
    const closeMenu = () => {
        if (dialog.open) {
            dialog.close();
        }

        restoreMenuTrigger();
    };

    openButton.addEventListener('click', () => {
        dialog.showModal();
        openButton.setAttribute('aria-expanded', 'true');
    });
    closeButton?.addEventListener('click', closeMenu);
    dialog.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        event.preventDefault();
        closeMenu();
    });
    dialog.addEventListener('close', restoreMenuTrigger);

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            closeMenu();
        }
    });

    dialog.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });
}

setupMobileMenu();
