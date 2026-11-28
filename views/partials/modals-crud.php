<?php
// Modal CRUD: Layanan, Kapster, Akun User, Stok, Adjust Stok, Konfirmasi
?>

<!-- Modal: Layanan -->
<div id="serviceModal" class="modal-overlay">
    <div class="modal-box modal-box-md p-5 space-y-4">
        <h3 class="text-sm font-bold text-white flex items-center gap-2" id="service-modal-title">
            <i data-lucide="tag" class="w-4 h-4 text-em-400"></i> Kelola Layanan
        </h3>
        <form onsubmit="handleSaveService(event)" class="space-y-3">
            <input type="hidden" id="service-id">
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Nama Layanan</label>
                <input type="text" id="service-name" required placeholder="Contoh: Gentleman Haircut" class="input-field"></div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Harga Jual (Rp)</label>
                <input type="number" id="service-price" required min="0" step="1000" placeholder="50000" class="input-field text-em-400 font-semibold"></div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Komisi Kapster (Rp)</label>
                <input type="number" id="service-commission" required min="0" step="1000" placeholder="20000" class="input-field text-violet-400 font-semibold"></div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Status</label>
                <select id="service-status" class="input-field">
                    <option value="1">Aktif</option>
                    <option value="0">Non-Aktif</option>
                </select></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('serviceModal')" class="btn-ghost text-xs">Batal</button>
                <button type="submit" class="btn-primary text-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Kapster -->
<div id="barberModal" class="modal-overlay">
    <div class="modal-box modal-box-md p-5 space-y-4">
        <h3 class="text-sm font-bold text-white flex items-center gap-2" id="barber-modal-title">
            <i data-lucide="users" class="w-4 h-4 text-em-400"></i> Kelola Kapster
        </h3>
        <form onsubmit="handleSaveBarber(event)" class="space-y-3">
            <input type="hidden" id="barber-id">
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Nama Kapster</label>
                <input type="text" id="barber-name" required placeholder="Nama lengkap" class="input-field"></div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Nomor WhatsApp</label>
                <input type="text" id="barber-phone" placeholder="081234567890" class="input-field"></div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Status</label>
                <select id="barber-status" class="input-field">
                    <option value="active">Aktif</option>
                    <option value="inactive">Non-Aktif</option>
                </select></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('barberModal')" class="btn-ghost text-xs">Batal</button>
                <button type="submit" class="btn-primary text-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Akun User -->
<div id="userModal" class="modal-overlay">
    <div class="modal-box modal-box-md p-5 space-y-4">
        <h3 class="text-sm font-bold text-white flex items-center gap-2" id="user-modal-title">
            <i data-lucide="shield-check" class="w-4 h-4 text-em-400"></i> Kelola Akun
        </h3>
        <form onsubmit="handleSaveUser(event)" class="space-y-3">
            <input type="hidden" id="user-id">
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Nama Lengkap</label>
                <input type="text" id="user-name" required placeholder="Nama akun" class="input-field"></div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Email Login</label>
                <input type="email" id="user-email" required placeholder="user@domain.com" class="input-field"></div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5 font-medium">Password
                    <span id="pwd-help" class="text-[10px] text-slate-600 font-normal">(kosongkan jika tidak diubah)</span>
                </label>
                <input type="password" id="user-password" placeholder="••••••••" class="input-field">
            </div>
            <select id="user-role" class="input-field">
                <option value="kasir">Kasir (POS & Transaksi)</option>
                <option value="kapster">Kapster (Tukang Cukur)</option>
                <option value="owner">Owner (Akses Penuh)</option>
            </select>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('userModal')" class="btn-ghost text-xs">Batal</button>
                <button type="submit" class="btn-primary text-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Stok Produk -->
<div id="stockModal" class="modal-overlay">
    <div class="modal-box modal-box-md p-5 space-y-4">
        <h3 class="text-sm font-bold text-white flex items-center gap-2" id="stock-modal-title">
            <i data-lucide="package" class="w-4 h-4 text-em-400"></i> Kelola Produk
        </h3>
        <form onsubmit="handleSaveStock(event)" class="space-y-3">
            <input type="hidden" id="stock-id">
            <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2"><label class="block text-xs text-slate-400 mb-1.5 font-medium">Nama Produk</label>
                    <input type="text" id="stock-name" required placeholder="Contoh: Pomade Water Based" class="input-field"></div>
                <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Kategori</label>
                    <input type="text" id="stock-category" placeholder="Pomade & Styling" class="input-field"></div>
                <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Satuan</label>
                    <input type="text" id="stock-unit" placeholder="pcs / botol / pack" class="input-field"></div>
                <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Stok Saat Ini</label>
                    <input type="number" id="stock-qty" min="0" required placeholder="0" class="input-field"></div>
                <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Stok Minimum (Alert)</label>
                    <input type="number" id="stock-min" min="0" required placeholder="5" class="input-field"></div>
                <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Harga Beli (Rp)</label>
                    <input type="number" id="stock-buy-price" min="0" step="500" placeholder="0" class="input-field text-violet-400 font-semibold"></div>
                <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Harga Jual (Rp, opsional)</label>
                    <input type="number" id="stock-sell-price" min="0" step="500" placeholder="0" class="input-field text-em-400 font-semibold"></div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('stockModal')" class="btn-ghost text-xs">Batal</button>
                <button type="submit" class="btn-primary text-xs">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Adjust Stok -->
<div id="adjustStockModal" class="modal-overlay">
    <div class="modal-box modal-box-md p-5 space-y-4">
        <h3 class="text-sm font-bold text-white flex items-center gap-2">
            <i data-lucide="arrow-up-down" class="w-4 h-4 text-em-400"></i> Update Stok
        </h3>
        <p class="text-xs text-slate-400" id="adjust-stock-product-name">Produk: -</p>
        <form onsubmit="handleAdjustStock(event)" class="space-y-3">
            <input type="hidden" id="adjust-stock-id">
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Perubahan Stok</label>
                <div class="flex gap-2 items-center">
                    <button type="button" onclick="setAdjustSign(-1)" id="btn-adjust-minus" class="px-3 py-2 rounded-xl border border-rose-500/30 bg-rose-500/10 text-rose-400 font-bold text-sm hover:bg-rose-500/20 transition">− Keluar</button>
                    <input type="number" id="adjust-qty" min="1" required placeholder="Jumlah" class="input-field flex-1 text-center font-bold">
                    <button type="button" onclick="setAdjustSign(1)" id="btn-adjust-plus" class="px-3 py-2 rounded-xl border border-em-500/30 bg-em-500/10 text-em-400 font-bold text-sm hover:bg-em-500/20 transition">+ Masuk</button>
                </div>
                <input type="hidden" id="adjust-sign" value="1">
            </div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Keterangan</label>
                <input type="text" id="adjust-note" placeholder="Contoh: Restock dari supplier" class="input-field"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('adjustStockModal')" class="btn-ghost text-xs">Batal</button>
                <button type="submit" class="btn-primary text-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Konfirmasi Dialog -->
<div id="confirmModal" class="modal-overlay">
    <div class="modal-box modal-box-md p-6 space-y-5 text-center relative overflow-hidden bg-gradient-to-b from-[#13231c] to-[#0a1410] border border-em-500/20 shadow-2xl shadow-black/80">
        <div id="confirm-glow" class="absolute -top-12 left-1/2 -translate-x-1/2 w-48 h-48 bg-em-500/20 rounded-full blur-3xl pointer-events-none transition-all duration-300"></div>
        <div id="confirm-icon-wrap" class="relative w-16 h-16 mx-auto rounded-2xl flex items-center justify-center transition-all duration-300 shadow-xl"></div>
        <div class="relative space-y-1.5 px-2">
            <h3 id="confirm-title" class="text-base sm:text-lg font-bold text-white tracking-tight">Konfirmasi</h3>
            <p id="confirm-message" class="text-xs sm:text-sm text-slate-400 leading-relaxed max-w-xs mx-auto">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
        </div>
        <div class="relative flex items-center justify-center gap-3 pt-2">
            <button id="confirm-cancel-btn" type="button" class="flex-1 justify-center py-2.5 px-4 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800/60 border border-slate-700/60 hover:bg-slate-700/60 hover:text-white transition cursor-pointer">
                Batal
            </button>
            <button id="confirm-ok-btn" type="button" class="flex-1 justify-center py-2.5 px-4 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-lg cursor-pointer">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
