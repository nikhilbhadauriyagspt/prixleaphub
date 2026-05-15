<section class="w-full bg-[#eef1f5] py-12">
    <div class="mx-auto grid max-w-[1750px] grid-cols-1 gap-8 px-5 lg:grid-cols-2">

        <!-- Left Guide Content -->
        <div class="bg-white p-8 md:p-12">
            <p class="mb-3 text-[13px] font-bold uppercase text-slate-400">
                Printer Buying Guide
            </p>

            <h2 class="text-[30px] font-extrabold text-[#111]">
                Helpful Printer Information
            </h2>

            <p class="mt-5 max-w-[650px] text-[15px] leading-7 text-slate-600">
                Simple guide topics to help customers understand printer features, usage, and buying choices.
            </p>

            <div class="mt-8 space-y-4">
                <div class="rounded border border-slate-200 p-5">
                    <h3 class="text-[18px] font-bold text-[#222]">Printer Types</h3>
                    <p class="mt-2 text-[15px] leading-7 text-slate-600">
                        Learn about inkjet, laser, all-in-one, photo, and office printers.
                    </p>
                </div>

                <div class="rounded border border-slate-200 p-5">
                    <h3 class="text-[18px] font-bold text-[#222]">Ink & Toner Usage</h3>
                    <p class="mt-2 text-[15px] leading-7 text-slate-600">
                        Understand page yield, cartridge cost, and regular printing expenses.
                    </p>
                </div>

                <div class="rounded border border-slate-200 p-5">
                    <h3 class="text-[18px] font-bold text-[#222]">Print Quality</h3>
                    <p class="mt-2 text-[15px] leading-7 text-slate-600">
                        Compare document printing, color output, photo quality, and speed.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Newsletter UI -->
        <div class="bg-[#e4e8ef] p-5">
            <div class="flex h-full flex-col items-center justify-center bg-white px-8 py-14 text-center">

                <p class="text-[13px] font-bold uppercase text-slate-400">
                    Sign Up For The Promotion
                </p>

                <h2 class="mt-7 text-[30px] font-extrabold text-[#111]">
                    Join Our Newsletter Now
                </h2>

                <p class="mt-6 max-w-[620px] text-[15px] leading-7 text-slate-600">
                    Sign up to get updates about new printer arrivals, product guides, and special shopping offers.
                </p>

                <form id="newsletter-form" onsubmit="handleNewsletterSubmit(event)" class="mt-9 flex w-full max-w-[560px] overflow-hidden rounded-full border border-slate-200">
                    <input
                        required
                        id="newsletter-email"
                        type="email"
                        placeholder="Your email address"
                        class="h-[52px] flex-1 px-8 text-[14px] outline-none">

                    <button
                        type="submit"
                        id="newsletter-btn"
                        class="bg-[#ffb000] px-9 text-[13px] font-bold uppercase text-black hover:bg-[#ffa000] transition-colors">
                        Subscribe
                    </button>
                </form>

                <div class="mt-10 flex w-full max-w-[560px] items-center gap-4">
                    <div class="h-px flex-1 bg-slate-200"></div>
                    <h3 class="text-[24px] font-extrabold text-[#111]">Printer Updates</h3>
                    <div class="h-px flex-1 bg-slate-200"></div>
                </div>

                <p class="mt-6 max-w-[600px] text-[15px] leading-7 text-slate-600">
                    Get simple buying tips, printer care ideas, and latest product information directly in your inbox.
                </p>

            </div>
        </div>

    </div>
</section>

<!-- Newsletter Success Modal -->
<div id="newsletter-modal" class="fixed inset-0 z-[5000] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeNewsletterModal()"></div>
    <div class="relative w-full max-w-md scale-95 transform rounded-3xl bg-white p-8 text-center shadow-2xl transition-all duration-300 opacity-0" id="newsletter-modal-content">
        <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-emerald-50 text-emerald-500">
            <i data-lucide="check-circle-2" class="h-10 w-10"></i>
        </div>
        <h3 class="mb-2 text-2xl font-extrabold text-slate-900">Subscription Successful!</h3>
        <p class="mb-8 text-[15px] font-medium text-slate-500">
            Thank you for joining our community. You'll now receive the latest updates and exclusive offers directly in your inbox.
        </p>
        <button onclick="closeNewsletterModal()" class="w-full rounded-xl bg-slate-900 py-4 text-sm font-bold uppercase tracking-widest text-white transition-all hover:bg-[#ff7a00]">
            Awesome, Thanks!
        </button>
    </div>
</div>

<script>
    function handleNewsletterSubmit(e) {
        e.preventDefault();
        const email = document.getElementById('newsletter-email').value;
        const btn = document.getElementById('newsletter-btn');
        const modal = document.getElementById('newsletter-modal');
        const modalContent = document.getElementById('newsletter-modal-content');

        if (!email) return;

        btn.disabled = true;
        btn.innerHTML = '<i data-lucide="loader-2" class="h-4 w-4 animate-spin inline mr-2"></i> ...';
        if (window.lucide) lucide.createIcons();

        // Simulate API call
        setTimeout(() => {
            // Show Modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);

            // Reset Form
            document.getElementById('newsletter-form').reset();
            btn.disabled = false;
            btn.innerHTML = 'Subscribe';
            if (window.lucide) lucide.createIcons();
        }, 1000);
    }

    function closeNewsletterModal() {
        const modal = document.getElementById('newsletter-modal');
        const modalContent = document.getElementById('newsletter-modal-content');

        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }, 300);
    }
</script>