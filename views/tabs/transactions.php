<?php
// views/tabs/transactions.php - Tab View Riwayat Transaksi Kasir
?>
<!-- ======= TRANSAKSI ======= -->
<section id="view-transactions" class="tab-view space-y-4 fade-in">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-white">Riwayat Transaksi</h2>
            <p class="text-xs text-slate-400 mt-0.5">Audit trail seluruh transaksi kasir</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="exportTransactionsCSV()" class="btn-ghost text-xs" title="Export Transaksi ke CSV">
                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i> Export CSV
            </button>
            <button onclick="openModal('posModal')" class="btn-primary text-xs">
                <i data-lucide="plus" class="w-4 h-4"></i> Transaksi Baru
            </button>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[11px] text-slate-500 uppercase tracking-wider border-b border-em-900/25">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No. Resi</th>
                        <th class="px-4 py-3 font-semibold">Waktu</th>
                        <th class="px-4 py-3 font-semibold">Kasir</th>
                        <th class="px-4 py-3 font-semibold">Kapster</th>
                        <th class="px-4 py-3 font-semibold">Metode</th>
                        <th class="px-4 py-3 font-semibold text-right">Total</th>
                        <th class="px-4 py-3 font-semibold text-right">Diskon</th>
                        <th class="px-4 py-3 font-semibold text-right">Bayar</th>
                        <th class="px-4 py-3 font-semibold text-right">Komisi</th>
                        <th class="px-4 py-3 font-semibold text-center">Struk</th>
                    </tr>
                </thead>
                <tbody id="transactions-table-body" class="divide-y divide-em-900/15 text-slate-300 text-xs">
                    <tr><td colspan="10" class="text-center py-8 text-slate-500">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
