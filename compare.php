<?php
$pageTitle = "Product Comparison - PrixLeap Hub";
$pageDescription = "Compare different printer models side-by-side at PrixLeap Hub to find the perfect printing solution for your needs.";
include 'includes/header.php';
?>

<div class="min-h-screen bg-[#eef1f5] font-sans text-slate-900 pb-20">
    <!-- Header -->
    <div class="bg-white border-b border-slate-200 py-12 md:py-16 shadow-sm">
        <div class="max-w-[1800px] mx-auto px-6">
            <nav class="flex items-center gap-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-6">
                <a href="index.php" class="hover:text-[#ff7a00] transition-colors">Home</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-slate-600">Product Comparison</span>
            </nav>
            <div class="flex items-start gap-4">
                <div class="w-1.5 h-10 bg-[#ff7a00] shrink-0 mt-1"></div>
                <h1 class="text-3xl md:text-5xl font-extrabold text-[#222] tracking-tight uppercase">Compare Products</h1>
            </div>
        </div>
    </div>

    <div class="max-w-[1800px] mx-auto px-6 mt-12">
        <div class="mb-8 flex justify-end" id="compare-actions">
            <button onclick="clearCompare()" class="flex items-center gap-2 text-slate-400 hover:text-red-500 font-bold text-xs uppercase tracking-widest transition-all">
                <i data-lucide="trash-2" class="w-4 h-4"></i> Clear All Comparison
            </button>
        </div>
        
        <div id="compare-content" class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto custom-scrollbar">
            <!-- Comparison Table loaded via JS -->
            <div id="compare-loading" class="py-24 text-center">
                <i data-lucide="loader-2" class="w-10 h-10 text-[#ff7a00] animate-spin mx-auto mb-4"></i>
                <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Loading comparison data...</p>
            </div>
        </div>

        <div id="compare-empty" class="hidden py-24 text-center bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                <i data-lucide="git-compare" class="w-10 h-10"></i>
            </div>
            <h2 class="text-2xl font-bold text-[#222] mb-4">No products to compare</h2>
            <p class="text-slate-500 mb-8 max-w-md mx-auto">Add products to your comparison list from the shop to see them side-by-side.</p>
            <a href="shop.php" class="inline-flex items-center gap-3 bg-[#222] text-white px-10 py-4 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-[#ff7a00] transition-all shadow-lg">
                Browse Shop
            </a>
        </div>
    </div>
</div>

<script>
    function renderComparePage() {
        const list = Compare.get();
        const content = document.getElementById('compare-content');
        const empty = document.getElementById('compare-empty');
        const loading = document.getElementById('compare-loading');

        if (list.length === 0) {
            content.classList.add('hidden');
            empty.classList.remove('hidden');
            return;
        }

        content.classList.remove('hidden');
        empty.classList.add('hidden');

        let html = `
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="p-8 border-b border-slate-100 min-w-[250px] bg-slate-50/50">
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Specifications</span>
                        </th>
                        ${list.map(p => `
                            <th class="p-8 border-b border-slate-100 min-w-[300px] group relative">
                                <button onclick="removeFromCompare(${p.id})" class="absolute top-4 right-4 text-slate-300 hover:text-red-500 transition-colors">
                                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                                </button>
                                <div class="aspect-square bg-slate-50 rounded-xl mb-6 p-6 flex items-center justify-center overflow-hidden">
                                    <img src="${getImagePath(p.images)}" class="max-h-full max-w-full object-contain mix-blend-multiply group-hover:scale-105 transition-transform duration-500">
                                </div>
                                <h3 class="text-lg font-extrabold text-[#222] line-clamp-2 h-14 leading-tight">${p.name}</h3>
                                <div class="mt-4 flex items-baseline gap-2">
                                    <span class="text-2xl font-black text-[#ff7a00]">$${Number(p.price).toLocaleString()}</span>
                                </div>
                                <button onclick='Cart.add(${JSON.stringify(p)})' class="w-full mt-6 h-12 bg-[#222] text-white rounded-lg font-bold text-[11px] uppercase tracking-widest hover:bg-[#ff7a00] transition-all flex items-center justify-center gap-2">
                                    <i data-lucide="shopping-cart" class="w-4 h-4"></i> Add to Cart
                                </button>
                            </th>
                        `).join('')}
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="p-8 border-b border-slate-50 bg-slate-50/30 text-xs font-bold uppercase text-slate-400 tracking-wider">Description</td>
                        ${list.map(p => `
                            <td class="p-8 border-b border-slate-50 align-top">
                                <p class="text-sm text-slate-500 leading-relaxed line-clamp-6">${p.description || 'Professional printing solution designed for high-quality results and efficiency.'}</p>
                            </td>
                        `).join('')}
                    </tr>
                    <tr>
                        <td class="p-8 border-b border-slate-50 bg-slate-50/30 text-xs font-bold uppercase text-slate-400 tracking-wider">Features</td>
                        ${list.map(p => `
                            <td class="p-8 border-b border-slate-50 align-top">
                                <ul class="space-y-3">
                                    <li class="flex items-center gap-2 text-[13px] font-medium text-slate-600">
                                        <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i> High Resolution
                                    </li>
                                    <li class="flex items-center gap-2 text-[13px] font-medium text-slate-600">
                                        <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i> Wireless Enabled
                                    </li>
                                    <li class="flex items-center gap-2 text-[13px] font-medium text-slate-600">
                                        <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i> Energy Efficient
                                    </li>
                                </ul>
                            </td>
                        `).join('')}
                    </tr>
                    <tr>
                        <td class="p-8 border-b border-slate-50 bg-slate-50/30 text-xs font-bold uppercase text-slate-400 tracking-wider">Availability</td>
                        ${list.map(p => `
                            <td class="p-8 border-b border-slate-50">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> In Stock
                                </span>
                            </td>
                        `).join('')}
                    </tr>
                </tbody>
            </table>
        `;

        content.innerHTML = html;
        if (window.lucide) lucide.createIcons();
    }

    function removeFromCompare(id) {
        Compare.remove(id);
        renderComparePage();
    }

    function clearCompare() {
        if (confirm('Are you sure you want to clear all products from comparison?')) {
            Compare.clear();
            renderComparePage();
        }
    }

    // Update page when comparison list changes
    window.addEventListener('compare-updated', renderComparePage);

    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(renderComparePage, 300); // Small delay to ensure scripts are ready
    });
</script>

<?php include 'includes/footer.php'; ?>