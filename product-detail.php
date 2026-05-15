<?php
$pageTitle = "Product Details - PrixLeap Hub";
include 'includes/header.php';

// Get slug from URL
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
?>

<div id="product-page-container" class="min-h-screen bg-white font-sans text-slate-900 pb-20">
    <!-- Breadcrumbs & Header -->
    <div class="bg-slate-50 py-8 border-b border-slate-200">
        <div class="max-w-[1700px] mx-auto px-6">
            <nav class="flex items-center gap-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-4">
                <a href="index.php" class="hover:text-[#ff7a00] transition-colors">Home</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <a href="shop.php" class="hover:text-[#ff7a00] transition-colors">Shop</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-slate-600">Product Details</span>
            </nav>
            <h1 id="p-header-name" class="text-2xl md:text-4xl font-extrabold text-[#222] leading-tight max-w-4xl tracking-tight">
                <!-- Loaded via JS -->
            </h1>
        </div>
    </div>

    <div class="max-w-[1700px] mx-auto px-6 mt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- LEFT: IMAGE GALLERY -->
            <div class="lg:col-span-6">
                <div class="flex flex-col md:flex-row gap-5">
                    <!-- Thumbnails -->
                    <div id="p-thumbnails" class="flex md:flex-col gap-3 overflow-x-auto md:overflow-y-auto no-scrollbar max-h-[600px] order-2 md:order-1">
                        <!-- Loaded via JS -->
                    </div>

                    <!-- Main Image -->
                    <div class="flex-1 aspect-square bg-white border border-slate-200 rounded-lg relative flex items-center justify-center p-8 order-1 md:order-2 overflow-hidden">
                        <img id="p-main-image" src="assets/logo/fabicon.png" alt="Product" class="max-w-full max-h-full object-contain mix-blend-multiply">
                        
                        <button onclick="Wishlist.toggle(productData)" class="absolute top-4 right-4 w-10 h-10 bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-red-500 transition-all z-10 rounded-md shadow-sm">
                            <i data-lucide="heart" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="flex items-center gap-4 p-5 bg-slate-50 border border-slate-200 rounded-lg">
                        <div class="w-10 h-10 bg-white flex items-center justify-center text-[#ff7a00] rounded-md border border-slate-100 shadow-sm">
                            <i data-lucide="truck" class="w-5 h-5"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[13px] font-bold text-[#222]">Free Shipping</span>
                            <span class="text-[11px] text-slate-500 font-medium">Standard Delivery</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 p-5 bg-slate-50 border border-slate-200 rounded-lg">
                        <div class="w-10 h-10 bg-white flex items-center justify-center text-[#ff7a00] rounded-md border border-slate-100 shadow-sm">
                            <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[13px] font-bold text-[#222]">Easy Returns</span>
                            <span class="text-[11px] text-slate-500 font-medium">7-Day Return Policy</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: PRODUCT INFO -->
            <div class="lg:col-span-6 space-y-8">
                <div class="bg-white p-6 md:p-8 border border-slate-200 rounded-lg">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="text-[12px] font-bold text-slate-400 uppercase tracking-widest">Printer Solutions</span>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div id="p-discount-badge"></div>
                            <div class="flex items-baseline gap-3">
                                <span class="text-4xl font-extrabold text-[#222]">$<span id="p-price">0</span></span>
                                <div id="p-old-price" class="text-lg text-slate-400 font-medium line-through hidden">
                                    $0
                                </div>
                            </div>
                        </div>

                        <div class="h-px bg-slate-100"></div>

                        <!-- Actions -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-5">
                                <span class="text-[13px] font-bold text-[#222] uppercase tracking-wider">Quantity</span>
                                <div class="flex items-center border border-slate-200 rounded-md overflow-hidden h-11">
                                    <button onclick="updateQty(-1)" class="w-10 h-full flex items-center justify-center hover:bg-slate-50 text-slate-500 border-r border-slate-200">
                                        <i data-lucide="minus" class="w-4 h-4"></i>
                                    </button>
                                    <input type="number" id="p-quantity" value="1" readonly class="w-12 bg-white text-center text-sm font-bold outline-none">
                                    <button onclick="updateQty(1)" class="w-10 h-full flex items-center justify-center hover:bg-slate-50 text-slate-500 border-l border-slate-200">
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <button onclick="addToCart()" id="add-to-cart-btn" class="h-14 bg-[#222] text-white hover:bg-[#ff7a00] font-bold text-xs uppercase tracking-[0.15em] transition-all flex items-center justify-center gap-3 rounded-md">
                                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                    Add to Cart
                                </button>
                                <button onclick="window.location.href='checkout.php'" class="h-14 bg-white border border-[#222] text-[#222] hover:bg-[#222] hover:text-white font-bold text-xs uppercase tracking-[0.15em] flex items-center justify-center gap-3 transition-all rounded-md">
                                    <i data-lucide="zap" class="w-4 h-4"></i>
                                    Buy it Now
                                </button>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-slate-100">
                            <h4 class="text-[13px] font-bold text-[#222] mb-4 uppercase tracking-wider">Key Specifications</h4>
                            <ul id="p-description-list" class="space-y-3">
                                <!-- Loaded via JS -->
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Features Box -->
                <div class="bg-slate-50 p-8 rounded-lg border border-slate-200">
                    <h3 class="text-sm font-extrabold mb-6 uppercase tracking-widest text-[#222] flex items-center gap-3">
                        <i data-lucide="check-circle-2" class="text-[#ff7a00] w-5 h-5"></i>
                        Core Features
                    </h3>
                    <div class="grid grid-cols-2 gap-y-6 gap-x-8">
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Printing Tech</span>
                            <span class="text-[14px] font-bold text-[#222]">Pro Hardware</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Performance</span>
                            <span class="text-[14px] font-bold text-[#222]">High Efficiency</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Build Quality</span>
                            <span class="text-[14px] font-bold text-[#222]">Industrial Grade</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Availability</span>
                            <span class="text-[14px] font-bold text-[#222]">In Stock</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RELATED PRODUCTS -->
        <div id="related-section" class="mt-20 hidden">
            <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-200">
                <h3 class="text-xl font-extrabold text-[#222] uppercase tracking-tight">Recommended Units</h3>
                <a href="shop.php" class="text-[12px] font-bold text-[#ff7a00] hover:underline flex items-center gap-2 uppercase tracking-widest">
                    View Gallery <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
            <div id="related-grid" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-5">
                <!-- Loaded via JS -->
            </div>
        </div>
    </div>
</div>

<script>
    const slug = "<?php echo $slug; ?>";
    let productData = null;
    let quantity = 1;

    async function loadProductDetail() {
        if (!slug) {
            window.location.href = 'shop.php';
            return;
        }

        try {
            const res = await fetch(`https://api.inklivo.shop/public/products/${slug}`);
            const data = await res.json();
            
            if (data.status === 'success') {
                productData = data.data;
                renderProduct();
                fetchRelated(productData.categories?.[0]?.slug, productData.id);
            } else {
                showError();
            }
        } catch (e) {
            console.error(e);
            showError();
        }
    }

    function renderProduct() {
        document.title = `${productData.name} - PrixLeap Hub`;
        document.getElementById('p-header-name').innerText = productData.name;
        
        // Price
        document.getElementById('p-price').innerText = Number(productData.price).toLocaleString();
        if (productData.old_price) {
            const oldPriceEl = document.getElementById('p-old-price');
            oldPriceEl.classList.remove('hidden');
            oldPriceEl.innerText = `$${Number(productData.old_price).toLocaleString()}`;
            
            const discount = Math.round(((productData.old_price - productData.price) / productData.old_price) * 100);
            if (discount > 0) {
                document.getElementById('p-discount-badge').innerHTML = `<span class="inline-block bg-red-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-sm uppercase tracking-widest mb-2">-${discount}% OFF</span>`;
            }
        }

        // Description
        const descList = document.getElementById('p-description-list');
        if (productData.description) {
            descList.innerHTML = productData.description.split('.').map(s => s.trim() ? `
                <li class="flex items-start gap-3 text-[14px] text-slate-600 leading-relaxed">
                    <i data-lucide="check" class="w-4 h-4 text-[#ff7a00] shrink-0 mt-0.5"></i>
                    <span>${s}.</span>
                </li>
            ` : '').join('');
        }

        // Images
        let images = [];
        try {
            images = typeof productData.images === 'string' ? JSON.parse(productData.images) : productData.images;
        } catch(e) {}

        const thumbsContainer = document.getElementById('p-thumbnails');
        const mainImg = document.getElementById('p-main-image');

        if (images && images.length > 0) {
            const processedImages = images.map(img => {
                const clean = img.replace(/\\/g, "/").replace(/^public\//, "").replace(/^products\//, "");
                const lastDot = clean.lastIndexOf(".");
                const base = lastDot !== -1 ? clean.substring(0, lastDot) : clean;
                return `assets/products/${base}_thumb.avif`;
            });

            mainImg.src = processedImages[0];
            
            if (processedImages.length > 1) {
                thumbsContainer.innerHTML = processedImages.map((img, idx) => `
                    <button onclick="setMainImg('${img}', ${idx})" class="thumb-btn w-16 h-16 border bg-white shrink-0 transition-all rounded-md ${idx === 0 ? 'border-[#ff7a00] ring-1 ring-[#ff7a00]' : 'border-slate-200 hover:border-slate-400'}">
                        <img src="${img}" class="w-full h-full object-contain p-1" onerror="this.src='assets/logo/fabicon.png'">
                    </button>
                `).join('');
            }
        }

        lucide.createIcons();
    }

    function setMainImg(src, idx) {
        const mainImg = document.getElementById('p-main-image');
        mainImg.style.opacity = '0.5';
        setTimeout(() => {
            mainImg.src = src;
            mainImg.style.opacity = '1';
        }, 150);

        document.querySelectorAll('.thumb-btn').forEach((btn, i) => {
            if (i === idx) {
                btn.classList.add('border-[#ff7a00]', 'ring-1', 'ring-[#ff7a00]');
                btn.classList.remove('border-slate-200');
            } else {
                btn.classList.remove('border-[#ff7a00]', 'ring-1', 'ring-[#ff7a00]');
                btn.classList.add('border-slate-200');
            }
        });
    }

    function updateQty(delta) {
        quantity = Math.max(1, quantity + delta);
        document.getElementById('p-quantity').value = quantity;
    }

    function addToCart() {
        if (!productData) return;
        
        Cart.add({
            id: productData.id,
            name: productData.name,
            slug: productData.slug,
            price: productData.price,
            images: productData.images
        }, quantity);

        const btn = document.getElementById('add-to-cart-btn');
        const originalContent = btn.innerHTML;
        btn.innerHTML = `<i data-lucide="check" class="w-4 h-4"></i> ITEM ADDED`;
        btn.classList.replace('bg-[#222]', 'bg-emerald-600');
        lucide.createIcons();
        setTimeout(() => {
            btn.innerHTML = originalContent;
            btn.classList.replace('bg-emerald-600', 'bg-[#222]');
            lucide.createIcons();
        }, 2000);
    }

    async function fetchRelated(categorySlug, currentId) {
        try {
            let url = 'https://api.inklivo.shop/public/products?limit=12';
            if (categorySlug) url += `&category=${categorySlug}`;
            
            const res = await fetch(url);
            const data = await res.json();
            
            if (data.status === 'success') {
                const related = data.data.filter(p => p.id !== currentId).slice(0, 6);
                if (related.length > 0) {
                    document.getElementById('related-section').classList.remove('hidden');
                    document.getElementById('related-grid').innerHTML = related.map(p => {
                        let relImg = "assets/logo/fabicon.png";
                        try {
                            const imgs = typeof p.images === 'string' ? JSON.parse(p.images) : p.images;
                            if (imgs && imgs.length > 0) {
                                const clean = imgs[0].replace(/\\/g, "/").replace(/^public\//, "").replace(/^products\//, "");
                                const base = clean.substring(0, clean.lastIndexOf("."));
                                relImg = `assets/products/${base}_thumb.avif`;
                            }
                        } catch(e) {}

                        return `
                            <a href="product-detail.php?slug=${p.slug}" class="bg-white border border-slate-200 p-4 rounded-lg hover:border-[#ff7a00] transition-all flex flex-col group">
                                <div class="aspect-square bg-slate-50 rounded-md flex items-center justify-center mb-4 p-4 overflow-hidden border border-slate-50">
                                    <img src="${relImg}" alt="" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-500 group-hover:scale-105" onerror="this.src='assets/logo/fabicon.png'">
                                </div>
                                <h4 class="text-[12px] font-bold text-[#222] line-clamp-2 mb-2 h-8 transition-colors group-hover:text-[#ff7a00]">${p.name}</h4>
                                <p class="text-sm font-extrabold text-[#222] mt-auto">$${Number(p.price).toLocaleString()}</p>
                            </a>
                        `;
                    }).join('');
                    lucide.createIcons();
                }
            }
        } catch (e) {}
    }

    function showError() {
        document.getElementById('product-page-container').innerHTML = `
            <div class="flex flex-col items-center justify-center min-h-[60vh] text-center px-6">
                <h2 class="text-xl font-extrabold text-[#222] mb-4 uppercase tracking-tight">Product Not Found</h2>
                <a href="shop.php" class="bg-[#222] text-white px-8 py-3 rounded-md font-bold text-xs uppercase tracking-widest hover:bg-[#ff7a00] transition-all shadow-sm">Return to Shop</a>
            </div>
        `;
    }

    loadProductDetail();
</script>

<?php include 'includes/footer.php'; ?>
