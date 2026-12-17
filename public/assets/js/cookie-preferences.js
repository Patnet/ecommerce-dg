(() => {
    const panel = document.getElementById('dg-cookie-panel');
    if (!panel) return;

    const key = 'dg-storage-choice';
    let choice = null;
    try {
        choice = localStorage.getItem(key);
    } catch {
        // A disabled store is treated as no saved preference.
    }
    const show = () => {
        panel.hidden = false;
        panel.querySelector('button').focus({ preventScroll: true });
    };
    document.documentElement.dataset.cookieChoice = choice || '';
    panel.hidden = Boolean(choice);
    if (choice) {
        document.dispatchEvent(new CustomEvent('dg:cookie-choice', { detail: { choice } }));
    }

    let opener;
    document.querySelectorAll('[data-cookie-preferences]').forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => {
            opener = button;
            show();
        });
    });
    panel.querySelectorAll('[data-cookie-choice]').forEach((button) => {
        button.addEventListener('click', () => {
            choice = button.dataset.cookieChoice;
            try {
                localStorage.setItem(key, choice);
                if (choice === 'essential') localStorage.removeItem('dg-home-newsletter-seen');
            } catch {
                // The choice can still be applied to this visit.
            }
            document.documentElement.dataset.cookieChoice = choice;
            document.dispatchEvent(new CustomEvent('dg:cookie-choice', { detail: { choice } }));
            panel.hidden = true;
            opener?.focus();
        });
    });
})();
