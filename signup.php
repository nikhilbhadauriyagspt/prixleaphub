<?php
$pageTitle = "Create Your Account | PrixLeap Hub";
$pageDescription = "Join PrixLeap Hub today to manage your orders, track shipments, and access exclusive professional printing hardware deals.";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700;800&display=swap">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Google Sans', sans-serif;
            --color-primary: #05718A;
            --color-orange: #ff7a00;
        }
        @layer base {
            body { @apply font-sans bg-[#eef1f5] text-[#0f172a]; }
        }
    </style>
</head>

<body>

    <div class="min-h-screen flex bg-white font-sans overflow-hidden relative">
        <!-- Back Button -->
        <a href="index.php" class="absolute top-6 left-6 z-[100] flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-md border border-slate-200 rounded-full text-sm font-bold text-slate-700 hover:bg-white hover:text-[#ff7a00] transition-all shadow-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Home
        </a>

        <!-- Left: Enrollment Form (50%) -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-4 sm:p-8 md:p-16 bg-[#eef1f5]">
            <div class="w-full max-w-[520px] bg-white p-6 sm:p-10 md:p-12 border border-slate-100 shadow-xl rounded-2xl space-y-8 sm:space-y-10">
                <div class="lg:hidden text-center mb-4 sm:mb-8">
                    <a href="index.php">
                        <img src="assets/logo/logo.webp" alt="PrixLeap Hub" class="h-8 sm:h-10 mx-auto" />
                    </a>
                </div>

                <div class="space-y-2 sm:space-y-3 text-center">
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">Create Account</h1>
                    <p class="text-sm sm:text-base text-slate-500 font-medium">Join us to start your professional printing journey.</p>
                </div>

                <form onsubmit="handleSignup(event)" class="space-y-6">
                    <div id="signup-error" class="p-4 bg-red-50 border border-red-100 text-red-700 text-sm font-semibold rounded-lg text-center hidden">
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700 ml-1">Full Name</label>
                        <div class="relative">
                            <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-4.5 h-4.5"></i>
                            <input
                                required
                                type="text"
                                id="name"
                                placeholder="Your full name"
                                class="w-full h-14 pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700 ml-1">Email Address</label>
                        <div class="relative">
                            <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-4.5 h-4.5"></i>
                            <input
                                required
                                type="email"
                                id="email"
                                placeholder="your@email.com"
                                class="w-full h-14 pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 ml-1">Password</label>
                            <div class="relative">
                                <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-4.5 h-4.5"></i>
                                <input
                                    required
                                    type="password"
                                    id="password"
                                    placeholder="••••••••"
                                    class="w-full h-14 pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 ml-1">Confirm</label>
                            <div class="relative">
                                <i data-lucide="shield-check" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-4.5 h-4.5"></i>
                                <input
                                    required
                                    type="password"
                                    id="confirmPassword"
                                    placeholder="••••••••"
                                    class="w-full h-14 pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 px-1">
                        <input
                            type="checkbox"
                            id="showPass"
                            onchange="togglePass(this.checked)"
                            class="w-4 h-4 rounded border-slate-300 text-[#05718A] focus:ring-[#05718A] cursor-pointer" />
                        <label for="showPass" class="text-xs font-bold text-slate-600 cursor-pointer">Show Passwords</label>
                    </div>

                    <button
                        type="submit"
                        id="signup-btn"
                        class="w-full h-14 bg-slate-900 text-white font-bold text-sm uppercase tracking-wider rounded-xl hover:bg-[#05718A] transition-all flex items-center justify-center gap-3 group shadow-lg shadow-slate-200">
                        Create Account
                        <i data-lucide="arrow-right" class="w-4.5 h-4.5 group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>

                <div class="pt-6 border-t border-slate-100 text-center">
                    <p class="text-slate-600 font-medium">
                        Already have an account?
                        <a href="login.php" class="text-[#05718A] font-bold hover:underline">Sign In Instead</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Right: Branding Image (50%) -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-slate-900">
            <img
                src="assets/banner/category-imges/8_med.avif"
                alt="Enrollment Registry"
                class="absolute inset-0 w-full h-full object-cover opacity-60 grayscale hover:grayscale-0 transition-all duration-1000" />
            <div class="absolute inset-0 bg-blue-900/20"></div>

            <div class="relative z-10 flex flex-col justify-between p-16 w-full text-right items-end text-white">
                <a href="index.php">
                    <img src="assets/logo/logo.webp" alt="PrixLeap Hub" class="h-10 brightness-0 invert" />
                </a>

                <div class="space-y-6">
                    <div class="flex items-center justify-end gap-3">
                        <span class="text-[#05718A] font-bold text-sm tracking-normal uppercase text-right text-white">Join the Community</span>
                        <div class="w-10 h-[2px] bg-[#05718A]"></div>
                    </div>
                    <h2 class="text-5xl xl:text-7xl font-bold text-white tracking-tighter leading-none text-right">
                        Start Your <br />
                        <span class="text-[#05718A]">Journey.</span>
                    </h2>
                    <p class="text-slate-300 text-lg max-w-md ml-auto leading-relaxed">
                        Unlock specialized pricing, priority shipping, and a streamlined printing hardware experience today.
                    </p>
                </div>

                <div class="flex items-center gap-8">
                    <div class="space-y-1">
                        <p class="text-[#05718A] font-bold text-sm uppercase">Secure Signup</p>
                        <p class="text-white/40 text-[10px] uppercase font-bold tracking-widest">Privacy Protected</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function togglePass(checked) {
            const p1 = document.getElementById('password');
            const p2 = document.getElementById('confirmPassword');
            p1.type = checked ? 'text' : 'password';
            p2.type = checked ? 'text' : 'password';
        }

        async function handleSignup(e) {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const btn = document.getElementById('signup-btn');
            const errorEl = document.getElementById('signup-error');

            if (password !== confirmPassword) {
                errorEl.innerText = 'Passwords do not match';
                errorEl.classList.remove('hidden');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = `<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Creating Account...`;
            lucide.createIcons();
            errorEl.classList.add('hidden');

            try {
                const res = await fetch('https://api.inklivo.shop/public/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        type: 'user',
                        name,
                        email,
                        password
                    })
                });
                const data = await res.json();

                if (data.status === 'success') {
                    localStorage.setItem('user', JSON.stringify(data.data));
                    window.dispatchEvent(new Event('storage'));
                    window.location.href = 'index.php';
                } else {
                    errorEl.innerText = data.message || 'Registration failed';
                    errorEl.classList.remove('hidden');
                    btn.disabled = false;
                    btn.innerHTML = `Create Account <i data-lucide="arrow-right" class="w-4.5 h-4.5 group-hover:translate-x-1 transition-transform"></i>`;
                    lucide.createIcons();
                }
            } catch (err) {
                errorEl.innerText = 'Could not connect to server.';
                errorEl.classList.remove('hidden');
                btn.disabled = false;
                btn.innerHTML = `Create Account <i data-lucide="arrow-right" class="w-4.5 h-4.5 group-hover:translate-x-1 transition-transform"></i>`;
                lucide.createIcons();
            }
        }

        if (localStorage.getItem('user')) window.location.href = 'index.php';
    </script>

</body>

</html>/html>