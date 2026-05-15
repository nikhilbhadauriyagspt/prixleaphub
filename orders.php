<?php
$pageTitle = "Order Registry | PrixLeap Hub";
$pageDescription = "Access your PrixLeap Hub order history and track shipments of your printing hardware.";
include 'includes/header.php';
?>

<div class="min-h-screen bg-white font-sans text-slate-900 pb-20">
    <!-- --- PAGE HEADER --- -->
    <div class="bg-white border-b border-slate-100 py-12 md:py-16 mb-12 shadow-sm">
        <div class="max-w-[1700px] mx-auto px-6">
            <nav class="flex items-center gap-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-6">
                <a href="index.php" class="hover:text-[#05718A] transition-colors">Home</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-[#05718A]">Order History</span>
            </nav>
            <div class="flex items-start gap-4">
                <div class="w-1.5 h-10 bg-[#05718A] shrink-0 mt-1"></div>
                <h1 class="text-3xl md:text-5xl font-bold tracking-tight uppercase">Order Registry</h1>
            </div>
        </div>
    </div>

    <div id="orders-page-content" class="max-w-[1700px] mx-auto px-6">
        <!-- Guest Tracking Form (if not logged in) -->
        <div id="guest-tracking" class="hidden text-center pt-12">
            <div class="bg-white p-12 border border-slate-200 max-w-2xl mx-auto rounded-3xl shadow-xl">
                <div class="w-20 h-20 bg-[#F9FAFB] border border-slate-100 text-slate-900 flex items-center justify-center mx-auto mb-10 rounded-2xl">
                    <i data-lucide="package" class="w-10 h-10"></i>
                </div>
                <h2 class="text-2xl font-bold mb-3 uppercase tracking-tight">Access Your Shipment Data</h2>
                <p class="text-slate-500 font-medium mb-12">Provide the professional email address used during procurement to view real-time status.</p>

                <form onsubmit="handleGuestSearch(event)" class="space-y-6 text-left">
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-400 uppercase tracking-widest ml-1">Business Email</label>
                        <input
                            required type="email"
                            id="guest-email"
                            placeholder="professional@company.com"
                            class="w-full h-14 px-6 bg-[#F9FAFB] border border-slate-200 outline-none focus:border-[#05718A] text-[15px] font-medium transition-all rounded-xl"
                        />
                    </div>
                    <button
                        type="submit"
                        id="guest-search-btn"
                        class="w-full h-16 bg-slate-900 text-white font-bold text-sm uppercase tracking-[0.2em] hover:bg-[#05718A] transition-all flex items-center justify-center gap-3 rounded-xl shadow-lg"
                    >
                        Execute Query <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
                </form>

                <div class="mt-12 pt-8 border-t border-slate-100">
                    <p class="text-sm font-medium text-slate-500">Already registered? <a href="login.php" class="text-[#05718A] font-bold hover:underline">Access Registry</a></p>
                </div>
            </div>
        </div>

        <!-- Orders List (for logged in or guest result) -->
        <div id="orders-list-container" class="hidden space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-50 border border-blue-100 text-[#05718A] px-4 py-1.5 text-xs font-bold uppercase tracking-widest rounded-lg">
                        <span id="order-count">0</span> Units Found
                    </div>
                    <p class="text-slate-400 font-bold text-xs uppercase tracking-widest">Historical Procurement Data</p>
                </div>
            </div>

            <div id="orders-grid" class="space-y-10">
                <!-- Orders will be injected here -->
            </div>
        </div>

        <!-- Loading State -->
        <div id="orders-loading" class="flex flex-col items-center justify-center py-32">
             <i data-lucide="loader-2" class="w-10 h-10 text-[#05718A] animate-spin mb-6"></i>
             <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Accessing Registry Data...</p>
        </div>

        <!-- Empty State -->
        <div id="orders-empty" class="hidden bg-[#F9FAFB] border border-slate-100 p-20 text-center rounded-3xl">
            <i data-lucide="package" class="w-12 h-12 text-slate-200 mx-auto mb-6"></i>
            <h3 class="text-2xl font-bold mb-2 uppercase tracking-tight">No Units Found</h3>
            <p class="text-slate-500 mb-10 font-medium">No order manifests were detected for this email registry.</p>
            <a href="shop.php" class="bg-black text-white px-10 py-4 font-bold text-xs uppercase tracking-widest hover:bg-[#05718A] transition-all inline-flex items-center gap-3 rounded-xl shadow-lg">
              Browse Inventory <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
        </div>
    </div>
</div>

<!-- Tracking Modal -->
<div id="tracking-modal" class="fixed inset-0 z-[5000] hidden">
    <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm" onclick="closeTracking()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-2xl bg-white shadow-2xl border-l-8 border-[#05718A] rounded-r-3xl overflow-hidden">
        <div class="bg-slate-950 text-white px-8 py-6 flex items-center justify-between">
            <div class="space-y-1">
                <h2 class="text-xl font-bold uppercase tracking-tight">Shipment Status</h2>
                <p id="track-order-id" class="text-[10px] font-bold text-blue-500 uppercase tracking-widest">Registry ID: #RP-000</p>
            </div>
            <button onclick="closeTracking()" class="w-10 h-10 border border-white/10 flex items-center justify-center hover:bg-red-600 transition-all">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="p-12">
            <div class="relative space-y-10" id="tracking-steps">
                <!-- Steps injected here -->
            </div>
        </div>

        <div class="bg-[#F9FAFB] p-8 border-t border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-4 text-xs font-bold uppercase tracking-widest text-slate-900">
                <div class="w-10 h-10 bg-white border border-slate-200 flex items-center justify-center text-[#05718A] rounded-lg shadow-sm">
                    <i data-lucide="truck" class="w-5 h-5"></i>
                </div>
                <span>PrixLeap Hub Logistic Protocol</span>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">ETA Deployment</p>
                <p class="text-sm font-bold text-slate-900 uppercase">2-3 Business Days</p>
            </div>
        </div>
    </div>
</div>

<script>
    const user = JSON.parse(localStorage.getItem('user') || 'null');
    const statusMap = [
        { key: 'pending', label: 'Manifest Received', icon: 'clock', desc: 'Your order request has been logged.' },
        { key: 'processing', label: 'Inventory Prep', icon: 'package', desc: 'Hardware units are being configured.' },
        { key: 'shipped', label: 'In Transit', icon: 'truck', desc: 'Package has been dispatched for logistics.' },
        { key: 'out_for_delivery', label: 'Local Deployment', icon: 'map-pin', desc: 'Final stage of delivery is active.' },
        { key: 'delivered', label: 'Delivered', icon: 'check-circle-2', desc: 'Successful unit handover confirmed.' }
    ];

    async function fetchOrders(email = null) {
        document.getElementById('orders-loading').classList.remove('hidden');
        document.getElementById('orders-list-container').classList.add('hidden');
        document.getElementById('orders-empty').classList.add('hidden');
        document.getElementById('guest-tracking').classList.add('hidden');

        try {
            const identifier = user ? `user_id=${user.id}` : `email=${email}`;
            const res = await fetch(`https://api.inklivo.shop/public/orders?${identifier}`);
            const data = await res.json();
            
            document.getElementById('orders-loading').classList.add('hidden');
            
            if (data.status === 'success' && data.data.length > 0) {
                renderOrders(data.data);
            } else {
                document.getElementById('orders-empty').classList.remove('hidden');
            }
        } catch (e) {
            console.error(e);
            document.getElementById('orders-loading').classList.add('hidden');
            document.getElementById('orders-empty').classList.remove('hidden');
        }
    }

    function renderOrders(orders) {
        const container = document.getElementById('orders-list-container');
        const grid = document.getElementById('orders-grid');
        document.getElementById('order-count').innerText = orders.length;
        
        grid.innerHTML = orders.map(order => `
            <div class="bg-white border border-slate-200 transition-all hover:border-[#05718A] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl">
                <div class="bg-[#F9FAFB] border-b border-slate-100 px-8 py-6 grid grid-cols-2 lg:grid-cols-4 gap-8 text-[11px] font-bold uppercase tracking-widest">
                    <div>
                        <p class="text-slate-400 mb-2">Registry Date</p>
                        <p class="text-slate-900">${new Date(order.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 mb-2">Total Amount</p>
                        <p class="text-slate-900 text-lg tracking-tight">$${Number(order.total_amount).toLocaleString()}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 mb-2">Logistic Destination</p>
                        <div class="group relative cursor-pointer">
                            <p class="text-[#05718A] flex items-center gap-2 hover:text-slate-900 transition-colors">${order.firstName} <i data-lucide="chevron-down" class="w-3 h-3"></i></p>
                            <div class="absolute top-full left-0 mt-3 w-64 p-6 bg-slate-950 text-white shadow-2xl z-10 border-l-4 border-[#05718A] hidden group-hover:block transition-all rounded-r-xl">
                                <p class="font-bold mb-2 text-[#05718A] uppercase tracking-tight">${order.firstName} ${order.lastName}</p>
                                <p class="text-[13px] font-medium text-slate-400 normal-case">${order.address}</p>
                                <p class="text-[13px] font-medium text-slate-400 normal-case">${order.city}, ${order.zipCode}</p>
                            </div>
                        </div>
                    </div>
                    <div class="lg:text-right flex flex-col justify-center">
                        <p class="text-slate-400 mb-2">Registry ID: #RP-${order.id}</p>
                        <button class="text-[#05718A] hover:text-slate-900 transition-colors uppercase tracking-widest text-left lg:text-right">Download Invoice</button>
                    </div>
                </div>

                <div class="p-8">
                    <div class="flex flex-col lg:flex-row gap-12">
                        <div class="flex-1 space-y-8">
                            <div class="flex items-center gap-4">
                                <div class="w-2 h-2 rounded-full ${order.status === 'delivered' ? 'bg-emerald-500' : 'bg-[#05718A]'}"></div>
                                <h3 class="text-lg font-bold uppercase tracking-tight">Status: ${order.status.replace(/_/g, ' ')}</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                ${order.items ? order.items.map(item => `
                                    <div class="flex gap-6 p-4 border border-slate-50 bg-slate-50/50 rounded-xl">
                                        <div class="w-20 h-20 bg-white border border-slate-100 p-2 shrink-0 rounded-lg shadow-sm">
                                            <img src="assets/logo/fabicon.png" class="w-full h-full object-contain">
                                        </div>
                                        <div class="flex-1 min-w-0 flex flex-col justify-center">
                                            <a href="product-detail.php?slug=${item.slug}" class="text-[14px] font-bold text-slate-800 hover:text-[#05718A] leading-tight line-clamp-1 uppercase tracking-tight">${item.product_name}</a>
                                            <p class="text-[12px] font-bold text-slate-400 uppercase mt-1">Qty: ${item.quantity}</p>
                                        </div>
                                    </div>
                                `).join('') : ''}
                            </div>
                        </div>

                        <div class="w-full lg:w-72">
                            <button onclick='openTracking(${JSON.stringify(order)})' class="w-full h-14 bg-slate-900 text-white font-bold text-[11px] uppercase tracking-[0.2em] hover:bg-[#05718A] transition-all flex items-center justify-center gap-3 rounded-xl shadow-lg">
                                Track Shipment <i data-lucide="truck" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');

        container.classList.remove('hidden');
        lucide.createIcons();
    }

    function handleGuestSearch(e) {
        e.preventDefault();
        const email = document.getElementById('guest-email').value;
        if (email) fetchOrders(email);
    }

    function openTracking(order) {
        document.getElementById('tracking-modal').classList.remove('hidden');
        document.getElementById('track-order-id').innerText = `Registry ID: #RP-${order.id}`;
        
        const currentStatusIdx = statusMap.findIndex(s => s.key === order.status);
        const stepsContainer = document.getElementById('tracking-steps');
        
        stepsContainer.innerHTML = `
            <div class="absolute left-6 top-2 bottom-2 w-0.5 bg-slate-100"></div>
            ${statusMap.map((step, idx) => {
                const isCompleted = currentStatusIdx >= idx;
                const isActive = order.status === step.key;
                return `
                    <div class="relative flex gap-10 pb-10 last:pb-0 z-10">
                        <div class="h-12 w-12 border-2 flex items-center justify-center bg-white transition-all rounded-xl ${isCompleted ? 'bg-slate-900 border-slate-900 text-[#05718A]' : 'border-slate-100 text-slate-200'}">
                            <i data-lucide="${step.icon}" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1 pt-1">
                            <h4 class="text-[15px] font-bold uppercase tracking-widest ${isCompleted ? 'text-slate-900' : 'text-slate-300'}">${step.label}</h4>
                            <p class="text-[13px] font-medium mt-1 ${isCompleted ? 'text-slate-500' : 'text-slate-200'}">${step.desc}</p>
                            ${isActive ? `
                                <div class="mt-4 inline-flex items-center gap-3 px-3 py-1 bg-[#05718A] text-white text-[10px] font-bold uppercase tracking-widest rounded-lg">
                                    <div class="w-1.5 h-1.5 bg-white animate-pulse rounded-full"></div> Current Log Location
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `;
            }).join('')}
        `;
        lucide.createIcons();
    }

    function closeTracking() {
        document.getElementById('tracking-modal').classList.add('hidden');
    }

    // Init Logic
    if (user) {
        fetchOrders();
    } else {
        document.getElementById('orders-loading').classList.add('hidden');
        document.getElementById('guest-tracking').classList.remove('hidden');
        lucide.createIcons();
    }
</script>

<?php include 'includes/footer.php'; ?>
