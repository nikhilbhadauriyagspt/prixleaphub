<section class="w-full bg-[#eef1f5] py-7 overflow-hidden">
    <div class="mx-auto max-w-[1700px] px-3 2xl:px-0">

        <!-- Heading + Tabs -->
        <div class="mb-8 flex flex-wrap items-center justify-between gap-5">
            <div class="flex flex-1 items-center gap-4">
                <h2 class="whitespace-nowrap text-[24px] font-extrabold text-[#222]">Shop All</h2>
                <div class="h-px flex-1 bg-slate-300"></div>
            </div>

            <div class="flex flex-wrap items-center gap-7 text-[14px] font-medium text-[#10142b]" id="shop-all-tabs">
                <button onclick="filterShopAll('all', this)" class="shop-tab active text-[#ff7a00]">View All</button>
                <button onclick="filterShopAll('inkjet', this)" class="shop-tab hover:text-[#ff7a00]">Inkjet Printers</button>
                <button onclick="filterShopAll('laser', this)" class="shop-tab hover:text-[#ff7a00]">Laser Printers</button>
                <button onclick="filterShopAll('accessories', this)" class="shop-tab hover:text-[#ff7a00]">Accessories</button>
                <button onclick="filterShopAll('photo', this)" class="shop-tab hover:text-[#ff7a00]">Photo Printers</button>

                <div class="flex items-center gap-2 ml-4">
                    <button onclick="slideShopAll('prev')" class="text-slate-400 hover:text-[#ff7a00] transition-colors">
                        <i data-lucide="chevron-left" class="h-5 w-5"></i>
                    </button>
                    <button onclick="slideShopAll('next')" class="text-slate-400 hover:text-[#ff7a00] transition-colors">
                        <i data-lucide="chevron-right" class="h-5 w-5"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-[280px_1fr]">

            <!-- Left Banner -->
            <a href="shop.php" class="group relative h-[335px] overflow-hidden rounded-[4px] bg-blue-600">
                <img
                    src="assets/banner/products_side_banner.webp"
                    alt="Printer Banner"
                    class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <span class="pointer-events-none absolute inset-[18px] border border-white/70 opacity-0 transition-all duration-500 group-hover:inset-[10px] group-hover:opacity-100"></span>
            </a>

            <!-- Products Slider Container -->
            <div class="relative overflow-hidden">
                <div id="shop-all-slider" class="flex transition-transform duration-500 ease-out gap-5">
                    <!-- Products will be injected here -->
                    <div class="min-w-full h-[335px] animate-pulse rounded-[4px] bg-white"></div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    .shop-tab.active {
        color: #ff7a00;
        position: relative;
    }

    .shop-tab.active::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: #ff7a00;
    }
</style>

<script>
    let allShopProducts = [];
    let filteredShopProducts = [];
    let currentShopSlide = 0;
    const itemsPerSlide = 3;

    async function loadShopAllProducts() {
        try {
            const response = await fetch('https://api.inklivo.shop/public/products');
            const data = await response.json();

            if (data.status === 'success') {
                allShopProducts = data.data.filter(p =>
                    !p.name.toLowerCase().includes('laptop') &&
                    !p.name.toLowerCase().includes('macbook') &&
                    !p.name.toLowerCase().includes('notebook')
                );

                filterShopAll('all', document.querySelector('.shop-tab'));
            }
        } catch (error) {
            console.error('Error loading shop all products:', error);
        }
    }

    function filterShopAll(category, btn) {
        // Update Tabs UI
        document.querySelectorAll('.shop-tab').forEach(tab => {
            tab.classList.remove('active', 'text-[#ff7a00]');
            tab.classList.add('hover:text-[#ff7a00]');
        });
        btn.classList.add('active', 'text-[#ff7a00]');

        // Filter Logic
        if (category === 'all') {
            filteredShopProducts = allShopProducts;
        } else {
            filteredShopProducts = allShopProducts.filter(p => {
                const name = p.name.toLowerCase();
                if (category === 'inkjet') return name.includes('inkjet') || name.includes('pixma') || name.includes('eco');
                if (category === 'laser') return name.includes('laser') || name.includes('laserjet');
                if (category === 'accessories') return name.includes('ink') || name.includes('toner') || name.includes('paper');
                if (category === 'photo') return name.includes('photo') || name.includes('cp1500');
                return true;
            });
        }

        currentShopSlide = 0;
        renderShopSlider();
    }

    function renderShopSlider() {
        const slider = document.getElementById('shop-all-slider');

        if (filteredShopProducts.length === 0) {
            slider.innerHTML = '<div class="min-w-full py-10 text-center text-slate-500">No products found in this category.</div>';
            return;
        }

        // Group products into chunks of 3 for the vertical stacking layout
        const chunks = [];
        for (let i = 0; i < filteredShopProducts.length; i += 3) {
            chunks.push(filteredShopProducts.slice(i, i + 3));
        }

        slider.innerHTML = chunks.map(chunk => {
            const productsHtml = chunk.map(product => {
                let mainImg = "assets/logo/fabicon.png";
                try {
                    const imgs = typeof product.images === "string" ? JSON.parse(product.images) : product.images;
                    if (Array.isArray(imgs) && imgs.length > 0) {
                        let cleanPath = String(imgs[0]).replace(/\\/g, "/").replace(/^public\//, "");
                        if (cleanPath.startsWith('products/')) cleanPath = cleanPath.replace(/^products\//, "");
                        const lastDot = cleanPath.lastIndexOf(".");
                        const base = lastDot !== -1 ? cleanPath.substring(0, lastDot) : cleanPath;
                        mainImg = `assets/products/${base}_thumb.avif`;
                    }
                } catch (e) {}

                const oldPrice = product.old_price || product.compare_price || product.mrp || '';
                const categoryName = product.category?.name || 'Printer';

                return `
                    <div class="group flex h-[100px] items-center gap-4 rounded-[4px] bg-white px-4 transition duration-300 hover:shadow-md border border-slate-100">
                        <a href="product-detail.php?slug=${product.slug}" class="flex h-[80px] w-[80px] shrink-0 items-center justify-center">
                            <img src="${mainImg}" alt="${product.name}" class="max-h-[70px] max-w-[70px] object-contain transition duration-500 group-hover:scale-105" onerror="this.src='assets/logo/fabicon.png'">
                        </a>
                        <div class="min-w-0 flex-1">
                            <a href="product-detail.php?slug=${product.slug}">
                                <h3 class="line-clamp-1 text-[13px] font-medium text-[#0066c9] hover:text-[#ff7a00]">
                                    ${product.name}
                                </h3>
                            </a>
                            <div class="mt-1 text-[16px] font-extrabold text-[#35404c]">
                                ${oldPrice ? `<span class="mr-2 text-[13px] text-slate-400 line-through">$${oldPrice}</span>` : ''}
                                $${product.price}
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            return `
                <div class="min-w-[calc(100%/1)] md:min-w-[calc(100%/2)] xl:min-w-[calc(100%/3)] flex flex-col gap-4">
                    ${productsHtml}
                </div>
            `;
        }).join('');

        updateSliderPosition();
        if (window.lucide) lucide.createIcons();
    }

    function slideShopAll(direction) {
        const totalChunks = Math.ceil(filteredShopProducts.length / 3);
        const visibleChunks = window.innerWidth >= 1280 ? 3 : (window.innerWidth >= 768 ? 2 : 1);
        const maxSlide = Math.max(0, totalChunks - visibleChunks);

        if (direction === 'next') {
            currentShopSlide = (currentShopSlide + 1) > maxSlide ? 0 : currentShopSlide + 1;
        } else {
            currentShopSlide = (currentShopSlide - 1) < 0 ? maxSlide : currentShopSlide - 1;
        }

        updateSliderPosition();
    }

    function updateSliderPosition() {
        const slider = document.getElementById('shop-all-slider');
        const gap = 20; // 5 * 4px
        const slideWidth = slider.querySelector('div')?.offsetWidth || 0;
        slider.style.transform = `translateX(-${currentShopSlide * (slideWidth + gap)}px)`;
    }

    // Handle window resize for responsive slider
    window.addEventListener('resize', () => {
        currentShopSlide = 0;
        updateSliderPosition();
    });

    loadShopAllProducts();
</script>