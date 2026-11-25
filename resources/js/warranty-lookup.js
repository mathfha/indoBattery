function setupWarrantyLookup() {
    const form = document.querySelector('[data-warranty-form]');
    const submitButton = form?.querySelector('[data-warranty-submit]');

    if (!(form instanceof HTMLFormElement) || !(submitButton instanceof HTMLButtonElement)) {
        return;
    }

    form.addEventListener('submit', () => {
        submitButton.disabled = true;
        submitButton.textContent = 'Mencari...';
        form.setAttribute('aria-busy', 'true');
    });
}

setupWarrantyLookup();
