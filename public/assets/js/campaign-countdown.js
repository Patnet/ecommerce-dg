document.querySelectorAll('[data-campaign-deadline]').forEach((clock) => {
    const end = Date.parse(clock.dataset.campaignDeadline);
    if (!Number.isFinite(end)) return;

    const units = { days: 86400, hours: 3600, minutes: 60, seconds: 1 };
    const fields = Object.entries(units).map(([name, seconds]) => [
        clock.querySelector('[data-countdown-unit="' + name + '"]'), seconds,
    ]);
    const update = () => {
        let remaining = Math.max(0, Math.ceil((end - Date.now()) / 1000));
        for (const [field, seconds] of fields) {
            if (field) field.textContent = String(Math.floor(remaining / seconds)).padStart(2, '0');
            remaining %= seconds;
        }
        if (Date.now() < end) window.setTimeout(update, 1000);
    };
    update();
});
