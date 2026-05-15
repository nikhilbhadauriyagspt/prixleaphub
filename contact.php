<?php
$pageTitle = "Contact Us - PrixLeap Hub";
$pageDescription = "Contact PrixLeap Hub for any inquiries regarding our printing products and services.";
include 'includes/header.php';
?>

<div class="bg-[#eef1f5] font-sans text-slate-900 pb-20">
    <!-- Breadcrumb / Header -->
    <div class="w-full bg-white py-12 border-b border-slate-200">
        <div class="max-w-[1700px] mx-auto px-4 text-center">
            <h1 class="text-4xl font-extrabold text-[#222] mb-4">Contact Us</h1>
            <div class="flex items-center justify-center gap-2 text-sm text-slate-500 font-medium">
                <a href="index.php" class="hover:text-[#ff7a00]">Home</a>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <span class="text-slate-900">Contact</span>
            </div>
        </div>
    </div>

    <div class="max-w-[1200px] mx-auto px-4 mt-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Contact Info Cards -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-100 flex items-center gap-5">
                    <div class="w-12 h-12 bg-[#ff7a00]/10 text-[#ff7a00] rounded-full flex items-center justify-center shrink-0">
                        <i data-lucide="mail" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-1">Email Support</h4>
                        <p class="text-slate-900 font-bold">
                            <a href="mailto:info@prixleaphub.co" class="hover:text-[#ff7a00] transition-colors">info@prixleaphub.co</a>
                        </p>
                    </div>
                </div>


            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-white p-8 md:p-10 rounded-xl shadow-sm border border-slate-100" id="contact-form-container">
                    <h2 class="text-2xl font-extrabold text-[#222] mb-6">Drop Us A Message</h2>

                    <form id="contact-form" onsubmit="handleContactSubmit(event)" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1.5">
                                <label class="text-[13px] font-bold text-slate-700">Full Name *</label>
                                <input required type="text" id="name" name="name" placeholder="John Doe" class="w-full h-12 px-5 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-[#ff7a00] transition-all text-sm font-medium">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[13px] font-bold text-slate-700">Email Address *</label>
                                <input required type="email" id="email" name="email" placeholder="example@mail.com" class="w-full h-12 px-5 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-[#ff7a00] transition-all text-sm font-medium">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[13px] font-bold text-slate-700">Subject</label>
                            <input type="text" id="subject" name="subject" placeholder="How can we help?" class="w-full h-12 px-5 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-[#ff7a00] transition-all text-sm font-medium">
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[13px] font-bold text-slate-700">Message *</label>
                            <textarea required rows="5" id="message" name="message" placeholder="Write your message here..." class="w-full py-4 px-5 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-[#ff7a00] transition-all resize-none text-sm font-medium"></textarea>
                        </div>

                        <div>
                            <button type="submit" id="submit-btn" class="h-12 px-10 bg-[#222] text-white font-bold text-sm uppercase tracking-widest rounded-lg transition-all hover:bg-[#ff7a00] disabled:opacity-50 flex items-center gap-3">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                Send Message
                            </button>
                        </div>
                        <p id="error-msg" class="text-red-500 font-bold text-xs uppercase tracking-widest hidden">Something went wrong. Please try again.</p>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    async function handleContactSubmit(e) {
        e.preventDefault();
        const btn = document.getElementById('submit-btn');
        const errorMsg = document.getElementById('error-msg');
        const container = document.getElementById('contact-form-container');

        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            subject: document.getElementById('subject').value || 'General Inquiry',
            message: document.getElementById('message').value
        };

        btn.disabled = true;
        btn.innerHTML = `<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Sending...`;
        if (window.lucide) lucide.createIcons();
        errorMsg.classList.add('hidden');

        try {
            const res = await fetch('https://api.inklivo.shop/public/contacts', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });
            const data = await res.json();

            if (data.status === 'success') {
                container.innerHTML = `
                    <div class="text-center py-12 space-y-6">
                        <div class="w-16 h-16 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mx-auto">
                            <i data-lucide="check-circle-2" class="w-8 h-8"></i>
                        </div>
                        <div class="space-y-2">
                            <h2 class="text-2xl font-extrabold text-slate-900">Message Sent!</h2>
                            <p class="text-slate-500 text-sm max-w-xs mx-auto">Thank you for reaching out. We'll get back to you shortly.</p>
                        </div>
                        <button onclick="window.location.reload()" class="px-8 py-3 bg-[#222] text-white font-bold text-sm uppercase tracking-widest rounded-lg hover:bg-[#ff7a00] transition-all">Go Back</button>
                    </div>
                `;
                if (window.lucide) lucide.createIcons();
            } else {
                throw new Error();
            }
        } catch (err) {
            btn.disabled = false;
            btn.innerHTML = `<i data-lucide="send" class="w-4 h-4"></i> Send Message`;
            if (window.lucide) lucide.createIcons();
            errorMsg.classList.remove('hidden');
        }
    }
</script>

<?php include 'includes/footer.php'; ?>