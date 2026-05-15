<?php
$pageTitle = "My Account | PrixLeap Hub";
$pageDescription = "Manage your PrixLeap Hub account details and view your professional printing registry.";
include 'includes/header.php';
?>

<div class="min-h-screen bg-[#eef1f5] font-sans text-slate-900 pb-20">
    <div id="profile-loading" class="flex flex-col items-center justify-center min-h-[60vh]">
         <i data-lucide="loader-2" class="w-10 h-10 text-[#05718A] animate-spin mb-6"></i>
         <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Accessing Profile Data...</p>
    </div>

    <div id="profile-content" class="hidden">
        <!-- Header -->
        <div class="bg-white border-b border-slate-100 py-16 shadow-sm">
            <div class="max-w-[1700px] mx-auto px-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                    <div class="flex items-center gap-6">
                        <div class="w-20 h-20 bg-[#05718A] text-white rounded-3xl flex items-center justify-center text-3xl font-bold shadow-xl shadow-[#05718A]/20" id="user-avatar">
                            U
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold tracking-tight" id="user-name">User Name</h1>
                            <p class="text-slate-500 font-medium" id="user-email">user@example.com</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <a href="orders.php" class="bg-slate-900 text-white px-8 py-4 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-[#05718A] transition-all shadow-lg">View Orders</a>
                        <button onclick="handleLogout()" class="bg-white border border-slate-200 text-red-500 px-8 py-4 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-red-50 transition-all shadow-sm">Logout</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-[1700px] mx-auto px-6 mt-16">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Sidebar -->
                <div class="space-y-8">
                    <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-xl shadow-slate-200/50">
                        <h3 class="text-lg font-bold mb-8 uppercase tracking-widest border-b border-slate-50 pb-4">Security</h3>
                        <div class="space-y-6">
                            <div class="flex items-center gap-4 group cursor-pointer">
                                <div class="w-10 h-10 bg-slate-50 text-slate-400 group-hover:bg-[#05718A] group-hover:text-white rounded-xl flex items-center justify-center transition-all">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </div>
                                <span class="font-bold text-sm text-slate-600">Change Password</span>
                            </div>
                            <div class="flex items-center gap-4 group cursor-pointer">
                                <div class="w-10 h-10 bg-slate-50 text-slate-400 group-hover:bg-[#05718A] group-hover:text-white rounded-xl flex items-center justify-center transition-all">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                </div>
                                <span class="font-bold text-sm text-slate-600">Two-Factor Auth</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white p-10 rounded-[40px] border border-slate-100 shadow-xl shadow-slate-200/50">
                        <h3 class="text-2xl font-bold mb-10 tracking-tight">Personal Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Account Holder</label>
                                <div class="w-full h-14 px-6 bg-slate-50 border border-slate-100 rounded-xl flex items-center font-bold text-slate-900" id="info-name">
                                    -
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email Registry</label>
                                <div class="w-full h-14 px-6 bg-slate-50 border border-slate-100 rounded-xl flex items-center font-bold text-slate-900" id="info-email">
                                    -
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Account Type</label>
                                <div class="w-full h-14 px-6 bg-slate-50 border border-slate-100 rounded-xl flex items-center font-bold text-[#05718A] uppercase text-xs tracking-widest">
                                    Professional Registry
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Member Since</label>
                                <div class="w-full h-14 px-6 bg-slate-50 border border-slate-100 rounded-xl flex items-center font-bold text-slate-900" id="info-date">
                                    -
                                </div>
                            </div>
                        </div>
                        <div class="mt-12 pt-10 border-t border-slate-50 text-right">
                             <button class="bg-slate-900 text-white px-10 py-4 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-[#05718A] transition-all">Edit Registry</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const user = JSON.parse(localStorage.getItem('user') || 'null');

    if (!user) {
        window.location.href = 'login.php';
    } else {
        document.getElementById('profile-loading').classList.add('hidden');
        document.getElementById('profile-content').classList.remove('hidden');
        
        document.getElementById('user-name').innerText = user.name;
        document.getElementById('user-email').innerText = user.email;
        document.getElementById('user-avatar').innerText = user.name.charAt(0).toUpperCase();
        
        document.getElementById('info-name').innerText = user.name;
        document.getElementById('info-email').innerText = user.email;
        
        const date = user.created_at ? new Date(user.created_at).toLocaleDateString('en-US', { month: 'long', year: 'numeric' }) : 'Jan 2026';
        document.getElementById('info-date').innerText = date;
        
        lucide.createIcons();
    }
</script>

<?php include 'includes/footer.php'; ?>
