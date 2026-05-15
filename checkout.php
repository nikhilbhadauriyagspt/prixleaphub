<?php
$pageTitle = "Secure Checkout - PrixLeap Hub";
include 'includes/header.php';
?>

<div class="min-h-screen bg-[#eef1f5] font-sans text-slate-900 pb-20">
    <!-- Header -->
    <div class="bg-white border-b border-slate-100 py-8 sticky top-0 z-[100] shadow-sm">
        <div class="max-w-[1700px] mx-auto px-6 flex items-center justify-between">
            <a href="index.php">
                <img src="assets/logo/logo.webp" alt="Logo" class="h-10">
            </a>
            <div class="flex items-center gap-3">
                <div class="w-1.5 h-6 bg-[#05718A] rounded-full"></div>
                <span class="text-lg md:text-xl font-bold text-slate-900 tracking-tight">Secure Checkout</span>
            </div>
            <div class="hidden md:block">
                <a href="cart.php" class="text-[12px] font-bold text-slate-400 hover:text-[#05718A] uppercase tracking-widest flex items-center gap-2 transition-colors">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                    Return to Cart
                </a>
            </div>
        </div>
    </div>

    <div id="checkout-container" class="max-w-[1700px] mx-auto px-6 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <!-- MAIN FORM AREA -->
            <div class="lg:col-span-8">
                <form id="checkout-form" onsubmit="handleCheckoutSubmit(event)" class="space-y-8">

                    <!-- STEP 1: SHIPPING -->
                    <div id="step-1" class="bg-white border border-[#05718A] rounded-[32px] shadow-xl shadow-slate-200/50 p-10 transition-all">
                        <div class="flex items-center justify-between mb-10 pb-6 border-b border-slate-50">
                            <div class="flex items-center gap-5">
                                <span id="step-1-badge" class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm bg-slate-900 text-white">01</span>
                                <h3 class="text-2xl font-bold tracking-tight">Shipping Details</h3>
                            </div>
                            <button id="edit-step-1" onclick="goToStep(1)" type="button" class="text-[11px] font-bold text-[#05718A] uppercase tracking-widest hover:underline transition-colors hidden">Edit</button>
                        </div>

                        <div id="shipping-fields" class="space-y-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                                <div class="space-y-2 md:col-span-2">
                                    <label class="text-sm font-bold text-slate-700 ml-1">Email Address</label>
                                    <input required name="email" id="email" type="email" placeholder="your@email.com" class="w-full h-14 px-6 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium">
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700 ml-1">First Name</label>
                                    <input required name="firstName" id="firstName" placeholder="Given name" class="w-full h-14 px-6 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium">
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700 ml-1">Last Name</label>
                                    <input required name="lastName" id="lastName" placeholder="Surname" class="w-full h-14 px-6 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium">
                                </div>

                                <div class="space-y-2 md:col-span-2">
                                    <label class="text-sm font-bold text-slate-700 ml-1">Delivery Address</label>
                                    <input required name="address" id="address" placeholder="Street, Apartment, etc." class="w-full h-14 px-6 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium">
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700 ml-1">City</label>
                                    <input required name="city" id="city" placeholder="City name" class="w-full h-14 px-6 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium">
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700 ml-1">ZIP / Postal Code</label>
                                    <input required name="zipCode" id="zipCode" placeholder="Code" class="w-full h-14 px-6 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium">
                                </div>

                                <div class="space-y-2 md:col-span-2">
                                    <label class="text-sm font-bold text-slate-700 ml-1">Phone Number</label>
                                    <input required name="phone" id="phone" type="tel" placeholder="+1 (000) 000-0000" class="w-full h-14 px-6 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium">
                                </div>
                            </div>
                            <div class="pt-6">
                                <button type="button" onclick="goToStep(2)" class="bg-slate-900 text-white px-12 py-5 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-[#05718A] transition-all shadow-lg shadow-slate-200">
                                    Continue to Payment
                                </button>
                            </div>
                        </div>

                        <div id="shipping-summary" class="hidden text-[15px] text-slate-600 bg-slate-50 p-8 rounded-2xl border border-slate-100 space-y-2">
                            <p class="font-bold text-slate-900 text-lg" id="summary-name"></p>
                            <p class="font-medium" id="summary-address"></p>
                            <p class="font-medium" id="summary-location"></p>
                            <p class="text-[#05718A] font-bold pt-4 uppercase text-xs tracking-widest" id="summary-phone"></p>
                        </div>
                    </div>

                    <!-- STEP 2: PAYMENT -->
                    <div id="step-2" class="bg-white border border-slate-100 rounded-[32px] shadow-xl shadow-slate-200/50 p-10 transition-all opacity-50 pointer-events-none">
                        <div class="flex items-center gap-5 mb-10 pb-6 border-b border-slate-50">
                            <span id="step-2-badge" class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm bg-slate-50 text-slate-300">02</span>
                            <h3 class="text-2xl font-bold tracking-tight">Payment Method</h3>
                        </div>

                        <div class="space-y-10">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div onclick="setPaymentMethod('cod')" id="pay-cod" class="p-8 border-2 border-[#05718A] bg-blue-50/20 rounded-2xl cursor-pointer flex items-start gap-5 transition-all">
                                    <div class="w-6 h-6 rounded-full border-2 border-[#05718A] flex items-center justify-center mt-1 shrink-0">
                                        <div id="dot-cod" class="w-3 h-3 rounded-full bg-[#05718A]"></div>
                                    </div>
                                    <div>
                                        <p class="font-bold text-[16px] tracking-tight">Cash on Delivery</p>
                                        <p class="text-[13px] text-slate-500 font-medium mt-2 leading-relaxed">Pay with cash when your printer is delivered.</p>
                                    </div>
                                </div>

                                <div onclick="setPaymentMethod('paypal')" id="pay-paypal" class="p-8 border-2 border-slate-100 bg-white rounded-2xl cursor-pointer flex items-start gap-5 transition-all hover:border-slate-300">
                                    <div class="w-6 h-6 rounded-full border-2 border-slate-200 flex items-center justify-center mt-1 shrink-0">
                                        <div id="dot-paypal" class="w-3 h-3 rounded-full bg-[#05718A] hidden"></div>
                                    </div>
                                    <div>
                                        <p class="font-bold text-[16px] tracking-tight">Digital Payment</p>
                                        <p class="text-[13px] text-slate-500 font-medium mt-2 leading-relaxed">Pay securely via PayPal or Credit/Debit Card.</p>
                                    </div>
                                </div>
                            </div>

                            <div id="cod-confirm" class="pt-4">
                                <button type="submit" id="submit-order-btn" class="bg-slate-900 text-white px-12 py-5 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-[#05718A] transition-all flex items-center gap-4 shadow-lg">
                                    Confirm Order
                                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                                </button>
                            </div>

                            <div id="paypal-container" class="hidden p-10 bg-slate-50 rounded-2xl border border-slate-100">
                                <p class="text-center text-slate-500 font-medium">PayPal Integration - Proceed to gateway...</p>
                                <!-- In a real app, PayPal SDK buttons would be here -->
                            </div>
                        </div>
                    </div>

                </form>
            </div>

            <!-- ORDER SUMMARY SIDEBAR -->
            <div class="lg:col-span-4 space-y-8">
                <div class="bg-white p-10 sticky top-32 rounded-3xl border border-slate-100 shadow-2xl shadow-slate-200/50">
                    <h3 class="text-xl font-bold mb-10 text-slate-900">Order Summary</h3>

                    <div id="summary-items" class="space-y-4 mb-8">
                        <!-- Loaded via JS -->
                    </div>

                    <div class="space-y-6 mb-10">
                        <div class="flex justify-between text-[15px] text-slate-500 font-medium">
                            <span>Subtotal</span>
                            <span class="text-slate-900 font-bold" id="checkout-subtotal">$0</span>
                        </div>
                        <div class="flex justify-between text-[15px] text-slate-500 font-medium">
                            <span>Shipping</span>
                            <span class="text-emerald-500 font-bold">FREE</span>
                        </div>
                        <div class="pt-8 border-t border-slate-50 flex justify-between items-center">
                            <span class="font-bold text-slate-900 text-lg">Total Amount</span>
                            <span class="font-bold text-3xl text-[#05718A] tracking-tight" id="checkout-total">$0</span>
                        </div>
                    </div>

                    <button onclick="document.getElementById('checkout-form').requestSubmit()" id="sidebar-submit-btn" class="w-full bg-slate-900 text-white py-5 rounded-xl font-bold text-sm uppercase tracking-widest transition-all hover:bg-[#05718A] shadow-lg">
                        Go to Payment
                    </button>

                    <div class="mt-10 pt-10 border-t border-slate-50 space-y-6 text-center">
                        <div class="flex items-center justify-center gap-3 text-slate-400 font-bold text-[10px] uppercase tracking-widest">
                            <i data-lucide="shield-check" class="text-emerald-500 w-[18px] h-[18px]"></i>
                            <span>Secure SSL Encryption</span>
                        </div>
                        <div class="flex items-center justify-center gap-3 text-slate-400 font-bold text-[10px] uppercase tracking-widest">
                            <i data-lucide="credit-card" class="text-[#05718A] w-[18px] h-[18px]"></i>
                            <span>Verified Safe Payments</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    let currentStep = 1;
    let paymentMethod = 'cod';

    function initCheckout() {
        const cart = Cart.get();
        if (cart.length === 0) {
            window.location.href = 'cart.php';
            return;
        }

        const subtotal = Cart.getTotal();
        document.getElementById('checkout-subtotal').innerText = `$${subtotal.toLocaleString()}`;
        document.getElementById('checkout-total').innerText = `$${subtotal.toLocaleString()}`;

        document.getElementById('summary-items').innerHTML = cart.map(item => `
            <div class="flex justify-between text-sm">
                <span class="text-slate-500 line-clamp-1 flex-1">${item.name} <b class="text-slate-900">x${item.quantity}</b></span>
                <span class="font-bold text-slate-900">$${(item.price * item.quantity).toLocaleString()}</span>
            </div>
        `).join('');
    }

    function goToStep(step) {
        if (step === 2) {
            // Validate step 1
            const email = document.getElementById('email').value;
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const address = document.getElementById('address').value;
            const city = document.getElementById('city').value;
            const zipCode = document.getElementById('zipCode').value;
            const phone = document.getElementById('phone').value;

            if (!email || !firstName || !lastName || !address || !city || !zipCode || !phone) {
                alert('Please fill all shipping fields.');
                return;
            }

            document.getElementById('step-1').classList.remove('border-[#05718A]');
            document.getElementById('step-1').classList.add('border-slate-100');
            document.getElementById('shipping-fields').classList.add('hidden');
            document.getElementById('shipping-summary').classList.remove('hidden');
            document.getElementById('edit-step-1').classList.remove('hidden');
            document.getElementById('step-1-badge').classList.replace('bg-slate-900', 'bg-emerald-500');
            document.getElementById('step-1-badge').innerHTML = `<i data-lucide="check" class="w-5 h-5"></i>`;
            
            document.getElementById('summary-name').innerText = `${firstName} ${lastName}`;
            document.getElementById('summary-address').innerText = address;
            document.getElementById('summary-location').innerText = `${city}, ${zipCode}`;
            document.getElementById('summary-phone').innerText = `Phone: ${phone}`;

            document.getElementById('step-2').classList.remove('opacity-50', 'pointer-events-none', 'border-slate-100');
            document.getElementById('step-2').classList.add('border-[#05718A]');
            document.getElementById('step-2-badge').classList.replace('bg-slate-50', 'bg-slate-900');
            document.getElementById('step-2-badge').classList.remove('text-slate-300');
            document.getElementById('step-2-badge').classList.add('text-white');
            document.getElementById('sidebar-submit-btn').innerText = 'Place Order';
            
            currentStep = 2;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            document.getElementById('step-1').classList.add('border-[#05718A]');
            document.getElementById('step-1').classList.remove('border-slate-100');
            document.getElementById('shipping-fields').classList.remove('hidden');
            document.getElementById('shipping-summary').classList.add('hidden');
            document.getElementById('edit-step-1').classList.add('hidden');
            document.getElementById('step-1-badge').classList.replace('bg-emerald-500', 'bg-slate-900');
            document.getElementById('step-1-badge').innerText = '01';

            document.getElementById('step-2').classList.add('opacity-50', 'pointer-events-none', 'border-slate-100');
            document.getElementById('step-2').classList.remove('border-[#05718A]');
            document.getElementById('step-2-badge').classList.replace('bg-slate-900', 'bg-slate-50');
            document.getElementById('step-2-badge').classList.add('text-slate-300');
            document.getElementById('step-2-badge').classList.remove('text-white');
            document.getElementById('sidebar-submit-btn').innerText = 'Go to Payment';
            
            currentStep = 1;
        }
        lucide.createIcons();
    }

    function setPaymentMethod(method) {
        paymentMethod = method;
        if (method === 'cod') {
            document.getElementById('pay-cod').classList.add('border-[#05718A]', 'bg-blue-50/20');
            document.getElementById('dot-cod').classList.remove('hidden');
            document.getElementById('pay-paypal').classList.remove('border-[#05718A]', 'bg-blue-50/20');
            document.getElementById('dot-paypal').classList.add('hidden');
            document.getElementById('cod-confirm').classList.remove('hidden');
            document.getElementById('paypal-container').classList.add('hidden');
            document.getElementById('sidebar-submit-btn').classList.remove('hidden');
        } else {
            document.getElementById('pay-paypal').classList.add('border-[#05718A]', 'bg-blue-50/20');
            document.getElementById('dot-paypal').classList.remove('hidden');
            document.getElementById('pay-cod').classList.remove('border-[#05718A]', 'bg-blue-50/20');
            document.getElementById('dot-cod').classList.add('hidden');
            document.getElementById('cod-confirm').classList.add('hidden');
            document.getElementById('paypal-container').classList.remove('hidden');
            document.getElementById('sidebar-submit-btn').classList.add('hidden');
        }
    }

    async function handleCheckoutSubmit(e) {
        e.preventDefault();
        if (currentStep === 1) {
            goToStep(2);
            return;
        }

        const btn = document.getElementById('submit-order-btn');
        const sideBtn = document.getElementById('sidebar-submit-btn');
        const cart = Cart.get();

        const orderData = {
            email: document.getElementById('email').value,
            firstName: document.getElementById('firstName').value,
            lastName: document.getElementById('lastName').value,
            address: document.getElementById('address').value,
            city: document.getElementById('city').value,
            zipCode: document.getElementById('zipCode').value,
            phone: document.getElementById('phone').value,
            paymentMethod: paymentMethod,
            total: Cart.getTotal(),
            items: cart,
            source: 'prixleaphub.co'
        };

        btn.disabled = true;
        sideBtn.disabled = true;
        btn.innerHTML = `<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Processing...`;
        lucide.createIcons();

        try {
            const res = await fetch('https://api.inklivo.shop/public/orders', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(orderData)
            });
            const data = await res.json();

            if (data.status === 'success') {
                Cart.clear();
                showSuccess(data.order_id);
            } else {
                throw new Error();
            }
        } catch (err) {
            alert('Error placing order. Please try again.');
            btn.disabled = false;
            sideBtn.disabled = false;
            btn.innerHTML = `Confirm Order <i data-lucide="arrow-right" class="w-5 h-5"></i>`;
            lucide.createIcons();
        }
    }

    function showSuccess(orderId) {
        document.getElementById('checkout-container').innerHTML = `
            <div class="flex flex-col items-center justify-center min-h-[60vh] text-center">
                <div class="bg-white p-16 border border-slate-100 shadow-2xl shadow-slate-200/60 text-center max-w-lg w-full rounded-[40px]">
                    <div class="w-24 h-24 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mx-auto mb-10">
                        <i data-lucide="check-circle-2" class="w-12 h-12"></i>
                    </div>
                    <h1 class="text-3xl font-bold mb-4 text-slate-900 tracking-tight">Order Confirmed!</h1>
                    <p class="text-slate-500 mb-12 font-medium">
                        Order Number: <span class="text-[#05718A] font-bold">#ORD-${orderId}</span>. <br />
                        We've sent a confirmation email to your inbox.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="index.php" class="bg-slate-900 text-white px-10 py-4 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-[#05718A] transition-all shadow-lg">
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        `;
        lucide.createIcons();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    initCheckout();
</script>

<?php include 'includes/footer.php'; ?>
