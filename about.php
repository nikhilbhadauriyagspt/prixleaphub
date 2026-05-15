<?php
$pageTitle = "About Us - PrixLeap Hub";
$pageDescription = "Learn more about PrixLeap Hub and our commitment to providing top-quality printing solutions for businesses and individuals.";
include 'includes/header.php';
?>

<div class="min-h-screen bg-white font-sans text-slate-900">
    <!-- Hero Section -->
    <section class="relative h-[50vh] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="assets/banner/category-imges/4_med.avif" alt="About PrixLeap Hub" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-[2px]"></div>
        </div>

        <div class="max-w-[1600px] mx-auto px-4 md:px-8 relative z-10 w-full text-center">
            <div class="space-y-6">
                <div class="flex items-center justify-center gap-3">
                    <div class="w-10 h-[2px] bg-white"></div>
                    <span class="text-white font-bold text-sm tracking-widest uppercase">Our Identity</span>
                    <div class="w-10 h-[2px] bg-white"></div>
                </div>

                <h1 class="text-4xl md:text-7xl font-bold text-white leading-none">
                    About <span>Us.</span>
                </h1>
                <p class="text-slate-200 text-lg md:text-xl max-w-2xl mx-auto font-medium">
                    A fresh perspective on professional printing hardware distribution.
                </p>
            </div>
        </div>
    </section>

    <!-- What We Provide Section -->
    <section class="py-20 md:py-28 bg-white">
        <div class="max-w-[1600px] mx-auto px-4 md:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-8">
                <div class="space-y-4">
                    <h2 class="text-3xl md:text-5xl font-bold">What We Provide</h2>
                    <div class="w-12 h-1 bg-[#05718A]"></div>
                </div>
                <p class="text-slate-500 max-w-md font-medium">
                    We don’t just sell printers — we deliver reliable printing solutions that power your everyday work, creativity, and business needs.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group p-8 border border-slate-100 hover:border-[#05718A] transition-all duration-500">
                    <div class="mb-6 w-12 h-12 bg-slate-50 flex items-center justify-center text-[#05718A] transition-colors duration-500 group-hover:bg-[#05718A] group-hover:text-white">
                        <i data-lucide="printer" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Performance Printers</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">From compact home office setups to high-output enterprise machines, we select hardware built for durability and precision.</p>
                </div>
                <div class="group p-8 border border-slate-100 hover:border-[#05718A] transition-all duration-500">
                    <div class="mb-6 w-12 h-12 bg-slate-50 flex items-center justify-center text-[#05718A] transition-colors duration-500 group-hover:bg-[#05718A] group-hover:text-white">
                        <i data-lucide="droplets" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Genuine Consumables</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">We provide authentic ink and toner cartridges that ensure your hardware maintains its longevity and output quality.</p>
                </div>
                <div class="group p-8 border border-slate-100 hover:border-[#05718A] transition-all duration-500">
                    <div class="mb-6 w-12 h-12 bg-slate-50 flex items-center justify-center text-[#05718A] transition-colors duration-500 group-hover:bg-[#05718A] group-hover:text-white">
                        <i data-lucide="layers" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Essential Accessories</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Everything from specialized paper to connection cables—curated to complete your professional printing ecosystem.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How We Work -->
    <section class="py-20 bg-slate-50 border-t border-b border-slate-100">
        <div class="max-w-[1600px] mx-auto px-4 md:px-8 text-center mb-16">
            <h2 class="text-2xl md:text-3xl font-bold capitalize mb-4">Our Simple Workflow</h2>
            <p class="text-slate-500">Direct. Transparent. Reliable.</p>
        </div>

        <div class="max-w-[1400px] mx-auto px-4 md:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8">
                <div class="bg-white p-6 md:p-10 border border-slate-200 text-center relative group">
                    <div class="absolute top-4 right-4 text-xs font-black text-slate-100 group-hover:text-[#05718A]/10 transition-colors">01</div>
                    <div class="inline-flex w-12 h-12 items-center justify-center text-[#05718A] mb-4">
                        <i data-lucide="search" class="w-6 h-6"></i>
                    </div>
                    <h4 class="font-bold text-sm md:text-base mb-1 capitalize">Browse Catalog</h4>
                    <p class="text-slate-400 text-[11px] md:text-xs font-medium">Find the tech you need.</p>
                </div>
                <div class="bg-white p-6 md:p-10 border border-slate-200 text-center relative group">
                    <div class="absolute top-4 right-4 text-xs font-black text-slate-100 group-hover:text-[#05718A]/10 transition-colors">02</div>
                    <div class="inline-flex w-12 h-12 items-center justify-center text-[#05718A] mb-4">
                        <i data-lucide="credit-card" class="w-6 h-6"></i>
                    </div>
                    <h4 class="font-bold text-sm md:text-base mb-1 capitalize">Secure Order</h4>
                    <p class="text-slate-400 text-[11px] md:text-xs font-medium">Encrypted transactions.</p>
                </div>
                <div class="bg-white p-6 md:p-10 border border-slate-200 text-center relative group">
                    <div class="absolute top-4 right-4 text-xs font-black text-slate-100 group-hover:text-[#05718A]/10 transition-colors">03</div>
                    <div class="inline-flex w-12 h-12 items-center justify-center text-[#05718A] mb-4">
                        <i data-lucide="package" class="w-6 h-6"></i>
                    </div>
                    <h4 class="font-bold text-sm md:text-base mb-1 capitalize">Fast Prep</h4>
                    <p class="text-slate-400 text-[11px] md:text-xs font-medium">Careful packaging.</p>
                </div>
                <div class="bg-white p-6 md:p-10 border border-slate-200 text-center relative group">
                    <div class="absolute top-4 right-4 text-xs font-black text-slate-100 group-hover:text-[#05718A]/10 transition-colors">04</div>
                    <div class="inline-flex w-12 h-12 items-center justify-center text-[#05718A] mb-4">
                        <i data-lucide="truck" class="w-6 h-6"></i>
                    </div>
                    <h4 class="font-bold text-sm md:text-base mb-1 capitalize">Global Track</h4>
                    <p class="text-slate-400 text-[11px] md:text-xs font-medium">Real-time updates.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Human Connection Note -->
    <section class="py-24 bg-white">
        <div class="max-w-[1600px] mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <h2 class="text-3xl md:text-5xl font-bold text-slate-900">A New Team, One Goal.</h2>
                    <div class="space-y-6 text-slate-600 text-base md:text-lg leading-relaxed">
                        <p>PrixLeap Hub started with a simple observation: finding the right printing hardware should be straightforward, not complicated. We are a new team with a fresh perspective on how professional tools should be delivered.</p>
                        <p>Every order matters to us. We are building this company one customer at a time, focusing on making sure you have exactly what you need to be productive.</p>
                    </div>
                    <div class="pt-4">
                        <a href="contact.php" class="inline-flex items-center gap-3 text-[#05718A] font-bold capitalized text-xs tracking-widest hover:gap-5 transition-all">
                            Get in touch <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <div class="relative p-2 bg-white border border-slate-200">
                    <img src="assets/banner/category-imges/1_med.avif" alt="Our Focus" class="w-full h-auto">
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-20 md:py-28 bg-slate-900 text-white overflow-hidden relative">
        <div class="max-w-[1600px] mx-auto px-4 md:px-8 relative z-10 text-center space-y-8">
            <h2 class="text-3xl md:text-5xl font-bold">Ready to upgrade your workflow?</h2>
            <div class="pt-4">
                <a href="shop.php" class="inline-flex items-center gap-4 bg-[#05718A] text-white px-10 py-5 font-bold capitalized text-[11px] tracking-[0.3em] hover:bg-white hover:text-black transition-all">
                    Explore Our Catalog <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>