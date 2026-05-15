<footer class="bg-[#384455] text-white">
    <div class="bg-[#4d596b] py-4 text-center">
        <a href="#top" class="text-[14px] font-bold text-white">Back to Top</a>
    </div>

    <div class="mx-auto max-w-[1600px] px-5 py-16">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-5">

            <div class="lg:col-span-2">
                <a href="index.php">
                    <img src="assets/logo/logo.png" alt="Logo" class="mb-6 h-12 w-auto opacity-90">
                </a>
                <p class="text-[14px] leading-7 text-slate-300 mb-6">
                    PrixLeap Hub is your ultimate destination for all professional printing needs. We provide top-quality printers, expert advice, and comprehensive solutions to help you achieve the perfect print every time.
                </p>
                <div class="flex items-center gap-3 text-slate-300">
                    <i data-lucide="mail" class="h-5 w-5 text-[#ff8500]"></i>
                    <a href="mailto:info@prixleaphub.co" class="text-[14px] hover:text-[#ff8500]">info@prixleaphub.co</a>
                </div>
            </div>

            <div>
                <h4 class="mb-8 text-[17px] font-extrabold">Our Services</h4>
                <ul class="space-y-4 text-[14px] text-white">
                    <li><a href="shop.php" class="hover:text-[#ff8500]">Shop All</a></li>
                    <li><a href="about.php" class="hover:text-[#ff8500]">About Us</a></li>
                    <li><a href="contact.php" class="hover:text-[#ff8500]">Contact Us</a></li>
                    <li><a href="faq.php" class="hover:text-[#ff8500]">FAQ</a></li>
                    <li><a href="profile.php" class="hover:text-[#ff8500]">My Account</a></li>
                </ul>
            </div>

            <div>
                <h4 class="mb-8 text-[17px] font-extrabold">Categories</h4>
                <ul id="footer-categories" class="space-y-4 text-[14px] text-white">
                    <li><a href="shop.php" class="hover:text-[#ff8500]">All Printers</a></li>
                    <li><a href="shop.php" class="hover:text-[#ff8500]">Inkjet Printers</a></li>
                    <li><a href="shop.php" class="hover:text-[#ff8500]">Laser Printers</a></li>
                    <li><a href="shop.php" class="hover:text-[#ff8500]">Photo Printers</a></li>
                    <li><a href="shop.php" class="hover:text-[#ff8500]">Accessories</a></li>
                </ul>
            </div>

            <div>
                <h4 class="mb-8 text-[17px] font-extrabold">Policies</h4>
                <ul class="space-y-4 text-[14px] text-white">
                    <li><a href="privacy-policy.php" class="hover:text-[#ff8500]">Privacy Policy</a></li>
                    <li><a href="shipping-policy.php" class="hover:text-[#ff8500]">Shipping Policy</a></li>
                    <li><a href="return-policy.php" class="hover:text-[#ff8500]">Return Policy</a></li>
                    <li><a href="cookie-policy.php" class="hover:text-[#ff8500]">Cookie Policy</a></li>
                    <li><a href="terms-and-conditions.php" class="hover:text-[#ff8500]">Terms & Conditions</a></li>
                </ul>
            </div>

        </div>
    </div>

    <div class="border-t border-white/10 py-10">
        <div class="mx-auto max-w-[1200px] px-5 text-center">
            <div class="mb-8 flex flex-wrap justify-center gap-x-7 gap-y-3 text-[14px] text-slate-300">
                <a href="shop.php">Inkjet Printers</a>
                <a href="shop.php">Laser Printers</a>
                <a href="shop.php">Photo Printers</a>
                <a href="shop.php">All-in-One Printers</a>
                <a href="shop.php">Printer Accessories</a>
                <a href="shop.php">Thermal Printers</a>
                <a href="shop.php">Large Format Printers</a>
            </div>
        </div>
    </div>

    <div class="bg-[#28313f] py-8">
        <div class="mx-auto flex max-w-[1600px] flex-col items-center justify-center gap-5 px-5 lg:flex-row">
            <p class="text-[14px] text-slate-300">
                © <?php echo date("Y"); ?> PrixLeap Hub LLC. All Rights Reserved.
            </p>
        </div>
    </div>
</footer>

<script>
    async function fetchFooterCategories() {
        try {
            const response = await fetch('https://api.inklivo.shop/public/categories');
            const data = await response.json();

            if (data.status === 'success') {
                const printerParent = data.data.find(cat => cat.slug === 'printers' || cat.id === 46);

                if (printerParent?.children) {
                    const categories = printerParent.children.slice(0, 6);
                    const container = document.getElementById('footer-categories');

                    container.innerHTML = categories.map(cat => `
            <li>
              <a href="shop.php?category=${cat.slug}" class="hover:text-[#ff8500]">
                ${cat.name}
              </a>
            </li>
          `).join('');
                }
            }
        } catch (error) {
            console.error('Error fetching footer categories:', error);
        }
    }

    fetchFooterCategories();

    if (window.lucide) {
        lucide.createIcons();
    }
</script>