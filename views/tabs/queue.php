<?php
// views/tabs/queue.php - Tab View Antrean Pelanggan & Live Queue Tracker
?>
<!-- ======= ANTREAN ======= -->
<section id="view-queue" class="tab-view space-y-4 fade-in">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-white">Manajemen Antrean</h2>
            <p class="text-xs text-slate-400 mt-0.5">Kelola antrean pelanggan hari ini secara real-time</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <span id="queue-live-badge" class="hidden items-center gap-1.5 text-[10px] font-bold text-em-400 bg-em-500/10 border border-em-500/25 rounded-full px-2.5 py-1">
                <span class="w-1.5 h-1.5 rounded-full bg-em-400 animate-pulse inline-block"></span> LIVE
            </span>
            <button onclick="window.open('public/antrean/booking.php','_blank')" class="btn-ghost text-xs text-amber-400 hover:text-amber-300" title="Buka Halaman Booking Pelanggan">
                <i data-lucide="smartphone" class="w-3.5 h-3.5"></i> Halaman Booking
            </button>
            <button onclick="copyBookingLink()" class="btn-ghost text-xs text-sky-400 hover:text-sky-300" title="Salin Link Booking Pelanggan">
                <i data-lucide="link" class="w-3.5 h-3.5"></i> Salin Link
            </button>
            <button onclick="window.open('public/antrean/display.php','_blank')" class="btn-ghost text-xs" title="Buka layar display pelanggan">
                <i data-lucide="monitor" class="w-3.5 h-3.5"></i> Layar Display
            </button>
            <button onclick="loadQueue()" class="btn-ghost text-xs">
                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Refresh
            </button>
            <button onclick="openQueueModal()" class="btn-primary text-xs">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Antrean
            </button>
        </div>
    </div>

    <!-- Queue Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="queue-stats-row">
        <div class="card p-3 text-center">
            <p class="text-2xl font-black text-amber-400" id="q-stat-waiting">0</p>
            <p class="text-[11px] text-slate-500 mt-1 font-semibold uppercase tracking-wider">Menunggu</p>
        </div>
        <div class="card p-3 text-center">
            <p class="text-2xl font-black text-em-400" id="q-stat-serving">0</p>
            <p class="text-[11px] text-slate-500 mt-1 font-semibold uppercase tracking-wider">Dilayani</p>
        </div>
        <div class="card p-3 text-center">
            <p class="text-2xl font-black text-sky-400" id="q-stat-done">0</p>
            <p class="text-[11px] text-slate-500 mt-1 font-semibold uppercase tracking-wider">Selesai</p>
        </div>
        <div class="card p-3 text-center">
            <p class="text-2xl font-black text-slate-500" id="q-stat-skipped">0</p>
            <p class="text-[11px] text-slate-500 mt-1 font-semibold uppercase tracking-wider">Dilewati</p>
        </div>
    </div>

    <!-- Queue List -->
    <div class="space-y-2" id="queue-list-container">
        <p class="text-xs text-slate-500 text-center py-8">Memuat antrean...</p>
    </div>
</section>
