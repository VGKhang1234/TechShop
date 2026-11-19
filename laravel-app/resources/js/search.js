export function initSearch() {
    const form = document.querySelector('.header-search');
    if (!form) return;

    const categoryPicker = form.querySelector('[data-category-picker]');
    categoryPicker?.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            const dropdown = categoryPicker.querySelector('details');
            dropdown.open = false;
            dropdown.querySelector('summary')?.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (categoryPicker && !categoryPicker.contains(event.target)) {
            categoryPicker.querySelector('details').open = false;
        }
    });

    form.querySelectorAll('[data-category-link]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const query = form.querySelector('[name="q"]')?.value.trim();
            if (!query) return;

            event.preventDefault();
            const destination = new URL(link.href, window.location.origin);
            destination.searchParams.set('q', query);
            window.location.assign(destination);
        });
    });

    form.addEventListener('submit', (event) => {
        const query = form.querySelector('[name="q"]')?.value.trim();
        const category = form.querySelector('[name="category"]')?.value || 'popular';
        const base = form.dataset.categoryBase;
        if (!base) return;

        event.preventDefault();
        const destination = new URL(`${base}/${encodeURIComponent(category)}`, window.location.origin);
        if (query) {
            destination.searchParams.set('q', query);
        }
        window.location.assign(destination);
    });
}