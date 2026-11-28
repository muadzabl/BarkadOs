<?php
// Bagian <head>: CDN, Tailwind config, font, style global
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="BARDIR - Sistem Operasional & Payroll Barbershop Modern">
    <title>BARDIR - Barbershop Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        bg: { deep: '#07100d', base: '#0b1812', card: '#111f18', input: '#0d1a14' },
                        em: {
                            '50': '#ecfdf5', '100': '#d1fae5', '200': '#a7f3d0',
                            '300': '#6ee7b7', '400': '#34d399', '500': '#10b981',
                            '600': '#059669', '700': '#047857', '800': '#065f46', '900': '#064e3b'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        html { height: 100%; scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #07100d;
            color: #e2e8f0;
            min-height: 100%;
            -webkit-font-smoothing: antialiased;
            padding-bottom: env(safe-area-inset-bottom);
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(52,211,153,0.25); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(52,211,153,0.5); }

        /* Cards */
        .card { background: #111f18; border: 1px solid rgba(52,211,153,0.10); border-radius: 16px; }
        .card-sm { background: #111f18; border: 1px solid rgba(52,211,153,0.08); border-radius: 12px; }

        /* Input */
        .input-field {
            background: #0d1a14; border: 1px solid rgba(52,211,153,0.18);
            border-radius: 10px; color: #e2e8f0; font-size: 0.875rem;
            padding: 0.625rem 0.875rem; width: 100%; outline: none; transition: border-color 0.2s;
        }
        .input-field:focus { border-color: rgba(52,211,153,0.5); }
        select.input-field option { background: #0d1a14; }

        /* Tombol utama */
        .btn-primary {
            background: #10b981; color: #022c1a; font-weight: 700; border-radius: 10px;
            padding: 0.625rem 1.25rem; font-size: 0.8125rem; display: inline-flex;
            align-items: center; gap: 0.375rem; transition: background 0.2s, transform 0.15s;
            cursor: pointer; border: none; white-space: nowrap;
        }
        .btn-primary:hover { background: #34d399; }
        .btn-primary:active { transform: scale(0.97); }

        /* Tombol ghost */
        .btn-ghost {
            background: transparent; color: #94a3b8; font-weight: 500; border-radius: 10px;
            padding: 0.625rem 1rem; font-size: 0.8125rem; display: inline-flex;
            align-items: center; gap: 0.375rem; transition: color 0.2s, background 0.2s;
            cursor: pointer; border: none;
        }
        .btn-ghost:hover { color: #e2e8f0; background: rgba(255,255,255,0.05); }

        /* Nav sidebar */
        .nav-active { background: rgba(16,185,129,0.12); color: #34d399; border: 1px solid rgba(52,211,153,0.22); }
        .nav-inactive { color: #64748b; border: 1px solid transparent; }
        .nav-inactive:hover { background: rgba(255,255,255,0.04); color: #94a3b8; }

        /* Bottom nav mobile */
        .bottom-nav-item {
            flex: 1; display: flex; flex-direction: column; align-items: center; gap: 2px;
            padding: 8px 4px; font-size: 10px; font-weight: 600; color: #475569;
            cursor: pointer; transition: color 0.2s; border: none; background: none;
        }
        .bottom-nav-item.active { color: #34d399; }

        /* Modal */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(2,8,5,0.85);
            backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
            z-index: 50; display: none; align-items: flex-end; justify-content: center; padding: 0;
        }
        @media (min-width: 640px) { .modal-overlay { align-items: center; padding: 1rem; } }
        .modal-overlay.open { display: flex; }

        .modal-box {
            background: #0f1c16; border: 1px solid rgba(52,211,153,0.15);
            width: 100%; max-height: 92dvh; overflow-y: auto; border-radius: 20px 20px 0 0;
        }
        @media (min-width: 640px) { .modal-box { max-width: 560px; border-radius: 20px; max-height: 90dvh; } }
        .modal-box-md { max-width: 440px; }

        /* Struk thermal */
        .receipt-paper { background: #fdfbf7; color: #1a1a1a; position: relative; }
        .font-receipt { font-family: 'JetBrains Mono', monospace; }

        /* Tab view */
        .tab-view { display: none; }
        .tab-view.active { display: block; }

        /* Print */
        @media print {
            body { background: #fff !important; margin: 0 !important; padding: 0 !important; }
            body * { visibility: hidden; }
            #receiptModal { visibility: visible !important; position: absolute !important; left: 0 !important; right: 0 !important; top: 0 !important; width: 100% !important; display: flex !important; justify-content: center !important; align-items: flex-start !important; background: transparent !important; border: none !important; box-shadow: none !important; padding: 0 !important; margin: 0 !important; }
            #receiptModal .modal-box { position: static !important; background: transparent !important; border: none !important; box-shadow: none !important; width: 100% !important; max-width: 80mm !important; margin: 0 auto !important; padding: 0 !important; overflow: visible !important; max-height: none !important; }
            #printable-receipt-area, #printable-receipt-area * { visibility: visible !important; }
            #printable-receipt-area { position: relative !important; margin: 0 auto !important; width: 100% !important; max-width: 80mm !important; padding: 12px !important; color: #000 !important; background: #fff !important; box-shadow: none !important; border: none !important; }
            .no-print { display: none !important; }
        }

        /* Badge warna */
        .stat-cyan  { color: #38bdf8; }
        .stat-gold  { color: #f59e0b; }
        .stat-violet{ color: #a78bfa; }
        .stat-green { color: #34d399; }

        /* Animasi */
        .fade-in { animation: fadeIn 0.2s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: none; } }

        @keyframes pulse-dot { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }
        .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }
    </style>
</head>
