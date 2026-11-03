import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const searchToggle = document.getElementById('searchToggle');
    const searchPanel = document.getElementById('searchPanel');
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    const searchForm = document.getElementById('navbarSearchForm');

    if (!searchToggle || !searchPanel || !searchInput || !searchResults) {
        return;
    }

    let debounceTimer = null;
    let activeIndex = -1;
    let currentItems = [];

    // Search panel open / close
    searchToggle.addEventListener('click', () => {
        const isOpen = searchPanel.classList.toggle('show');

        searchToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        searchPanel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');

        if (isOpen) {
            setTimeout(() => searchInput.focus(), 100);
        } else {
            clearResults();
        }
    });

    // Close search when clicking outside
    document.addEventListener('click', (event) => {
        if (
            !searchPanel.contains(event.target) &&
            !searchToggle.contains(event.target)
        ) {
            searchPanel.classList.remove('show');
            searchToggle.setAttribute('aria-expanded', 'false');
            searchPanel.setAttribute('aria-hidden', 'true');
        }
    });

    // Prevent outside click handler from closing when clicking inside panel
    searchPanel.addEventListener('click', (event) => {
        event.stopPropagation();
    });

    // Search input
    searchInput.addEventListener('input', () => {
        const term = searchInput.value.trim();

        activeIndex = -1;
        currentItems = [];

        clearTimeout(debounceTimer);

        if (term.length < 2) {
            clearResults();
            return;
        }

        showLoading();

        debounceTimer = setTimeout(() => {
            fetchSuggestions(term);
        }, 300);
    });

    // Keyboard navigation
    searchInput.addEventListener('keydown', (event) => {
        if (!currentItems.length) {
            if (event.key === 'Enter') {
                return;
            }

            return;
        }

        if (event.key === 'ArrowDown') {
            event.preventDefault();

            activeIndex++;

            if (activeIndex >= currentItems.length) {
                activeIndex = 0;
            }

            updateActiveItem();
        }

        if (event.key === 'ArrowUp') {
            event.preventDefault();

            activeIndex--;

            if (activeIndex < 0) {
                activeIndex = currentItems.length - 1;
            }

            updateActiveItem();
        }

        if (event.key === 'Enter' && activeIndex >= 0) {
            event.preventDefault();

            const item = currentItems[activeIndex];

            if (item && item.href) {
                window.location.href = item.href;
            }
        }

        if (event.key === 'Escape') {
            clearResults();
        }
    });

    // Normal search submit
    if (searchForm) {
        searchForm.addEventListener('submit', (event) => {
            const term = searchInput.value.trim();

            if (!term) {
                event.preventDefault();
                return;
            }
        });
    }

    async function fetchSuggestions(term) {
        try {
            const url = new URL(
                '/search/suggest',
                window.location.origin
            );

            url.searchParams.set('q', term);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Search request failed');
            }

            const data = await response.json();

            renderResults(data);
        } catch (error) {
            console.error('Live search error:', error);

            searchResults.innerHTML = `
                <div class="kss-search-empty">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>Search temporarily unavailable.</span>
                </div>
            `;

            searchResults.hidden = false;
        }
    }

    function renderResults(data) {
        currentItems = [];
        activeIndex = -1;

        let html = '';

        // Categories
        if (data.categories && data.categories.length) {
            html += `
                <div class="kss-search-section-title">
                    Categories
                </div>
            `;

            data.categories.forEach((category) => {
                const href = category.url || '#';

                html += `
                    <a href="${escapeHtml(href)}"
                       class="kss-search-item kss-search-category"
                       data-search-item="true">

                        <span class="kss-search-icon">
                            ${escapeHtml(category.icon || '📦')}
                        </span>

                        <span class="kss-search-item-content">
                            <strong>${escapeHtml(category.name)}</strong>
                            <small>Category</small>
                        </span>

                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                `;
            });
        }

        // Products
        if (data.products && data.products.length) {
            html += `
                <div class="kss-search-section-title">
                    Products
                </div>
            `;

            data.products.forEach((product) => {
                const href = product.url || '#';

                const image = product.image
                    ? `
                        <img src="${escapeHtml(product.image)}"
                             alt="${escapeHtml(product.name)}"
                             class="kss-search-product-image">
                      `
                    : `
                        <span class="kss-search-icon">
                            ${escapeHtml(product.emoji || '🛒')}
                        </span>
                      `;

                const stockText = product.in_stock
                    ? ''
                    : `<small class="text-danger">Out of stock</small>`;

                const oldPrice = product.old_price
                    ? `
                        <del class="kss-search-old-price">
                            ${escapeHtml(product.old_price)}
                        </del>
                      `
                    : '';

                html += `
                    <a href="${escapeHtml(href)}"
                       class="kss-search-item kss-search-product"
                       data-search-item="true">

                        ${image}

                        <span class="kss-search-item-content">
                            <strong>${escapeHtml(product.name)}</strong>

                            <small>
                                ${escapeHtml(product.category || '')}
                            </small>

                            ${stockText}
                        </span>

                        <span class="kss-search-price">
                            ${oldPrice}
                            <strong>${escapeHtml(product.price || '')}</strong>
                        </span>
                    </a>
                `;
            });
        }

        // No results
        if (
            (!data.products || !data.products.length) &&
            (!data.categories || !data.categories.length)
        ) {
            html = `
                <div class="kss-search-empty">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <span>
                        No results found for
                        <strong>${escapeHtml(data.term || '')}</strong>
                    </span>
                </div>
            `;
        }

        // View all results
        if (data.total > 0 && data.shop_url) {
            html += `
                <a href="${escapeHtml(data.shop_url)}"
                   class="kss-search-view-all"
                   data-search-item="true">

                    View all ${data.total} result${data.total === 1 ? '' : 's'}

                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            `;
        }

        searchResults.innerHTML = html;
        searchResults.hidden = false;

        currentItems = Array.from(
            searchResults.querySelectorAll('[data-search-item="true"]')
        );
    }

    function updateActiveItem() {
        currentItems.forEach((item, index) => {
            item.classList.toggle(
                'active',
                index === activeIndex
            );
        });

        if (activeIndex >= 0 && currentItems[activeIndex]) {
            currentItems[activeIndex].scrollIntoView({
                block: 'nearest'
            });
        }
    }

    function showLoading() {
        searchResults.innerHTML = `
            <div class="kss-search-loading">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <span>Searching...</span>
            </div>
        `;

        searchResults.hidden = false;
    }

    function clearResults() {
        searchResults.innerHTML = '';
        searchResults.hidden = true;
        currentItems = [];
        activeIndex = -1;
    }

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }
});