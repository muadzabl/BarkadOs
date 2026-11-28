<?php
// Sidebar navigasi kiri (hanya tampil di desktop/lg)
?>
<aside id="sidebar" class="hidden lg:flex flex-col w-56 shrink-0 bg-bg-base border-r border-em-900/25 sticky top-14 self-start h-[calc(100vh-3.5rem)] overflow-y-auto">
    <nav class="p-3 space-y-0.5 flex-1">
        <p class="text-[10px] font-semibold text-slate-600 uppercase tracking-widest px-3 py-2">Menu</p>
        <button onclick="switchTab('dashboard')" id="nav-dashboard"
            class="nav-btn nav-active w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition">
            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i> Dashboard
        </button>
        <button onclick="switchTab('transactions')" id="nav-transactions"
            class="nav-btn nav-inactive w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition">
            <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i> Transaksi
        </button>
        <button onclick="switchTab('queue')" id="nav-queue"
            class="nav-btn nav-inactive w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition">
            <i data-lucide="list-ordered" class="w-4 h-4 shrink-0"></i> Antrean
        </button>
        <button onclick="switchTab('payroll')" id="nav-payroll"
            class="nav-btn nav-inactive w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition">
            <i data-lucide="wallet" class="w-4 h-4 shrink-0"></i> Payroll
        </button>

        <!-- Menu khusus Owner -->
        <div id="owner-nav-section" class="pt-3 space-y-0.5">
            <p class="text-[10px] font-semibold text-amber-500/70 uppercase tracking-widest px-3 py-2 flex items-center gap-1.5">
                <i data-lucide="crown" class="w-3 h-3"></i> Owner
            </p>
            <button onclick="switchTab('services')" id="nav-services"
                class="nav-btn nav-inactive w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition">
                <i data-lucide="tag" class="w-4 h-4 shrink-0"></i> Layanan
            </button>
            <button onclick="switchTab('barbers')" id="nav-barbers"
                class="nav-btn nav-inactive w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition">
                <i data-lucide="users" class="w-4 h-4 shrink-0"></i> Kapster
            </button>
            <button onclick="switchTab('stock')" id="nav-stock"
                class="nav-btn nav-inactive w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition">
                <i data-lucide="package" class="w-4 h-4 shrink-0"></i> Stok Produk
            </button>
            <button onclick="switchTab('users')" id="nav-users"
                class="nav-btn nav-inactive w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition">
                <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i> Akun Kasir
            </button>
        </div>
    </nav>

    <!-- Status koneksi DB -->
    <div class="p-3 m-3 rounded-xl bg-bg-deep border border-em-900/25">
        <div class="flex items-center justify-between text-xs">
            <span class="text-slate-500 flex items-center gap-1.5"><i data-lucide="database" class="w-3 h-3 text-em-600"></i> MySQL</span>
            <span class="text-em-400 font-semibold">● Connected</span>
        </div>
        <p class="text-[11px] font-mono text-slate-600 mt-1">barberos_db</p>
    </div>
</aside>
