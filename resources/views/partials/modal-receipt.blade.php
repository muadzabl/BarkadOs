<div id="receiptModal" class="modal-overlay">
    <div class="modal-box modal-box-md">
        <div id="printable-receipt-area" class="receipt-paper p-6 font-receipt text-xs space-y-3">
            <div class="text-center border-b border-dashed border-slate-300 pb-3">
                <i data-lucide="scissors" class="w-6 h-6 mx-auto mb-1 text-slate-700"></i>
                <h2 class="text-base font-black uppercase tracking-widest text-slate-900">BARDIR</h2>
                <p class="text-[10px] text-slate-500 font-semibold">Executive Grooming & Barbershop</p>
                <p class="text-[9px] text-slate-500 mt-0.5 leading-relaxed">Jl. Tri Brata, Klitren, Kec. Gondokusuman, Kota Yogyakarta, DIY 55212</p>
                <p class="text-[9px] text-slate-500">WA: 085333787346</p>
            </div>
            <div class="text-[10px] space-y-0.5 border-b border-dashed border-slate-300 pb-2">
                <div class="flex justify-between"><span class="text-slate-500">No. Resi:</span><span class="font-bold text-slate-800" id="rcpt-code">-</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Waktu:</span><span id="rcpt-date">-</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Kasir:</span><span class="font-medium" id="rcpt-cashier">-</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Metode:</span><span class="font-bold uppercase text-slate-800" id="rcpt-method">-</span></div>
            </div>
            <div class="space-y-1.5 border-b border-dashed border-slate-300 pb-2" id="rcpt-items"></div>
            <div class="space-y-1 text-[11px] border-b border-dashed border-slate-300 pb-2">
                <div class="flex justify-between"><span class="text-slate-500">Subtotal:</span><span class="font-medium" id="rcpt-subtotal">Rp 0</span></div>
                <div class="flex justify-between text-slate-500" id="rcpt-discount-row"><span>Diskon:</span><span id="rcpt-discount">- Rp 0</span></div>
                <div class="flex justify-between font-black text-sm pt-1.5 border-t border-slate-300 text-slate-900"><span>TOTAL:</span><span id="rcpt-total">Rp 0</span></div>
            </div>
            <div class="text-center pt-1 space-y-0.5">
                <p class="text-[10px] font-black uppercase tracking-wider text-slate-800">TERIMA KASIH!</p>
                <p class="text-[9px] text-slate-500 font-semibold tracking-wider">LEMBO ADE</p>
            </div>
        </div>
        <div class="p-3 border-t border-em-900/25 flex justify-between items-center gap-2 no-print bg-[#0f1c16]">
            <button onclick="closeModal('receiptModal')" class="btn-ghost text-xs flex items-center gap-1.5">
                <i data-lucide="check" class="w-3.5 h-3.5"></i> Simpan Saja
            </button>
            <button onclick="printReceiptDirect()" class="btn-primary text-xs">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak Struk
            </button>
        </div>
    </div>
</div>

