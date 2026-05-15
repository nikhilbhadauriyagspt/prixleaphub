<!-- CART DRAWER -->
<div id="cart-drawer" class="fixed inset-0 z-[6000] hidden">
    <div id="cart-drawer-overlay" class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity duration-300 opacity-0" onclick="UI.toggleDrawer('cart-drawer', false)"></div>
    <div id="cart-drawer-content" class="absolute right-0 top-0 bottom-0 w-full max-w-[440px] bg-[#eef1f5] shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300">
        <div class="p-6 bg-white border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-[#10142b]">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
                <h2 class="text-lg font-bold text-[#10142b]">My Shopping Cart</h2>
            </div>
            <button onclick="UI.toggleDrawer('cart-drawer', false)" class="w-10 h-10 rounded-full hover:bg-slate-50 flex items-center justify-center text-slate-400 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div id="cart-drawer-items" class="flex-1 overflow-y-auto p-6 space-y-4 custom-scrollbar">
            <!-- Items loaded via JS -->
        </div>

        <div id="cart-drawer-footer" class="p-8 bg-white border-t border-slate-100 space-y-6 hidden">
            <div class="space-y-3">
                <div class="flex justify-between text-sm font-medium text-slate-500">
                    <span>Subtotal</span>
                    <span id="cart-subtotal" class="text-[#10142b] font-bold">$0</span>
                </div>
                <div class="flex justify-between text-sm font-medium text-slate-500">
                    <span>Shipping</span>
                    <span class="text-emerald-500 font-bold uppercase tracking-widest text-[10px]">Free</span>
                </div>
                <div class="pt-4 border-t border-slate-50 flex justify-between items-center">
                    <span class="font-bold text-[#10142b]">Total Amount</span>
                    <span id="cart-total" class="text-2xl font-black text-[#05718A] tracking-tighter">$0</span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <a href="cart.php" class="h-14 rounded-xl border-2 border-slate-900 text-slate-900 font-bold text-xs uppercase tracking-widest flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all">View Cart</a>
                <a href="checkout.php" class="h-14 rounded-xl bg-slate-900 text-white font-bold text-xs uppercase tracking-widest flex items-center justify-center hover:bg-[#05718A] transition-all shadow-lg">Checkout</a>
            </div>
        </div>
    </div>
</div>

<!-- WISHLIST DRAWER -->
<div id="wishlist-drawer" class="fixed inset-0 z-[6000] hidden">
    <div id="wishlist-drawer-overlay" class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity duration-300 opacity-0" onclick="UI.toggleDrawer('wishlist-drawer', false)"></div>
    <div id="wishlist-drawer-content" class="absolute right-0 top-0 bottom-0 w-full max-w-[400px] bg-[#eef1f5] shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300">
        <div class="p-6 bg-white border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#10142b]">My Wishlist</h2>
            <button onclick="UI.toggleDrawer('wishlist-drawer', false)" class="text-slate-400 hover:text-red-500"><i data-lucide="x" class="w-6 h-6"></i></button>
        </div>
        <div id="wishlist-drawer-items" class="flex-1 overflow-y-auto p-6 space-y-4 custom-scrollbar"></div>
    </div>
</div>

<!-- COMPARE DRAWER -->
<div id="compare-drawer" class="fixed inset-0 z-[6000] hidden">
    <div id="compare-drawer-overlay" class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity duration-300 opacity-0" onclick="UI.toggleDrawer('compare-drawer', false)"></div>
    <div id="compare-drawer-content" class="absolute right-0 top-0 bottom-0 w-full max-w-[400px] bg-[#eef1f5] shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300">
        <div class="p-6 bg-white border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#10142b]">Product Comparison</h2>
            <button onclick="UI.toggleDrawer('compare-drawer', false)" class="text-slate-400 hover:text-blue-500"><i data-lucide="x" class="w-6 h-6"></i></button>
        </div>
        <div id="compare-drawer-items" class="flex-1 overflow-y-auto p-6 space-y-4 custom-scrollbar"></div>
        <div class="p-6 bg-white border-t border-slate-100">
            <a href="compare.php" class="w-full h-14 bg-slate-900 text-white font-bold rounded-xl uppercase text-xs tracking-[0.2em] hover:bg-[#ff7a00] transition-all flex items-center justify-center shadow-lg shadow-slate-200">
                Compare Now
            </a>
        </div>
    </div>
</div>

<!-- SEARCH OVERLAY -->
<div id="search-overlay" class="fixed inset-0 z-[6000] hidden">
    <div id="search-overlay-backdrop" class="absolute inset-0 bg-slate-900/40 backdrop-blur-md" onclick="UI.toggleSearchOverlay(false)"></div>
    <div id="search-overlay-content" class="absolute right-0 top-0 bottom-0 w-full max-w-[520px] bg-white shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300">
        <div class="p-8 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center border border-blue-100">
                    <i data-lucide="search" class="text-[#4254e8] w-6 h-6"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 leading-none">Global Search</h2>
                    <p class="text-[10px] font-black tracking-widest text-[#4254e8] mt-1.5 uppercase">Catalog Discovery</p>
                </div>
            </div>
            <button onclick="UI.toggleSearchOverlay(false)" class="h-11 w-11 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-[#4254e8] transition-all">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto custom-scrollbar p-8">
            <div class="relative group mb-10">
                <input
                    type="text"
                    id="global-search-input"
                    oninput="handleGlobalSearch(this.value)"
                    placeholder="Search for printers, ink, series..."
                    class="w-full h-16 bg-slate-50 px-14 text-lg font-bold text-slate-900 outline-none border border-slate-200 rounded-3xl focus:border-[#4254e8] focus:bg-white transition-all"
                >
                <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-[#4254e8] w-6 h-6"></i>
                <div id="search-loading" class="absolute right-5 top-1/2 -translate-y-1/2 hidden">
                    <div class="w-5 h-5 border-2 border-[#4254e8] border-t-transparent rounded-full animate-spin"></div>
                </div>
            </div>

            <div id="search-results-container" class="space-y-4">
                <!-- Live results -->
                <div class="space-y-10">
                    <div>
                        <h3 class="text-[10px] font-black text-slate-400 tracking-[0.2em] mb-5 flex items-center gap-2 uppercase">
                            <i data-lucide="trending-up" class="w-4 h-4 text-[#4254e8]"></i> Trending Right Now
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <button onclick="handleGlobalSearch('LaserJet')" class="px-5 py-3 bg-slate-50 hover:bg-[#4254e8] hover:text-white text-xs font-bold rounded-xl transition-all border border-slate-100">LaserJet</button>
                            <button onclick="handleGlobalSearch('Ink Tank')" class="px-5 py-3 bg-slate-50 hover:bg-[#4254e8] hover:text-white text-xs font-bold rounded-xl transition-all border border-slate-100">Ink Tank</button>
                            <button onclick="handleGlobalSearch('Pixma')" class="px-5 py-3 bg-slate-50 hover:bg-[#4254e8] hover:text-white text-xs font-bold rounded-xl transition-all border border-slate-100">Pixma</button>
                            <button onclick="handleGlobalSearch('Wireless')" class="px-5 py-3 bg-slate-50 hover:bg-[#4254e8] hover:text-white text-xs font-bold rounded-xl transition-all border border-slate-100">Wireless</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
