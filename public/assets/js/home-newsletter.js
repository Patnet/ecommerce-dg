(() => {
    const dialog = document.getElementById('home-newsletter');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const key = 'dg-home-newsletter-seen';
    const hasSeen = () => {
        try {
            return localStorage.getItem(key) === '1';
        } catch {
            return false;
        }
    };

    dialog.querySelector('[data-newsletter-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });

    const initialScroll = window.scrollY;
    const onScroll = () => {
        if (document.documentElement.dataset.cookieChoice !== 'newsletter' || hasSeen()) return;
        if (window.scrollY - initialScroll < 320 || document.querySelector('.modal.show, dialog[open]')) return;

        dialog.showModal();
        window.removeEventListener('scroll', onScroll);
        try {
            localStorage.setItem(key, '1');
        } catch {
            // The scroll listener still limits the dialog to one display on this page.
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
})();
