<?php
// Modal POS Transaksi: pilih layanan, kapster, metode bayar, checkout
?>
<div id="posModal" class="modal-overlay">
    <div class="modal-box">
        <!-- Header -->
        <div class="flex items-center justify-between p-4 border-b border-em-900/25 sticky top-0 bg-[#0f1c16] z-10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-em-800/40 border border-em-700/30 flex items-center justify-center">
                    <i data-lucide="scissors" class="w-4 h-4 text-em-400"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">Kasir POS</h3>
                    <p class="text-[11px] text-slate-500">Pilih layanan & kapster</p>
                </div>
            </div>
            <button onclick="closeModal('posModal')" class="text-slate-500 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Form Checkout -->
        <form id="posForm" onsubmit="submitTransaction(event)" class="p-4 space-y-4">
            <!-- Baris layanan & kapster -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Layanan & Kapster</label>
                </div>
                <div id="pos-items-container" class="space-y-2"></div>
                <button type="button" onclick="addPosItemRow()"
                    class="mt-2 w-full py-2.5 border border-dashed border-em-800/40 rounded-xl text-xs text-em-500 hover:text-em-300 hover:border-em-600/60 hover:bg-em-900/20 transition flex items-center justify-center gap-1.5">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Layanan Lain
                </button>
            </div>

            <!-- Diskon & catatan -->
            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-em-900/20">
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Diskon (Rp)</label>
                    <input type="number" id="pos-discount" min="0" value="0" step="500" oninput="calculatePosTotal()"
                        class="input-field text-amber-400 font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Catatan</label>
                    <input type="text" id="pos-notes" placeholder="Opsional" class="input-field">
                </div>
            </div>

            <!-- Metode pembayaran -->
            <div>
                <label class="block text-xs font-medium text-slate-400 mb-2">Metode Pembayaran</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <label class="pay-method-label cursor-pointer border border-em-900/30 rounded-xl p-3 text-center text-xs font-semibold text-slate-400 transition has-[:checked]:border-em-500 has-[:checked]:bg-em-500/10 has-[:checked]:text-em-300 hover:border-em-700/50 flex flex-col items-center gap-1">
                        <input type="radio" name="payment_method" value="cash" checked class="hidden">
                        <span class="text-lg">💵</span> Tunai
                    </label>
                    <label class="pay-method-label cursor-pointer border border-em-900/30 rounded-xl p-3 text-center text-xs font-semibold text-slate-400 transition has-[:checked]:border-em-500 has-[:checked]:bg-em-500/10 has-[:checked]:text-em-300 hover:border-em-700/50 flex flex-col items-center gap-1">
                        <input type="radio" name="payment_method" value="qris" class="hidden">
                        <span class="text-lg">📱</span> QRIS
                    </label>
                    <label class="pay-method-label cursor-pointer border border-em-900/30 rounded-xl p-3 text-center text-xs font-semibold text-slate-400 transition has-[:checked]:border-em-500 has-[:checked]:bg-em-500/10 has-[:checked]:text-em-300 hover:border-em-700/50 flex flex-col items-center gap-1">
                        <input type="radio" name="payment_method" value="transfer" class="hidden">
                        <span class="text-lg">🏦</span> Transfer
                    </label>
                    <label class="pay-method-label cursor-pointer border border-em-900/30 rounded-xl p-3 text-center text-xs font-semibold text-slate-400 transition has-[:checked]:border-em-500 has-[:checked]:bg-em-500/10 has-[:checked]:text-em-300 hover:border-em-700/50 flex flex-col items-center gap-1">
                        <input type="radio" name="payment_method" value="debit" class="hidden">
                        <span class="text-lg">💳</span> Debit
                    </label>
                </div>
            </div>

            <!-- Ringkasan total -->
            <div class="bg-bg-deep rounded-xl border border-em-900/25 p-3.5 space-y-2">
                <div class="flex justify-between text-xs text-slate-400">
                    <span>Subtotal</span>
                    <span id="pos-calc-subtotal" class="font-semibold text-slate-200">Rp 0</span>
                </div>
                <div class="flex justify-between text-xs text-rose-400">
                    <span>Diskon</span>
                    <span id="pos-calc-discount" class="font-semibold">- Rp 0</span>
                </div>
                <div class="flex justify-between text-xs text-violet-400">
                    <span>Komisi Kapster</span>
                    <span id="pos-calc-commission" class="font-semibold">Rp 0</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-em-900/25">
                    <span class="text-sm font-bold text-white">Total Bayar</span>
                    <span id="pos-calc-total" class="text-lg font-extrabold text-em-400">Rp 0</span>
                </div>
            </div>

            <!-- Tombol aksi -->
            <div class="flex items-center justify-end gap-2 pb-1">
                <button type="button" onclick="closeModal('posModal')" class="btn-ghost text-xs px-4">Batal</button>
                <button type="submit" class="btn-primary text-sm px-5 py-2.5">
                    <i data-lucide="printer" class="w-4 h-4"></i> Proses & Cetak
                </button>
            </div>
        </form>
    </div>
</div>
