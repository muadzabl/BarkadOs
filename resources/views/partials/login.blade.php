<div id="loginScreen" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-bg-deep {{ $currentUser ? 'hidden' : '' }}">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 rounded-full blur-[120px] opacity-30" style="background:radial-gradient(circle, #10b981, transparent)"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 rounded-full blur-[100px] opacity-20" style="background:radial-gradient(circle, #059669, transparent)"></div>
    </div>

    <div class="card w-full max-w-sm p-8 relative z-10">
        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-em-500 to-em-700 flex items-center justify-center shadow-lg shadow-em-900/50">
                <i data-lucide="scissors" class="w-7 h-7 text-white"></i>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-wide">BAR<span class="text-em-400">DIR</span></h1>
            <p class="text-xs text-slate-400 mt-1">Barbershop Management System</p>
        </div>

        <form onsubmit="handleLogin(event)" class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-slate-400 mb-1.5">Email</label>
                <div class="relative">
                    <i data-lucide="mail" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-em-600 pointer-events-none"></i>
                    <input type="email" id="login-email" required
                        class="input-field pl-9" placeholder="email@domain.com">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-400 mb-1.5">Password</label>
                <div class="relative">
                    <i data-lucide="lock" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-em-600 pointer-events-none"></i>
                    <input type="password" id="login-password" required
                        class="input-field pl-9 pr-10" placeholder="••••••••">
                    <button type="button" onclick="togglePasswordVisibility('login-password', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-em-400 transition"
                        title="Lihat / Sembunyikan Password">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-primary w-full justify-center py-3">
                <span>Masuk</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-em-900/40">
            <p class="text-center text-[11px] text-slate-500 mb-3 font-medium">Login Sebagai</p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" id="role-btn-owner" onclick="selectLoginRole('owner')"
                    class="text-xs font-semibold py-2 px-3 rounded-lg bg-amber-500/10 border border-amber-500/25 text-amber-400 hover:bg-amber-500/20 transition flex items-center justify-center gap-1.5">
                    <i data-lucide="crown" class="w-3.5 h-3.5"></i> Owner
                </button>
                <button type="button" id="role-btn-kasir" onclick="selectLoginRole('kasir')"
                    class="text-xs font-semibold py-2 px-3 rounded-lg bg-em-500/10 border border-em-500/25 text-em-400 hover:bg-em-500/20 transition flex items-center justify-center gap-1.5">
                    <i data-lucide="credit-card" class="w-3.5 h-3.5"></i> Kasir
                </button>
                <button type="button" id="role-btn-kapster" onclick="selectLoginRole('kapster')"
                    class="text-xs font-semibold py-2 px-3 rounded-lg bg-em-500/10 border border-em-500/25 text-em-400 hover:bg-em-500/20 transition flex items-center justify-center gap-1.5">
                    <i data-lucide="scissors" class="w-3.5 h-3.5"></i> Kapster
                </button>
            </div>
        </div>
    </div>
</div>
