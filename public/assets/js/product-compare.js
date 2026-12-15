(() => {
    const dock = document.querySelector('.shop-compare-dock');
    if (dock) {
        const storageKey = 'dg-compare-products';
        const results = document.querySelector('.page-products');
        const open = dock.querySelector('.shop-compare-open');
        const count = dock.querySelector('.shop-compare-count');
        const names = dock.querySelector('.shop-compare-names');
        let selection = [];
        try {
            const saved = JSON.parse(sessionStorage.getItem(storageKey));
            if (Array.isArray(saved)) {
                selection = saved.filter(item => item && typeof item.slug === 'string' && typeof item.name === 'string').slice(0, 2);
            }
        } catch {
            // Comparison still works when storage is disabled.
        }

        function renderSelection() {
            const selectedSlugs = new Set(selection.map(item => item.slug));
            results.querySelectorAll('.shop-compare-toggle').forEach(button => {
                button.setAttribute('aria-pressed', String(selectedSlugs.has(button.dataset.compareSlug)));
            });
            dock.hidden = selection.length === 0;
            count.textContent = selection.length + ' / 2';
            names.textContent = selection.map(item => item.name).join(' · ');
            open.hidden = selection.length !== 2;
            if (selection.length === 2) {
                const url = new URL(dock.dataset.compareUrl, location.href);
                url.searchParams.set('article', selection[0].slug);
                url.searchParams.set('avec', selection[1].slug);
                open.href = url.href;
            }
        }

        function updateSelection() {
            try {
                sessionStorage.setItem(storageKey, JSON.stringify(selection));
            } catch {
                // Storage is optional.
            }
            renderSelection();
        }

        results.addEventListener('click', event => {
            const button = event.target.closest('.shop-compare-toggle');
            if (!button) return;

            const { compareSlug: slug, compareName: name } = button.dataset;
            if (selection.some(item => item.slug === slug)) {
                selection = selection.filter(item => item.slug !== slug);
            } else {
                selection = [...selection.slice(-1), { slug, name }];
            }
            updateSelection();
        });

        dock.querySelector('.shop-compare-clear').addEventListener('click', () => {
            selection = [];
            updateSelection();
        });

        new MutationObserver(renderSelection).observe(results, { childList: true, subtree: true });
        renderSelection();
    }

    const modal = document.getElementById('productCompare');
    if (!modal) return;

    const form = modal.querySelector('form');
    const anchor = form.querySelector('[data-compare-anchor]');
    const anchorName = form.querySelector('[data-compare-anchor-name]');
    const radios = [...form.querySelectorAll('input[type="radio"]')];
    const field = modal.querySelector('#compare-search');
    const choices = [...modal.querySelectorAll('.product-compare-choice')];
    const empty = modal.querySelector('.product-compare-empty');
    const submit = modal.querySelector('button[type="submit"]');
    const normalize = value => value.toLocaleLowerCase().normalize('NFD').replace(/\p{M}/gu, '');

    function updateChoices() {
        const query = normalize(field.value.trim());
        let shown = 0;
        choices.forEach(choice => {
            choice.hidden = !normalize(choice.querySelector('.compare-choice-name').textContent).includes(query);
            if (!choice.hidden) shown++;
        });
        empty.hidden = shown !== 0;
    }

    modal.addEventListener('show.bs.modal', event => {
        form.reset();
        const trigger = event.relatedTarget;
        const replace = trigger?.dataset.compareReplace;
        if (replace === 'article' || replace === 'avec') {
            anchor.name = replace === 'article' ? 'avec' : 'article';
            anchor.value = trigger.dataset.compareKeepSlug;
            anchorName.textContent = trigger.dataset.compareKeepName;
            radios.forEach(radio => { radio.name = replace; });
        }
        submit.disabled = true;
        updateChoices();
    });
    modal.addEventListener('shown.bs.modal', () => field.focus());
    field.addEventListener('input', updateChoices);
    modal.addEventListener('change', () => {
        submit.disabled = !radios.some(radio => radio.checked);
    });
    submit.disabled = true;
})();
