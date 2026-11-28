<?php
// Navigasi bawah (hanya mobile)
?>
<nav class="lg:hidden fixed bottom-0 inset-x-0 z-20 bg-bg-base border-t border-em-900/30 flex safe-bottom" style="padding-bottom:env(safe-area-inset-bottom)">
    <button onclick="switchTab('dashboard')" id="mob-nav-dashboard" class="bottom-nav-item active">
        <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
    </button>
    <button onclick="switchTab('transactions')" id="mob-nav-transactions" class="bottom-nav-item">
        <i data-lucide="receipt" class="w-5 h-5"></i> Transaksi
    </button>
    <button onclick="switchTab('queue')" id="mob-nav-queue" class="bottom-nav-item">
        <i data-lucide="list-ordered" class="w-5 h-5"></i> Antrean
    </button>
    <button onclick="switchTab('payroll')" id="mob-nav-payroll" class="bottom-nav-item">
        <i data-lucide="wallet" class="w-5 h-5"></i> Payroll
    </button>
    <button onclick="switchTab('stock')" id="mob-nav-stock" class="bottom-nav-item mob-owner-nav">
        <i data-lucide="package" class="w-5 h-5"></i> Stok
    </button>
</nav>
