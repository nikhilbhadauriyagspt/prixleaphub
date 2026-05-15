<?php
$pageTitle = "Shopping Cart - PrixLeap Hub";
include 'includes/header.php';
?>

<div class="min-h-screen bg-[#eef1f5] font-sans text-slate-900 pb-20">
    <!-- Header -->
    <div class="bg-white border-b border-slate-100 py-16 shadow-sm">
        <div class="max-w-[1700px] mx-auto px-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-1.5 h-10 bg-[#05718A] rounded-full"></div>
                <h1 class="text-4xl md:text-5xl font-bold tracking-tight">Shopping Cart</h1>
            </div>
            <p class="text-slate-500 font-medium text-lg">Review your selection before proceeding to secure checkout.</p>
        </div>
    </div>

    <div class="max-w-[1700px] mx-auto px-6 mt-16">
        <div id="cart-content" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Cart items will be loaded here -->
            <div class="lg:col-span-full py-40 text-center bg-white rounded-[40px] border border-slate-100 shadow-xl shadow-slate-200/50">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i data-lucide="shopping-cart" class="w-10 h-10 text-slate-300"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-900 mb-4">Your Cart is Empty</h2>
                <p class="text-slate-500 mb-10 max-w-md mx-auto">Looks like you haven't added any premium hardware to your cart yet.</p>
                <a href="shop.php" class="inline-flex items-center gap-3 bg-[#05718A] text-white px-10 py-4 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-[#045a6e] transition-all shadow-lg shadow-[#05718A]/20">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Start Shopping
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function renderCart() {
        const cart = Cart.get();
        const container = document.getElementById('cart-content');

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="lg:col-span-full py-40 text-center bg-white rounded-[40px] border border-slate-100 shadow-xl shadow-slate-200/50">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8">
                        <i data-lucide="shopping-cart" class="w-10 h-10 text-slate-300"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-4">Your Cart is Empty</h2>
                    <p class="text-slate-500 mb-10 max-w-md mx-auto">Looks like you haven't added any premium hardware to your cart yet.</p>
                    <a href="shop.php" class="inline-flex items-center gap-3 bg-[#05718A] text-white px-10 py-4 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-[#045a6e] transition-all shadow-lg shadow-[#05718A]/20">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        Start Shopping
                    </a>
                </div>
            `;
            lucide.createIcons();
            return;
        }

        const subtotal = Cart.getTotal();

        let html = `
            <!-- ITEMS COLUMN -->
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white rounded-[32px] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="font-bold text-lg text-slate-900">Items (${Cart.getCount()})</h3>
                        <button onclick="Cart.clear()" class="text-[11px] font-bold text-red-500 uppercase tracking-widest hover:underline transition-all">Clear All</button>
                    </div>
                    <div class="divide-y divide-slate-50">
        `;

        html += cart.map(item => {
            let img = "assets/logo/fabicon.png";
            try {
                const imgs = typeof item.images === 'string' ? JSON.parse(item.images) : item.images;
                if (imgs && imgs.length > 0) {
                    const clean = imgs[0].replace(/\\/g, "/").replace(/^public\//, "").replace(/^products\//, "");
                    const base = clean.substring(0, clean.lastIndexOf("."));
                    img = `assets/products/${base}_thumb.avif`;
                }
            } catch(e) {}

            return `
                <div class="p-8 flex flex-col md:flex-row gap-8 items-center group">
                    <div class="w-32 h-32 bg-slate-50 rounded-2xl flex items-center justify-center p-4 shrink-0 border border-slate-50 group-hover:bg-white transition-all">
                        <img src="${img}" class="w-full h-full object-contain mix-blend-multiply" onerror="this.src='assets/logo/fabicon.png'">
                    </div>
                    <div class="flex-1 space-y-2 text-center md:text-left">
                        <h4 class="font-bold text-slate-900 text-lg line-clamp-1">${item.name}</h4>
                        <div class="flex items-center justify-center md:justify-start gap-4">
                            <span class="text-[#05718A] font-bold">$${Number(item.price).toLocaleString()}</span>
                            <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                            <span class="text-slate-400 text-sm font-medium uppercase tracking-wider">In Stock</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-6 shrink-0">
                        <div class="flex items-center bg-slate-50 border border-slate-200 p-1 rounded-xl">
                            <button onclick="Cart.updateQuantity(${item.id}, ${item.quantity - 1})" class="w-8 h-8 flex items-center justify-center hover:bg-white rounded-lg transition-all"><i data-lucide="minus" class="w-3.5 h-3.5"></i></button>
                            <span class="w-10 text-center font-bold text-sm">${item.quantity}</span>
                            <button onclick="Cart.updateQuantity(${item.id}, ${item.quantity + 1})" class="w-8 h-8 flex items-center justify-center hover:bg-white rounded-lg transition-all"><i data-lucide="plus" class="w-3.5 h-3.5"></i></button>
                        </div>
                        <div class="text-right min-w-[100px]">
                            <p class="font-bold text-slate-900">$${(item.price * item.quantity).toLocaleString()}</p>
                        </div>
                        <button onclick="Cart.remove(${item.id})" class="text-slate-300 hover:text-red-500 transition-all ml-4">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
            `;
        }).join('');

        html += `
                    </div>
                </div>
                <div class="flex items-center gap-4 p-8 bg-slate-900 rounded-[32px] text-white shadow-2xl">
                    <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center">
                        <i data-lucide="truck" class="w-7 h-7 text-[#05718A]"></i>
                    </div>
                    <div>
                        <p class="font-bold text-lg">Free Express Shipping</p>
                        <p class="text-slate-400 text-sm font-medium">Your order qualifies for complimentary doorstep delivery.</p>
                    </div>
                </div>
            </div>

            <!-- SUMMARY COLUMN -->
            <div class="lg:col-span-4">
                <div class="bg-white p-10 rounded-[40px] border border-slate-100 shadow-2xl shadow-slate-200/50 sticky top-32">
                    <h3 class="text-xl font-bold mb-10 text-slate-900 tracking-tight">Order Summary</h3>
                    
                    <div class="space-y-6 mb-10">
                        <div class="flex justify-between text-[15px] text-slate-500 font-medium">
                            <span>Subtotal</span>
                            <span class="text-slate-900 font-bold">$${subtotal.toLocaleString()}</span>
                        </div>
                        <div class="flex justify-between text-[15px] text-slate-500 font-medium">
                            <span>Shipping</span>
                            <span class="text-emerald-500 font-bold tracking-widest">FREE</span>
                        </div>
                        <div class="pt-8 border-t border-slate-50 flex justify-between items-center">
                            <span class="font-bold text-slate-900 text-lg uppercase tracking-tight">Total</span>
                            <span class="font-bold text-4xl text-[#05718A] tracking-tighter">$${subtotal.toLocaleString()}</span>
                        </div>
                    </div>

                    <a href="checkout.php" class="w-full bg-slate-900 text-white h-16 rounded-2xl font-bold text-sm uppercase tracking-[0.2em] transition-all hover:bg-[#05718A] shadow-xl shadow-slate-200 flex items-center justify-center gap-4 group">
                        Secure Checkout
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-2 transition-transform"></i>
                    </a>

                    <div class="mt-10 pt-10 border-t border-slate-50 space-y-6 text-center">
                        <div class="flex items-center justify-center gap-3 text-slate-400 font-bold text-[10px] uppercase tracking-widest">
                            <i data-lucide="shield-check" class="text-emerald-500 w-4 h-4"></i>
                            <span>Secure SSL Encryption</span>
                        </div>
                        <div class="flex items-center justify-center gap-4 opacity-40">
                             <img src="https://www.paypalobjects.com/digitalassets/c/website/logo/full-text/pp_fc_hl.svg" class="h-4" />
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.innerHTML = html;
        lucide.createIcons();
    }

    window.addEventListener('cart-updated', renderCart);
    renderCart();
</script>

<?php include 'includes/footer.php'; ?>
