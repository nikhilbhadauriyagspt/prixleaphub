<?php
$pageTitle = "FAQ & Help Center - PrixLeap Hub";
$pageDescription = "Find answers to frequently asked questions about our printers and ordering process at PrixLeap Hub.";
include 'includes/header.php';
?>

<div class="bg-white min-h-screen font-sans text-slate-900">
    <!-- Hero Section -->
    <section class="relative h-[50vh] md:h-[60vh] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="assets/category-images/14.avif" alt="Help Center" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-slate-900/70"></div>
        </div>

        <div class="max-w-[1700px] mx-auto px-6 relative z-10 w-full text-center">
            <div class="max-w-3xl mx-auto space-y-6">
                <div class="flex items-center justify-center gap-3">
                    <div class="w-10 h-[2px] bg-blue-500"></div>
                    <span class="text-blue-400 font-bold text-sm tracking-normal uppercase">Information Hub</span>
                </div>
                <h1 class="text-4xl md:text-7xl font-bold text-white tracking-tight leading-tight uppercase">
                    Frequently Asked <br/><span class="text-blue-400">Questions.</span>
                </h1>

                <div class="mt-10 w-full max-w-2xl mx-auto relative">
                    <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 w-6 h-6"></i>
                    <input
                        type="text"
                        id="faq-search"
                        oninput="filterFAQ(this.value)"
                        placeholder="Search for information..."
                        class="w-full h-16 pl-16 pr-8 bg-white border-0 text-slate-900 text-lg outline-none rounded-2xl shadow-2xl"
                    >
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-[1700px] mx-auto px-6 py-20 md:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            
            <!-- Sidebar -->
            <aside class="hidden lg:block lg:col-span-3 sticky top-32">
                <div class="space-y-10">
                    <div class="bg-white border border-slate-200 p-8 rounded-2xl shadow-sm">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-1 h-6 bg-blue-500"></div>
                            <h3 class="text-sm font-bold uppercase tracking-widest text-slate-900">Explore Topics</h3>
                        </div>
                        <nav class="flex flex-col gap-2" id="faq-nav">
                            <!-- Nav items added via JS -->
                        </nav>
                    </div>

                    <div class="bg-slate-950 p-10 text-white space-y-6 rounded-3xl shadow-2xl">
                        <i data-lucide="help-circle" class="text-blue-500 w-10 h-10"></i>
                        <h4 class="text-xl font-bold tracking-normal uppercase">Direct Inquiry?</h4>
                        <p class="text-slate-400 text-sm leading-relaxed font-medium">
                            Our team is available to assist you with specific hardware and ordering queries.
                        </p>
                        <a href="contact.php" class="inline-flex items-center gap-3 bg-blue-500 text-white px-8 py-3 font-bold text-[10px] uppercase tracking-widest hover:bg-white hover:text-black transition-all rounded-xl">
                            Contact Us <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </aside>

            <!-- FAQ Content -->
            <main class="lg:col-span-9 space-y-20" id="faq-main">
                <!-- FAQ Sections injected via JS -->
            </main>
        </div>
    </div>

    <!-- Final CTA -->
    <section class="py-24 bg-blue-500 text-white text-center space-y-10">
        <h2 class="text-3xl md:text-5xl font-bold tracking-tight uppercase leading-none">Still Need Assistance?</h2>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="contact.php" class="inline-flex items-center gap-4 bg-black text-white px-10 py-5 font-bold text-xs uppercase tracking-widest hover:bg-white hover:text-black transition-all rounded-xl shadow-xl">
                <i data-lucide="message-circle" class="w-5 h-5"></i> Get in Touch
            </a>
            <a href="shop.php" class="inline-flex items-center gap-4 bg-white text-black px-10 py-5 font-bold text-xs uppercase tracking-widest hover:bg-black hover:text-white transition-all rounded-xl shadow-xl">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i> Return to Shop
            </a>
        </div>
    </section>
</div>

<script>
    const faqData = [
        {
            category: "Orders & Purchasing",
            questions: [
                { q: "How do I place an order?", a: "Simply browse our products, add your items to the cart, and complete the checkout using your preferred payment method." },
                { q: "Do I need an account to purchase?", a: "No. You can checkout as a guest. However, creating an account helps you track orders and access your purchase history." },
                { q: "How can I check my order status?", a: "Log into your account and visit My Orders to view real-time updates. You will also receive email notifications." },
                { q: "Can I modify or cancel my order?", a: "Orders can be modified or canceled before shipping. Once the item is dispatched, cancellations aren’t possible." }
            ]
        },
        {
            category: "Shipping & Delivery",
            questions: [
                { q: "What are your shipping options?", a: "We offer standard and expedited shipping across the USA, depending on your location." },
                { q: "How long does delivery take?", a: "Delivery typically takes 3–7 business days, based on your region and order volume." },
                { q: "Will I receive a tracking number?", a: "Yes. You’ll receive a tracking link via email as soon as your order ships." }
            ]
        },
        {
            category: "Products & Support",
            questions: [
                { q: "Are your products covered under warranty?", a: "Yes. All products come with a manufacturer's warranty." },
                { q: "What brands do you sell?", a: "We sell printers and accessories from various trusted manufacturers." },
                { q: "How can I choose the right printer?", a: "You can contact our support for personalized buying recommendations based on your usage and budget." }
            ]
        },
    ];

    let openId = '0-0';

    function renderFAQ(query = '') {
        const main = document.getElementById('faq-main');
        const nav = document.getElementById('faq-nav');
        nav.innerHTML = '';
        
        let html = '';
        faqData.forEach((cat, catIdx) => {
            const filtered = cat.questions.filter(q => 
                q.q.toLowerCase().includes(query.toLowerCase()) || 
                q.a.toLowerCase().includes(query.toLowerCase())
            );

            if (filtered.length === 0) return;

            // Nav item
            nav.innerHTML += `
                <a href="#cat-${catIdx}" class="px-4 py-3 border-l-2 border-transparent hover:border-blue-500 hover:bg-slate-50 text-[13px] font-bold text-slate-500 hover:text-blue-500 transition-all uppercase tracking-tight">
                    ${cat.category}
                </a>
            `;

            // Section
            html += `
                <div id="cat-${catIdx}" class="scroll-mt-32 space-y-10">
                    <div class="flex items-center gap-6">
                        <div class="w-1.5 h-10 bg-blue-500 rounded-full"></div>
                        <h2 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight uppercase">${cat.category}</h2>
                    </div>
                    <div class="space-y-4">
                        ${filtered.map((faq, qIdx) => {
                            const id = `${catIdx}-${qIdx}`;
                            const isOpen = openId === id;
                            return `
                                <div class="bg-white border border-slate-100 rounded-2xl overflow-hidden shadow-sm transition-all ${isOpen ? 'ring-2 ring-blue-500/10 border-blue-500/20' : ''}">
                                    <button onclick="toggleFAQ('${id}')" class="w-full px-8 py-6 flex items-center justify-between text-left hover:bg-slate-50 transition-all">
                                        <span class="text-[16px] md:text-[18px] font-bold tracking-tight ${isOpen ? 'text-blue-500' : 'text-slate-800'}">
                                            ${faq.q}
                                        </span>
                                        <i data-lucide="chevron-down" class="w-5 h-5 transition-transform duration-300 ${isOpen ? 'rotate-180 text-blue-500' : 'text-slate-400'}"></i>
                                    </button>
                                    <div class="${isOpen ? 'block' : 'hidden'} px-8 pb-8 text-slate-500 font-medium leading-relaxed">
                                        <div class="h-px bg-slate-50 mb-6"></div>
                                        ${faq.a}
                                    </div>
                                </div>
                            `;
                        }).join('')}
                    </div>
                </div>
            `;
        });

        main.innerHTML = html || `<div class="py-20 text-center text-slate-400 font-bold uppercase tracking-widest">No results found for "${query}"</div>`;
        lucide.createIcons();
    }

    function toggleFAQ(id) {
        openId = openId === id ? null : id;
        renderFAQ(document.getElementById('faq-search').value);
    }

    function filterFAQ(val) {
        renderFAQ(val);
    }

    renderFAQ();
</script>

<?php include 'includes/footer.php'; ?>
