<?php
// views/tabs/users.php - Tab View Manajemen Akun Pengguna & Hak Akses
?>
<!-- ======= AKUN KASIR ======= -->
<section id="view-users" class="tab-view space-y-4 fade-in">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-white">Akun Kasir & Pengguna</h2>
            <p class="text-xs text-slate-400 mt-0.5">Kelola hak akses login</p>
        </div>
        <button onclick="openUserModal()" class="btn-primary text-xs">
            <i data-lucide="shield-plus" class="w-4 h-4"></i> Tambah
        </button>
    </div>
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[11px] text-slate-500 uppercase tracking-wider border-b border-em-900/25">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Role</th>
                        <th class="px-4 py-3 font-semibold">Dibuat</th>
                        <th class="px-4 py-3 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="users-crud-table" class="divide-y divide-em-900/15 text-slate-300 text-xs">
                    <tr><td colspan="5" class="text-center py-8 text-slate-500">Memuat...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
