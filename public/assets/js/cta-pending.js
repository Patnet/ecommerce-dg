(() => {
    const active = new Map();

    function start(button) {
        if (!button || active.has(button)) return () => {};

        const dots = document.createElement('span');
        dots.className = 'cta-pending-dots';
        dots.setAttribute('aria-hidden', 'true');
        dots.style.color = getComputedStyle(button).color;
        for (let index = 0; index < 3; index++) dots.append(document.createElement('span'));

        const oldBusy = button.getAttribute('aria-busy');
        button.append(dots);
        button.classList.add('cta-is-pending');
        button.setAttribute('aria-busy', 'true');

        const stop = () => {
            dots.remove();
            button.classList.remove('cta-is-pending');
            if (oldBusy === null) button.removeAttribute('aria-busy');
            else button.setAttribute('aria-busy', oldBusy);
            active.delete(button);
        };
        active.set(button, stop);
        return stop;
    }

    window.ctaPending = { start, has: button => active.has(button) };

    window.addEventListener('submit', event => {
        if (event.defaultPrevented) return;
        const button = event.submitter || event.target.querySelector('button[type="submit"]');
        if (button?.formTarget === '_blank') return;
        if (active.has(button)) event.preventDefault();
        else start(button);
    });

    window.addEventListener('pageshow', () => active.forEach(stop => stop()));
})();
