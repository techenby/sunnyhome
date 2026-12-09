let search = null;

async function openSearch() {
    const element = document.getElementById('docs-search');

    if (! element) {
        return;
    }

    if (! search) {
        search = new Promise((resolve, reject) => {
            const style = document.createElement('link');
            style.rel = 'stylesheet';
            style.href = '/pagefind/pagefind-ui.css';
            document.head.append(style);

            const script = document.createElement('script');
            script.src = '/pagefind/pagefind-ui.js';
            script.onload = resolve;
            script.onerror = reject;
            document.head.append(script);
        }).then(() => new window.PagefindUI({ element, showSubResults: true, showImages: false, resetStyles: false }))
            .catch(() => { element.textContent = element.dataset.unavailable; });
    }

    await search;
    requestAnimationFrame(() => element.querySelector('input')?.focus());
}

document.addEventListener('modal-show', (event) => {
    if (event.detail?.name === 'docs-search') {
        openSearch();
    }
});
