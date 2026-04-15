// Entry point for Vite. Interactive Midtrans checkout is loaded per-page.

const formatRupiah = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);

document.querySelectorAll('[data-search-root]').forEach((root) => {
    const input = root.querySelector('[data-search-input]');
    const results = root.querySelector('[data-search-results]');
    const emptyState = root.querySelector('[data-search-empty]');
    const list = root.querySelector('[data-search-list]');

    if (!input || !results || !list) {
        return;
    }

    const products = JSON.parse(root.dataset.searchSource ?? '[]');
    const stores = JSON.parse(root.dataset.searchStoresSource ?? '[]');

    const hideResults = () => {
        results.classList.add('hidden');
    };

    const showResults = () => {
        results.classList.remove('hidden');
    };

    const renderResults = (keyword) => {
        const query = keyword.trim().toLowerCase();

        if (query.length < 2) {
            list.innerHTML = '';
            hideResults();
            return;
        }

        const filteredStores = stores
            .filter((store) =>
                [store.name, store.description]
                    .filter(Boolean)
                    .some((value) => value.toLowerCase().includes(query)),
            )
            .slice(0, 3);

        const filteredProducts = products
            .filter((product) =>
                [product.name, product.category, product.description, product.store]
                    .filter(Boolean)
                    .some((value) => value.toLowerCase().includes(query)),
            )
            .slice(0, 5);

        let html = '';

        if (filteredStores.length > 0) {
            html += `<div class="px-3 py-1 mb-2 mt-1 text-[10px] font-bold uppercase tracking-[0.25em] text-slate-400">Toko</div>`;
            html += `<div class="space-y-1 mb-4">` + filteredStores
                .map(
                    (store) => `
                        <a href="${store.url}" class="flex items-center gap-3 hover:bg-slate-50 p-2 rounded-2xl transition-colors">
                            <div class="h-10 w-10 shrink-0 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center border border-brand-100 overflow-hidden">
                                ${store.logo_url 
                                    ? `<img src="${store.logo_url}" alt="${store.name}" class="h-full w-full object-cover">` 
                                    : `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>`
                                }
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-slate-900">${store.name}</p>
                                <p class="truncate text-xs font-medium text-slate-500">Kunjungi Toko</p>
                            </div>
                            <div class="text-slate-300 pr-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </a>
                    `,
                )
                .join('') + `</div>`;
        }

        if (filteredProducts.length > 0) {
            html += `<div class="px-3 py-1 mb-2 text-[10px] font-bold uppercase tracking-[0.25em] text-slate-400">Produk</div>`;
            html += `<div class="space-y-1">` + filteredProducts
                .map(
                    (product) => `
                        <a href="${product.url}" class="search-item">
                            <img src="${product.image_url}" alt="${product.name}" class="h-14 w-14 rounded-2xl object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-900">${product.name}</p>
                                <p class="mt-1 text-xs font-semibold text-brand-600">${product.store ?? 'Toko'} <span class="text-slate-400 font-normal">• ${product.category}</span></p>
                                <p class="mt-1 text-sm font-bold text-slate-950">${formatRupiah(product.price)}</p>
                            </div>
                        </a>
                    `,
                )
                .join('') + `</div>`;
        }

        list.innerHTML = html;

        if (emptyState) {
            emptyState.classList.toggle('hidden', filteredStores.length > 0 || filteredProducts.length > 0);
        }

        showResults();
    };

    input.addEventListener('input', (event) => {
        renderResults(event.target.value);
    });

    input.addEventListener('focus', () => {
        if (input.value.trim().length >= 2) {
            renderResults(input.value);
        }
    });

    input.form?.addEventListener('submit', () => {
        hideResults();
    });

    document.addEventListener('click', (event) => {
        if (!root.contains(event.target)) {
            hideResults();
        }
    });
});
