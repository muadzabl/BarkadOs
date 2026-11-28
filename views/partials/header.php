<?php
// Header navigasi atas: brand, clock, tombol POS, avatar user
?>
<header class="sticky top-0 z-30 bg-bg-base/90 backdrop-blur border-b border-em-900/30 px-4 lg:px-6 h-14 flex items-center justify-between shrink-0">
    <!-- Brand -->
    <div class="flex items-center gap-2.5" onclick="switchTab('dashboard')" role="button" style="cursor:pointer">
        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-em-500 to-em-700 flex items-center justify-center shadow shadow-em-900/40">
            <i data-lucide="scissors" class="w-4 h-4 text-white"></i>
        </div>
        <span class="font-bold text-white text-base tracking-wide">BAR<span class="text-em-400">DIR</span></span>
        <span class="hidden sm:inline-flex items-center gap-1 text-[10px] font-semibold uppercase tracking-wider bg-em-500/10 text-em-400 px-2 py-0.5 rounded-full border border-em-800/40">
            <span class="w-1.5 h-1.5 rounded-full bg-em-400 pulse-dot"></span> Live
        </span>
    </div>

    <!-- Kanan: clock, tombol transaksi, avatar -->
    <div class="flex items-center gap-2">
        <div class="hidden md:flex items-center gap-1.5 text-xs text-slate-400 bg-bg-card px-3 py-1.5 rounded-lg border border-em-900/20">
            <i data-lucide="clock" class="w-3.5 h-3.5 text-em-500"></i>
            <span id="header-clock" class="font-mono text-em-300 font-medium">00:00</span>
            <span class="text-slate-600">·</span>
            <span id="header-date"><?= date('d M') ?></span>
        </div>
        <button id="btn-header-pos" onclick="openModal('posModal')" class="btn-primary text-xs py-2 px-3">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span class="hidden sm:inline">Transaksi</span>
        </button>
        <!-- Avatar & Dropdown -->
        <div class="relative group" id="user-menu-container">
            <button onclick="toggleUserDropdown(event)" class="flex items-center gap-2 py-1 pl-1 pr-2 sm:pr-2.5 rounded-full bg-bg-card border border-em-900/25 hover:border-em-700/50 transition cursor-pointer">
                <div id="user-avatar" class="w-7 h-7 rounded-full bg-em-800/60 border border-em-600/30 text-em-300 flex items-center justify-center font-bold text-xs">
                    <?= $currentUser ? strtoupper(substr($currentUser['name'], 0, 1)) : 'U' ?>
                </div>
                <div class="hidden sm:block text-left">
                    <p class="text-xs font-semibold text-white leading-none" id="user-name-display"><?= $currentUser ? htmlspecialchars($currentUser['name']) : 'User' ?></p>
                    <span class="text-[10px] text-amber-400 font-bold uppercase leading-none" id="user-role-display"><?= $currentUser ? htmlspecialchars($currentUser['role']) : 'role' ?></span>
                </div>
                <i data-lucide="chevron-down" class="w-3 h-3 text-slate-500 hidden sm:block"></i>
            </button>
            <!-- Dropdown -->
            <div id="user-dropdown-menu" class="absolute right-0 top-full mt-1.5 w-48 card p-1.5 hidden group-hover:block shadow-2xl z-50 border border-em-500/20 bg-[#0f1c16]">
                <div class="px-3 py-2 border-b border-em-900/30 sm:hidden">
                    <p class="text-xs font-bold text-white truncate" id="user-name-mob"><?= $currentUser ? htmlspecialchars($currentUser['name']) : 'User' ?></p>
                    <span class="text-[10px] text-amber-400 font-bold uppercase" id="user-role-mob"><?= $currentUser ? htmlspecialchars($currentUser['role']) : 'role' ?></span>
                </div>
                <button onclick="handleLogout()" class="w-full text-left text-xs font-semibold text-rose-400 hover:bg-rose-500/15 px-3 py-2.5 rounded-xl flex items-center gap-2.5 transition cursor-pointer">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Keluar / Logout
                </button>
            </div>
        </div>
    </div>
</header>
