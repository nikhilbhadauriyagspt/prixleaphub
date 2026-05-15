<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'PrixLeap Hub - Professional Printing Solutions'; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'PrixLeap Hub offers high-performance printing hardware, inkjet printers, laser printers, and accessories for professional results.'; ?>">
    <meta name="keywords" content="printers, inkjet printers, laser printers, printing hardware, office printers, photo printers, PrixLeap Hub">
    <link rel="canonical" href="https://prixleaphub.co<?php echo $_SERVER['REQUEST_URI']; ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo isset($pageTitle) ? $pageTitle : 'PrixLeap Hub'; ?>">
    <meta property="og:description" content="<?php echo isset($pageDescription) ? $pageDescription : 'Premium printing hardware and solutions.'; ?>">
    <meta property="og:url" content="https://prixleaphub.co<?php echo $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:type" content="website">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700;800&display=swap">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="assets/js/cart.js"></script>


    <style type="text/tailwindcss">
        @theme {
      --font-sans: 'Google Sans', sans-serif;
      --color-primary: #05718A;
      --color-orange: #ff7a00;
    }

    @layer base {
      body {
        @apply font-sans bg-[#eef1f5] text-[#0f172a] pt-[70px] lg:pt-[152px];
      }
    }

    @layer utilities {
      .custom-scrollbar::-webkit-scrollbar { width: 5px; }
      .custom-scrollbar::-webkit-scrollbar-thumb { @apply bg-slate-400 rounded-full; }
      .custom-scrollbar::-webkit-scrollbar-track { @apply bg-transparent; }
    }


    .middle-banner-effect a {
    position: relative;
    display: block;
    overflow: hidden;
  }

  .middle-banner-effect a::before,
  .middle-banner-effect a::after {
    content: "";
    position: absolute;
    top: 10px;
    right: 10px;
    bottom: 10px;
    left: 10px;
    z-index: 2;
    opacity: 0;
    transition: all 0.5s ease-in-out;
    pointer-events: none;
    box-sizing: border-box;
  }

  .middle-banner-effect a::before {
    border-top: 1px solid #fff;
    border-bottom: 1px solid #fff;
    transform: scale(0, 1);
  }

  .middle-banner-effect a::after {
    border-left: 1px solid #fff;
    border-right: 1px solid #fff;
    transform: scale(1, 0);
  }

  .middle-banner-effect a:hover::before,
  .middle-banner-effect a:hover::after {
    opacity: 1;
    transform: scale(1);
  }

  .middle-banner-effect img {
    transition: transform 0.7s ease;
  }

  
  </style>
</head>

<body>

    <header class="fixed left-0 right-0 top-0 z-[1000] bg-[#223044]">
        <!-- TOP HEADER -->
        <div class="mx-auto flex h-[70px] lg:h-[98px] max-w-[1800px] items-center justify-between px-4 lg:px-7">

            <!-- Logo -->
            <a href="index.php" class="flex shrink-0 items-center">
                <img src="assets/logo/logo.webp" alt="PrixLeap Hub" class="h-[32px] lg:h-[60px] w-auto object-contain">
            </a>

            <!-- Search -->
            <div class="hidden flex-1 justify-center px-10 lg:flex">
                <div class="flex h-[45px] w-full max-w-[840px] overflow-hidden rounded-full bg-white">
                    <input
                        type="text"
                        placeholder="Search the store"
                        onfocus="UI.toggleSearchOverlay(true)"
                        class="h-full flex-1 bg-white px-8 text-[14px] text-slate-700 outline-none">
                    <button onclick="UI.toggleSearchOverlay(true)" class="h-full w-[125px] bg-[#ff7a00] text-[14px] font-bold uppercase text-white hover:bg-[#e86f00]">
                        Search
                    </button>
                </div>
            </div>

            <!-- Right Account / Cart -->
            <div class="flex items-center gap-4 lg:gap-8">
                <!-- Account -->
                <div class="relative" id="user-account-dropdown">
                    <button onclick="toggleUserMenu(event)" class="flex items-center gap-3 text-white">
                        <span class="flex h-[40px] w-[40px] lg:h-[45px] lg:w-[45px] items-center justify-center rounded-full border border-white/20 bg-transparent text-[#ff7a00]">
                            <i data-lucide="user" class="h-5 w-5"></i>
                        </span>
                        <span class="hidden text-left md:block">
                            <span id="desktop-user-name" class="block text-[14px] font-bold leading-5 text-white">Hello, Sign In</span>
                            <span class="block text-[13px] text-slate-300">My Account</span>
                        </span>
                    </button>

                    <div id="user-dropdown-menu" class="absolute right-0 top-full mt-5 hidden w-64 z-[2000]">
                        <div class="rounded-[10px] border border-slate-100 bg-white py-2 shadow-2xl" id="user-menu-content">
                            <div class="space-y-2 p-3">
                                <a href="login.php" class="block rounded-lg bg-[#05718A] py-2.5 text-center text-sm font-semibold text-white">Sign In</a>
                                <a href="signup.php" class="block rounded-lg border border-slate-200 py-2.5 text-center text-sm font-semibold text-slate-700">Register</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cart -->
                <button onclick="UI.toggleDrawer('cart-drawer', true)" class="relative flex items-center gap-3 text-white">
                    <span class="flex h-[40px] w-[40px] lg:h-[45px] lg:w-[45px] items-center justify-center rounded-full border border-white/20 text-[#ff7a00]">
                        <i data-lucide="shopping-cart" class="h-5 w-5"></i>
                    </span>
                    <span class="hidden text-left md:block">
                        <span class="block text-[14px] font-bold leading-5 text-white">My Cart</span>
                        <span class="block text-[13px] text-slate-300">
                            <span class="cart-count-text">0 Items</span> - <span class="cart-total-text">$0.00</span>
                        </span>
                    </span>
                    <span class="cart-count absolute -right-1 -top-1 lg:-right-2 lg:-top-2 hidden h-[18px] min-w-[18px] items-center justify-center rounded-full bg-[#ff7a00] px-1 text-[10px] font-bold text-white">0</span>
                </button>

                <!-- Mobile Menu -->
                <button class="text-white lg:hidden" onclick="toggleMobileMenu()">
                    <i data-lucide="menu" class="h-6 w-6 lg:h-7 lg:w-7"></i>
                </button>
            </div>
        </div>

        <!-- BOTTOM NAV -->
        <div class="hidden lg:block border-t border-white/10 bg-[#223044]">
            <div class="mx-auto flex h-[54px] max-w-[1800px] items-center px-7">

                <!-- Categories -->
                <div class="relative group h-full" id="category-dropdown">
                    <button class="flex h-full w-[260px] items-center justify-between bg-[#ff7a00] px-6 text-[15px] font-extrabold uppercase text-white">
                        <span>Categories</span>
                        <i data-lucide="menu" class="h-6 w-6"></i>
                    </button>

                    <div class="absolute left-0 top-full hidden group-hover:block">
                        <div class="w-[270px] overflow-hidden border border-slate-100 bg-white py-3 shadow-2xl">
                            <div class="max-h-[420px] overflow-y-auto custom-scrollbar" id="categories-container">
                                <div class="px-5 py-2 text-sm text-slate-500">Loading categories...</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nav -->
                <nav class="hidden h-full items-center lg:flex">
                    <a href="index.php" class="flex h-full items-center px-8 text-[14px] font-extrabold uppercase text-white hover:bg-white/5">Home</a>
                    <a href="shop.php" class="flex h-full items-center px-8 text-[14px] font-extrabold uppercase text-white hover:bg-white/5">Products</a>
                    <a href="about.php" class="flex h-full items-center px-8 text-[14px] font-extrabold uppercase text-white hover:bg-white/5">About Us</a>
                    <a href="contact.php" class="flex h-full items-center px-8 text-[14px] font-extrabold uppercase text-white hover:bg-white/5">Contact Us</a>
                </nav>

                <!-- Extra Icons -->
                <div class="ml-auto hidden items-center gap-3 lg:flex">
                    <button
                        onclick="UI.toggleDrawer('wishlist-drawer', true)"
                        class="relative flex h-[38px] items-center gap-2 rounded-full border border-white/15 px-4 text-white transition hover:border-[#ff7a00] hover:bg-white/5 hover:text-[#ff7a00]">
                        <i data-lucide="heart" class="h-4.5 w-4.5"></i>
                        <span class="text-[13px] font-bold uppercase">Wishlist</span>
                        <span class="wishlist-count absolute -right-1.5 -top-1.5 hidden h-[18px] min-w-[18px] items-center justify-center rounded-full bg-[#ff7a00] px-1 text-[10px] font-bold text-white">
                            0
                        </span>
                    </button>

                    <button
                        onclick="UI.toggleDrawer('compare-drawer', true)"
                        class="relative flex h-[38px] items-center gap-2 rounded-full border border-white/15 px-4 text-white transition hover:border-[#ff7a00] hover:bg-white/5 hover:text-[#ff7a00]">
                        <i data-lucide="git-compare" class="h-4.5 w-4.5"></i>
                        <span class="text-[13px] font-bold uppercase">Compare</span>
                        <span class="compare-count absolute -right-1.5 -top-1.5 hidden h-[18px] min-w-[18px] items-center justify-center rounded-full bg-[#ff7a00] px-1 text-[10px] font-bold text-white">
                            0
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- MOBILE MENU -->
    <div id="mobile-menu" class="fixed inset-0 z-[2000] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleMobileMenu()"></div>

        <div id="mobile-menu-content" class="absolute bottom-0 left-0 top-0 flex w-[310px] -translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300">
            <div class="flex items-center justify-between border-b border-slate-100 p-5">
                <img src="assets/logo/logo.webp" alt="Logo" class="h-8">
                <button onclick="toggleMobileMenu()">
                    <i data-lucide="x" class="h-6 w-6 text-slate-500"></i>
                </button>
            </div>

            <div class="p-5">
                <button onclick="UI.toggleSearchOverlay(true); toggleMobileMenu();" class="mb-4 flex w-full items-center justify-center rounded-xl bg-[#ff7a00] py-3 text-sm font-bold uppercase text-white">
                    Search Store
                </button>

                <nav class="space-y-1">
                    <a href="index.php" class="block rounded-xl px-4 py-3 text-[15px] font-medium text-slate-700 hover:bg-slate-50">Home</a>
                    <a href="shop.php" class="block rounded-xl px-4 py-3 text-[15px] font-medium text-slate-700 hover:bg-slate-50">Products</a>
                    <button onclick="toggleMobileMenu(); UI.toggleDrawer('wishlist-drawer', true)" class="block w-full rounded-xl px-4 py-3 text-left text-[15px] font-medium text-slate-700 hover:bg-slate-50">Wishlist</button>
                    <button onclick="toggleMobileMenu(); UI.toggleDrawer('compare-drawer', true)" class="block w-full rounded-xl px-4 py-3 text-left text-[15px] font-medium text-slate-700 hover:bg-slate-50">Compare</button>
                    <a href="about.php" class="block rounded-xl px-4 py-3 text-[15px] font-medium text-slate-700 hover:bg-slate-50">About Us</a>
                    <a href="contact.php" class="block rounded-xl px-4 py-3 text-[15px] font-medium text-slate-700 hover:bg-slate-50">Contact</a>
                </nav>
            </div>

            <div class="mt-auto border-t border-slate-100 bg-slate-50 p-5" id="mobile-menu-user-footer">
                <div class="grid grid-cols-2 gap-3">
                    <a href="login.php" class="rounded-xl bg-[#05718A] py-3 text-center text-sm font-semibold text-white">Login</a>
                    <a href="signup.php" class="rounded-xl border border-slate-300 bg-white py-3 text-center text-sm font-semibold text-slate-700">Join</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleUserMenu(e) {
            if (e) e.stopPropagation();
            const menu = document.getElementById('user-dropdown-menu');
            if (!menu) return;
            menu.classList.toggle('hidden');
        }

        document.addEventListener('click', function(e) {
            const menu = document.getElementById('user-dropdown-menu');
            const dropdown = document.getElementById('user-account-dropdown');
            if (menu && !menu.classList.contains('hidden') && dropdown && !dropdown.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        function updateHeaderUser() {
            try {
                const userStr = localStorage.getItem('user');
                const container = document.getElementById('user-menu-content');
                const mobileFooter = document.getElementById('mobile-menu-user-footer');
                const desktopUserName = document.getElementById('desktop-user-name');

                if (!container || !mobileFooter) return;

                let user = null;
                if (userStr && userStr !== "undefined") {
                    try {
                        user = JSON.parse(userStr);
                    } catch (e) {
                        localStorage.removeItem('user');
                    }
                }

                if (user && (user.name || user.email)) {
                    const displayName = user.name || user.email.split('@')[0];
                    const userInitial = displayName.charAt(0).toUpperCase();

                    if (desktopUserName) desktopUserName.textContent = displayName;

                    container.innerHTML = `
        <div class="border-b border-slate-100 px-4 py-3">
          <p class="text-xs font-semibold uppercase text-slate-400">Profile</p>
          <p class="truncate text-sm font-bold text-slate-800">${displayName}</p>
        </div>
        <a href="profile.php" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50">
          <i data-lucide="user" class="h-4 w-4"></i> My Account
        </a>
        <a href="orders.php" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50">
          <i data-lucide="package" class="h-4 w-4"></i> My Orders
        </a>
        <button onclick="handleLogout()" class="flex w-full items-center gap-3 border-t border-slate-100 px-4 py-3 text-sm text-red-500 hover:bg-red-50">
          <i data-lucide="log-out" class="h-4 w-4"></i> Logout
        </button>
      `;

                    mobileFooter.innerHTML = `
        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-3">
          <div class="flex min-w-0 items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#05718A] font-bold text-white">${userInitial}</div>
            <div class="min-w-0">
              <p class="truncate text-sm font-bold text-slate-800">${displayName}</p>
              <p class="truncate text-[10px] font-medium uppercase tracking-widest text-slate-400">Active Session</p>
            </div>
          </div>
          <button onclick="handleLogout()" class="flex h-10 w-10 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
            <i data-lucide="log-out" class="h-5 w-5"></i>
          </button>
        </div>
      `;
                } else {
                    if (desktopUserName) desktopUserName.textContent = 'Hello, Sign In';

                    container.innerHTML = `
        <div class="space-y-2 p-3">
          <a href="login.php" class="block rounded-lg bg-[#05718A] py-2.5 text-center text-sm font-semibold text-white">Sign In</a>
          <a href="signup.php" class="block rounded-lg border border-slate-200 py-2.5 text-center text-sm font-semibold text-slate-700">Register</a>
        </div>
      `;

                    mobileFooter.innerHTML = `
        <div class="grid grid-cols-2 gap-3">
          <a href="login.php" class="rounded-xl bg-[#05718A] py-3 text-center text-sm font-semibold text-white">Login</a>
          <a href="signup.php" class="rounded-xl border border-slate-300 bg-white py-3 text-center text-sm font-semibold text-slate-700">Join</a>
        </div>
      `;
                }

                if (window.lucide) window.lucide.createIcons();
            } catch (e) {
                console.error(e);
            }
        }

        function handleLogout() {
            localStorage.removeItem('user');
            window.location.href = 'index.php';
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const content = document.getElementById('mobile-menu-content');

            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                setTimeout(() => content.classList.remove('-translate-x-full'), 10);
            } else {
                content.classList.add('-translate-x-full');
                setTimeout(() => menu.classList.add('hidden'), 300);
            }
        }

        async function fetchCategories() {
            try {
                const response = await fetch('https://api.inklivo.shop/public/categories');
                const data = await response.json();

                if (data.status === 'success') {
                    const printerParent = data.data.find(cat => cat.slug === 'printers' || cat.id === 46);
                    const categories = printerParent?.children || data.data.filter(c => !c.name.toLowerCase().includes('laptop'));

                    const container = document.getElementById('categories-container');

                    container.innerHTML = categories.map(cat => `
        <a href="shop.php?category=${cat.slug}" class="flex items-center justify-between px-5 py-3 text-[14px] font-medium text-slate-700 hover:bg-slate-50 hover:text-[#05718A]">
          <span class="flex items-center gap-3">
            <i data-lucide="printer" class="h-4 w-4 text-[#05718A]"></i>
            ${cat.name}
          </span>
          <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
        </a>
      `).join('');

                    lucide.createIcons();
                }
            } catch (error) {
                console.error('Error fetching categories:', error);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateHeaderUser();
            fetchCategories();
            lucide.createIcons();
        });

        window.addEventListener('storage', updateHeaderUser);
    </script>

    <?php include 'drawers.php'; ?>