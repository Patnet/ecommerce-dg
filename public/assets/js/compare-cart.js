document.querySelectorAll('.product-comparison-variant details').forEach(picker => {
    const summary = picker.querySelector('summary');

    picker.addEventListener('change', event => {
        const option = event.target.closest('label');
        summary.querySelector('[data-variant-name]').textContent = option.querySelector('[data-variant-name]').textContent;
        summary.querySelector('[data-variant-price]').textContent = option.querySelector('[data-variant-price]').textContent;
    });

    picker.addEventListener('click', event => {
        if (event.target.matches('input:enabled')) {
            picker.open = false;
            summary.focus();
        }
    });

    picker.addEventListener('keydown', event => {
        if (event.key === 'Escape' && picker.open) {
            event.stopPropagation();
            picker.open = false;
            summary.focus();
        }
    });

    document.addEventListener('click', event => {
        if (!picker.contains(event.target)) picker.open = false;
    });
});

(() => {
    const modal = document.getElementById('compareCartConfirmation');
    if (!modal || !window.bootstrap) return;

    const product = modal.querySelector('[data-confirmation-product]');
    const variant = modal.querySelector('[data-confirmation-variant]');
    const dialog = bootstrap.Modal.getOrCreateInstance(modal);
    let addButton;

    document.addEventListener('compare:cart-added', event => {
        event.preventDefault();
        product.textContent = event.detail.name;
        variant.textContent = event.detail.variant;
        addButton = event.target.querySelector('button[type="submit"]');
        dialog.show();
    });

    modal.addEventListener('hidden.bs.modal', () => addButton?.focus());
    if (modal.hasAttribute('data-show-on-load')) {
        dialog.show();
    }
})();
