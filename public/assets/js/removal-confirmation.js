(() => {
    const dialog = document.getElementById('removal-confirmation');
    if (!dialog) return;

    const messages = {
        cart: ['Retirer cet article du panier ?', 'Remove this item from your basket?'],
        clearCart: ['Vider le panier ? Tous les articles seront retirés.', 'Clear your basket? All items will be removed.'],
        wishlist: ['Retirer cet article de votre liste d’envies ?', 'Remove this item from your wishlist?'],
        navigation: ['Retirer ce lien ? La modification sera publiée lorsque vous enregistrerez la navigation.', 'Remove this link? The change will go live when you save the navigation.'],
        revoke: ['Révoquer cet accès ? Cette personne ne pourra plus se connecter à l’administration.', 'Revoke access? This person will no longer be able to sign in to the admin.'],
        question: ['Retirer cette réponse de la fiche produit ? Elle restera disponible dans l’administration.', 'Hide this answer from the product page? It will still be available in the admin.'],
        comparison: ['Retirer cet article du comparatif ?', 'Remove this item from the comparison?'],
        clearComparison: ['Vider la sélection du comparatif ?', 'Clear the comparison selection?'],
        category: ['Supprimer cette catégorie ? Elle doit déjà être vide de tout produit.', 'Delete this category? It must already have no products in it.'],
    };

    let pendingAction;
    let approvedControl;

    function requireConfirmation(event, control, key, action) {
        if (approvedControl === control) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        if (dialog.open) return;

        const language = document.documentElement.lang.startsWith('fr') ? 0 : 1;
        dialog.querySelector('#removal-message').textContent = messages[key][language];
        pendingAction = () => {
            if (!control.isConnected) return;
            approvedControl = control;
            try {
                action();
            } finally {
                approvedControl = null;
            }
        };
        dialog.showModal();
    }

    dialog.querySelector('.removal-cancel').addEventListener('click', () => dialog.close());
    dialog.querySelector('.removal-confirm').addEventListener('click', () => {
        const action = pendingAction;
        pendingAction = null;
        dialog.close();
        action?.();
    });
    dialog.addEventListener('cancel', () => { pendingAction = null; });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        const button = event.submitter || form.querySelector('button[type="submit"]');
        let key = button?.dataset.confirmRemoval;

        if (form.matches('.js-ajax-cart-remove')) key = 'cart';
        if (form.matches('.js-ajax-cart-clear')) key = 'clearCart';
        if (form.matches('.js-ajax-wishlist-remove-row') ||
            (form.matches('.js-ajax-wishlist') && button?.matches('.active, [aria-pressed="true"]'))) {
            key = 'wishlist';
        }

        if (key) requireConfirmation(event, button || form, key, () => form.requestSubmit(button || undefined));
    }, true);

    document.addEventListener('click', (event) => {
        const button = event.target.closest('button');
        if (!button || button.type !== 'button') return;
        const key = button.matches('.shop-compare-toggle[aria-pressed="true"]')
            ? 'comparison'
            : button.dataset.confirmRemoval;
        if (key) requireConfirmation(event, button, key, () => button.click());
    }, true);
})();
