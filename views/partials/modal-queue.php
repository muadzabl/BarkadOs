<?php
// Modal tambah antrean pelanggan
?>
<div id="queueModal" class="modal-overlay">
    <div class="modal-box modal-box-md p-5 space-y-4">
        <h3 class="text-sm font-bold text-white flex items-center gap-2">
            <i data-lucide="list-ordered" class="w-4 h-4 text-em-400"></i> Tambah Antrean
        </h3>
        <form onsubmit="handleSaveQueue(event)" class="space-y-3">
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Nama Pelanggan</label>
                <input type="text" id="queue-customer-name" required placeholder="Contoh: Pak Budi" class="input-field"></div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Pilih Kapster (Opsional)</label>
                <select id="queue-barber-id" class="input-field">
                    <option value="">— Terserah / Siapa saja —</option>
                </select></div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Pilih Layanan (Opsional)</label>
                <select id="queue-service-id" class="input-field">
                    <option value="">— Pilih Layanan —</option>
                </select></div>
            <div><label class="block text-xs text-slate-400 mb-1.5 font-medium">Catatan Tambahan (Opsional)</label>
                <input type="text" id="queue-service-note" placeholder="Contoh: Model undercut / jangan terlalu tipis" class="input-field"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('queueModal')" class="btn-ghost text-xs">Batal</button>
                <button type="submit" class="btn-primary text-xs">Tambah ke Antrean</button>
            </div>
        </form>
    </div>
</div>
