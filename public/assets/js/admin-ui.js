(() => {
    const shell = document.querySelector('.admin-shell');
    const collapseButton = document.querySelector('[data-admin-sidebar-collapse]');
    if (shell && collapseButton) {
        const desktop = matchMedia('(min-width: 681px)');
        function updateSidebar() {
            const collapsed = desktop.matches && localStorage.getItem('admin-sidebar-collapsed') === '1';
            shell.classList.toggle('is-sidebar-collapsed', collapsed);
            collapseButton.setAttribute('aria-expanded', String(!collapsed));
            collapseButton.title = collapsed ? 'Déployer le menu' : 'Réduire le menu';
            collapseButton.setAttribute('aria-label', collapseButton.title);
        }
        desktop.addEventListener('change', updateSidebar);
        updateSidebar();
        collapseButton.addEventListener('click', () => {
            shell.classList.add('sidebar-motion');
            localStorage.setItem('admin-sidebar-collapsed', shell.classList.contains('is-sidebar-collapsed') ? '0' : '1');
            updateSidebar();
        });

        const tooltip = document.createElement('div');
        tooltip.className = 'admin-sidebar-tooltip';
        tooltip.setAttribute('role', 'tooltip');
        document.body.append(tooltip);
        let tooltipTarget = null;
        const hideTooltip = () => {
            tooltip.classList.remove('is-visible');
            tooltipTarget = null;
        };
        for (const link of document.querySelectorAll('.admin-sidebar nav a')) {
            const show = () => {
                if (!shell.classList.contains('is-sidebar-collapsed')) return;
                const label = link.getAttribute('aria-label') || link.dataset.tooltip;
                if (!label) return;
                tooltipTarget = link;
                tooltip.textContent = label;
                const rect = link.getBoundingClientRect();
                tooltip.style.left = rect.right + 14 + 'px';
                tooltip.style.top = rect.top + rect.height / 2 + 'px';
                tooltip.classList.add('is-visible');
            };
            link.addEventListener('mouseenter', show);
            link.addEventListener('focus', show);
            link.addEventListener('mouseleave', hideTooltip);
            link.addEventListener('blur', hideTooltip);
        }
        document.addEventListener('scroll', () => { if (tooltipTarget) hideTooltip(); }, true);
    }

    const searchInput = document.querySelector('[data-admin-search-input]');
    if (searchInput) {
        document.addEventListener('keydown', (event) => {
            if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });
    }

    const menuToggle = document.querySelector('[data-admin-menu-toggle]');
    if (menuToggle) {
        menuToggle.hidden = false;
        menuToggle.addEventListener('click', () => {
            const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!expanded));
        });
    }

    document.addEventListener('click', (event) => {
        const open = event.target.closest('[data-admin-dialog]');
        if (open) {
            const dialog = document.getElementById(open.dataset.adminDialog);
            if (dialog && open.dataset.restoreFile) {
                dialog.querySelector('[name="file"]').value = open.dataset.restoreFile;
                dialog.querySelector('[data-restore-name]').textContent = open.dataset.restoreFile;
            }
            dialog?.showModal();
        }
        const close = event.target.closest('[data-admin-dismiss]');
        if (close) close.closest('dialog')?.close();
    });
    const popovers = document.querySelectorAll('[data-admin-popover]');
    document.addEventListener('click', (event) => {
        for (const popover of popovers) {
            if (popover.open && !popover.contains(event.target)) popover.open = false;
        }
    });
    for (const popover of popovers) {
        popover.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || !popover.open) return;
            event.preventDefault();
            popover.open = false;
            popover.querySelector('summary').focus();
        });
    }
    document.querySelector('dialog[data-reopen]')?.showModal();

    const pricing = document.querySelector('[data-smart-pricing]');
    if (pricing) {
        const cost = pricing.querySelector('[name="purchase_cost"]');
        const margin = pricing.querySelector('[name="target_margin"]');
        const result = pricing.querySelector('[data-price-suggestion]');
        const apply = pricing.querySelector('[data-apply-price]');
        const price = pricing.closest('form').querySelector('[name="price"]');
        const format = new Intl.NumberFormat('en-GB', { style: 'currency', currency: 'GBP' });
        const hundredths = (value) => {
            const [whole, fraction = ''] = value.split(/[.,]/);
            return Number(whole) * 100 + Number(fraction.padEnd(2, '0'));
        };
        let suggested = 0;
        const update = () => {
            suggested = 0;
            const costValue = cost.value.trim();
            const marginValue = margin.value.trim();
            let message = 'Renseignez le coût et la marge pour obtenir un prix.';
            if (costValue && marginValue) {
                if (/^\d{1,7}(?:[.,]\d{1,2})?$/.test(costValue) && /^\d{1,2}(?:[.,]\d{1,2})?$/.test(marginValue)) {
                    suggested = Math.ceil(hundredths(costValue) * 10000 / (10000 - hundredths(marginValue)));
                    message = suggested > 0 && suggested <= 999999999
                        ? 'Prix normal conseillé · ' + format.format(suggested / 100)
                        : 'Le prix calculé est hors de la plage de vente.';
                } else {
                    message = 'Vérifiez le montant et indiquez une marge comprise entre 0 et 99,99 %.';
                }
            }
            result.textContent = message;
            apply.disabled = suggested <= 0 || suggested > 999999999;
        };
        pricing.addEventListener('input', update);
        apply.addEventListener('click', () => {
            if (!apply.disabled) price.value = (suggested / 100).toFixed(2);
        });
        update();
    }

    const title = document.querySelector('[data-product-name]');
    const slug = document.querySelector('[data-product-slug][data-generate]');
    if (title && slug) {
        let manual = slug.value !== '';
        slug.addEventListener('input', () => { manual = slug.value !== ''; });
        title.addEventListener('input', () => {
            if (manual) return;
            slug.value = title.value.normalize('NFKD').replace(/\p{M}/gu, '').toLowerCase()
                .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 190).replace(/-$/, '');
        });
    }

    const photo = document.querySelector('[data-admin-photo]');
    const preview = document.querySelector('[data-photo-preview]');
    if (photo && preview) {
        let url;
        photo.addEventListener('change', () => {
            if (url) URL.revokeObjectURL(url);
            const file = photo.files[0];
            preview.hidden = !file;
            if (file) {
                url = URL.createObjectURL(file);
                preview.src = url;
            } else {
                preview.removeAttribute('src');
            }
        });
    }
})();

const homeOrder = document.querySelector('[data-home-order]');
if (homeOrder) {
    const updateMoveButtons = () => {
        [...homeOrder.children].forEach((row, index, rows) => {
            row.querySelector('[data-home-move="up"]').disabled = index === 0;
            row.querySelector('[data-home-move="down"]').disabled = index === rows.length - 1;
        });
    };
    homeOrder.addEventListener('click', (event) => {
        const button = event.target.closest('[data-home-move]');
        if (!button) return;
        const row = button.closest('li');
        if (button.dataset.homeMove === 'up' && row.previousElementSibling) {
            row.previousElementSibling.before(row);
        }
        if (button.dataset.homeMove === 'down' && row.nextElementSibling) {
            row.nextElementSibling.after(row);
        }
        updateMoveButtons();
    });
    updateMoveButtons();
}
document.querySelectorAll('[data-home-visual]').forEach((select) => {
    const preview = select.closest('.admin-home-visual').querySelector('[data-home-visual-preview]');
    select.addEventListener('change', () => {
        preview.hidden = select.value === '';
        if (select.value) preview.src = select.value;
        else preview.removeAttribute('src');
    });
});

const navigationEditor = document.querySelector('[data-navigation-editor]');
if (navigationEditor) {
    const list = navigationEditor.querySelector('[data-navigation-list]');
    const template = navigationEditor.querySelector('[data-navigation-template]');
    const add = navigationEditor.querySelector('[data-navigation-add]');
    const refresh = () => {
        add.disabled = list.children.length >= 30;
        [...list.children].forEach((row, index, rows) => {
            row.querySelector('[data-navigation-action="up"]').disabled = index === 0;
            row.querySelector('[data-navigation-action="down"]').disabled = index === rows.length - 1;
        });
    };
    add.addEventListener('click', () => {
        list.append(template.content.cloneNode(true));
        list.lastElementChild.querySelector('input').focus();
        refresh();
    });
    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-navigation-action]');
        if (!button) return;
        const row = button.closest('[data-navigation-row]');
        if (button.dataset.navigationAction === 'up') row.previousElementSibling?.before(row);
        if (button.dataset.navigationAction === 'down') row.nextElementSibling?.after(row);
        if (button.dataset.navigationAction === 'remove') {
            const next = row.nextElementSibling || row.previousElementSibling;
            row.remove();
            (next?.querySelector('input') || add).focus();
        }
        refresh();
    });
    refresh();
}

const stockForm = document.querySelector('[data-admin-stock]');
if (stockForm) {
    const variant = stockForm.elements.namedItem('id');
    const operation = stockForm.elements.namedItem('stock_action');
    const quantity = stockForm.elements.namedItem('quantity');
    const label = stockForm.querySelector('[data-stock-quantity-label]');
    const preview = stockForm.closest('[data-admin-stock-layout]').querySelector('[data-stock-preview]');
    const current = preview.querySelector('[data-stock-current]');
    const next = preview.querySelector('[data-stock-next]');
    const picker = stockForm.querySelector('[data-stock-picker]');
    const trigger = picker.querySelector('summary');
    const choice = picker.querySelector('[data-stock-choice]');
    const search = picker.querySelector('input[type="search"]');
    const results = picker.querySelector('[data-stock-results]');
    const noResults = picker.querySelector('[data-stock-no-results]');
    const normalise = (value) => value.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase();
    const buttons = Array.from(variant.options).filter((option) => option.value !== '').map((option) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = option.textContent.trim();
        button.value = option.value;
        return button;
    });
    results.append(...buttons);
    picker.hidden = false;
    variant.hidden = true;
    preview.hidden = false;

    const filterStock = () => {
        const terms = normalise(search.value.trim()).split(/\s+/);
        for (const button of buttons) {
            const label = normalise(button.textContent);
            button.hidden = !terms.every((term) => label.includes(term));
        }
        noResults.hidden = buttons.some((button) => !button.hidden);
    };
    const openPicker = () => {
        search.value = '';
        filterStock();
        search.focus();
    };
    picker.addEventListener('toggle', () => {
        if (picker.open) openPicker();
    });
    picker.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        event.preventDefault();
        picker.open = false;
        trigger.focus();
    });
    document.addEventListener('click', (event) => {
        if (picker.open && !picker.contains(event.target)) picker.open = false;
    });
    picker.addEventListener('focusout', (event) => {
        if (event.relatedTarget && !picker.contains(event.relatedTarget)) picker.open = false;
    });
    search.addEventListener('input', filterStock);
    search.addEventListener('keydown', (event) => {
        if (!['ArrowDown', 'Enter'].includes(event.key)) return;
        event.preventDefault();
        const first = buttons.find((button) => !button.hidden);
        if (event.key === 'Enter') first?.click();
        else first?.focus();
    });
    results.addEventListener('click', (event) => {
        const button = event.target.closest('button');
        if (!button) return;
        variant.value = button.value;
        variant.dispatchEvent(new Event('change', { bubbles: true }));
        picker.open = false;
        trigger.focus();
    });
    variant.addEventListener('invalid', (event) => {
        event.preventDefault();
        if (picker.open) search.focus();
        else picker.open = true;
    });

    const updateStock = () => {
        const correction = operation.value === 'set';
        label.textContent = correction ? 'Stock total relevé' : 'Quantité reçue';
        quantity.min = correction ? '0' : '1';
        const stock = variant.selectedOptions[0]?.dataset.stock;
        choice.textContent = variant.selectedOptions[0]?.textContent.trim() || 'Choisir une variante';
        for (const button of buttons) button.setAttribute('aria-pressed', String(button.value === variant.value));
        current.textContent = stock ?? '—';
        const valid = stock !== undefined && quantity.value !== '' && quantity.validity.valid;
        next.textContent = valid ? String((correction ? 0 : Number(stock)) + quantity.valueAsNumber) : '—';
    };

    stockForm.addEventListener('input', updateStock);
    stockForm.addEventListener('change', updateStock);
    updateStock();
}


const salesLine = document.querySelector('[data-sales-line]');
if (salesLine) {
    const amounts = JSON.parse(salesLine.dataset.salesLine);
    const peak = Math.max(1, ...amounts);
    const drawSales = () => {
        const { width, height } = salesLine.getBoundingClientRect();
        const scale = window.devicePixelRatio || 1;
        salesLine.width = Math.round(width * scale);
        salesLine.height = Math.round(height * scale);
        const context = salesLine.getContext('2d');
        if (!context || width === 0) return;
        context.scale(scale, scale);
        const padding = 12;
        const steps = 4;
        const baseline = height - padding;
        context.strokeStyle = '#e8dfd3';
        for (let step = 0; step <= steps; step++) {
            const y = padding + (height - padding * 2) * step / steps;
            context.beginPath();
            context.moveTo(0, y);
            context.lineTo(width, y);
            context.stroke();
        }
        const points = amounts.map((amount, index) => [
            width * (index + 0.5) / amounts.length,
            baseline - (height - padding * 2) * amount / peak,
        ]);
        context.beginPath();
        context.moveTo(points[0][0], baseline);
        points.forEach(([x, y]) => context.lineTo(x, y));
        context.lineTo(points.at(-1)[0], baseline);
        context.fillStyle = '#f2e7d5';
        context.fill();
        context.beginPath();
        points.forEach(([x, y], index) => index ? context.lineTo(x, y) : context.moveTo(x, y));
        context.strokeStyle = '#8a623b';
        context.lineWidth = 2;
        context.stroke();
        context.fillStyle = '#8a623b';
        points.forEach(([x, y]) => {
            context.beginPath();
            context.arc(x, y, 3, 0, 2 * Math.PI);
            context.fill();
        });
    };
    new ResizeObserver(drawSales).observe(salesLine);
}

const settingsTabs = document.querySelectorAll('.settings-shortcuts a');
if (settingsTabs.length) {
    const updateSettingsTab = () => {
        const panelId = /^#(?:reglages-integrations|integration-)/.test(window.location.hash)
            ? 'reglages-integrations'
            : 'reglages-boutique';
        settingsTabs.forEach((tab) => {
            const panel = document.querySelector(tab.hash);
            const active = panel.id === panelId;
            panel.hidden = !active;
            if (active) tab.setAttribute('aria-current', 'true');
            else tab.removeAttribute('aria-current');
        });
    };
    updateSettingsTab();
    window.addEventListener('hashchange', updateSettingsTab);
}

const topbar = document.querySelector('.admin-topbar');
if (topbar) {
    const updateScrolled = () => topbar.classList.toggle('is-scrolled', window.scrollY > 4);
    updateScrolled();
    window.addEventListener('scroll', updateScrolled, { passive: true });
}
