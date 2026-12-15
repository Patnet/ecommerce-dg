document.querySelectorAll('.customer-auth-password-toggle').forEach((toggle) => {
    const password = document.getElementById(toggle.getAttribute('aria-controls'));
    const icon = toggle.querySelector('i');
    if (!password || !icon) return;
    const showLabel = toggle.getAttribute('aria-label');
    toggle.hidden = false;
    toggle.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !show);
        icon.classList.toggle('fa-eye-slash', show);
        toggle.setAttribute('aria-label', show ? toggle.dataset.hideLabel : showLabel);
    });
});
