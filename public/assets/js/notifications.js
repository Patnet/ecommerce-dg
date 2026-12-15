(function () {
    const closeLabel = document.documentElement.lang.startsWith('fr') ? 'Fermer la notification' : 'Dismiss notification';
    let stack;

    function showToast(message, type) {
        if (!message) return;
        const isError = type === 'error';
        if (!stack) {
            stack = document.createElement('div');
            stack.className = 'site-toast-stack';
            document.body.append(stack);
        }

        const toast = document.createElement('div');
        toast.className = 'site-toast';
        toast.dataset.type = isError ? 'error' : 'success';

        const status = document.createElement('div');
        status.setAttribute('role', isError ? 'alert' : 'status');
        const icon = document.createElement('i');
        icon.className = isError ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
        icon.setAttribute('aria-hidden', 'true');
        const text = document.createElement('span');
        status.append(icon, text);

        const close = document.createElement('button');
        close.type = 'button';
        close.setAttribute('aria-label', closeLabel);
        close.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';
        toast.append(status, close);
        stack.append(toast);
        requestAnimationFrame(() => { text.textContent = message; });

        let timer;
        const remove = () => {
            clearTimeout(timer);
            toast.remove();
        };
        const schedule = () => {
            clearTimeout(timer);
            if (!toast.matches(':hover, :focus-within')) timer = setTimeout(remove, isError ? 9000 : 6000);
        };
        toast.addEventListener('mouseenter', () => clearTimeout(timer));
        toast.addEventListener('mouseleave', schedule);
        toast.addEventListener('focusin', () => clearTimeout(timer));
        toast.addEventListener('focusout', () => requestAnimationFrame(schedule));
        close.addEventListener('click', remove);
        schedule();
    }

    window.showToast = showToast;
    document.addEventListener('DOMContentLoaded', () => {
        const messages = new Set();
        document.querySelectorAll('[data-site-toast], .admin-notice:is([role="status"], [role="alert"])').forEach((notice) => {
            const message = notice.textContent.trim();
            if (!message || notice.hidden) return;
            if (!messages.has(message)) {
                showToast(message, notice.getAttribute('role') === 'alert' ? 'error' : 'success');
                messages.add(message);
            }
            notice.hidden = true;
        });
    });
})();
