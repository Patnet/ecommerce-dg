(() => {
    const productForm = document.getElementById('add-to-cart-form');
    const productReturnKey = 'product-auth-return';
    const currentUrl = () => window.location.pathname + window.location.search + window.location.hash;

    if (productForm) {
        window.addEventListener('load', () => {
            let state;
            try {
                state = JSON.parse(sessionStorage.getItem(productReturnKey));
                sessionStorage.removeItem(productReturnKey);
            } catch {
                return;
            }

            if (state?.url !== currentUrl()) return;

            const variant = Array.from(productForm.elements).find(input =>
                input.name === 'variant_id' && input.value === state.variant && !input.disabled
            );
            if (variant) variant.checked = true;
            productForm.elements.qty.value = state.quantity;

            window.requestAnimationFrame(() => {
                const top = window.scrollY + productForm.getBoundingClientRect().top - state.offset;
                window.scrollTo({ top, behavior: 'instant' });
            });
        }, { once: true });
    }

    const modal = document.getElementById('shopLogin');
    if (!modal) return;

    const title = document.getElementById('shopLoginTitle');
    const forms = [...modal.querySelectorAll('[data-auth-panel]')];
    let pendingAction;
    let productReturn;
    let submitting = false;

    function selectPanel(panel) {
        const form = forms.find(form => form.dataset.authPanel === panel);
        for (const other of forms) {
            other.hidden = other !== form;
            other.querySelector('[role="alert"]').hidden = true;
        }
        title.textContent = panel === 'register' ? title.dataset.registerTitle : title.dataset.loginTitle;
        return form;
    }

    modal.addEventListener('show.bs.modal', event => {
        pendingAction = event.relatedTarget;
        if (productForm) {
            const values = new FormData(productForm);
            productReturn = {
                url: currentUrl(),
                variant: values.get('variant_id'),
                quantity: values.get('qty'),
                offset: productForm.getBoundingClientRect().top
            };
        }
        selectPanel('login');
    });
    modal.addEventListener('shown.bs.modal', () => forms[0].elements.email.focus());
    modal.addEventListener('hidden.bs.modal', () => {
        pendingAction?.focus();
        pendingAction = null;
        productReturn = null;
        for (const form of forms) form.elements.password.value = '';
    });
    modal.addEventListener('click', event => {
        const button = event.target.closest('[data-auth-switch]');
        if (!button || submitting) return;
        selectPanel(button.dataset.authSwitch).querySelector('input:not([type="hidden"])').focus();
    });

    modal.addEventListener('submit', async event => {
        const form = event.target;
        if (!form.matches('[data-auth-panel]')) return;

        event.preventDefault();
        const action = pendingAction;
        const returnState = productReturn;
        if (!action || submitting) return;

        const submit = form.querySelector('button[type="submit"]');
        const alert = form.querySelector('[role="alert"]');
        const stop = window.ctaPending?.start(submit);
        submitting = submit.disabled = true;
        alert.hidden = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (!response.ok || !data.success) {
                alert.textContent = data.message || form.dataset.error;
                alert.hidden = false;
                return;
            }

            if (returnState && (action.form || action !== pendingAction)) {
                try {
                    sessionStorage.setItem(productReturnKey, JSON.stringify(returnState));
                } catch {
                    // The form redirect still works when browser storage is unavailable.
                }
            }

            if (action !== pendingAction) {
                window.location.reload();
            } else if (action.form) {
                if (action.hasAttribute('data-save-wishlist')) {
                    const desired = document.createElement('input');
                    desired.type = 'hidden';
                    desired.name = 'wishlisted';
                    desired.value = '1';
                    action.form.append(desired);
                }
                action.form.elements.redirect.value = currentUrl();
                action.form.submit();
            } else {
                window.location.assign(action.href);
            }
        } catch {
            if (action === pendingAction) {
                alert.textContent = form.dataset.error;
                alert.hidden = false;
            }
        } finally {
            submitting = submit.disabled = false;
            stop?.();
        }
    });
})();
