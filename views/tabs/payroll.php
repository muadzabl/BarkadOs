<?php
// views/tabs/payroll.php - Tab View Rekapitulasi Komisi & Payroll
?>
<!-- ======= PAYROLL ======= -->
<section id="view-payroll" class="tab-view space-y-4 fade-in">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-white">Komisi & Payroll</h2>
            <p class="text-xs text-slate-400 mt-0.5">Hitung bagi hasil kapster berdasarkan rentang tanggal</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <input type="date" id="payroll-start" class="input-field w-auto text-xs py-2 px-3">
            <span class="text-xs text-slate-500 font-medium">s/d</span>
            <input type="date" id="payroll-end" class="input-field w-auto text-xs py-2 px-3">
            <button onclick="loadPayroll()" class="btn-primary text-xs">
                <i data-lucide="calculator" class="w-3.5 h-3.5"></i> Hitung
            </button>
            <button onclick="exportPayrollCSV()" class="btn-ghost text-xs" title="Export ke CSV/Excel">
                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i> CSV
            </button>
            <button onclick="exportPayrollPrint()" class="btn-ghost text-xs" title="Print/PDF Laporan">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i> PDF
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" id="payroll-summary-cards"></div>

    <div class="card p-4 sm:p-5">
        <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <i data-lucide="list-checks" class="w-4 h-4 text-em-400"></i> Rincian Komisi
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[11px] text-slate-500 uppercase tracking-wider border-b border-em-900/25">
                    <tr>
                        <th class="px-3 py-3 font-semibold">Waktu</th>
                        <th class="px-3 py-3 font-semibold">No. Resi</th>
                        <th class="px-3 py-3 font-semibold">Kapster</th>
                        <th class="px-3 py-3 font-semibold">Layanan</th>
                        <th class="px-3 py-3 font-semibold text-right">Harga</th>
                        <th class="px-3 py-3 font-semibold text-right">Komisi</th>
                    </tr>
                </thead>
                <tbody id="payroll-job-details" class="divide-y divide-em-900/15 text-slate-300 text-xs">
                    <tr><td colspan="6" class="text-center py-6 text-slate-500">Pilih rentang tanggal & klik Hitung</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
