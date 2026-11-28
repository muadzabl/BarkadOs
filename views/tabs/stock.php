<?php
// views/tabs/stock.php - Tab View Manajemen Stok & Inventaris Produk
?>
<!-- ======= STOK PRODUK ======= -->
<section id="view-stock" class="tab-view space-y-4 fade-in">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-white">Stok Produk</h2>
            <p class="text-xs text-slate-400 mt-0.5">Kelola inventaris produk &amp; bahan barbershop</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="exportStockCSV()" class="btn-ghost text-xs">
                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i> Export CSV
            </button>
            <button onclick="openStockModal()" class="btn-primary text-xs owner-only">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Produk
            </button>
        </div>
    </div>

    <!-- Low stock alert -->
    <div id="stock-alert-banner" class="hidden items-center gap-3 p-3 rounded-xl bg-amber-500/10 border border-amber-500/25 text-amber-300 text-xs font-semibold">
        <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
        <span id="stock-alert-text">Beberapa produk mendekati stok minimum!</span>
    </div>

    <!-- Stock Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[11px] text-slate-500 uppercase tracking-wider border-b border-em-900/25">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama Produk</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold text-center">Stok</th>
                        <th class="px-4 py-3 font-semibold text-center">Min.</th>
                        <th class="px-4 py-3 font-semibold text-center">Satuan</th>
                        <th class="px-4 py-3 font-semibold text-right">Harga Beli</th>
                        <th class="px-4 py-3 font-semibold text-right">Harga Jual</th>
                        <th class="px-4 py-3 font-semibold text-center">Status</th>
                        <th class="px-4 py-3 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="stock-table-body" class="divide-y divide-em-900/15 text-slate-300 text-xs">
                    <tr><td colspan="9" class="text-center py-8 text-slate-500">Memuat...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
