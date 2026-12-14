<!-- ================= JAVASCRIPT ================= -->
<script>
    // ── State ──
    let currentUser = @json($currentUser);
    let cachedServices = [];
    let cachedBarbers  = [];
    let cachedDashboardCharts = null;
    let currentChartPeriod = 'daily';
    let revenueChartInstance = null;
    let customerChartInstance = null;
    let cachedPayrollData = null;  // for export
    let cachedStockData   = [];    // for export
    let adjustStockSign   = 1;     // +1 masuk, -1 keluar

    const formatRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

    // Sisipkan Base URL dinamis & X-CSRF-TOKEN otomatis untuk request Laravel
    const APP_BASE = @json(request()->getBaseUrl());
    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }
    function setCsrfToken(token) {
        if (!token) return;
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.setAttribute('content', token);
    }

    const _origFetch = window.fetch;
    window.fetch = async function(url, options = {}) {
        if (typeof url === 'string' && url.startsWith('/api/')) {
            url = APP_BASE + url;
        }
        options.credentials = options.credentials || 'same-origin';
        const method = (options.method || 'GET').toUpperCase();
        if (method !== 'GET' && method !== 'HEAD') {
            options.headers = Object.assign({
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept': 'application/json'
            }, options.headers || {});
        }
        let res = await _origFetch.call(this, url, options);
        if (res.status === 419 && method !== 'GET' && !options._csrfRetried) {
            const csrfRes = await _origFetch.call(this, APP_BASE + '/api/auth/csrf', { credentials: 'same-origin' });
            if (csrfRes.ok) {
                const csrfJson = await csrfRes.json();
                if (csrfJson?.data?.csrf_token) {
                    setCsrfToken(csrfJson.data.csrf_token);
                    options.headers['X-CSRF-TOKEN'] = csrfJson.data.csrf_token;
                    options._csrfRetried = true;
                    res = await _origFetch.call(this, url, options);
                }
            }
        }
        return res;
    };

    // ── Clock ──
    function updateClock() {
        const now = new Date();
        const h = now.getHours();
        let greet = 'Selamat Pagi';
        if (h >= 11 && h < 15) greet = 'Selamat Siang';
        else if (h >= 15 && h < 18) greet = 'Selamat Sore';
        else if (h >= 18 || h < 5) greet = 'Selamat Malam';

        const el = document.getElementById('dashboard-greeting');
        if (el && currentUser) el.innerText = `${greet}, ${currentUser.name || 'Owner'}`;
        const ck = document.getElementById('header-clock');
        if (ck) ck.innerText = now.toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit' });
    }
    setInterval(updateClock, 1000);
    updateClock();

    // ── Toast Notification ──
    function showToast(message, type = 'info') {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        const colors = {
            success: 'bg-[#0e2118] border-em-500/40 text-em-300',
            error:   'bg-[#230f14] border-rose-500/40 text-rose-300',
            warning: 'bg-[#241a0f] border-amber-500/40 text-amber-300',
            info:    'bg-[#0f1924] border-sky-500/40 text-sky-300'
        };
        const icons = {
            success: 'check-circle-2',
            error:   'alert-circle',
            warning: 'alert-triangle',
            info:    'info'
        };
        const c = colors[type] || colors.info;
        const ic = icons[type] || 'info';

        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl border ${c} shadow-2xl backdrop-blur-md text-xs font-medium transition-all duration-300 opacity-0 -translate-y-2`;
        toast.innerHTML = `<i data-lucide="${ic}" class="w-4 h-4 shrink-0"></i><span>${message}</span>`;
        container.appendChild(toast);
        lucide.createIcons();

        requestAnimationFrame(() => {
            toast.classList.remove('opacity-0', '-translate-y-2');
            toast.classList.add('opacity-100', 'translate-y-0');
        });

        setTimeout(() => {
            toast.classList.remove('opacity-100', 'translate-y-0');
            toast.classList.add('opacity-0', '-translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 3200);
    }

    // ── Modal & Confirmation Dialog ──
    let confirmResolver = null;

    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('open');
        if (id === 'posModal' && document.getElementById('pos-items-container').children.length === 0) {
            addPosItemRow();
        }
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('open');
        if (id === 'receiptModal') loadDashboard();
        if (id === 'confirmModal' && confirmResolver) {
            confirmResolver(false);
            confirmResolver = null;
        }
    }

    // Close modal on backdrop click
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) closeModal(this.id);
        });
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.open').forEach(m => closeModal(m.id));
        }
    });

    function showConfirm({
        title = 'Konfirmasi',
        message = 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
        icon = 'alert-triangle',
        theme = 'emerald', // 'emerald', 'rose', 'amber'
        okLabel = 'Ya, Lanjutkan',
        cancelLabel = 'Batal'
    } = {}) {
        return new Promise((resolve) => {
            confirmResolver = resolve;
            const titleEl   = document.getElementById('confirm-title');
            const msgEl     = document.getElementById('confirm-message');
            const iconWrap  = document.getElementById('confirm-icon-wrap');
            const glowEl    = document.getElementById('confirm-glow');
            const okBtn     = document.getElementById('confirm-ok-btn');
            const cancelBtn = document.getElementById('confirm-cancel-btn');

            titleEl.textContent   = title;
            msgEl.textContent     = message;
            okBtn.textContent     = okLabel;
            cancelBtn.textContent = cancelLabel;

            if (theme === 'rose') {
                glowEl.className   = 'absolute -top-12 left-1/2 -translate-x-1/2 w-48 h-48 bg-rose-500/20 rounded-full blur-3xl pointer-events-none transition-all duration-300';
                iconWrap.className = 'relative w-16 h-16 mx-auto rounded-2xl flex items-center justify-center bg-rose-500/15 border border-rose-500/30 text-rose-400 shadow-xl shadow-rose-950/50';
                okBtn.className    = 'flex-1 justify-center py-2.5 px-4 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-500 text-white shadow-lg shadow-rose-600/30 active:scale-95 transition flex items-center justify-center gap-1.5 cursor-pointer';
            } else if (theme === 'amber') {
                glowEl.className   = 'absolute -top-12 left-1/2 -translate-x-1/2 w-48 h-48 bg-amber-500/20 rounded-full blur-3xl pointer-events-none transition-all duration-300';
                iconWrap.className = 'relative w-16 h-16 mx-auto rounded-2xl flex items-center justify-center bg-amber-500/15 border border-amber-500/30 text-amber-400 shadow-xl shadow-amber-950/50';
                okBtn.className    = 'flex-1 justify-center py-2.5 px-4 rounded-xl text-xs font-bold bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/30 active:scale-95 transition flex items-center justify-center gap-1.5 cursor-pointer';
            } else {
                glowEl.className   = 'absolute -top-12 left-1/2 -translate-x-1/2 w-48 h-48 bg-em-500/20 rounded-full blur-3xl pointer-events-none transition-all duration-300';
                iconWrap.className = 'relative w-16 h-16 mx-auto rounded-2xl flex items-center justify-center bg-em-500/15 border border-em-500/30 text-em-400 shadow-xl shadow-em-950/50';
                okBtn.className    = 'flex-1 justify-center py-2.5 px-4 rounded-xl text-xs font-bold bg-em-500 hover:bg-em-400 text-slate-950 shadow-lg shadow-em-500/30 active:scale-95 transition flex items-center justify-center gap-1.5 cursor-pointer';
            }

            iconWrap.innerHTML = `<i data-lucide="${icon}" class="w-8 h-8"></i>`;
            lucide.createIcons();

            openModal('confirmModal');

            okBtn.onclick = () => {
                const res = confirmResolver;
                confirmResolver = null;
                closeModal('confirmModal');
                if (res) res(true);
            };
            cancelBtn.onclick = () => {
                const res = confirmResolver;
                confirmResolver = null;
                closeModal('confirmModal');
                if (res) res(false);
            };
        });
    }

    // ── User Dropdown ──
    function toggleUserDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('user-dropdown-menu');
        if (menu) menu.classList.toggle('hidden');
    }

    document.addEventListener('click', (e) => {
        const menu = document.getElementById('user-dropdown-menu');
        const container = document.getElementById('user-menu-container');
        if (menu && !menu.classList.contains('hidden')) {
            if (container && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }
        }
    });

    // ── Auth ──
    function fillLogin(email, pwd) {
        document.getElementById('login-email').value = email;
        document.getElementById('login-password').value = pwd;
    }

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.innerHTML = `<i data-lucide="${isPassword ? 'eye-off' : 'eye'}" class="w-4 h-4"></i>`;
        if (window.lucide) lucide.createIcons();
    }

    let selectedLoginRole = '';

    function selectLoginRole(role) {
        selectedLoginRole = selectedLoginRole === role ? '' : role;
        const baseClasses = {
            owner: 'text-xs font-semibold py-2 px-3 rounded-lg bg-amber-500/10 border border-amber-500/25 text-amber-400 hover:bg-amber-500/20 transition flex items-center justify-center gap-1.5',
            kasir: 'text-xs font-semibold py-2 px-3 rounded-lg bg-em-500/10 border border-em-500/25 text-em-400 hover:bg-em-500/20 transition flex items-center justify-center gap-1.5',
            kapster: 'text-xs font-semibold py-2 px-3 rounded-lg bg-em-500/10 border border-em-500/25 text-em-400 hover:bg-em-500/20 transition flex items-center justify-center gap-1.5',
        };
        const activeClass = 'text-xs font-semibold py-2 px-3 rounded-lg bg-white border border-white text-slate-900 shadow-sm transition flex items-center justify-center gap-1.5';
        ['owner', 'kasir', 'kapster'].forEach(r => {
            const btn = document.getElementById('role-btn-' + r);
            if (btn) btn.className = (selectedLoginRole === r) ? activeClass : baseClasses[r];
        });
    }

    async function handleLogin(e) {
        e.preventDefault();
        const email = document.getElementById('login-email').value;
        const password = document.getElementById('login-password').value;
        try {
            const res = await fetch('/api/auth/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password, role: selectedLoginRole })
            });
            const result = await res.json();
            if (result.success) {
                if (result.data?.csrf_token) setCsrfToken(result.data.csrf_token);
                currentUser = result.data;
                document.getElementById('loginScreen').classList.add('hidden');
                document.getElementById('appWrapper').classList.remove('hidden');
                updateUserUI();
                await loadCatalogs();
                loadDashboard();
                showToast('Login berhasil. Selamat datang!', 'success');
            } else {
                showToast(result.message || 'Login gagal.', 'error');
            }
        } catch (err) {
            showToast('Gagal login. Periksa koneksi server.', 'error');
        }
    }

    async function handleLogout() {
        const menu = document.getElementById('user-dropdown-menu');
        if (menu) menu.classList.add('hidden');

        const confirmed = await showConfirm({
            title: 'Keluar dari Sesi?',
            message: 'Anda akan keluar dari akun BARDIR. Sesi kerja saat ini akan diakhiri.',
            icon: 'log-out',
            theme: 'rose',
            okLabel: 'Ya, Logout',
            cancelLabel: 'Batal'
        });
        if (!confirmed) return;

        try {
            const outRes = await fetch('/api/auth/logout');
            const outJson = await outRes.json().catch(() => null);
            if (outJson?.data?.csrf_token) setCsrfToken(outJson.data.csrf_token);
            currentUser = null;
            document.getElementById('loginScreen').classList.remove('hidden');
            document.getElementById('appWrapper').classList.add('hidden');
            showToast('Anda berhasil keluar.', 'info');
        } catch (err) {
            showToast('Gagal logout dari server.', 'error');
        }
    }

    // ── User UI ──
    function updateUserUI() {
        if (!currentUser) return;
        const nameEl   = document.getElementById('user-name-display');
        const roleEl   = document.getElementById('user-role-display');
        const avatarEl = document.getElementById('user-avatar');
        const mobName  = document.getElementById('user-name-mob');
        const mobRole  = document.getElementById('user-role-mob');

        if (nameEl)   nameEl.innerText   = currentUser.name;
        if (roleEl)   roleEl.innerText   = currentUser.role.toUpperCase();
        if (avatarEl) avatarEl.innerText = (currentUser.name || 'U').charAt(0).toUpperCase();
        if (mobName)  mobName.innerText  = currentUser.name;
        if (mobRole)  mobRole.innerText  = currentUser.role.toUpperCase();

        // Owner-only nav sections
        const ownerSection  = document.getElementById('owner-nav-section');
        const mobOwnerItems = document.querySelectorAll('.mob-owner-nav');
        const isOwner = currentUser.role === 'owner';
        if (ownerSection) ownerSection.style.display = isOwner ? '' : 'none';
        mobOwnerItems.forEach(el => el.style.display = isOwner ? '' : 'none');
        const navPayroll = document.getElementById('nav-payroll');
        if (navPayroll) navPayroll.style.display = (currentUser.role === 'kasir') ? 'none' : '';
        updateClock();
    }

    // ── Tab Switching ──
    const TAB_IDS = ['dashboard','transactions','queue','payroll','services','barbers','stock','users'];

    function switchTab(tabId) {
        // Desktop nav
        document.querySelectorAll('.nav-btn').forEach(btn => {
            btn.classList.remove('nav-active');
            btn.classList.add('nav-inactive');
        });
        const deskBtn = document.getElementById(`nav-${tabId}`);
        if (deskBtn) { deskBtn.classList.remove('nav-inactive'); deskBtn.classList.add('nav-active'); }

        // Mobile bottom nav
        document.querySelectorAll('.bottom-nav-item').forEach(b => b.classList.remove('active'));
        const mobBtn = document.getElementById(`mob-nav-${tabId}`);
        if (mobBtn) mobBtn.classList.add('active');

        // Views
        TAB_IDS.forEach(id => {
            const v = document.getElementById(`view-${id}`);
            if (v) { v.classList.remove('active'); v.style.display = 'none'; }
        });
        const activeView = document.getElementById(`view-${tabId}`);
        if (activeView) { activeView.classList.add('active'); activeView.style.display = 'block'; }

        // Load data
        if (tabId === 'dashboard')    loadDashboard();
        if (tabId === 'transactions') loadTransactions();
        if (tabId === 'queue')        loadQueue();
        if (tabId === 'payroll')      loadPayroll();
        if (tabId === 'services')     loadServicesCRUD();
        if (tabId === 'barbers')      loadBarbersCRUD();
        if (tabId === 'stock')        loadStockCRUD();
        if (tabId === 'users')        loadUsersCRUD();
    }

    // ── Catalogs ──
    async function loadCatalogs() {
        try {
            const [resS, resB] = await Promise.all([
                fetch('/api/services?active_only=1').then(r => r.json()),
                fetch('/api/barbers?status=active').then(r => r.json())
            ]);
            cachedServices = resS.data || [];
            cachedBarbers  = resB.data || [];
        } catch (e) { console.error('Catalog error', e); }
    }

    // ── POS ──
    function addPosItemRow() {
        const container = document.getElementById('pos-items-container');
        const rowId = 'row_' + Date.now();
        const sOpts = cachedServices.map(s =>
            `<option value="${s.id}" data-price="${s.price}" data-comm="${s.default_commission}">${s.name} • ${formatRp(s.price)}</option>`
        ).join('');
        const bOpts = cachedBarbers.map(b =>
            `<option value="${b.id}">${b.name}</option>`
        ).join('');

        container.insertAdjacentHTML('beforeend', `
            <div id="${rowId}" class="flex items-center gap-2 bg-bg-deep p-2.5 rounded-xl border border-em-900/20">
                <select class="service-select flex-1 input-field text-xs py-2" onchange="calculatePosTotal()">
                    <option value="">— Pilih Layanan —</option>${sOpts}
                </select>
                <select class="barber-select flex-1 input-field text-xs py-2">
                    <option value="">— Pilih Kapster —</option>${bOpts}
                </select>
                <button type="button" onclick="document.getElementById('${rowId}').remove();calculatePosTotal();"
                    class="shrink-0 text-rose-500 hover:text-rose-300 p-1.5 rounded-lg hover:bg-rose-500/10 transition">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            </div>
        `);
        lucide.createIcons();
    }

    function calculatePosTotal() {
        let sub = 0, comm = 0;
        document.querySelectorAll('.service-select').forEach(sel => {
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.value) {
                sub  += parseFloat(opt.dataset.price || 0);
                comm += parseFloat(opt.dataset.comm  || 0);
            }
        });
        const disc = Math.max(0, parseFloat(document.getElementById('pos-discount').value || 0));
        const total = Math.max(0, sub - disc);
        document.getElementById('pos-calc-subtotal').innerText   = formatRp(sub);
        document.getElementById('pos-calc-discount').innerText   = '- ' + formatRp(disc);
        document.getElementById('pos-calc-commission').innerText = formatRp(comm);
        document.getElementById('pos-calc-total').innerText      = formatRp(total);
    }

    async function submitTransaction(e) {
        e.preventDefault();
        const items = [];
        document.querySelectorAll('#pos-items-container > div').forEach(r => {
            const sVal = r.querySelector('.service-select').value;
            const bVal = r.querySelector('.barber-select').value;
            if (sVal && bVal) items.push({ service_id: parseInt(sVal), barber_id: parseInt(bVal) });
        });
        if (!items.length) { showToast('Pilih minimal satu layanan dan kapster.', 'warning'); return; }

        const paymentMethod  = document.querySelector('input[name="payment_method"]:checked').value;
        const discountAmount = parseFloat(document.getElementById('pos-discount').value || 0);
        const notes          = document.getElementById('pos-notes').value;

        try {
            const res = await fetch('/api/transactions', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items, payment_method: paymentMethod, discount_amount: discountAmount, notes })
            });
            const result = await res.json();
            if (result.success) {
                closeModal('posModal');
                document.getElementById('pos-items-container').innerHTML = '';
                document.getElementById('pos-discount').value = '0';
                document.getElementById('pos-notes').value = '';
                showToast('Transaksi berhasil diproses!', 'success');
                showReceiptModal(result.data);
                loadDashboard();
            } else {
                showToast('Gagal: ' + result.message, 'error');
            }
        } catch (err) { showToast('Kesalahan koneksi transaksi.', 'error'); }
    }

    // ── Receipt ──
    function showReceiptModal(trx) {
        document.getElementById('rcpt-code').innerText    = trx.transaction_code;
        document.getElementById('rcpt-date').innerText    = trx.created_at;
        document.getElementById('rcpt-cashier').innerText = trx.cashier_name || 'Kasir';
        document.getElementById('rcpt-method').innerText  = trx.payment_method.toUpperCase();

        document.getElementById('rcpt-items').innerHTML = (trx.items || []).map(item => `
            <div>
                <div class="flex justify-between font-bold text-slate-800"><span>${item.service_name}</span><span>${formatRp(item.service_price)}</span></div>
                <div class="text-[10px] text-slate-500">Stylist: ${item.barber_name}</div>
            </div>
        `).join('');

        document.getElementById('rcpt-subtotal').innerText = formatRp(trx.subtotal || trx.total_amount);
        const discRow = document.getElementById('rcpt-discount-row');
        if (trx.discount_amount && parseFloat(trx.discount_amount) > 0) {
            discRow.style.display = 'flex';
            document.getElementById('rcpt-discount').innerText = '- ' + formatRp(trx.discount_amount);
        } else {
            discRow.style.display = 'none';
        }
        document.getElementById('rcpt-total').innerText = formatRp(trx.total_amount);

        openModal('receiptModal');
        lucide.createIcons();
        setTimeout(() => printReceiptDirect(), 300);
    }

    function printReceiptDirect() { window.print(); }

    async function fetchAndPrintReceipt(trxId) {
        try {
            const res    = await fetch(`/api/transactions/${trxId}`);
            const result = await res.json();
            if (result.success) showReceiptModal(result.data);
            else showToast(result.message || 'Gagal memuat struk.', 'error');
        } catch (e) { showToast('Gagal memuat struk.', 'error'); }
    }

    // ── Dashboard ──
    async function loadDashboard() {
        try {
            const res    = await fetch('/api/dashboard');
            const result = await res.json();
            if (!result.success) return;
            const data = result.data;
            const isKapster = (data.mode === 'kapster');

            // ── Toggle UI elements berdasarkan role ──
            const kpiFull    = document.getElementById('kpi-full');
            const payStrip   = document.getElementById('payment-breakdown-strip');
            const kpiKapster = document.getElementById('kpi-kapster');
            const leaderboard = document.getElementById('barber-leaderboard');
            const kapQueue   = document.getElementById('kapster-queue-panel');
            const posBtn     = document.getElementById('btn-header-pos');
            const chartSub   = document.getElementById('chart-subtitle');
            const chartLeftLbl  = document.getElementById('chart-left-label');
            const chartRightTxt = document.getElementById('chart-right-label-text');

            if (isKapster) {
                // Sembunyikan elemen yang tidak boleh dilihat kapster
                if (kpiFull)    kpiFull.classList.add('hidden');
                if (payStrip)   payStrip.classList.add('hidden');
                if (leaderboard) leaderboard.classList.add('hidden');
                if (posBtn)     posBtn.classList.add('hidden');
                // Tampilkan elemen kapster
                if (kpiKapster) kpiKapster.classList.remove('hidden');
                const ownerKapStrip = document.getElementById('owner-kapster-strip');
                if (ownerKapStrip) ownerKapStrip.classList.add('hidden');
                if (kapQueue)   kapQueue.classList.remove('hidden');
                if (chartSub)   chartSub.textContent = 'Kinerja & komisi pribadi';
                // Update label grafik untuk kapster
                if (chartLeftLbl)  chartLeftLbl.innerHTML = '<span class="w-2 h-2 rounded-full bg-violet-400 inline-block"></span> Komisi Saya';
                if (chartRightTxt) chartRightTxt.textContent = 'Layanan Dilayani';

                // Isi stat kapster
                document.getElementById('kap-stat-services').innerText  = data.summary.today_service_count;
                document.getElementById('kap-stat-commission').innerText = formatRp(data.summary.today_my_commission);

                // Isi antrean kapster (F-KAP-02)
                const qEl = document.getElementById('kapster-queue-list');
                if (!data.my_queue || !data.my_queue.length) {
                    qEl.innerHTML = `<p class="text-xs text-slate-500 py-4 text-center">Belum ada antrean ditugaskan hari ini.</p>`;
                } else {
                    const statusMap = { waiting:'Menunggu', serving:'Dilayani', done:'Selesai', skipped:'Lewati' };
                    const statusColor = { waiting:'text-amber-400 bg-amber-500/10 border-amber-500/20', serving:'text-em-400 bg-em-500/10 border-em-500/20', done:'text-slate-500 bg-slate-500/10 border-slate-500/20', skipped:'text-rose-400 bg-rose-500/10 border-rose-500/20' };
                    qEl.innerHTML = data.my_queue.map(q => `
                        <div class="flex items-center justify-between p-3 rounded-xl bg-bg-deep border border-em-900/20">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-em-800/40 text-em-300 font-black text-sm flex items-center justify-center">#${q.queue_number}</div>
                                <div>
                                    <p class="text-sm font-semibold text-white">${q.customer_name}</p>
                                    <p class="text-xs text-slate-500">${q.service_name || q.service_note || 'Layanan umum'}</p>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${statusColor[q.status] || ''}">${statusMap[q.status] || q.status}</span>
                        </div>
                    `).join('');
                }

                cachedDashboardCharts = data.charts;
                renderAnalyticsCharts(true); // pass isKapster flag

            } else {
                // MODE FULL (owner / kasir)
                if (kpiFull)    kpiFull.classList.remove('hidden');
                if (payStrip)   payStrip.classList.remove('hidden');
                if (kpiKapster) kpiKapster.classList.add('hidden');
                if (leaderboard) leaderboard.classList.remove('hidden');
                if (kapQueue)   kapQueue.classList.add('hidden');
                if (posBtn)     posBtn.classList.remove('hidden');
                if (chartSub)   chartSub.textContent = 'Omset & jumlah pelanggan';
                if (chartLeftLbl) chartLeftLbl.innerHTML = '<span class="w-2 h-2 rounded-full bg-amber-400 inline-block"></span> Omset Kotor <span class="w-2 h-2 rounded-full bg-em-400 inline-block ml-1"></span> Bersih Owner';
                if (chartRightTxt) chartRightTxt.textContent = 'Volume Pelanggan';

                document.getElementById('stat-customers').innerText  = data.summary.today_customers;
                document.getElementById('stat-revenue').innerText    = formatRp(data.summary.today_gross_revenue);
                document.getElementById('stat-commission').innerText = formatRp(data.summary.today_commission_payout);
                document.getElementById('stat-net').innerText        = formatRp(data.summary.today_net_owner);

                const pb = data.summary.payment_breakdown || {};
                const cashEl  = document.getElementById('pay-cash-total');
                const qrisEl  = document.getElementById('pay-qris-total');
                const otherEl = document.getElementById('pay-other-total');
                if (cashEl)  cashEl.innerText  = formatRp(pb.cash || 0);
                if (qrisEl)  qrisEl.innerText  = formatRp(pb.qris || 0);
                if (otherEl) otherEl.innerText = formatRp((pb.transfer || 0) + (pb.debit || 0));

                const ownerKapStrip = document.getElementById('owner-kapster-strip');
                if (ownerKapStrip) {
                    if (data.my_kapster) {
                        ownerKapStrip.classList.remove('hidden');
                        document.getElementById('owner-my-services').innerText   = data.my_kapster.service_count ?? 0;
                        document.getElementById('owner-my-commission').innerText = formatRp(data.my_kapster.my_commission ?? 0);
                    } else {
                        ownerKapStrip.classList.add('hidden');
                    }
                }

                const bc = document.getElementById('barber-cards-container');
                if (!data.barber_performances.length) {
                    bc.innerHTML = `<p class="text-xs text-slate-500 text-center py-4">Belum ada aktivitas kapster hari ini.</p>`;
                } else {
                    bc.innerHTML = data.barber_performances.map((b, i) => `
                        <div class="flex items-center justify-between p-3 rounded-xl bg-bg-deep border border-em-900/20 hover:border-em-800/40 transition">
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <div class="w-10 h-10 rounded-xl bg-em-800/40 border border-em-700/30 text-em-300 flex items-center justify-center font-bold text-sm">
                                        ${b.name.substring(0,2).toUpperCase()}
                                    </div>
                                    ${i === 0 ? '<span class="absolute -top-1 -right-1 text-sm">👑</span>' : ''}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-white">${b.name}</p>
                                    <p class="text-xs text-slate-500">${b.service_count} layanan hari ini</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] text-slate-500 uppercase font-semibold">Komisi</p>
                                <p class="text-sm font-bold text-violet-400">${formatRp(b.total_commission)}</p>
                            </div>
                        </div>
                    `).join('');
                }

                cachedDashboardCharts = data.charts;
                renderAnalyticsCharts(false);
            }

            lucide.createIcons();
        } catch (e) { console.error('Dashboard error:', e); }
    }

    function setChartPeriod(period) {
        currentChartPeriod = period;
        ['daily','monthly','yearly'].forEach(p => {
            const btn = document.getElementById(`btn-period-${p}`);
            if (!btn) return;
            if (p === period) {
                btn.className = 'px-3 py-1.5 rounded-lg text-[11px] font-semibold transition bg-em-600 text-white';
            } else {
                btn.className = 'px-3 py-1.5 rounded-lg text-[11px] font-semibold transition text-slate-500 hover:text-slate-200';
            }
        });
        // Pertahankan mode kapster/full saat ganti periode
        const isKapster = currentUser?.role === 'kapster';
        renderAnalyticsCharts(isKapster);
    }

    function renderAnalyticsCharts(isKapster = false) {
        if (!cachedDashboardCharts) return;
        const d = cachedDashboardCharts[currentChartPeriod] || [];
        const labels = d.map(x => x.label);

        // Dataset berbeda tergantung role
        const leftData  = isKapster
            ? d.map(x => parseFloat(x.my_commission || 0))
            : d.map(x => parseFloat(x.gross_revenue || 0));
        const leftData2 = isKapster
            ? null  // kapster tidak ada dataset kedua di kiri
            : d.map(x => parseFloat(x.net_owner || 0));
        const rightData = isKapster
            ? d.map(x => parseInt(x.service_count || 0))
            : d.map(x => parseInt(x.total_customers || 0));

        const CHART_OPTS = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: '#64748b', font: { family: 'Inter', size: 11, weight: '600' }, usePointStyle: true, boxWidth: 6, padding: 14 } },
                tooltip: {
                    backgroundColor: '#0b1812',
                    titleFont: { family: 'Inter', size: 12, weight: '700' },
                    bodyFont:  { family: 'Inter', size: 11 },
                    borderColor: 'rgba(16,185,129,0.25)',
                    borderWidth: 1,
                    padding: 10
                }
            },
            scales: {
                x: { ticks: { color: '#475569', font: { family: 'Inter', size: 10, weight: '600' } }, grid: { color: 'rgba(255,255,255,0.04)' }, border: { color: 'rgba(255,255,255,0.06)' } },
                y: { ticks: { color: '#475569', font: { family: 'Inter', size: 10, weight: '600' }, callback: v => v >= 1000 ? (v/1000)+'k' : v }, grid: { color: 'rgba(255,255,255,0.04)' }, border: { color: 'rgba(255,255,255,0.06)' } }
            }
        };

        // Revenue / Komisi chart (kiri)
        const ctxR = document.getElementById('revenueChartCanvas').getContext('2d');
        if (revenueChartInstance) revenueChartInstance.destroy();

        const gGold = ctxR.createLinearGradient(0,0,0,200);
        gGold.addColorStop(0,'rgba(245,158,11,0.85)');
        gGold.addColorStop(1,'rgba(217,119,6,0.15)');
        const gViolet = ctxR.createLinearGradient(0,0,0,200);
        gViolet.addColorStop(0,'rgba(139,92,246,0.85)');
        gViolet.addColorStop(1,'rgba(109,40,217,0.12)');
        const gEm = ctxR.createLinearGradient(0,0,0,200);
        gEm.addColorStop(0,'rgba(16,185,129,0.85)');
        gEm.addColorStop(1,'rgba(5,150,105,0.12)');

        const leftDatasets = isKapster
            ? [{ label: 'Komisi Saya', data: leftData, backgroundColor: gViolet, borderColor: '#8b5cf6', borderWidth: 1.5, borderRadius: 6, borderSkipped: false }]
            : [
                { label: 'Omset Kotor', data: leftData,  backgroundColor: gGold,   borderColor: '#f59e0b', borderWidth: 1.5, borderRadius: 6, borderSkipped: false },
                { label: 'Bersih Owner', data: leftData2, backgroundColor: gEm,     borderColor: '#10b981', borderWidth: 1.5, borderRadius: 6, borderSkipped: false }
              ];

        revenueChartInstance = new Chart(ctxR, {
            type: 'bar',
            data: { labels, datasets: leftDatasets },
            options: { ...CHART_OPTS, plugins: { ...CHART_OPTS.plugins, tooltip: { ...CHART_OPTS.plugins.tooltip, callbacks: { label: c => ' ' + c.dataset.label + ': ' + formatRp(c.raw) } } } }
        });

        // Pelanggan / Layanan chart (kanan)
        const ctxC = document.getElementById('customerChartCanvas').getContext('2d');
        if (customerChartInstance) customerChartInstance.destroy();
        const gCyan = ctxC.createLinearGradient(0,0,0,200);
        gCyan.addColorStop(0,'rgba(56,189,248,0.35)');
        gCyan.addColorStop(1,'rgba(56,189,248,0.0)');
        const rightLabel = isKapster ? 'Layanan' : 'Pelanggan';

        customerChartInstance = new Chart(ctxC, {
            type: 'line',
            data: { labels, datasets: [{
                label: rightLabel, data: rightData,
                borderColor: '#38bdf8', backgroundColor: gCyan,
                borderWidth: 2.5, tension: 0.4, fill: true,
                pointBackgroundColor: '#38bdf8', pointBorderColor: '#07100d',
                pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 6
            }]},
            options: { ...CHART_OPTS, scales: { ...CHART_OPTS.scales, y: { ...CHART_OPTS.scales.y, beginAtZero: true, ticks: { ...CHART_OPTS.scales.y.ticks, precision: 0 } } }, plugins: { ...CHART_OPTS.plugins, tooltip: { ...CHART_OPTS.plugins.tooltip, callbacks: { label: c => ' ' + c.dataset.label + ': ' + c.raw } } } }
        });
    }



    // ── Transactions ──
    async function loadTransactions() {
        const tbody = document.getElementById('transactions-table-body');
        tbody.innerHTML = `<tr><td colspan="10" class="text-center py-6 text-slate-500 text-xs">Memuat...</td></tr>`;
        try {
            const res = await fetch('/api/transactions');
            const result = await res.json();
            if (!result.success || !result.data.length) {
                tbody.innerHTML = `<tr><td colspan="10" class="text-center py-8 text-slate-500 text-xs">Belum ada transaksi.</td></tr>`;
                return;
            }
            tbody.innerHTML = result.data.map(t => {
                const methodColors = { cash:'text-em-400', qris:'text-sky-400', transfer:'text-amber-400', debit:'text-violet-400' };
                const mc = methodColors[t.payment_method] || 'text-slate-300';
                return `
                    <tr class="hover:bg-em-900/10 transition">
                        <td class="px-4 py-3 font-mono font-semibold text-em-400">${t.transaction_code}</td>
                        <td class="px-4 py-3 text-slate-400">${t.created_at}</td>
                        <td class="px-4 py-3 text-slate-300">${t.cashier_name || '-'}</td>
                        <td class="px-4 py-3 text-slate-300">${t.barbers_involved || '-'}</td>
                        <td class="px-4 py-3"><span class="font-bold uppercase ${mc}">${t.payment_method}</span></td>
                        <td class="px-4 py-3 text-right text-slate-300">${formatRp(t.subtotal || t.total_amount)}</td>
                        <td class="px-4 py-3 text-right text-rose-400">${t.discount_amount > 0 ? '- '+formatRp(t.discount_amount) : '-'}</td>
                        <td class="px-4 py-3 text-right font-semibold text-white">${formatRp(t.total_amount)}</td>
                        <td class="px-4 py-3 text-right text-violet-400">${formatRp(t.total_commission)}</td>
                        <td class="px-4 py-3 text-center">
                            <button onclick="fetchAndPrintReceipt(${t.id})" class="text-em-500 hover:text-em-300 p-1.5 rounded-lg hover:bg-em-900/30 transition" title="Cetak Struk">
                                <i data-lucide="printer" class="w-4 h-4"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
            lucide.createIcons();
        } catch (e) { tbody.innerHTML = `<tr><td colspan="10" class="text-center py-6 text-rose-400 text-xs">Gagal memuat data.</td></tr>`; }
    }

    // ── Payroll ──
    async function loadPayroll() {
        const cardsEl = document.getElementById('payroll-summary-cards');
        const tbody   = document.getElementById('payroll-job-details');
        cardsEl.innerHTML = '';
        tbody.innerHTML   = `<tr><td colspan="6" class="text-center py-6 text-slate-500 text-xs">Menghitung...</td></tr>`;

        const start = document.getElementById('payroll-start').value;
        const end   = document.getElementById('payroll-end').value;
        if (!start || !end) { tbody.innerHTML = `<tr><td colspan="6" class="text-center py-6 text-slate-500 text-xs">Pilih rentang tanggal dulu.</td></tr>`; return; }

        try {
            const res = await fetch(`/api/payroll?start=${start}&end=${end}`);
            const result = await res.json();
            if (!result.success) { tbody.innerHTML = `<tr><td colspan="6" class="text-center py-6 text-rose-400 text-xs">${result.message}</td></tr>`; return; }
            const data = result.data;
            cachedPayrollData = data;

            // Ringkasan Penghasilan Owner per rentang tanggal
            const ownerSumEl = document.getElementById('payroll-owner-summary');
            if (ownerSumEl) {
                if (data.owner_summary) {
                    const os = data.owner_summary;
                    ownerSumEl.classList.remove('hidden');
                    ownerSumEl.innerHTML = `
                        <div class="card p-3.5">
                            <p class="text-[10px] text-slate-500 uppercase font-semibold">Pelanggan</p>
                            <p class="text-lg font-extrabold text-white mt-0.5">${os.total_customers}</p>
                        </div>
                        <div class="card p-3.5">
                            <p class="text-[10px] text-slate-500 uppercase font-semibold">Omset Kotor</p>
                            <p class="text-lg font-extrabold text-amber-400 font-mono mt-0.5">${formatRp(os.total_gross_revenue)}</p>
                        </div>
                        <div class="card p-3.5">
                            <p class="text-[10px] text-slate-500 uppercase font-semibold">Komisi Kapster</p>
                            <p class="text-lg font-extrabold text-violet-400 font-mono mt-0.5">${formatRp(os.total_commission)}</p>
                        </div>
                        <div class="card p-3.5">
                            <p class="text-[10px] text-slate-500 uppercase font-semibold">Kas Barber (5%)</p>
                            <p class="text-lg font-extrabold text-sky-400 font-mono mt-0.5">${formatRp(os.total_kas_barber)}</p>
                        </div>
                        <div class="card p-3.5 col-span-2 sm:col-span-1">
                            <p class="text-[10px] text-slate-500 uppercase font-semibold">Bersih Owner</p>
                            <p class="text-lg font-extrabold text-em-400 font-mono mt-0.5">${formatRp(os.total_net_owner)}</p>
                        </div>
                    `;
                } else {
                    ownerSumEl.classList.add('hidden');
                    ownerSumEl.innerHTML = '';
                }
            }

            // Summary cards
            cardsEl.innerHTML = (data.summary || []).map(b => `
                <div class="card p-4 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-em-800/40 border border-em-700/30 text-em-300 flex items-center justify-center font-bold text-sm">
                                ${b.barber_name.substring(0,2).toUpperCase()}
                            </div>
                            <div>
                                <p class="font-semibold text-white text-sm">${b.barber_name}</p>
                                <p class="text-xs text-slate-500">${b.service_count} layanan (${b.performance_percentage ?? 0}%)</p>
                            </div>
                        </div>
                        <button onclick="openBarberReportModal(${b.barber_id})" class="btn-ghost text-[11px] py-1.5 px-2.5" title="Lihat Rincian Kinerja">
                            <i data-lucide="file-text" class="w-3.5 h-3.5"></i> Rincian
                        </button>
                    </div>
                    <div class="space-y-1 pt-2 border-t border-em-900/20 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Komisi Kotor</span>
                            <span class="font-semibold text-slate-200">${formatRp(b.total_commission)}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Kas Barber / Darurat (5%)</span>
                            <span class="font-semibold text-rose-400">- ${formatRp(b.kas_deduction || 0)}</span>
                        </div>
                        <div class="flex justify-between pt-1 border-t border-em-900/15">
                            <span class="text-slate-300 font-semibold">Komisi Bersih</span>
                            <span class="font-bold text-em-400">${formatRp(b.net_commission ?? b.total_commission)}</span>
                        </div>
                    </div>
                </div>
            `).join('');
            if (window.lucide) lucide.createIcons();

            // Detail rows
            const details = data.details || data.job_details || [];
            if (!details.length) {
                tbody.innerHTML = `<tr><td colspan="6" class="text-center py-6 text-slate-500 text-xs">Tidak ada data pada periode ini.</td></tr>`;
                return;
            }
            tbody.innerHTML = details.map(d => `
                <tr class="hover:bg-em-900/10 transition">
                    <td class="px-3 py-3 text-slate-400">${d.created_at}</td>
                    <td class="px-3 py-3 font-mono text-em-500">${d.transaction_code}</td>
                    <td class="px-3 py-3 text-slate-300">${d.barber_name}</td>
                    <td class="px-3 py-3 text-slate-300">${d.service_name}</td>
                    <td class="px-3 py-3 text-right text-slate-200">${formatRp(d.service_price)}</td>
                    <td class="px-3 py-3 text-right font-bold text-violet-400">${formatRp(d.commission_amount || d.barber_commission_amount || 0)}</td>
                </tr>
            `).join('');
        } catch (e) { tbody.innerHTML = `<tr><td colspan="6" class="text-center py-6 text-rose-400 text-xs">Gagal memuat payroll.</td></tr>`; }
    }

    function openBarberReportModal(barberId) {
        if (!cachedPayrollData || !cachedPayrollData.summary) return;
        const barber = cachedPayrollData.summary.find(b => Number(b.barber_id) === Number(barberId));
        if (!barber) return;
        const details = (cachedPayrollData.details || cachedPayrollData.job_details || []).filter(
            d => d.barber_name === barber.barber_name
        );
        const start = cachedPayrollData.filter?.start_date || '-';
        const end   = cachedPayrollData.filter?.end_date || '-';

        document.getElementById('br-modal-title').innerText = `Rincian Kinerja — ${barber.barber_name}`;
        document.getElementById('br-modal-period').innerText = `Periode: ${start} s/d ${end}`;
        document.getElementById('br-modal-stats').innerHTML = `
            <div class="p-3 rounded-xl bg-bg-deep border border-em-900/25">
                <p class="text-[10px] text-slate-500 uppercase">Layanan</p>
                <p class="text-sm font-bold text-white mt-0.5">${barber.service_count} (${barber.performance_percentage ?? 0}%)</p>
            </div>
            <div class="p-3 rounded-xl bg-bg-deep border border-em-900/25">
                <p class="text-[10px] text-slate-500 uppercase">Komisi Kotor</p>
                <p class="text-sm font-bold text-slate-200 mt-0.5">${formatRp(barber.total_commission)}</p>
            </div>
            <div class="p-3 rounded-xl bg-bg-deep border border-em-900/25">
                <p class="text-[10px] text-slate-500 uppercase">Kas Barber (5%)</p>
                <p class="text-sm font-bold text-rose-400 mt-0.5">- ${formatRp(barber.kas_deduction || 0)}</p>
            </div>
            <div class="p-3 rounded-xl bg-bg-deep border border-em-900/25">
                <p class="text-[10px] text-slate-500 uppercase">Komisi Bersih</p>
                <p class="text-sm font-bold text-em-400 mt-0.5">${formatRp(barber.net_commission ?? barber.total_commission)}</p>
            </div>
        `;
        const tbody = document.getElementById('br-modal-details');
        tbody.innerHTML = details.length ? details.map(d => `
            <tr>
                <td class="py-2 pr-3 text-slate-400">${d.created_at}</td>
                <td class="py-2 pr-3 font-mono text-em-500">${d.transaction_code}</td>
                <td class="py-2 pr-3 text-slate-200">${d.service_name}</td>
                <td class="py-2 text-right text-slate-300">${formatRp(d.service_price)}</td>
                <td class="py-2 text-right font-semibold text-em-400">${formatRp(d.commission_amount || d.barber_commission_amount || 0)}</td>
            </tr>
        `).join('') : `<tr><td colspan="5" class="text-center py-6 text-slate-500">Tidak ada rincian layanan pada periode ini.</td></tr>`;

        document.getElementById('br-modal-print-btn').onclick = () => printBarberReport(barberId);
        openModal('barberReportModal');
        if (window.lucide) lucide.createIcons();
    }

    function printBarberReport(barberId) {
        if (!cachedPayrollData || !cachedPayrollData.summary) return;
        const barber = cachedPayrollData.summary.find(b => Number(b.barber_id) === Number(barberId));
        if (!barber) return;
        const details = (cachedPayrollData.details || cachedPayrollData.job_details || []).filter(
            d => d.barber_name === barber.barber_name
        );
        const start = cachedPayrollData.filter?.start_date || '-';
        const end   = cachedPayrollData.filter?.end_date || '-';
        const win = window.open('', '_blank', 'width=420,height=680');
        if (!win) { showToast('Popup diblokir browser. Izinkan popup untuk mencetak.', 'error'); return; }
        win.document.write(`
            <html><head><title>Nota Kinerja - ${barber.barber_name}</title>
            <style>
                body { font-family: monospace; font-size: 12px; color: #111; padding: 16px; max-width: 360px; margin: 0 auto; }
                h2 { margin: 0 0 2px; font-size: 16px; text-align: center; }
                .sub { text-align: center; font-size: 11px; color: #555; margin-bottom: 12px; }
                .line { border-top: 1px dashed #999; margin: 8px 0; }
                .row { display: flex; justify-content: space-between; margin: 4px 0; }
                .bold { font-weight: bold; }
                table { width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 11px; }
                th, td { text-align: left; padding: 3px 0; }
                th.r, td.r { text-align: right; }
            </style></head><body>
            <h2>BARDIR BARBERSHOP</h2>
            <div class="sub">NOTA KINERJA & KOMISI KAPSTER<br>Periode: ${start} s/d ${end}</div>
            <div class="line"></div>
            <div class="row"><span>Kapster</span><span class="bold">${barber.barber_name}</span></div>
            <div class="row"><span>Total Pelanggan/Layanan</span><span class="bold">${barber.service_count} (${barber.performance_percentage ?? 0}%)</span></div>
            <div class="row"><span>Omset Dihasilkan</span><span>${formatRp(barber.gross_revenue || 0)}</span></div>
            <div class="line"></div>
            <div class="row"><span>Komisi Kotor</span><span>${formatRp(barber.total_commission)}</span></div>
            <div class="row"><span>Potongan Kas Barber (5%)</span><span>- ${formatRp(barber.kas_deduction || 0)}</span></div>
            <div class="row bold" style="font-size:13px;margin-top:6px;"><span>KOMISI BERSIH</span><span>${formatRp(barber.net_commission ?? barber.total_commission)}</span></div>
            <div class="line"></div>
            <div class="bold" style="margin-bottom:4px;">Rincian Layanan (${details.length}):</div>
            <table>
                <thead><tr><th>Layanan</th><th class="r">Komisi</th></tr></thead>
                <tbody>
                    ${details.length ? details.map(d => `<tr><td>${d.service_name}<br><small style="color:#666">${d.created_at}</small></td><td class="r">${formatRp(d.commission_amount || d.barber_commission_amount || 0)}</td></tr>`).join('') : '<tr><td colspan="2">Tidak ada rincian.</td></tr>'}
                </tbody>
            </table>
            <div class="line"></div>
            <div class="sub" style="margin-top:10px;">Dicetak: ${new Date().toLocaleString('id-ID')}</div>
            <script>window.onload = function(){ window.print(); };<\/script>
            </body></html>
        `);
        win.document.close();
    }

    // ── Services CRUD ──
    async function loadServicesCRUD() {
        const tbody = document.getElementById('services-crud-table');
        tbody.innerHTML = `<tr><td colspan="6" class="text-center py-6 text-slate-500 text-xs">Memuat...</td></tr>`;
        try {
            const res = await fetch('/api/services');
            const result = await res.json();
            if (!result.success || !result.data.length) {
                tbody.innerHTML = `<tr><td colspan="6" class="text-center py-8 text-slate-500 text-xs">Belum ada layanan.</td></tr>`;
                return;
            }
            tbody.innerHTML = result.data.map(s => `
                <tr class="hover:bg-em-900/10 transition">
                    <td class="px-4 py-3 font-medium text-slate-200">${s.name}</td>
                    <td class="px-4 py-3 text-right text-amber-400 font-semibold">${formatRp(s.price)}</td>
                    <td class="px-4 py-3 text-right text-violet-400 font-semibold">${formatRp(s.default_commission)}</td>
                    <td class="px-4 py-3 text-right text-em-400 font-semibold">${formatRp(s.price - s.default_commission)}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${s.is_active ? 'bg-em-500/10 text-em-400 border border-em-600/25' : 'bg-slate-700/30 text-slate-500 border border-slate-700/30'}">
                            ${s.is_active ? 'Aktif' : 'Non-Aktif'}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <button onclick="openServiceModal(${JSON.stringify(s).replace(/"/g,'&quot;')})" class="p-1.5 text-slate-500 hover:text-em-300 hover:bg-em-900/30 rounded-lg transition"><i data-lucide="pencil" class="w-3.5 h-3.5"></i></button>
                            <button onclick="deleteService(${s.id})" class="p-1.5 text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                        </div>
                    </td>
                </tr>
            `).join('');
            lucide.createIcons();
        } catch (e) { tbody.innerHTML = `<tr><td colspan="6" class="text-center py-6 text-rose-400 text-xs">Gagal memuat.</td></tr>`; }
    }

    function openServiceModal(s = null) {
        document.getElementById('service-modal-title').innerHTML =
            `<i data-lucide="${s ? 'pencil' : 'tag'}" class="w-4 h-4 text-em-400"></i> ${s ? 'Edit Layanan' : 'Tambah Layanan'}`;
        document.getElementById('service-id').value         = s ? s.id : '';
        document.getElementById('service-name').value       = s ? s.name : '';
        document.getElementById('service-price').value      = s ? s.price : '';
        document.getElementById('service-commission').value = s ? s.default_commission : '';
        document.getElementById('service-status').value     = s ? (s.is_active ? '1' : '0') : '1';
        openModal('serviceModal');
        lucide.createIcons();
    }

    async function handleSaveService(e) {
        e.preventDefault();
        const id = document.getElementById('service-id').value;
        const payload = {
            name: document.getElementById('service-name').value,
            price: parseFloat(document.getElementById('service-price').value),
            default_commission: parseFloat(document.getElementById('service-commission').value),
            is_active: parseInt(document.getElementById('service-status').value)
        };
        if (id) payload.id = parseInt(id);

        const res = await fetch('/api/services', {
            method: id ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const result = await res.json();
        if (result.success) {
            closeModal('serviceModal');
            loadServicesCRUD();
            await loadCatalogs();
            showToast('Layanan berhasil disimpan.', 'success');
        } else {
            showToast(result.message || 'Gagal menyimpan layanan.', 'error');
        }
    }

    async function deleteService(id) {
        const confirmed = await showConfirm({
            title: 'Hapus Layanan?',
            message: 'Layanan ini akan dihapus dari daftar katalog kasir POS.',
            icon: 'trash-2',
            theme: 'rose',
            okLabel: 'Hapus Layanan',
            cancelLabel: 'Batal'
        });
        if (!confirmed) return;
        const res = await fetch('/api/services', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
        const result = await res.json();
        if (result.success) {
            showToast('Layanan berhasil dihapus.', 'success');
            loadServicesCRUD();
            await loadCatalogs();
        } else {
            showToast(result.message || 'Gagal menghapus layanan.', 'error');
        }
    }

    // ── Barbers CRUD ──
    async function loadBarbersCRUD() {
        const grid = document.getElementById('barbers-crud-grid');
        grid.innerHTML = '<p class="text-xs text-slate-500 col-span-3 text-center py-6">Memuat...</p>';
        try {
            const res = await fetch('/api/barbers');
            const result = await res.json();
            if (!result.success || !result.data.length) {
                grid.innerHTML = '<p class="text-xs text-slate-500 col-span-3 text-center py-8">Belum ada kapster.</p>';
                return;
            }
            grid.innerHTML = result.data.map(b => `
                <div class="card p-4 flex items-center justify-between gap-3 hover:border-em-800/30 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-em-800/40 border border-em-700/30 text-em-300 flex items-center justify-center font-bold text-sm shrink-0">
                            ${b.name.substring(0,2).toUpperCase()}
                        </div>
                        <div>
                            <p class="font-semibold text-white text-sm">${b.name}</p>
                            <p class="text-xs text-slate-500">${b.phone || '-'}</p>
                            <span class="mt-1 inline-block px-2 py-0.5 rounded-full text-[10px] font-bold ${b.status === 'active' ? 'bg-em-500/10 text-em-400 border border-em-600/25' : 'bg-slate-700/30 text-slate-500 border border-slate-700/30'}">
                                ${b.status === 'active' ? 'Aktif' : 'Non-Aktif'}
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1">
                        <button onclick="openBarberModal(${JSON.stringify(b).replace(/"/g,'&quot;')})" class="p-1.5 text-slate-500 hover:text-em-300 hover:bg-em-900/30 rounded-lg transition"><i data-lucide="pencil" class="w-3.5 h-3.5"></i></button>
                        <button onclick="deleteBarber(${b.id})" class="p-1.5 text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                    </div>
                </div>
            `).join('');
            lucide.createIcons();
        } catch (e) { grid.innerHTML = '<p class="text-xs text-rose-400 col-span-3 text-center py-6">Gagal memuat.</p>'; }
    }

    function openBarberModal(b = null) {
        document.getElementById('barber-modal-title').innerHTML =
            `<i data-lucide="${b ? 'pencil' : 'users'}" class="w-4 h-4 text-em-400"></i> ${b ? 'Edit Kapster' : 'Tambah Kapster'}`;
        document.getElementById('barber-id').value     = b ? b.id : '';
        document.getElementById('barber-name').value   = b ? b.name : '';
        document.getElementById('barber-phone').value  = b ? (b.phone || '') : '';
        document.getElementById('barber-status').value = b ? b.status : 'active';
        openModal('barberModal');
        lucide.createIcons();
    }

    async function handleSaveBarber(e) {
        e.preventDefault();
        const id = document.getElementById('barber-id').value;
        const payload = {
            name: document.getElementById('barber-name').value,
            phone: document.getElementById('barber-phone').value,
            status: document.getElementById('barber-status').value
        };
        if (id) payload.id = parseInt(id);
        const res = await fetch('/api/barbers', {
            method: id ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const result = await res.json();
        if (result.success) {
            closeModal('barberModal');
            loadBarbersCRUD();
            await loadCatalogs();
            showToast('Data kapster berhasil disimpan.', 'success');
        } else {
            showToast(result.message || 'Gagal menyimpan kapster.', 'error');
        }
    }

    async function deleteBarber(id) {
        const confirmed = await showConfirm({
            title: 'Hapus Kapster?',
            message: 'Data kapster ini akan dihapus permanen dari sistem.',
            icon: 'trash-2',
            theme: 'rose',
            okLabel: 'Hapus Kapster',
            cancelLabel: 'Batal'
        });
        if (!confirmed) return;
        const res = await fetch('/api/barbers', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
        const result = await res.json();
        if (result.success) {
            showToast('Kapster berhasil dihapus.', 'success');
            loadBarbersCRUD();
            await loadCatalogs();
        } else {
            showToast(result.message || 'Gagal menghapus kapster.', 'error');
        }
    }

    // ── Users CRUD ──
    async function loadUsersCRUD() {
        const tbody = document.getElementById('users-crud-table');
        tbody.innerHTML = `<tr><td colspan="5" class="text-center py-6 text-slate-500 text-xs">Memuat...</td></tr>`;
        try {
            const res = await fetch('/api/users');
            const result = await res.json();
            if (!result.success || !result.data.length) {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center py-8 text-slate-500 text-xs">Belum ada akun.</td></tr>`;
                return;
            }
            tbody.innerHTML = result.data.map(u => `
                <tr class="hover:bg-em-900/10 transition">
                    <td class="px-4 py-3 font-medium text-slate-200">${u.name}</td>
                    <td class="px-4 py-3 text-slate-400 text-xs font-mono">${u.email}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${u.role === 'owner' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/25' : (u.role === 'kapster' ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/25' : 'bg-em-500/10 text-em-400 border border-em-600/25')}">
                            ${u.role.toUpperCase()}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-500 text-xs">${u.created_at || '-'}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <button onclick="openUserModal(${JSON.stringify(u).replace(/"/g,'&quot;')})" class="p-1.5 text-slate-500 hover:text-em-300 hover:bg-em-900/30 rounded-lg transition"><i data-lucide="pencil" class="w-3.5 h-3.5"></i></button>
                            <button onclick="deleteUser(${u.id})" class="p-1.5 text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                        </div>
                    </td>
                </tr>
            `).join('');
            lucide.createIcons();
        } catch (e) { tbody.innerHTML = `<tr><td colspan="5" class="text-center py-6 text-rose-400 text-xs">Gagal memuat.</td></tr>`; }
    }

    function openUserModal(u = null) {
        document.getElementById('user-modal-title').innerHTML =
            `<i data-lucide="${u ? 'pencil' : 'shield-check'}" class="w-4 h-4 text-em-400"></i> ${u ? 'Edit Akun' : 'Tambah Akun'}`;
        document.getElementById('user-id').value       = u ? u.id : '';
        document.getElementById('user-name').value     = u ? u.name : '';
        document.getElementById('user-email').value    = u ? u.email : '';
        document.getElementById('user-password').value = '';
        const roleVal = u ? (u.role === 'cashier' ? 'kasir' : u.role) : 'kasir';
        document.getElementById('user-role').value     = roleVal;
        document.getElementById('pwd-help').style.display = u ? '' : 'none';
        openModal('userModal');
        lucide.createIcons();
    }

    async function handleSaveUser(e) {
        e.preventDefault();
        const id = document.getElementById('user-id').value;
        const payload = {
            name:     document.getElementById('user-name').value,
            email:    document.getElementById('user-email').value,
            password: document.getElementById('user-password').value,
            role:     document.getElementById('user-role').value
        };
        if (id) payload.id = parseInt(id);
        const res = await fetch('/api/users', {
            method: id ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const result = await res.json();
        if (result.success) {
            const updatedId = parseInt(id);
            const isSelf = id && updatedId === currentUser?.id;

            if (isSelf) {
                // Akun sendiri: update state lokal & UI header langsung
                currentUser.name  = result.data?.name  || currentUser.name;
                currentUser.email = result.data?.email || currentUser.email;
                currentUser.role  = result.data?.role  || currentUser.role;
                updateUserUI();
            } else {
                // Akun orang lain (kasir/kapster): sinkronisasi session dari server
                // agar jika kasir tersebut masih login, server session sudah diperbarui
                try {
                    await fetch('/api/auth/me');
                } catch (_) {}
            }
            await loadCatalogs();

            closeModal('userModal');
            loadUsersCRUD();

            // Refresh tabel riwayat transaksi agar cashier_name tampil dengan nama terbaru
            if (typeof loadTransactions === 'function') loadTransactions();

            // Refresh dashboard greeting jika akun sendiri
            if (isSelf) updateClock();

            showToast(
                isSelf
                    ? 'Profil Anda berhasil diperbarui.'
                    : `Akun "${payload.name}" berhasil diperbarui & tersinkronisasi.`,
                'success'
            );
        } else {
            showToast(result.message || 'Gagal menyimpan akun.', 'error');
        }
    }

    async function deleteUser(id) {
        const confirmed = await showConfirm({
            title: 'Hapus Akun Pengguna?',
            message: 'Akun ini akan dihapus dan tidak dapat lagi login ke BARDIR.',
            icon: 'user-x',
            theme: 'rose',
            okLabel: 'Hapus Akun',
            cancelLabel: 'Batal'
        });
        if (!confirmed) return;
        const res = await fetch('/api/users', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
        const result = await res.json();
        if (result.success) {
            showToast('Akun berhasil dihapus.', 'success');
            loadUsersCRUD();
        } else {
            showToast(result.message || 'Gagal menghapus akun.', 'error');
        }
    }

    // ── Utilities: HTML & Quote Escape & CSV Download ──
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function escapeQuote(str) {
        if (!str) return '';
        return String(str).replace(/'/g, "\\'").replace(/"/g, '&quot;');
    }

    function downloadCSVFile(content, filename) {
        const blob = new Blob(["\uFEFF" + content], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.setAttribute('download', filename);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // ── Queue Management ──
    let cachedQueueData  = [];
    let loadQueueDebounce = null;

    async function loadQueue() {
        // Debounce: prevent multiple concurrent calls (e.g. from SSE + manual refresh)
        clearTimeout(loadQueueDebounce);
        loadQueueDebounce = setTimeout(_doLoadQueue, 120);
    }

    async function _doLoadQueue() {
        const container = document.getElementById('queue-list-container');
        if (!container) return;
        try {
            const res = await fetch('/api/queue');
            const result = await res.json();
            if (!result.success) {
                container.innerHTML = `<p class="text-xs text-rose-400 text-center py-6">${result.message}</p>`;
                return;
            }
            cachedQueueData = result.data.queue || [];
            const stats = result.data.stats || { waiting: 0, serving: 0, done: 0, skipped: 0 };

            document.getElementById('q-stat-waiting').innerText = stats.waiting;
            document.getElementById('q-stat-serving').innerText = stats.serving;
            document.getElementById('q-stat-done').innerText    = stats.done;
            document.getElementById('q-stat-skipped').innerText = stats.skipped;

            if (cachedQueueData.length === 0) {
                container.innerHTML = `
                    <div class="card p-8 text-center">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-em-500/10 border border-em-500/20 text-em-400 flex items-center justify-center mb-3">
                            <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                        </div>
                        <h4 class="text-sm font-semibold text-white">Tidak Ada Antrean Hari Ini</h4>
                        <p class="text-xs text-slate-500 mt-1">Klik tombol "+ Tambah Antrean" untuk memasukkan antrean pelanggan baru.</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            container.innerHTML = cachedQueueData.map(q => {
                const statusBadges = {
                    waiting: '<span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">⏳ Menunggu</span>',
                    serving: '<span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-em-500/20 text-em-400 border border-em-500/40 animate-pulse">✂️ Sedang Dilayani</span>',
                    done:    '<span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-500/15 text-sky-400 border border-sky-500/30">✅ Selesai</span>',
                    skipped: '<span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-700/40 text-slate-400 border border-slate-700">⏭️ Dilewati</span>'
                };
                const badge = statusBadges[q.status] || q.status;
                const timeStr = q.created_at ? q.created_at.split(' ')[1]?.substring(0,5) || '' : '';

                let actionBtns = '';
                if (q.status === 'waiting') {
                    actionBtns = `
                        <button onclick="updateQueueStatus(${q.id}, 'serving')" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-em-500 text-slate-950 hover:bg-em-400 transition flex items-center gap-1.5 shadow-md shadow-em-950/40">
                            <i data-lucide="scissors" class="w-3.5 h-3.5"></i> Panggil / Layani
                        </button>
                        <button onclick="updateQueueStatus(${q.id}, 'skipped')" class="btn-ghost text-xs text-slate-400 hover:text-amber-400" title="Lewati">
                            <i data-lucide="skip-forward" class="w-3.5 h-3.5"></i>
                        </button>
                        <button onclick="deleteQueue(${q.id})" class="btn-ghost text-xs text-slate-400 hover:text-rose-400" title="Hapus">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                    `;
                } else if (q.status === 'serving') {
                    actionBtns = `
                        <button onclick="serveQueueInPOS(${q.id}, '${escapeQuote(q.customer_name)}', ${q.barber_id || 'null'}, ${q.service_id || 'null'})" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-violet-600 text-white hover:bg-violet-500 transition flex items-center gap-1.5">
                            <i data-lucide="receipt" class="w-3.5 h-3.5"></i> Kasir / Checkout
                        </button>
                        <button onclick="updateQueueStatus(${q.id}, 'done')" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-sky-600 text-white hover:bg-sky-500 transition flex items-center gap-1.5">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i> Selesai
                        </button>
                    `;
                } else if (q.status === 'skipped') {
                    actionBtns = `
                        <button onclick="updateQueueStatus(${q.id}, 'waiting')" class="btn-ghost text-xs text-amber-400 hover:text-amber-300" title="Panggil Ulang">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Antrekan Lagi
                        </button>
                        <button onclick="deleteQueue(${q.id})" class="btn-ghost text-xs text-slate-400 hover:text-rose-400" title="Hapus">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                    `;
                } else if (q.status === 'done') {
                    actionBtns = `
                        <span class="text-xs text-slate-500 font-medium">Tuntas</span>
                        <button onclick="deleteQueue(${q.id})" class="btn-ghost text-xs text-slate-500 hover:text-rose-400" title="Hapus">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                    `;
                }

                const serviceDisplay = q.service_name
                    ? `<span class="flex items-center gap-1 text-em-400 font-medium"><i data-lucide="scissors" class="w-3 h-3"></i> ${escapeHtml(q.service_name)}${q.service_price ? ` <span class="text-slate-400 font-normal text-[11px]">(${formatRp(q.service_price)})</span>` : ''}</span>`
                    : '';
                const noteDisplay = (q.service_note && q.service_name && q.service_note !== q.service_name)
                    ? `<span class="text-slate-400 italic text-[11px]">• "${escapeHtml(q.service_note)}"</span>`
                    : (q.service_note && !q.service_name ? `<span class="text-slate-400">• ${escapeHtml(q.service_note)}</span>` : '');

                return `
                    <div class="card p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-em-500/30 transition">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-xl bg-bg-deep border border-em-900/30 flex flex-col items-center justify-center shrink-0">
                                <span class="text-[10px] text-slate-500 font-semibold uppercase leading-none">No</span>
                                <span class="text-lg font-black text-white leading-none mt-0.5">#${String(q.queue_number).padStart(2, '0')}</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h4 class="text-sm font-bold text-white">${escapeHtml(q.customer_name)}</h4>
                                    ${badge}
                                </div>
                                <div class="flex items-center gap-3 text-xs text-slate-400 mt-1 flex-wrap">
                                    <span class="flex items-center gap-1">
                                        <i data-lucide="user" class="w-3 h-3 text-slate-500"></i>
                                        Kapster: <strong class="text-slate-300">${escapeHtml(q.barber_name || 'Bebas / Siapa Saja')}</strong>
                                    </span>
                                    ${serviceDisplay}
                                    ${noteDisplay}
                                    ${timeStr ? `<span class="text-slate-500 text-[11px] font-mono">⏰ ${timeStr}</span>` : ''}
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 self-end sm:self-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-em-900/20 w-full sm:w-auto justify-end">
                            ${actionBtns}
                        </div>
                    </div>
                `;
            }).join('');
            lucide.createIcons();
        } catch (e) {
            container.innerHTML = `<p class="text-xs text-rose-400 text-center py-6">Gagal memuat data antrean.</p>`;
        }
    }

    function copyBookingLink() {
        const url = "{{ route('queue.booking') }}";
        navigator.clipboard.writeText(url).then(() => {
            showToast('📋 Link booking pelanggan berhasil disalin!', 'success');
        }).catch(() => {
            prompt('Salin link booking online pelanggan:', url);
        });
    }

    async function openQueueModal() {
        if (!cachedServices.length || !cachedBarbers.length) {
            await loadCatalogs();
        }
        const selBarber = document.getElementById('queue-barber-id');
        if (selBarber) {
            selBarber.innerHTML = '<option value="">— Terserah / Siapa saja —</option>' +
                cachedBarbers.map(b => `<option value="${b.id}">${escapeHtml(b.name)}</option>`).join('');
        }
        const selService = document.getElementById('queue-service-id');
        if (selService) {
            selService.innerHTML = '<option value="">— Pilih Layanan —</option>' +
                cachedServices.map(s => `<option value="${s.id}" data-name="${escapeHtml(s.name)}">${escapeHtml(s.name)} • ${formatRp(s.price)}</option>`).join('');
        }
        document.getElementById('queue-customer-name').value = '';
        if (selService) selService.value = '';
        const noteEl = document.getElementById('queue-service-note');
        if (noteEl) noteEl.value = '';
        openModal('queueModal');
        lucide.createIcons();
    }

    async function handleSaveQueue(e) {
        e.preventDefault();
        const serviceSel = document.getElementById('queue-service-id');
        const serviceId = serviceSel ? serviceSel.value : '';
        const serviceOpt = serviceSel && serviceSel.selectedIndex > 0 ? serviceSel.options[serviceSel.selectedIndex] : null;
        const noteEl = document.getElementById('queue-service-note');
        let noteVal = noteEl ? noteEl.value.trim() : '';

        // Jika catatan kosong tapi layanan dipilih, isi catatan dengan nama layanan
        if (!noteVal && serviceOpt) {
            noteVal = serviceOpt.dataset.name || serviceOpt.text.split('•')[0].trim();
        }

        const payload = {
            customer_name: document.getElementById('queue-customer-name').value.trim(),
            barber_id:     document.getElementById('queue-barber-id').value || null,
            service_id:    serviceId ? parseInt(serviceId) : null,
            service_note:  noteVal
        };
        try {
            const res = await fetch('/api/queue', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const result = await res.json();
            if (result.success) {
                closeModal('queueModal');
                showToast(`Antrean #${result.data.queue_number} (${result.data.customer_name}) berhasil dibuat.`, 'success');
                loadQueue();
            } else {
                showToast(result.message || 'Gagal membuat antrean.', 'error');
            }
        } catch (err) {
            showToast('Gagal menghubungi server.', 'error');
        }
    }

    async function updateQueueStatus(id, status) {
        try {
            // Visual feedback: disable all queue action buttons while processing
            document.querySelectorAll('#queue-list-container button').forEach(b => b.disabled = true);

            const res = await fetch('/api/queue', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, status })
            });
            const result = await res.json();
            if (result.success) {
                if (status === 'serving') {
                    showToast('📣 Antrean dipanggil! Layar display diperbarui.', 'success');
                    playKasirBeep();
                } else if (status === 'done') {
                    showToast('✅ Antrean selesai.', 'success');
                } else if (status === 'skipped') {
                    showToast('⏭️ Antrean dilewati.', 'success');
                } else {
                    showToast('Status antrean diperbarui.', 'success');
                }
                loadQueue();
            } else {
                showToast(result.message || 'Gagal mengubah status antrean.', 'error');
            }
        } catch (err) {
            showToast('Gagal mengubah status antrean.', 'error');
        } finally {
            document.querySelectorAll('#queue-list-container button').forEach(b => b.disabled = false);
        }
    }

    // ── Kasir subtle beep saat Panggil ──
    function playKasirBeep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            [{ f:660, t:0, d:0.12 }, { f:880, t:0.1, d:0.18 }].forEach(n => {
                const osc = ctx.createOscillator();
                const g   = ctx.createGain();
                osc.connect(g); g.connect(ctx.destination);
                osc.type = 'sine';
                osc.frequency.setValueAtTime(n.f, ctx.currentTime + n.t);
                g.gain.setValueAtTime(0.25, ctx.currentTime + n.t);
                g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + n.t + n.d);
                osc.start(ctx.currentTime + n.t);
                osc.stop(ctx.currentTime + n.t + n.d + 0.05);
            });
        } catch(e) {}
    }

    async function deleteQueue(id) {
        const confirmed = await showConfirm({
            title: 'Hapus Antrean?',
            message: 'Pelanggan ini akan dihapus dari antrean hari ini.',
            icon: 'trash-2',
            theme: 'rose',
            okLabel: 'Hapus',
            cancelLabel: 'Batal'
        });
        if (!confirmed) return;
        try {
            const res = await fetch('/api/queue', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const result = await res.json();
            if (result.success) {
                showToast('Antrean berhasil dihapus.', 'success');
                loadQueue();
            } else {
                showToast(result.message || 'Gagal menghapus antrean.', 'error');
            }
        } catch (err) {
            showToast('Gagal menghapus antrean.', 'error');
        }
    }

    function serveQueueInPOS(queueId, customerName, barberId, serviceId) {
        openModal('posModal');
        const notesEl = document.getElementById('pos-notes');
        if (notesEl) notesEl.value = `Pelanggan: ${customerName} (Antrean)`;
        if (barberId) {
            const sel = document.querySelector('#pos-items-container .barber-select');
            if (sel) sel.value = barberId;
        }
        if (serviceId) {
            const sSel = document.querySelector('#pos-items-container .service-select');
            if (sSel) {
                sSel.value = serviceId;
                calculatePosTotal();
            }
        }
        updateQueueStatus(queueId, 'done');
    }

    // ── Stock Management ──
    async function loadStockCRUD() {
        const tbody = document.getElementById('stock-table-body');
        const alertBanner = document.getElementById('stock-alert-banner');
        const alertText   = document.getElementById('stock-alert-text');
        if (!tbody) return;
        tbody.innerHTML = `<tr><td colspan="9" class="text-center py-6 text-slate-500 text-xs">Memuat data stok...</td></tr>`;

        try {
            const res = await fetch('/api/stock');
            const result = await res.json();
            if (!result.success || !result.data) {
                tbody.innerHTML = `<tr><td colspan="9" class="text-center py-6 text-rose-400 text-xs">Gagal memuat stok.</td></tr>`;
                return;
            }
            cachedStockData = result.data;

            if (cachedStockData.length === 0) {
                tbody.innerHTML = `<tr><td colspan="9" class="text-center py-8 text-slate-500 text-xs">Belum ada data produk stok.</td></tr>`;
                if (alertBanner) alertBanner.classList.add('hidden');
                return;
            }

            // Check low stock
            const lowItems = cachedStockData.filter(p => Number(p.stock_qty) <= Number(p.min_stock));
            if (lowItems.length > 0 && alertBanner) {
                alertBanner.classList.remove('hidden');
                alertBanner.classList.add('flex');
                if (alertText) alertText.textContent = `Peringatan: Ada ${lowItems.length} produk yang stoknya menipis atau habis! Segera lakukan restock.`;
            } else if (alertBanner) {
                alertBanner.classList.add('hidden');
                alertBanner.classList.remove('flex');
            }

            tbody.innerHTML = cachedStockData.map(p => {
                const qty = Number(p.stock_qty || 0);
                const min = Number(p.min_stock || 0);
                let statusBadge = '';
                let qtyClass = 'text-em-400 font-bold';

                if (qty <= 0) {
                    statusBadge = '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30">Habis</span>';
                    qtyClass = 'text-rose-400 font-black';
                } else if (qty <= min) {
                    statusBadge = '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">Menipis</span>';
                    qtyClass = 'text-amber-400 font-bold';
                } else {
                    statusBadge = '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-em-500/15 text-em-400 border border-em-500/30">Aman</span>';
                }

                return `
                    <tr class="hover:bg-em-900/10 transition">
                        <td class="px-4 py-3 font-semibold text-white">${escapeHtml(p.name)}</td>
                        <td class="px-4 py-3 text-slate-400">${escapeHtml(p.category || 'Umum')}</td>
                        <td class="px-4 py-3 text-center ${qtyClass} text-sm">${qty}</td>
                        <td class="px-4 py-3 text-center text-slate-500 font-mono">${min}</td>
                        <td class="px-4 py-3 text-center text-slate-400 font-medium">${escapeHtml(p.unit || 'pcs')}</td>
                        <td class="px-4 py-3 text-right text-violet-400 font-mono">${formatRp(p.buy_price)}</td>
                        <td class="px-4 py-3 text-right text-em-400 font-mono">${Number(p.sell_price) > 0 ? formatRp(p.sell_price) : '-'}</td>
                        <td class="px-4 py-3 text-center">${statusBadge}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <button onclick="openAdjustStockModal(${p.id})" class="text-amber-400 hover:text-amber-300 p-1.5 rounded-lg hover:bg-amber-500/10 transition" title="Tambah / Kurang Stok">
                                    <i data-lucide="arrow-up-down" class="w-4 h-4"></i>
                                </button>
                                <button onclick="openStockModal(${p.id})" class="text-em-400 hover:text-em-300 p-1.5 rounded-lg hover:bg-em-900/30 transition owner-only" title="Edit Produk">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </button>
                                <button onclick="deleteStock(${p.id})" class="text-rose-500 hover:text-rose-300 p-1.5 rounded-lg hover:bg-rose-500/10 transition owner-only" title="Hapus Produk">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
            lucide.createIcons();
            updateUserUI();
        } catch (err) {
            tbody.innerHTML = `<tr><td colspan="9" class="text-center py-6 text-rose-400 text-xs">Gagal memuat data stok.</td></tr>`;
        }
    }

    function openStockModal(productId = null) {
        const isEdit = productId !== null;
        const item = isEdit ? cachedStockData.find(x => x.id === productId) : null;

        document.getElementById('stock-modal-title').innerHTML =
            `<i data-lucide="${isEdit ? 'pencil' : 'package'}" class="w-4 h-4 text-em-400"></i> ${isEdit ? 'Edit Produk' : 'Tambah Produk Baru'}`;
        document.getElementById('stock-id').value         = item ? item.id : '';
        document.getElementById('stock-name').value       = item ? item.name : '';
        document.getElementById('stock-category').value   = item ? item.category : 'Pomade & Styling';
        document.getElementById('stock-unit').value       = item ? item.unit : 'pcs';
        document.getElementById('stock-qty').value        = item ? item.stock_qty : '0';
        document.getElementById('stock-min').value        = item ? item.min_stock : '5';
        document.getElementById('stock-buy-price').value  = item ? item.buy_price : '0';
        document.getElementById('stock-sell-price').value = item ? item.sell_price : '0';

        openModal('stockModal');
        lucide.createIcons();
    }

    async function handleSaveStock(e) {
        e.preventDefault();
        const id = document.getElementById('stock-id').value;
        const payload = {
            name:       document.getElementById('stock-name').value.trim(),
            category:   document.getElementById('stock-category').value.trim(),
            unit:       document.getElementById('stock-unit').value.trim(),
            stock_qty:  parseInt(document.getElementById('stock-qty').value) || 0,
            min_stock:  parseInt(document.getElementById('stock-min').value) || 0,
            buy_price:  parseFloat(document.getElementById('stock-buy-price').value) || 0,
            sell_price: parseFloat(document.getElementById('stock-sell-price').value) || 0
        };
        if (id) payload.id = parseInt(id);

        try {
            const res = await fetch('/api/stock', {
                method: id ? 'PUT' : 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const result = await res.json();
            if (result.success) {
                closeModal('stockModal');
                showToast(id ? 'Data produk berhasil diperbarui.' : 'Produk baru berhasil ditambahkan.', 'success');
                loadStockCRUD();
            } else {
                showToast(result.message || 'Gagal menyimpan produk.', 'error');
            }
        } catch (err) {
            showToast('Gagal menghubungi server.', 'error');
        }
    }

    function openAdjustStockModal(productId) {
        const item = cachedStockData.find(x => x.id === productId);
        if (!item) return;
        document.getElementById('adjust-stock-id').value = item.id;
        document.getElementById('adjust-stock-product-name').textContent = `Produk: ${item.name} (Stok Saat Ini: ${item.stock_qty} ${item.unit})`;
        document.getElementById('adjust-qty').value = '';
        document.getElementById('adjust-note').value = '';
        setAdjustSign(1);
        openModal('adjustStockModal');
    }

    function setAdjustSign(sign) {
        adjustStockSign = sign;
        const minusBtn = document.getElementById('btn-adjust-minus');
        const plusBtn  = document.getElementById('btn-adjust-plus');
        const signEl   = document.getElementById('adjust-sign');
        if (signEl) signEl.value = sign;

        if (sign === 1) {
            plusBtn.className  = 'px-3 py-2 rounded-xl border border-em-500 bg-em-500 text-slate-950 font-bold text-sm shadow-md transition cursor-pointer';
            minusBtn.className = 'px-3 py-2 rounded-xl border border-rose-500/30 bg-rose-500/10 text-rose-400 font-bold text-sm hover:bg-rose-500/20 transition cursor-pointer';
        } else {
            minusBtn.className = 'px-3 py-2 rounded-xl border border-rose-500 bg-rose-500 text-white font-bold text-sm shadow-md transition cursor-pointer';
            plusBtn.className  = 'px-3 py-2 rounded-xl border border-em-500/30 bg-em-500/10 text-em-400 font-bold text-sm hover:bg-em-500/20 transition cursor-pointer';
        }
    }

    async function handleAdjustStock(e) {
        e.preventDefault();
        const id   = parseInt(document.getElementById('adjust-stock-id').value);
        const qty  = parseInt(document.getElementById('adjust-qty').value) || 0;
        const sign = parseInt(document.getElementById('adjust-sign').value) || 1;
        const note = document.getElementById('adjust-note').value.trim();

        if (qty <= 0) {
            showToast('Jumlah perubahan harus lebih dari 0.', 'warning');
            return;
        }

        try {
            const res = await fetch('/api/stock', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id,
                    adjust_qty: sign * qty,
                    note: note || (sign > 0 ? 'Penambahan stok manual' : 'Pengurangan stok manual')
                })
            });
            const result = await res.json();
            if (result.success) {
                closeModal('adjustStockModal');
                showToast(`Stok berhasil ${sign > 0 ? 'ditambah' : 'dikurangi'} sebanyak ${qty}.`, 'success');
                loadStockCRUD();
            } else {
                showToast(result.message || 'Gagal mengubah stok.', 'error');
            }
        } catch (err) {
            showToast('Gagal menghubungi server.', 'error');
        }
    }

    async function deleteStock(id) {
        const item = cachedStockData.find(x => x.id === id);
        const confirmed = await showConfirm({
            title: 'Hapus Produk?',
            message: `Produk "${item?.name || 'ini'}" akan dihapus permanen dari inventaris.`,
            icon: 'trash-2',
            theme: 'rose',
            okLabel: 'Hapus Produk',
            cancelLabel: 'Batal'
        });
        if (!confirmed) return;
        try {
            const res = await fetch('/api/stock', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const result = await res.json();
            if (result.success) {
                showToast('Produk berhasil dihapus.', 'success');
                loadStockCRUD();
            } else {
                showToast(result.message || 'Gagal menghapus produk.', 'error');
            }
        } catch (err) {
            showToast('Gagal menghubungi server.', 'error');
        }
    }

    // ── Export Features ──
    function exportStockCSV() {
        if (!cachedStockData || cachedStockData.length === 0) {
            showToast('Tidak ada data stok untuk diekspor.', 'warning');
            return;
        }
        let csv = 'ID,Nama Produk,Kategori,Stok,Min Stok,Satuan,Harga Beli,Harga Jual,Status\n';
        cachedStockData.forEach(p => {
            const status = Number(p.stock_qty) <= 0 ? 'Habis' : (Number(p.stock_qty) <= Number(p.min_stock) ? 'Menipis' : 'Aman');
            const row = [
                p.id,
                `"${(p.name || '').replace(/"/g, '""')}"`,
                `"${(p.category || '').replace(/"/g, '""')}"`,
                p.stock_qty,
                p.min_stock,
                `"${(p.unit || '').replace(/"/g, '""')}"`,
                p.buy_price,
                p.sell_price,
                status
            ];
            csv += row.join(',') + '\n';
        });
        downloadCSVFile(csv, `stok_produk_bardir_${new Date().toISOString().split('T')[0]}.csv`);
        showToast('Export CSV stok berhasil diunduh.', 'success');
    }

    function exportPayrollCSV() {
        const details = cachedPayrollData ? (cachedPayrollData.details || cachedPayrollData.job_details || []) : [];
        if (!cachedPayrollData || details.length === 0) {
            showToast('Tidak ada data payroll untuk diekspor. Hitung payroll terlebih dahulu.', 'warning');
            return;
        }
        const start = document.getElementById('payroll-start').value || 'start';
        const end   = document.getElementById('payroll-end').value || 'end';

        let csv = '=== LAPORAN RINCIAN KOMISI & PAYROLL BARDIR ===\n';
        csv += `Periode: ${start} s/d ${end}\n\n`;

        // Ringkasan per kapster
        csv += '--- RINGKASAN PER KAPSTER ---\n';
        csv += 'Nama Kapster,Total Layanan,Total Komisi (Rp)\n';
        (cachedPayrollData.summary || []).forEach(s => {
            csv += `"${(s.barber_name || s.name || '').replace(/"/g, '""')}",${s.service_count || s.total_jobs || 0},${s.total_commission || s.total_commission_earned || 0}\n`;
        });
        csv += '\n';

        // Rincian transaksi
        csv += '--- RINCIAN TRANSAKSI ---\n';
        csv += 'Waktu,No Resi,Kapster,Layanan,Harga Layanan (Rp),Komisi (Rp)\n';
        details.forEach(d => {
            csv += `"${d.created_at}","${d.transaction_code}","${(d.barber_name||'').replace(/"/g,'""')}","${(d.service_name||'').replace(/"/g,'""')}",${d.service_price},${d.commission_amount || d.barber_commission_amount || 0}\n`;
        });

        downloadCSVFile(csv, `laporan_payroll_${start}_sd_${end}.csv`);
        showToast('Export CSV payroll berhasil diunduh.', 'success');
    }

    function exportPayrollPrint() {
        const details = cachedPayrollData ? (cachedPayrollData.details || cachedPayrollData.job_details || []) : [];
        if (!cachedPayrollData || details.length === 0) {
            showToast('Tidak ada data payroll untuk dicetak. Hitung payroll terlebih dahulu.', 'warning');
            return;
        }
        const start = document.getElementById('payroll-start').value || '';
        const end   = document.getElementById('payroll-end').value || '';

        const totalCommissionAll = (cachedPayrollData.summary || []).reduce((acc, c) => acc + Number(c.total_commission || c.total_commission_earned || 0), 0);
        const totalServicesAll   = (cachedPayrollData.summary || []).reduce((acc, c) => acc + Number(c.service_count || c.total_jobs || 0), 0);

        const printWindow = window.open('', '_blank', 'width=900,height=700');
        if (!printWindow) {
            showToast('Gagal membuka jendela cetak. Izinkan popup di browser Anda.', 'error');
            return;
        }

        const summaryRows = (cachedPayrollData.summary || []).map(s => `
            <tr>
                <td style="padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;">${escapeHtml(s.barber_name || s.name)}</td>
                <td style="padding:8px 12px;border-bottom:1px solid #e2e8f0;text-align:center;">${s.service_count || s.total_jobs || 0}</td>
                <td style="padding:8px 12px;border-bottom:1px solid #e2e8f0;text-align:right;font-weight:bold;color:#7c3aed;">${formatRp(s.total_commission || s.total_commission_earned || 0)}</td>
            </tr>
        `).join('');

        const detailRows = details.map(d => `
            <tr>
                <td style="padding:6px 10px;border-bottom:1px solid #f1f5f9;font-size:11px;color:#64748b;">${d.created_at}</td>
                <td style="padding:6px 10px;border-bottom:1px solid #f1f5f9;font-size:11px;font-family:monospace;color:#059669;">${d.transaction_code}</td>
                <td style="padding:6px 10px;border-bottom:1px solid #f1f5f9;font-size:11px;font-weight:500;">${escapeHtml(d.barber_name)}</td>
                <td style="padding:6px 10px;border-bottom:1px solid #f1f5f9;font-size:11px;">${escapeHtml(d.service_name)}</td>
                <td style="padding:6px 10px;border-bottom:1px solid #f1f5f9;font-size:11px;text-align:right;">${formatRp(d.service_price)}</td>
                <td style="padding:6px 10px;border-bottom:1px solid #f1f5f9;font-size:11px;text-align:right;font-weight:bold;color:#7c3aed;">${formatRp(d.commission_amount || d.barber_commission_amount || 0)}</td>
            </tr>
        `).join('');

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Laporan Komisi & Payroll BARDIR (${start} - ${end})</title>
                <style>
                    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #1e293b; margin: 24px; }
                    .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 16px; margin-bottom: 20px; }
                    .header h1 { margin: 0; font-size: 20px; font-weight: 800; letter-spacing: 2px; }
                    .header p { margin: 3px 0 0; font-size: 11px; color: #64748b; }
                    .period-badge { display: inline-block; background: #f1f5f9; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; margin-top: 8px; }
                    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                    th { background: #f8fafc; padding: 8px 12px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #cbd5e1; text-align: left; }
                    .total-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 24px; }
                    @media print {
                        body { margin: 0; }
                        .no-print { display: none; }
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <h1>BARDIR EXECUTIVE BARBERSHOP</h1>
                    <p>Jl. Tri Brata, Klitren, Kec. Gondokusuman, Kota Yogyakarta | WA: 085333787346</p>
                    <div class="period-badge">Laporan Payroll & Komisi: ${start} s/d ${end}</div>
                </div>

                <h3 style="font-size:13px;margin-bottom:8px;text-transform:uppercase;letter-spacing:1px;color:#475569;">1. Ringkasan Per Kapster</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Kapster</th>
                            <th style="text-align:center;">Jumlah Layanan</th>
                            <th style="text-align:right;">Total Komisi</th>
                        </tr>
                    </thead>
                    <tbody>${summaryRows}</tbody>
                </table>

                <div class="total-box">
                    <span>TOTAL SELURUH KOMISI (${totalServicesAll} Layanan):</span>
                    <span style="color:#7c3aed;font-size:16px;">${formatRp(totalCommissionAll)}</span>
                </div>

                <h3 style="font-size:13px;margin-bottom:8px;text-transform:uppercase;letter-spacing:1px;color:#475569;">2. Rincian Pekerjaan</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>No Resi</th>
                            <th>Kapster</th>
                            <th>Layanan</th>
                            <th style="text-align:right;">Harga</th>
                            <th style="text-align:right;">Komisi</th>
                        </tr>
                    </thead>
                    <tbody>${detailRows}</tbody>
                </table>

                <div style="margin-top:30px;padding-top:12px;border-top:1px dashed #cbd5e1;display:flex;justify-content:space-between;font-size:10px;color:#94a3b8;">
                    <span>Dicetak pada: ${new Date().toLocaleString('id-ID')}</span>
                    <span>BARDIR Management System</span>
                </div>
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => {
            printWindow.print();
        }, 500);
    }

    async function exportTransactionsCSV() {
        showToast('Menyiapkan file CSV transaksi...', 'info');
        try {
            const res = await fetch('/api/transactions?limit=500');
            const result = await res.json();
            if (!result.success || !result.data || result.data.length === 0) {
                showToast('Tidak ada transaksi untuk diekspor.', 'warning');
                return;
            }
            let csv = 'No Resi,Waktu,Kasir,Kapster,Metode Pembayaran,Subtotal,Diskon,Total Bayar,Total Komisi\n';
            result.data.forEach(t => {
                const barbers = (t.barbers || []).join('; ') || t.barbers_involved || '-';
                csv += `"${t.transaction_code}","${t.created_at}","${(t.cashier_name||'').replace(/"/g,'""')}","${barbers.replace(/"/g,'""')}","${t.payment_method}",${t.subtotal || t.total_amount},${t.discount_amount || 0},${t.total_amount},${t.total_commission || 0}\n`;
            });
            downloadCSVFile(csv, `transaksi_bardir_${new Date().toISOString().split('T')[0]}.csv`);
            showToast('Export CSV transaksi berhasil diunduh.', 'success');
        } catch (e) {
            showToast('Gagal mengekspor transaksi.', 'error');
        }
    }

    // ── Init ──
    document.addEventListener('DOMContentLoaded', async () => {
        lucide.createIcons();
        updateClock();

        // Init tab views (hide all except dashboard)
        TAB_IDS.forEach(id => {
            const v = document.getElementById(`view-${id}`);
            if (v) {
                v.style.display = id === 'dashboard' ? 'block' : 'none';
                if (id === 'dashboard') v.classList.add('active');
            }
        });

        // Set payroll default dates
        const today = new Date().toISOString().split('T')[0];
        const firstDay = today.substring(0, 8) + '01';
        const ps = document.getElementById('payroll-start');
        const pe = document.getElementById('payroll-end');
        if (ps) ps.value = firstDay;
        if (pe) pe.value = today;

        // Sync auth state
        try {
            const resAuth = await fetch('/api/auth/me').then(r => r.json());
            if (resAuth.success) currentUser = resAuth.data;
        } catch (e) {}

        updateUserUI();

        if (currentUser) {
            await loadCatalogs();
            loadDashboard();
            startQueueSSE(); // mulai SSE real-time sync antrean
        }
    });

    // ── Queue SSE: sinkronisasi real-time kasir ──────────────────
    let queueSSE        = null;
    let queueSSERetry   = null;
    let queueSSEActive  = false;

    function startQueueSSE() {
        if (queueSSE) return; // sudah berjalan
        queueSSEActive = true;
        _connectQueueSSE();
    }

    function stopQueueSSE() {
        queueSSEActive = false;
        if (queueSSE) { queueSSE.close(); queueSSE = null; }
        clearTimeout(queueSSERetry);
        setQueueLiveBadge(false);
    }

    function setQueueLiveBadge(on) {
        const badge = document.getElementById('queue-live-badge');
        if (!badge) return;
        badge.style.display = on ? 'inline-flex' : 'none';
        badge.classList.toggle('hidden', !on);
    }

    function _connectQueueSSE() {
        if (!queueSSEActive) return;
        queueSSE = new EventSource(APP_BASE + '/api/queue/events');

        queueSSE.addEventListener('connected', () => {
            setQueueLiveBadge(true);
        });

        queueSSE.addEventListener('queue_update', e => {
            // Hanya refresh jika tab antrean sedang aktif
            const queueTab = document.getElementById('view-queue');
            if (queueTab && queueTab.classList.contains('active')) {
                try {
                    const data = JSON.parse(e.data);
                    // Update stats langsung tanpa re-fetch
                    const s = data.stats || {};
                    const wEl = document.getElementById('q-stat-waiting');
                    const sEl = document.getElementById('q-stat-serving');
                    const dEl = document.getElementById('q-stat-done');
                    const kEl = document.getElementById('q-stat-skipped');
                    if (wEl) wEl.innerText = s.waiting ?? 0;
                    if (sEl) sEl.innerText = s.serving ?? 0;
                    if (dEl) dEl.innerText = s.done    ?? 0;
                    if (kEl) kEl.innerText = s.skipped ?? 0;
                    // Re-render full queue list
                    loadQueue();
                } catch(err) {}
            }
        });

        queueSSE.addEventListener('queue_called', e => {
            // Tampilkan toast notifikasi di halaman kasir
            try {
                const d = JSON.parse(e.data);
                const queueTab = document.getElementById('view-queue');
                if (queueTab && queueTab.classList.contains('active')) {
                    showToast(`📣 #${String(d.queue_number).padStart(2,'0')} — ${d.customer_name} dipanggil ke kursi`, 'success');
                }
            } catch(err) {}
        });

        queueSSE.addEventListener('close', () => {
            setQueueLiveBadge(false);
            queueSSE.close(); queueSSE = null;
            if (queueSSEActive) {
                queueSSERetry = setTimeout(_connectQueueSSE, 3000);
            }
        });

        queueSSE.addEventListener('error', () => {
            setQueueLiveBadge(false);
            if (queueSSE) { queueSSE.close(); queueSSE = null; }
            if (queueSSEActive) {
                queueSSERetry = setTimeout(_connectQueueSSE, 5000);
            }
        });
    }
</script>

