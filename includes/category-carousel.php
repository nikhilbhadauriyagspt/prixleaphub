<section class="w-full bg-[#eef1f5] px-4 py-5">
    <div class="mx-auto max-w-[1700px]">

        <div class="mb-6 flex items-center gap-4">
            <h2 class="whitespace-nowrap text-[22px] font-extrabold text-[#222]">
                Top Categories <span class="font-medium">Of The Month</span>
            </h2>
            <div class="h-px flex-1 bg-slate-300"></div>
        </div>

        <div id="category-carousel-wrapper" class="grid grid-cols-1 border border-slate-200 bg-white sm:grid-cols-2 lg:grid-cols-5">
            <div class="h-[110px] animate-pulse bg-slate-100"></div>
        </div>

    </div>
</section>

<script>
    async function loadCategoryCarousel() {
        try {
            const response = await fetch('https://api.inklivo.shop/public/categories');
            const data = await response.json();

            if (data.status === 'success') {
                const printerParent = data.data.find(cat => cat.slug === 'printers' || cat.id === 46);
                const categories = printerParent?.children || data.data.filter(c => !c.name.toLowerCase().includes('laptop'));

                const wrapper = document.getElementById('category-carousel-wrapper');

                wrapper.innerHTML = categories.slice(0, 10).map(cat => {
                    const imgSrc = `assets/category/${cat.slug}_thumb.avif`;

                    return `
          <a href="shop.php?category=${cat.slug}"
             class="group flex h-[110px] items-center justify-between border-b border-r border-slate-200 bg-white px-4 transition hover:bg-slate-50">

            <div class="min-w-0">
              <h3 class="truncate text-[15px] font-semibold text-black">
                #${cat.name}
              </h3>

              <p class="mt-5 text-[14px] font-medium text-slate-500 group-hover:text-[#ff7a00]">
                Shop Now
              </p>
            </div>

            <div class="ml-4 flex h-[95px] w-[95px] shrink-0 items-center justify-center">
              <img
                src="${imgSrc}"
                alt="${cat.name}"
                class="max-h-[88px] max-w-[88px] object-contain transition duration-300 group-hover:scale-105"
                onerror="this.onerror=null; this.src='assets/logo/fabicon.png';"
              >
            </div>

          </a>
        `;
                }).join('');
            }
        } catch (error) {
            console.error('Error loading categories:', error);
        }
    }

    loadCategoryCarousel();
</script>