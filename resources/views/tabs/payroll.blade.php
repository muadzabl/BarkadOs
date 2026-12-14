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

    <div id="payroll-owner-summary" class="hidden grid grid-cols-2 sm:grid-cols-5 gap-3"></div>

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

    <!-- Modal Rincian Kinerja Kapster -->
    <div id="barberReportModal" class="modal-backdrop">
        <div class="card w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
            <div class="p-4 border-b border-em-900/25 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white" id="br-modal-title">Rincian Kinerja Kapster</h3>
                    <p class="text-xs text-slate-400" id="br-modal-period">Periode: -</p>
                </div>
                <button onclick="closeModal('barberReportModal')" class="text-slate-400 hover:text-white p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="p-4 overflow-y-auto space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" id="br-modal-stats"></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="text-[11px] text-slate-500 uppercase border-b border-em-900/25">
                            <tr>
                                <th class="py-2 pr-3">Waktu</th>
                                <th class="py-2 pr-3">No. Resi</th>
                                <th class="py-2 pr-3">Layanan</th>
                                <th class="py-2 text-right">Harga</th>
                                <th class="py-2 text-right">Komisi</th>
                            </tr>
                        </thead>
                        <tbody id="br-modal-details" class="divide-y divide-em-900/15 text-slate-300"></tbody>
                    </table>
                </div>
            </div>
            <div class="p-3 border-t border-em-900/25 flex justify-end gap-2 bg-[#0f1c16]">
                <button onclick="closeModal('barberReportModal')" class="btn-ghost text-xs">Tutup</button>
                <button id="br-modal-print-btn" class="btn-primary text-xs">
                    <i data-lucide="printer" class="w-4 h-4"></i> Cetak Nota
                </button>
            </div>
        </div>
    </div>
</section>

