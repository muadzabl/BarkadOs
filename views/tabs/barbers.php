<?php
// views/tabs/barbers.php - Tab View Manajemen Kapster Barbershop
?>
<!-- ======= KAPSTER ======= -->
<section id="view-barbers" class="tab-view space-y-4 fade-in">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-white">Daftar Kapster</h2>
            <p class="text-xs text-slate-400 mt-0.5">Kelola profil & status kapster</p>
        </div>
        <button onclick="openBarberModal()" class="btn-primary text-xs">
            <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah
        </button>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" id="barbers-crud-grid">
        <p class="text-xs text-slate-500 py-4 col-span-3 text-center">Memuat...</p>
    </div>
</section>
