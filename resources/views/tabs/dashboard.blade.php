<!-- ======= DASHBOARD ======= -->
<section id="view-dashboard" class="tab-view active space-y-5 fade-in">
    <!-- Page title -->
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs text-em-400 font-medium" id="dashboard-greeting">Selamat Datang</p>
            <h2 class="text-lg font-bold text-white mt-0.5">Dashboard Overview</h2>
        </div>
        <button onclick="loadDashboard()" class="btn-ghost text-xs">
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
            <span class="hidden sm:inline">Refresh</span>
        </button>
    </div>

    <!-- ── KPI Cards: OWNER / KASIR ── -->
    <div id="kpi-full" class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Pelanggan</span>
                <div class="w-8 h-8 rounded-lg bg-sky-500/10 border border-sky-500/15 flex items-center justify-center">
                    <i data-lucide="users" class="w-4 h-4 text-sky-400"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-white" id="stat-customers">0</p>
            <p class="text-[11px] text-slate-500 mt-1">Hari ini</p>
        </div>
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Omset</span>
                <div class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-500/15 flex items-center justify-center">
                    <i data-lucide="banknote" class="w-4 h-4 text-amber-400"></i>
                </div>
            </div>
            <p class="text-xl font-bold stat-gold" id="stat-revenue">Rp 0</p>
            <p class="text-[11px] text-slate-500 mt-1">Gross hari ini</p>
        </div>
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Komisi</span>
                <div class="w-8 h-8 rounded-lg bg-violet-500/10 border border-violet-500/15 flex items-center justify-center">
                    <i data-lucide="pie-chart" class="w-4 h-4 text-violet-400"></i>
                </div>
            </div>
            <p class="text-xl font-bold stat-violet" id="stat-commission">Rp 0</p>
            <p class="text-[11px] text-slate-500 mt-1">Total kapster</p>
        </div>
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Net Owner</span>
                <div class="w-8 h-8 rounded-lg bg-em-500/10 border border-em-500/15 flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-4 h-4 text-em-400"></i>
                </div>
            </div>
            <p class="text-xl font-bold stat-green" id="stat-net">Rp 0</p>
            <p class="text-[11px] text-slate-500 mt-1">Profit bersih</p>
        </div>
    </div>

    <!-- ── Ringkasan Metode Pembayaran Hari Ini (OWNER / KASIR) ── -->
    <div id="payment-breakdown-strip" class="grid grid-cols-3 gap-3">
        <div class="card-sm px-4 py-3 flex items-center justify-between">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Tunai</span>
            <span class="text-xs sm:text-sm font-bold text-emerald-400 font-mono" id="pay-cash-total">Rp 0</span>
        </div>
        <div class="card-sm px-4 py-3 flex items-center justify-between">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">QRIS</span>
            <span class="text-xs sm:text-sm font-bold text-sky-400 font-mono" id="pay-qris-total">Rp 0</span>
        </div>
        <div class="card-sm px-4 py-3 flex items-center justify-between">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Transfer / Debit</span>
            <span class="text-xs sm:text-sm font-bold text-amber-400 font-mono" id="pay-other-total">Rp 0</span>
        </div>
    </div>

    <!-- ── Kinerja Pribadi Owner (Owner + Kapster) ── -->
    <div id="owner-kapster-strip" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="card p-4 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kinerja Saya Hari Ini</span>
                <p class="text-lg font-extrabold text-white mt-0.5"><span id="owner-my-services">0</span> <span class="text-xs font-normal text-slate-400">Layanan</span></p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-sky-500/10 border border-sky-500/15 flex items-center justify-center">
                <i data-lucide="scissors" class="w-4 h-4 text-sky-400"></i>
            </div>
        </div>
        <div class="card p-4 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Komisi Pribadi Saya</span>
                <p class="text-lg font-extrabold text-violet-400 font-mono mt-0.5" id="owner-my-commission">Rp 0</p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-violet-500/10 border border-violet-500/15 flex items-center justify-center">
                <i data-lucide="wallet" class="w-4 h-4 text-violet-400"></i>
            </div>
        </div>
    </div>

    <!-- ── KPI Cards: KAPSTER (hanya kinerja pribadi) ── -->
    <div id="kpi-kapster" class="hidden grid grid-cols-2 gap-3">
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Layanan Saya</span>
                <div class="w-8 h-8 rounded-lg bg-sky-500/10 border border-sky-500/15 flex items-center justify-center">
                    <i data-lucide="scissors" class="w-4 h-4 text-sky-400"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-white" id="kap-stat-services">0</p>
            <p class="text-[11px] text-slate-500 mt-1">Pelanggan dilayani hari ini</p>
        </div>
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Komisi Saya</span>
                <div class="w-8 h-8 rounded-lg bg-violet-500/10 border border-violet-500/15 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-4 h-4 text-violet-400"></i>
                </div>
            </div>
            <p class="text-xl font-bold stat-violet" id="kap-stat-commission">Rp 0</p>
            <p class="text-[11px] text-slate-500 mt-1">Akumulasi hari ini</p>
        </div>
    </div>

    <!-- Charts (shared canvas, data berbeda per role) -->
    <div class="card p-4 sm:p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-em-400"></i> Analisis Tren
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5" id="chart-subtitle">Omset &amp; jumlah pelanggan</p>
            </div>
            <div class="flex bg-bg-deep rounded-xl p-1 border border-em-900/20 self-start sm:self-auto">
                <button onclick="setChartPeriod('daily')" id="btn-period-daily"
                    class="px-3 py-1.5 rounded-lg text-[11px] font-semibold transition bg-em-600 text-white">Harian</button>
                <button onclick="setChartPeriod('monthly')" id="btn-period-monthly"
                    class="px-3 py-1.5 rounded-lg text-[11px] font-semibold transition text-slate-500 hover:text-slate-200">Bulanan</button>
                <button onclick="setChartPeriod('yearly')" id="btn-period-yearly"
                    class="px-3 py-1.5 rounded-lg text-[11px] font-semibold transition text-slate-500 hover:text-slate-200">Tahunan</button>
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div>
                <p class="text-[11px] text-slate-500 font-medium mb-2 flex items-center gap-1.5" id="chart-left-label">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span> Omset Kotor
                    <span class="w-2 h-2 rounded-full bg-em-400 ml-1"></span> Bersih Owner
                </p>
                <div class="h-52"><canvas id="revenueChartCanvas"></canvas></div>
            </div>
            <div>
                <p class="text-[11px] text-slate-500 font-medium mb-2 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-sky-400"></span> <span id="chart-right-label-text">Volume Pelanggan</span>
                </p>
                <div class="h-52"><canvas id="customerChartCanvas"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Barber leaderboard (owner/kasir only) -->
    <div id="barber-leaderboard" class="card p-4 sm:p-5">
        <h3 class="text-sm font-semibold text-white flex items-center gap-2 mb-4">
            <i data-lucide="scissors" class="w-4 h-4 text-em-400"></i> Kapster Hari Ini
        </h3>
        <div class="space-y-2" id="barber-cards-container">
            <p class="text-xs text-slate-500 py-4 text-center">Memuat data...</p>
        </div>
    </div>

    <!-- Antrean Kapster (kapster only — F-KAP-02) -->
    <div id="kapster-queue-panel" class="hidden card p-4 sm:p-5">
        <h3 class="text-sm font-semibold text-white flex items-center gap-2 mb-4">
            <i data-lucide="list-ordered" class="w-4 h-4 text-em-400"></i> Antrean Saya Hari Ini
            <span class="text-[10px] font-normal text-slate-500">(F-KAP-02)</span>
        </h3>
        <div class="space-y-2" id="kapster-queue-list">
            <p class="text-xs text-slate-500 py-4 text-center">Belum ada antrean ditugaskan hari ini.</p>
        </div>
    </div>
</section>

