<?php
$pageTitle = "Shop - PrixLeap Hub";
$pageDescription = "Browse our extensive collection of high-performance printers and accessories at PrixLeap Hub.";
include 'includes/header.php';
?>

<div class="min-h-screen bg-[#eef1f5] text-slate-900 pb-20 font-sans">
    <!-- Hero Header -->
    <div class="bg-white border-b border-slate-200 py-12 shadow-sm">
        <div class="max-w-[1800px] mx-auto px-4 md:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="space-y-3">
                    <h1 class="text-4xl font-extrabold text-[#222]" id="hero-title">
                        All Collections
                    </h1>
                    <p class="text-slate-500 font-medium">
                        Explore our wide range of professional printing solutions.
                    </p>
                </div>
                <div class="bg-[#222] rounded-xl px-8 py-5 flex items-center gap-6 shadow-lg">
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Products Found</p>
                        <p class="text-3xl font-extrabold text-white leading-none" id="product-count">0</p>
                    </div>
                    <i data-lucide="package" class="text-[#ff7a00] w-7 h-7"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-[1800px] mx-auto px-4 md:px-8 mt-10">
        <div class="flex flex-col lg:grid lg:grid-cols-12 gap-8">

            <!-- Left Sidebar -->
            <aside class="hidden lg:block lg:col-span-4 xl:col-span-3 2xl:col-span-2">
                <div class="sticky top-28 space-y-6">
                    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                        <h4 class="text-[15px] font-extrabold text-[#222] mb-5 pb-3 border-b border-slate-100 uppercase tracking-wider">Categories</h4>
                        <div class="space-y-1.5" id="sidebar-categories">
                            <!-- Categories will be loaded here -->
                            <div class="h-8 bg-slate-100 animate-pulse rounded-lg"></div>
                            <div class="h-8 bg-slate-100 animate-pulse rounded-lg"></div>
                            <div class="h-8 bg-slate-100 animate-pulse rounded-lg"></div>
                        </div>
                    </div>

                    <button onclick="resetFilters()" class="w-full bg-[#222] text-white py-3.5 rounded-xl text-[12px] font-bold uppercase tracking-wider hover:bg-[#ff7a00] transition-all shadow-md">
                        Clear All Filters
                    </button>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="lg:col-span-8 xl:col-span-9 2xl:col-span-10">
                <!-- Toolbar -->
                <div class="bg-white rounded-xl p-4 mb-8 flex flex-col md:flex-row items-center justify-between gap-4 border border-slate-200 shadow-sm">
                    <div class="relative w-full md:w-[400px]">
                        <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-4.5 h-4.5"></i>
                        <input
                            type="text"
                            id="search-input"
                            placeholder="Search models, brands..."
                            class="w-full h-11 bg-slate-50 rounded-lg border border-slate-200 pl-11 pr-5 text-sm outline-none focus:border-[#ff7a00] transition-all"
                            oninput="handleSearch(this.value)">
                    </div>

                    <div class="flex items-center gap-3 w-full md:w-auto">
                        <button onclick="toggleMobileFilters()" class="lg:hidden flex-1 inline-flex items-center justify-center gap-2 bg-[#222] text-white h-11 rounded-lg text-[12px] font-bold uppercase tracking-wider">
                            <i data-lucide="sliders-horizontal" class="w-4 h-4"></i> Filters
                        </button>

                        <div class="relative w-full md:w-56">
                            <select
                                id="sort-select"
                                onchange="handleSort(this.value)"
                                class="w-full appearance-none h-11 bg-white rounded-lg border border-slate-200 pl-4 pr-10 text-[12px] font-bold uppercase tracking-wider text-[#222] outline-none focus:border-[#ff7a00] transition-all">
                                <option value="newest">Sort: Default</option>
                                <option value="price_low">Price: Low to High</option>
                                <option value="price_high">Price: High to Low</option>
                            </select>
                            <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3  2xl:grid-cols-5 gap-6" id="shop-product-grid">
                    <!-- Loading skeleton -->
                    <?php for ($i = 0; $i < 10; $i++): ?>
                        <div class="h-[380px] bg-white rounded-xl border border-slate-200 animate-pulse"></div>
                    <?php endfor; ?>
                </div>

                <!-- Pagination -->
                <div class="mt-16 flex items-center justify-center gap-2 hidden" id="pagination-container">
                    <!-- Pagination will be loaded here -->
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Filters Drawer -->
    <div id="mobile-filter-drawer" class="fixed inset-0 z-[2000] hidden">
        <div class="absolute inset-0 bg-[#222]/60 backdrop-blur-sm" onclick="toggleMobileFilters()"></div>
        <div class="absolute top-0 right-0 bottom-0 w-full max-w-[320px] bg-white p-6 shadow-2xl overflow-y-auto transform translate-x-full transition-transform duration-300" id="filter-drawer-content">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-[14px] font-extrabold uppercase tracking-wider text-[#222]">Categories</h2>
                <button onclick="toggleMobileFilters()" class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center text-[#222]">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div id="mobile-categories-container" class="space-y-1"></div>
        </div>
    </div>
</div>

<script>
    let allProducts = [];
    let filteredProducts = [];
    let categories = [];
    let currentCategory = '';
    let currentSort = 'newest';
    let currentSearch = '';
    let currentPage = 1;
    const itemsPerPage = 15;
    let searchTimeout;

    async function initShop() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('category')) currentCategory = urlParams.get('category');
        if (urlParams.get('search')) currentSearch = urlParams.get('search');
        if (urlParams.get('sort')) currentSort = urlParams.get('sort');

        if (currentSearch) document.getElementById('search-input').value = currentSearch;
        document.getElementById('sort-select').value = currentSort;

        await fetchCategories();
        await fetchProducts();
    }

    async function fetchCategories() {
        try {
            const res = await fetch('https://api.inklivo.shop/public/categories');
            const data = await res.json();
            if (data.status === 'success') {
                const printers = data.data.find(c => c.slug === 'printers' || c.id === 46);
                categories = printers ? printers.children : data.data.filter(c => !c.name.toLowerCase().includes('laptop'));
                renderCategories();
            }
        } catch (e) {
            console.error(e);
        }
    }

    async function fetchProducts() {
        const grid = document.getElementById('shop-product-grid');
        grid.innerHTML = Array(10).fill('<div class="h-[380px] bg-white rounded-xl border border-slate-200 animate-pulse"></div>').join('');

        try {
            const params = new URLSearchParams();
            params.set('limit', '1000');
            if (currentCategory) params.set('category', currentCategory);
            if (currentSearch) params.set('search', currentSearch);

            const res = await fetch(`https://api.inklivo.shop/public/products?${params.toString()}`);
            const data = await res.json();
            if (data.status === 'success') {
                allProducts = data.data.filter(p =>
                    !p.name.toLowerCase().includes('laptop') &&
                    !p.name.toLowerCase().includes('macbook') &&
                    !p.name.toLowerCase().includes('notebook')
                );
                applySort();
            }
        } catch (e) {
            console.error(e);
        }
    }

    function applySort() {
        filteredProducts = [...allProducts];

        if (currentSort === 'price_low') {
            filteredProducts.sort((a, b) => Number(a.price) - Number(b.price));
        } else if (currentSort === 'price_high') {
            filteredProducts.sort((a, b) => Number(b.price) - Number(a.price));
        } else {
            filteredProducts.sort((a, b) => b.id - a.id);
        }

        currentPage = 1;
        renderProducts();
        updateUI();
    }

    function renderCategories() {
        const containers = [document.getElementById('sidebar-categories'), document.getElementById('mobile-categories-container')];
        containers.forEach(container => {
            if (!container) return;
            let html = `<button onclick="setCategory('')" class="w-full text-left px-4 py-2.5 text-[13px] font-bold rounded-lg transition-all ${currentCategory === '' ? 'bg-[#ff7a00] text-white' : 'text-slate-600 hover:bg-slate-50'}">All Products</button>`;
            html += categories.map(c => `
                <button onclick="setCategory('${c.slug}')" class="w-full text-left px-4 py-2.5 text-[13px] font-bold rounded-lg transition-all ${currentCategory === c.slug ? 'bg-[#ff7a00] text-white' : 'text-slate-600 hover:bg-slate-50'}">
                    ${c.name}
                </button>
            `).join('');
            container.innerHTML = html;
        });

        if (currentCategory) {
            const catObj = categories.find(c => c.slug === currentCategory);
            if (catObj) document.getElementById('hero-title').innerText = catObj.name;
        } else {
            document.getElementById('hero-title').innerText = 'All Collections';
        }
    }

    function renderProducts() {
        const grid = document.getElementById('shop-product-grid');
        const start = (currentPage - 1) * itemsPerPage;
        const end = start + itemsPerPage;
        const pageProducts = filteredProducts.slice(start, end);

        if (pageProducts.length === 0) {
            grid.innerHTML = `<div class="col-span-full py-24 text-center bg-white rounded-xl border border-slate-200">
                <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">No products found.</p>
            </div>`;
            return;
        }

        grid.innerHTML = pageProducts.map((p, index) => {
            let mainImg = "assets/logo/fabicon.png";
            try {
                const imgs = typeof p.images === "string" ? JSON.parse(p.images) : p.images;
                if (Array.isArray(imgs) && imgs.length > 0) {
                    const cleanPath = String(imgs[0]).replace(/\\/g, "/").replace(/^public\//, "").replace(/^products\//, "");
                    const lastDot = cleanPath.lastIndexOf(".");
                    const base = lastDot !== -1 ? cleanPath.substring(0, lastDot) : cleanPath;
                    mainImg = `assets/products/${base}_thumb.avif`;
                }
            } catch (e) {}

            const categoryName = p.brand_name || "Printer";

            return `
                <div class="group relative flex flex-col rounded-xl border border-slate-200 bg-white p-4 transition-all duration-300 hover:shadow-lg hover:border-[#ff7a00]/30 h-full">
                    
                    <div class="relative h-[220px] mb-4 overflow-hidden rounded-lg bg-slate-50 shrink-0">
                        <a href="product-detail.php?slug=${p.slug}" class="flex h-full w-full items-center justify-center p-6">
                            <img src="${mainImg}" alt="${p.name}" class="max-h-full max-w-full object-contain transition duration-500 group-hover:scale-110" onerror="this.src='assets/logo/fabicon.png'">
                        </a>
                        
                        <div class="absolute right-3 top-3 flex flex-col gap-2 translate-x-12 opacity-0 transition-all duration-300 group-hover:translate-x-0 group-hover:opacity-100">
                            <button onclick='Wishlist.toggle(${JSON.stringify(p)})' class="w-9 h-9 rounded-full bg-white shadow-md flex items-center justify-center text-slate-700 hover:text-red-500 transition-colors">
                                <i data-lucide="heart" class="w-4 h-4"></i>
                            </button>
                            <a href="product-detail.php?slug=${p.slug}" class="w-9 h-9 rounded-full bg-white shadow-md flex items-center justify-center text-slate-700 hover:text-[#ff7a00] transition-colors">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-col flex-1">
                        <a href="product-detail.php?slug=${p.slug}" class="block mb-3">
                            <h3 class="line-clamp-2 text-[15px] font-bold text-[#222] transition hover:text-[#ff7a00] leading-snug h-[40px]">${p.name}</h3>
                        </a>
                        
                        <div class="mt-auto pt-4 flex items-center justify-between border-t border-slate-50">
                            <div class="text-[18px] font-extrabold text-[#222]">$${Number(p.price).toLocaleString()}</div>
                            <button onclick='Cart.add(${JSON.stringify(p)})' class="h-9 w-9 rounded-lg bg-[#222] text-white flex items-center justify-center transition-all hover:bg-[#ff7a00]">
                                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        if (window.lucide) lucide.createIcons();
        renderPagination();
    }

    function renderPagination() {
        const container = document.getElementById('pagination-container');
        const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);

        if (totalPages <= 1) {
            container.classList.add('hidden');
            return;
        }

        container.classList.remove('hidden');
        let html = `
            <button onclick="setPage(${Math.max(1, currentPage - 1)})" ${currentPage === 1 ? 'disabled' : ''} class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:border-[#ff7a00] hover:text-[#ff7a00] disabled:opacity-30 transition-all">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
            </button>
        `;

        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                html += `<button onclick="setPage(${i})" class="w-10 h-10 rounded-lg text-[13px] font-bold transition-all ${currentPage === i ? 'bg-[#ff7a00] text-white border border-[#ff7a00]' : 'bg-white text-slate-500 border border-slate-200 hover:border-[#ff7a00] hover:text-[#ff7a00]'}">${i}</button>`;
            } else if (i === 2 || i === totalPages - 1) {
                html += `<span class="text-slate-300 font-bold px-1">...</span>`;
            }
        }

        html += `
            <button onclick="setPage(${Math.min(totalPages, currentPage + 1)})" ${currentPage === totalPages ? 'disabled' : ''} class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:border-[#ff7a00] hover:text-[#ff7a00] disabled:opacity-30 transition-all">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        `;

        container.innerHTML = html;
        if (window.lucide) lucide.createIcons();
    }

    function setPage(page) {
        currentPage = page;
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        renderProducts();
    }

    function setCategory(slug) {
        currentCategory = slug;
        const url = new URL(window.location);
        if (slug) url.searchParams.set('category', slug);
        else url.searchParams.delete('category');
        window.history.pushState({}, '', url);
        renderCategories();
        fetchProducts();
    }

    function handleSearch(val) {
        currentSearch = val;
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const url = new URL(window.location);
            if (val) url.searchParams.set('search', val);
            else url.searchParams.delete('search');
            window.history.pushState({}, '', url);
            fetchProducts();
        }, 500);
    }

    function handleSort(val) {
        currentSort = val;
        const url = new URL(window.location);
        if (val !== 'newest') url.searchParams.set('sort', val);
        else url.searchParams.delete('sort');
        window.history.pushState({}, '', url);
        applySort();
    }

    function resetFilters() {
        currentCategory = '';
        currentSearch = '';
        currentSort = 'newest';
        document.getElementById('search-input').value = '';
        document.getElementById('sort-select').value = 'newest';
        const url = new URL(window.location);
        url.searchParams.delete('category');
        url.searchParams.delete('search');
        url.searchParams.delete('sort');
        window.history.pushState({}, '', url);
        renderCategories();
        fetchProducts();
    }

    function updateUI() {
        document.getElementById('product-count').innerText = filteredProducts.length;
    }

    function toggleMobileFilters() {
        const drawer = document.getElementById('mobile-filter-drawer');
        const content = document.getElementById('filter-drawer-content');
        if (drawer.classList.contains('hidden')) {
            drawer.classList.remove('hidden');
            setTimeout(() => content.classList.remove('translate-x-full'), 10);
        } else {
            content.classList.add('translate-x-full');
            setTimeout(() => drawer.classList.add('hidden'), 300);
        }
    }

    initShop();
</script>

<?php include 'includes/footer.php'; ?>