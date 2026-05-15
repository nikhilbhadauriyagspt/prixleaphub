<section class="w-full bg-[#eef1f5] py-7 overflow-hidden product-section" data-section-type="<?php echo $sectionType; ?>">
    <div class="mx-auto max-w-[1700px] px-3 2xl:px-0">

        <div class="mb-6 flex items-center justify-between">
            <div class="flex flex-1 items-center gap-4">
                <h2 class="whitespace-nowrap text-[24px] font-extrabold text-[#222]">
                    <?php echo $sectionTitle; ?>
                </h2>
                <div class="h-px flex-1 bg-slate-300"></div>
            </div>


        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 md:grid-cols-5 2xl:grid-cols-6" id="product-grid-<?php echo $sectionId; ?>">
            <?php
            $placeholderCount = isset($sectionLimit) ? $sectionLimit : 6;
            for ($i = 0; $i < $placeholderCount; $i++):
            ?>
                <div class="h-[320px] animate-pulse rounded-[4px] bg-white"></div>
            <?php endfor; ?>
        </div>

    </div>
</section>

<script>
    async function loadProducts_<?php echo str_replace('-', '_', $sectionId); ?>() {
        try {
            const response = await fetch('https://api.inklivo.shop/public/products');
            const data = await response.json();

            if (data.status === 'success') {
                let products = data.data;

                products = products.filter(p =>
                    !p.name.toLowerCase().includes('laptop') &&
                    !p.name.toLowerCase().includes('macbook') &&
                    !p.name.toLowerCase().includes('notebook')
                );

                const type = "<?php echo $sectionType; ?>";

                if (type === 'printers') {
                    products = products.filter(p =>
                        p.name.toLowerCase().includes('printer') ||
                        p.name.toLowerCase().includes('laserjet') ||
                        p.name.toLowerCase().includes('pixma')
                    );
                } else if (type === 'exclusive') {
                    products = products.filter(p => !p.name.toLowerCase().includes('printer'))
                        .concat(products.filter(p => p.name.toLowerCase().includes('printer')).reverse());
                }

                const isDesktop = window.innerWidth >= 1536; // 2xl
                let limit = <?php echo isset($sectionLimit) ? $sectionLimit : 6; ?>;
                
                const sectionId = "<?php echo $sectionId; ?>";
                if (sectionId === 'best-selling') {
                    limit = isDesktop ? 6 : 5;
                } else if (sectionId === 'exclusive') {
                    limit = isDesktop ? 12 : 15;
                }

                const displayProducts = products.slice(0, limit);
                const grid = document.getElementById('product-grid-<?php echo $sectionId; ?>');

                if (displayProducts.length === 0) {
                    grid.innerHTML = '<div class="col-span-full py-10 text-center text-slate-500">No products found.</div>';
                    return;
                }

                grid.innerHTML = displayProducts.map((product, index) => {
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
                    } catch (e) {
                        console.error("Image parse error", e);
                    }

                    const categoryName = product.category?.name || 'OFS';
                    const oldPrice = product.old_price || product.compare_price || product.mrp || '';
                    const hasSale = index === 1 || index === 3 || Number(oldPrice) > Number(product.price);

                    return `
          <div class="group relative overflow-hidden rounded-[4px] bg-white text-center transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_18px_45px_rgba(15,23,42,0.08)]">
            
            ${hasSale ? `
              <div class="absolute left-5 top-5 z-20 rounded-[2px] bg-[#d80f0f] px-3 py-1 text-[10px] font-extrabold uppercase text-white">
                On Sale!
              </div>
            ` : ''}

            <div class="absolute right-4 top-6 z-20 flex translate-x-8 flex-col gap-2 opacity-0 transition-all duration-500 group-hover:translate-x-0 group-hover:opacity-100">
              <button onclick='Compare.toggle(${JSON.stringify(product)})' class="flex h-[38px] w-[38px] items-center justify-center rounded-full border border-slate-200 bg-[#f8f9fb] text-slate-700 transition hover:border-[#ff7a00] hover:bg-[#ff7a00] hover:text-white">
                <i data-lucide="layers" class="h-4 w-4"></i>
              </button>

              <button onclick='Wishlist.toggle(${JSON.stringify(product)})' class="flex h-[38px] w-[38px] items-center justify-center rounded-full border border-slate-200 bg-[#f8f9fb] text-slate-700 transition hover:border-[#ff7a00] hover:bg-[#ff7a00] hover:text-white">
                <i data-lucide="star" class="h-4 w-4"></i>
              </button>

              <a href="product-detail.php?slug=${product.slug}" class="flex h-[38px] w-[38px] items-center justify-center rounded-full border border-slate-200 bg-[#f8f9fb] text-slate-700 transition hover:border-[#ff7a00] hover:bg-[#ff7a00] hover:text-white">
                <i data-lucide="eye" class="h-4 w-4"></i>
              </a>
            </div>

            <a href="product-detail.php?slug=${product.slug}" class="flex h-[205px] items-center justify-center px-6 pt-6">
              <img src="${mainImg}" alt="${product.name}" class="max-h-[180px] max-w-full object-contain transition duration-500 group-hover:scale-105" onerror="this.src='assets/logo/fabicon.png'">
            </a>

            <div class="px-4 pb-16 relative">
              <a href="product-detail.php?slug=${product.slug}">
                <h3 class="line-clamp-1 text-[15px] font-medium text-[#0066c9] transition hover:text-[#ff7a00]">
                  ${product.name}
                </h3>
              </a>

              <div class="mt-4 text-[20px] font-extrabold text-[#35404c]">
                ${oldPrice ? `<span class="mr-2 text-[17px] text-slate-400 line-through">$${oldPrice}</span>` : ''}
                $${product.price}
              </div>

              <button onclick='Cart.add(${JSON.stringify(product)})'
                class="absolute bottom-4 left-4 right-4 h-[42px] rounded-full border-2 border-[#ffb000] bg-white text-[13px] font-bold uppercase text-[#ff9f00] transition-all duration-300 hover:bg-[#ff9f00] hover:text-white">
                Add To Cart
              </button>
            </div>
          </div>
        `;
                }).join('');

                lucide.createIcons();
            }
        } catch (error) {
            console.error('Error loading products:', error);
        }
    }

    loadProducts_<?php echo str_replace('-', '_', $sectionId); ?>();
</script>