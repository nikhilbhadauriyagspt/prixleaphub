// Cart, Wishlist & Compare Management System for PrixLeap Hub

function getImagePath(images) {
    let img = "assets/logo/fabicon.png";
    try {
        const imgs = typeof images === 'string' ? JSON.parse(images) : images;
        if (imgs && imgs.length > 0) {
            const clean = imgs[0].replace(/\\/g, "/").replace(/^public\//, "").replace(/^products\//, "");
            const lastDot = clean.lastIndexOf(".");
            const base = lastDot !== -1 ? clean.substring(0, lastDot) : clean;
            img = `assets/products/${base}_thumb.avif`;
        }
    } catch(e) {}
    return img;
}

const Storage = {
    get(key) {
        try {
            const data = localStorage.getItem(key);
            return data ? JSON.parse(data) : [];
        } catch {
            return [];
        }
    },
    save(key, data) {
        localStorage.setItem(key, JSON.stringify(data));
        window.dispatchEvent(new CustomEvent(`${key}-updated`));
        this.updateCounts();
    },
    updateCounts() {
        // Update Cart Counts
        const cart = this.get('cart');
        const cartCount = cart.reduce((total, item) => total + item.quantity, 0);
        const cartTotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);

        document.querySelectorAll('.cart-count').forEach(el => {
            el.innerText = cartCount;
            el.classList.toggle('hidden', cartCount === 0);
        });

        document.querySelectorAll('.cart-count-text').forEach(el => {
            el.innerText = `${cartCount} Item${cartCount !== 1 ? 's' : ''}`;
        });

        document.querySelectorAll('.cart-total-text').forEach(el => {
            el.innerText = `$${cartTotal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        });

        // Update Wishlist Counts
        const wishlist = this.get('wishlist');
        const wishlistCount = wishlist.length;
        document.querySelectorAll('.wishlist-count').forEach(el => {
            el.innerText = wishlistCount;
            el.classList.toggle('hidden', wishlistCount === 0);
        });

        // Update Compare Counts
        const compare = this.get('compare');
        const compareCount = compare.length;
        document.querySelectorAll('.compare-count').forEach(el => {
            el.innerText = compareCount;
            el.classList.toggle('hidden', compareCount === 0);
        });
    }
};

const Cart = {
    get() { return Storage.get('cart'); },
    add(product, quantity = 1) {
        if (!product) return;
        let cart = this.get();
        const existingItem = cart.find(item => item.id === product.id);
        if (existingItem) {
            existingItem.quantity += quantity;
        } else {
            cart.push({ ...product, quantity });
        }
        Storage.save('cart', cart);
        UI.showToast(`${product.name} added to cart!`);
        UI.toggleDrawer('cart-drawer', true);
    },
    remove(productId) {
        let cart = this.get().filter(item => item.id !== productId);
        Storage.save('cart', cart);
    },
    updateQuantity(productId, quantity) {
        let cart = this.get();
        const item = cart.find(item => item.id === productId);
        if (item) {
            item.quantity = Math.max(0, parseInt(quantity));
            if (item.quantity === 0) return this.remove(productId);
        }
        Storage.save('cart', cart);
    },
    clear() { Storage.save('cart', []); },
    getCount() { return this.get().reduce((total, item) => total + item.quantity, 0); },
    getTotal() { return this.get().reduce((total, item) => total + (item.price * item.quantity), 0); }
};

const Wishlist = {
    get() { return Storage.get('wishlist'); },
    toggle(product) {
        let list = this.get();
        const exists = list.find(item => item.id === product.id);
        if (exists) {
            list = list.filter(item => item.id !== product.id);
            UI.showToast(`${product.name} removed from wishlist`, 'info');
        } else {
            list.push(product);
            UI.showToast(`${product.name} added to wishlist!`);
            UI.toggleDrawer('wishlist-drawer', true);
        }
        Storage.save('wishlist', list);
    },
    remove(productId) {
        let list = this.get().filter(item => item.id !== productId);
        Storage.save('wishlist', list);
    },
    isIn(productId) { return this.get().some(item => item.id === productId); }
};

const Compare = {
    get() { return Storage.get('compare'); },
    toggle(product) {
        let list = this.get();
        const exists = list.find(item => item.id === product.id);
        if (exists) {
            list = list.filter(item => item.id !== product.id);
            UI.showToast(`${product.name} removed from comparison`, 'info');
        } else {
            if (list.length >= 6) return UI.showToast('Max 6 products for comparison', 'error');
            list.push(product);
            UI.showToast(`${product.name} added to comparison!`);
            UI.toggleDrawer('compare-drawer', true);
        }
        Storage.save('compare', list);
    },
    remove(productId) {
        let list = this.get().filter(item => item.id !== productId);
        Storage.save('compare', list);
    },
    clear() {
        Storage.save('compare', []);
    }
};

const UI = {
    toggleDrawer(id, show) {
        const drawer = document.getElementById(id);
        const content = document.getElementById(`${id}-content`);
        const overlay = document.getElementById(`${id}-overlay`);
        if (!drawer) return;

        if (show) {
            drawer.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                content.classList.remove('translate-x-full');
                overlay.classList.add('opacity-100');
            }, 10);
            if (id === 'cart-drawer') renderCartDrawer();
            if (id === 'wishlist-drawer') renderWishlistDrawer();
            if (id === 'compare-drawer') renderCompareDrawer();
        } else {
            content.classList.add('translate-x-full');
            overlay.classList.remove('opacity-100');
            document.body.style.overflow = '';
            setTimeout(() => drawer.classList.add('hidden'), 300);
        }
    },

    toggleSearchOverlay(show) {
        const overlay = document.getElementById('search-overlay');
        const content = document.getElementById('search-overlay-content');
        if (show) {
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                content.classList.remove('translate-x-full');
                document.getElementById('global-search-input')?.focus();
            }, 10);
        } else {
            content.classList.add('translate-x-full');
            document.body.style.overflow = '';
            setTimeout(() => overlay.classList.add('hidden'), 300);
        }
    },

    showToast(message, type = 'success') {
        const toast = document.createElement('div');
        const bgColor = type === 'error' ? 'bg-red-500' : 'bg-slate-900';
        toast.className = `fixed bottom-10 left-1/2 -translate-x-1/2 z-[7000] ${bgColor} text-white px-8 py-4 rounded-2xl shadow-2xl font-bold text-sm tracking-wide transition-all transform translate-y-20 opacity-0`;
        toast.innerHTML = `<div class="flex items-center gap-3"><i data-lucide="${type === 'success' ? 'check-circle-2' : 'info'}" class="w-5 h-5"></i> ${message}</div>`;
        document.body.appendChild(toast);
        lucide.createIcons();
        setTimeout(() => {
            toast.classList.remove('translate-y-20', 'opacity-0');
        }, 10);
        setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }
};

function renderCartDrawer() {
    const cart = Cart.get();
    const container = document.getElementById('cart-drawer-items');
    const footer = document.getElementById('cart-drawer-footer');
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="flex h-full flex-col items-center justify-center text-center p-10">
                <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-2xl bg-slate-50 text-slate-300">
                    <i data-lucide="shopping-bag" class="w-10 h-10"></i>
                </div>
                <h3 class="text-lg font-bold text-[#10142b]">Your Cart is Empty</h3>
                <p class="mt-2 text-sm text-slate-400">Add premium printers to get started.</p>
            </div>
        `;
        footer.classList.add('hidden');
    } else {
        container.innerHTML = cart.map(item => {
            let img = "assets/logo/fabicon.png";
            try {
                const imgs = typeof item.images === 'string' ? JSON.parse(item.images) : item.images;
                if (imgs?.length > 0) {
                    const clean = imgs[0].replace(/\\/g, "/").replace(/^public\//, "").replace(/^products\//, "");
                    img = `assets/products/${clean.substring(0, clean.lastIndexOf("."))}_thumb.avif`;
                }
            } catch(e) {}
            
            return `
                <div class="relative flex gap-4 rounded-2xl border border-slate-100 bg-white p-4 group">
                    <a href="product-detail.php?slug=${item.slug}" class="h-20 w-20 shrink-0 rounded-xl bg-slate-50 p-2 flex items-center justify-center">
                        <img src="${img}" class="max-h-full max-w-full object-contain mix-blend-multiply" onerror="this.src='assets/logo/fabicon.png'">
                    </a>
                    <div class="min-w-0 flex-1">
                        <a href="product-detail.php?slug=${item.slug}" class="line-clamp-1 text-sm font-bold text-[#10142b] hover:text-[#05718A] transition-colors">${item.name}</a>
                        <p class="mt-1 text-sm font-black text-[#05718A]">$${item.price.toLocaleString()} <span class="ml-1 text-xs font-medium text-slate-400">x ${item.quantity}</span></p>
                        <div class="mt-3 inline-flex h-8 items-center rounded-lg border border-slate-100 bg-slate-50">
                            <button onclick="Cart.updateQuantity(${item.id}, ${item.quantity - 1})" class="px-2.5 text-slate-400 hover:text-[#05718A]"><i data-lucide="minus" class="w-3.5 h-3.5"></i></button>
                            <span class="px-2 text-xs font-bold text-slate-700">${item.quantity}</span>
                            <button onclick="Cart.updateQuantity(${item.id}, ${item.quantity + 1})" class="px-2.5 text-slate-400 hover:text-[#05718A]"><i data-lucide="plus" class="w-3.5 h-3.5"></i></button>
                        </div>
                    </div>
                    <button onclick="Cart.remove(${item.id})" class="absolute top-4 right-4 text-slate-300 hover:text-red-500 transition-colors">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            `;
        }).join('');
        
        document.getElementById('cart-subtotal').innerText = `$${Cart.getTotal().toLocaleString()}`;
        document.getElementById('cart-total').innerText = `$${Cart.getTotal().toLocaleString()}`;
        footer.classList.remove('hidden');
    }
    lucide.createIcons();
}

function renderWishlistDrawer() {
    const list = Wishlist.get();
    const container = document.getElementById('wishlist-drawer-items');
    if (list.length === 0) {
        container.innerHTML = `<div class="py-20 text-center text-slate-400 text-sm font-bold uppercase tracking-widest">Wishlist is empty</div>`;
    } else {
        container.innerHTML = list.map(item => `
            <div class="flex items-center gap-4 p-4 border border-slate-100 rounded-2xl bg-white group">
                <div class="w-16 h-16 bg-slate-50 rounded-xl p-2 shrink-0">
                    <img src="${getImagePath(item.images)}" class="w-full h-full object-contain mix-blend-multiply" onerror="this.src='assets/logo/fabicon.png'">
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="text-sm font-bold text-slate-800 line-clamp-1">${item.name}</h4>
                    <p class="text-[#05718A] font-bold text-xs">$${item.price.toLocaleString()}</p>
                </div>
                <button onclick="Wishlist.remove(${item.id})" class="text-slate-300 hover:text-red-500"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
            </div>
        `).join('');
    }
    lucide.createIcons();
}

function renderCompareDrawer() {
    const list = Compare.get();
    const container = document.getElementById('compare-drawer-items');
    if (list.length === 0) {
        container.innerHTML = `<div class="py-20 text-center text-slate-400 text-sm font-bold uppercase tracking-widest">No items to compare</div>`;
    } else {
        container.innerHTML = list.map(item => `
            <div class="flex items-center gap-4 p-4 border border-slate-100 rounded-2xl bg-white group">
                <div class="w-16 h-16 bg-slate-50 rounded-xl p-2 shrink-0">
                    <img src="${getImagePath(item.images)}" class="w-full h-full object-contain mix-blend-multiply" onerror="this.src='assets/logo/fabicon.png'">
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="text-sm font-bold text-slate-800 line-clamp-1">${item.name}</h4>
                </div>
                <button onclick="Compare.remove(${item.id})" class="text-slate-300 hover:text-red-500"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
            </div>
        `).join('');
    }
    lucide.createIcons();
}

// Listen for updates
window.addEventListener('cart-updated', renderCartDrawer);
window.addEventListener('wishlist-updated', renderWishlistDrawer);
window.addEventListener('compare-updated', renderCompareDrawer);

// Global Search Logic
let searchTimer;
async function handleGlobalSearch(val) {
    const container = document.getElementById('search-results-container');
    const loading = document.getElementById('search-loading');
    
    if (val.length < 2) {
        container.innerHTML = '';
        loading.classList.add('hidden');
        return;
    }

    loading.classList.remove('hidden');
    clearTimeout(searchTimer);
    
    searchTimer = setTimeout(async () => {
        try {
            const res = await fetch(`https://api.inklivo.shop/public/products?search=${encodeURIComponent(val)}&limit=6`);
            const data = await res.json();
            loading.classList.add('hidden');
            
            if (data.status === 'success' && data.data.length > 0) {
                container.innerHTML = data.data.map(p => `
                    <a href="product-detail.php?slug=${p.slug}" class="flex items-center gap-5 p-4 bg-white hover:bg-blue-50 rounded-2xl border border-slate-50 transition-all group">
                        <div class="w-16 h-16 bg-white border border-slate-50 rounded-xl p-2 shrink-0 group-hover:scale-105 transition-transform">
                            <img src="${getImagePath(p.images)}" class="w-full h-full object-contain mix-blend-multiply" onerror="this.src='assets/logo/fabicon.png'">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-slate-900 text-sm line-clamp-1 group-hover:text-[#05718A]">${p.name}</h4>
                            <p class="text-[#05718A] font-black text-xs mt-1">$${Number(p.price).toLocaleString()}</p>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300 group-hover:text-[#05718A] transition-all"></i>
                    </a>
                `).join('');
                lucide.createIcons();
            } else {
                container.innerHTML = `<div class="text-center py-10 text-slate-400 font-bold text-xs uppercase tracking-widest">No products found</div>`;
            }
        } catch (e) {
            loading.classList.add('hidden');
        }
    }, 400);
}

// Initialize on DOM Load
document.addEventListener('DOMContentLoaded', () => {
    Storage.updateCounts();
});
