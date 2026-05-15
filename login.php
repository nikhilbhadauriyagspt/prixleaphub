<?php
$pageTitle = "Sign In | PrixLeap Hub";
$pageDescription = "Sign in to your PrixLeap Hub account to manage your orders, wishlist, and professional printing preferences.";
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

        <!-- Left: Branding Image (50%) -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-slate-900">
            <img
                src="assets/banner/category-imges/7_med.avif"
                alt="Registry Access"
                class="absolute inset-0 w-full h-full object-cover opacity-60 grayscale hover:grayscale-0 transition-all duration-1000" />
            <div class="absolute inset-0 bg-blue-900/20"></div>

            <div class="relative z-10 flex flex-col justify-between p-16 w-full">
                <a href="index.php">
                    <img src="assets/logo/logo.webp" alt="PrixLeap Hub" class="h-10 brightness-0 invert" />
                </a>

                <div class="space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-[2px] bg-[#05718A]"></div>
                        <span class="text-[#05718A] font-bold text-sm tracking-normal uppercase text-white">Customer Portal</span>
                    </div>
                    <h2 class="text-5xl xl:text-7xl font-bold text-white tracking-tighter leading-none">
                        Welcome <br />
                        <span class="text-[#05718A]">Back.</span>
                    </h2>
                    <p class="text-slate-300 text-lg max-w-md leading-relaxed">
                        Sign in to manage your orders, track shipments, and access your personal wishlist and account details.
                    </p>
                </div>

                <div class="flex items-center gap-8">
                    <div class="space-y-1 text-white">
                        <p class="text-[#05718A] font-bold text-sm uppercase">Secure Login</p>
                        <p class="text-white/40 text-[10px] uppercase font-bold tracking-widest">Protected Session</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Login Form (50%) -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-4 sm:p-8 md:p-16 bg-[#eef1f5]">
            <div class="w-full max-w-[480px] bg-white p-6 sm:p-10 md:p-12 border border-slate-100 shadow-xl rounded-2xl space-y-8 sm:space-y-10">
                <div class="lg:hidden text-center mb-4 sm:mb-8">
                    <a href="index.php">
                        <img src="assets/logo/logo.webp" alt="PrixLeap Hub" class="h-8 sm:h-10 mx-auto" />
                    </a>
                </div>

                <div class="space-y-2 sm:space-y-3 text-center">
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">Sign In</h1>
                    <p class="text-sm sm:text-base text-slate-500 font-medium">Enter your credentials to access your account.</p>
                </div>

                <form onsubmit="handleLogin(event)" class="space-y-6">
                    <div id="login-error" class="p-4 bg-red-50 border border-red-100 text-red-700 text-sm font-semibold rounded-lg text-center hidden">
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

                    <div class="space-y-2">
                        <div class="flex justify-between items-center ml-1">
                            <label class="text-sm font-bold text-slate-700">Password</label>
                            <a href="#" class="text-xs font-bold text-[#05718A] hover:underline">Forgot?</a>
                        </div>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-4.5 h-4.5"></i>
                            <input
                                required
                                type="password"
                                id="password"
                                placeholder="••••••••"
                                class="w-full h-14 pl-12 pr-12 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-[#05718A] focus:bg-white transition-all text-[15px] font-medium" />
                            <button
                                type="button"
                                onclick="togglePass()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[#05718A] transition-colors">
                                <i data-lucide="eye" id="pass-icon" class="w-4.5 h-4.5"></i>
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        id="login-btn"
                        class="w-full h-14 bg-slate-900 text-white font-bold text-sm uppercase tracking-wider rounded-xl hover:bg-[#05718A] transition-all flex items-center justify-center gap-3 group shadow-lg shadow-slate-200">
                        Sign In
                        <i data-lucide="arrow-right" class="w-4.5 h-4.5 group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>

                <div class="pt-6 border-t border-slate-100 text-center space-y-6">
                    <p class="text-slate-600 font-medium">
                        New here?
                        <a href="signup.php" class="text-[#05718A] font-bold hover:underline">Create an Account</a>
                    </p>

                    <div class="flex items-center justify-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                        <i data-lucide="shield-check" class="text-emerald-500 w-3.5 h-3.5"></i>
                        Secure Encryption Active
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function togglePass() {
            const input = document.getElementById('password');
            const icon = document.getElementById('pass-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        async function handleLogin(e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const btn = document.getElementById('login-btn');
            const errorEl = document.getElementById('login-error');

            btn.disabled = true;
            btn.innerHTML = `<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Signing In...`;
            lucide.createIcons();
            errorEl.classList.add('hidden');

            try {
                const res = await fetch('https://api.inklivo.shop/public/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        type: 'user',
                        identifier: email,
                        password
                    })
                });
                const data = await res.json();

                if (data.status === 'success') {
                    localStorage.setItem('user', JSON.stringify(data.data));
                    window.dispatchEvent(new Event('storage'));
                    window.location.href = 'index.php';
                } else {
                    errorEl.innerText = data.message || 'Login failed';
                    errorEl.classList.remove('hidden');
                    btn.disabled = false;
                    btn.innerHTML = `Sign In <i data-lucide="arrow-right" class="w-4.5 h-4.5 group-hover:translate-x-1 transition-transform"></i>`;
                    lucide.createIcons();
                }
            } catch (err) {
                errorEl.innerText = 'Could not connect to server.';
                errorEl.classList.remove('hidden');
                btn.disabled = false;
                btn.innerHTML = `Sign In <i data-lucide="arrow-right" class="w-4.5 h-4.5 group-hover:translate-x-1 transition-transform"></i>`;
                lucide.createIcons();
            }
        }

        if (localStorage.getItem('user')) window.location.href = 'index.php';
    </script>

</body>

</html>