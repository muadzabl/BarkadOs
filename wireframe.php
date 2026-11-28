<?php
// wireframe.php - Lo-Fi Wireframe untuk Laporan TPDB
// Akses: http://localhost/BARDIR/wireframe.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BARDIR - Lo-Fi Wireframe (TPDB)</title>
<style>
  /* ===== RESET & BASE ===== */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { font-size: 13px; scroll-behavior: smooth; }
  body {
    font-family: 'Courier New', Courier, monospace;
    background: #f5f5f5;
    color: #1a1a1a;
    padding: 20px;
  }

  /* ===== COVER HEADER ===== */
  .cover {
    text-align: center;
    padding: 30px 20px 24px;
    border: 2px solid #1a1a1a;
    background: #fff;
    margin-bottom: 30px;
    border-radius: 4px;
  }
  .cover h1 {
    font-size: 2rem;
    font-family: 'Courier New', monospace;
    font-weight: 900;
    letter-spacing: 4px;
    text-transform: uppercase;
    border-bottom: 3px double #1a1a1a;
    padding-bottom: 10px;
    margin-bottom: 10px;
  }
  .cover .subtitle {
    font-size: 0.85rem;
    color: #555;
    letter-spacing: 2px;
    text-transform: uppercase;
  }
  .cover .meta {
    margin-top: 12px;
    display: flex;
    justify-content: center;
    gap: 30px;
    font-size: 0.75rem;
    color: #888;
  }
  .cover .meta span { border: 1px solid #ccc; padding: 3px 10px; border-radius: 2px; }

  /* ===== PAGE NAVIGATION ===== */
  .page-nav {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 24px;
    padding: 12px 16px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 4px;
  }
  .page-nav a {
    text-decoration: none;
    color: #1a1a1a;
    border: 1px solid #aaa;
    padding: 4px 12px;
    border-radius: 2px;
    font-size: 0.75rem;
    font-weight: bold;
    letter-spacing: 0.5px;
    transition: background 0.15s;
  }
  .page-nav a:hover { background: #e8e8e8; }
  .page-nav .label { font-size: 0.75rem; color: #888; margin-right: 6px; align-self: center; }

  /* ===== SECTION WRAPPER ===== */
  .wf-section {
    margin-bottom: 36px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 4px;
    overflow: hidden;
  }
  .wf-section-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 18px;
    background: #1a1a1a;
    color: #fff;
  }
  .wf-section-header .num {
    font-size: 1.2rem;
    font-weight: 900;
    border: 2px solid #fff;
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .wf-section-header .info h2 { font-size: 0.95rem; letter-spacing: 1px; text-transform: uppercase; }
  .wf-section-header .info p { font-size: 0.7rem; color: #aaa; margin-top: 2px; letter-spacing: 0.5px; }
  .wf-section-header .route-badge {
    margin-left: auto;
    font-size: 0.65rem;
    border: 1px solid #555;
    padding: 2px 8px;
    border-radius: 10px;
    color: #bbb;
    font-family: 'Courier New', monospace;
    white-space: nowrap;
  }

  /* ===== SIDE-BY-SIDE SCREENS ===== */
  .screens-row {
    display: flex;
    gap: 0;
    overflow-x: auto;
    padding: 20px;
    background: #f9f9f9;
    gap: 16px;
    flex-wrap: wrap;
  }

  /* ===== DEVICE FRAME ===== */
  .device {
    flex: 0 0 auto;
    width: 280px;
    border: 2px solid #1a1a1a;
    border-radius: 6px;
    overflow: hidden;
    background: #fff;
    box-shadow: 3px 3px 0 #1a1a1a;
  }
  .device.wide { width: 380px; }
  .device.full  { width: 100%; max-width: 820px; }
  .device-label {
    background: #1a1a1a;
    color: #fff;
    text-align: center;
    font-size: 0.65rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    padding: 4px;
    font-weight: bold;
  }

  /* ===== WIREFRAME COMPONENTS ===== */
  /* Navbar / Topbar */
  .wf-navbar {
    display: flex;
    align-items: center;
    padding: 7px 10px;
    border-bottom: 1.5px solid #1a1a1a;
    gap: 8px;
    background: #fff;
  }
  .wf-navbar .logo-box {
    width: 26px; height: 26px;
    border: 2px solid #1a1a1a;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.6rem; font-weight: 900;
    flex-shrink: 0;
    border-radius: 3px;
  }
  .wf-navbar .brand { font-size: 0.7rem; font-weight: 900; letter-spacing: 1px; flex: 1; }
  .wf-navbar .nav-items { display: flex; gap: 6px; }
  .wf-navbar .nav-item {
    border: 1px solid #aaa;
    padding: 2px 7px;
    font-size: 0.6rem;
    border-radius: 2px;
    background: #f5f5f5;
  }
  .wf-navbar .nav-item.active { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }
  .wf-navbar .avatar {
    width: 22px; height: 22px;
    border: 1.5px solid #1a1a1a;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.5rem;
  }

  /* Sidebar */
  .wf-with-sidebar { display: flex; min-height: 300px; }
  .wf-sidebar {
    width: 70px; flex-shrink: 0;
    border-right: 1.5px solid #1a1a1a;
    padding: 8px 6px;
    display: flex; flex-direction: column; gap: 5px;
  }
  .wf-sidebar .s-item {
    border: 1px solid #ccc;
    padding: 5px 4px;
    font-size: 0.55rem;
    text-align: center;
    border-radius: 3px;
    background: #f9f9f9;
    cursor: pointer;
  }
  .wf-sidebar .s-item.active { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }
  .wf-content { flex: 1; padding: 10px; overflow: hidden; }

  /* Placeholder / Image box */
  .wf-img {
    border: 2px dashed #aaa;
    display: flex; align-items: center; justify-content: center;
    color: #aaa;
    font-size: 0.7rem;
    background: #f5f5f5;
    position: relative;
  }
  .wf-img::before {
    content: '';
    position: absolute;
    top: 4px; left: 4px; right: 4px; bottom: 4px;
    border: 1px solid #ddd;
  }
  .wf-img::after {
    content: attr(data-label);
    position: absolute;
    bottom: 6px; right: 8px;
    font-size: 0.6rem;
    color: #bbb;
  }
  /* The X mark */
  .wf-img .x-mark {
    font-size: 1.5rem;
    color: #ccc;
    font-weight: 100;
    pointer-events: none;
    line-height: 1;
  }

  /* Inputs */
  .wf-input {
    border: 1.5px solid #1a1a1a;
    padding: 5px 8px;
    font-size: 0.65rem;
    width: 100%;
    border-radius: 2px;
    background: #fff;
    font-family: 'Courier New', monospace;
    color: #888;
  }
  .wf-input-group { margin-bottom: 7px; }
  .wf-label { font-size: 0.6rem; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px; display: block; color: #555; }

  /* Select */
  .wf-select {
    border: 1.5px solid #1a1a1a;
    padding: 5px 8px;
    font-size: 0.65rem;
    width: 100%;
    border-radius: 2px;
    background: #f9f9f9;
    font-family: 'Courier New', monospace;
  }

  /* Buttons */
  .wf-btn {
    display: inline-block;
    border: 2px solid #1a1a1a;
    padding: 5px 14px;
    font-size: 0.65rem;
    font-weight: bold;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    border-radius: 2px;
    cursor: pointer;
    font-family: 'Courier New', monospace;
    background: #fff;
  }
  .wf-btn.primary { background: #1a1a1a; color: #fff; }
  .wf-btn.full { width: 100%; text-align: center; display: block; margin-top: 6px; }
  .wf-btn.sm { padding: 3px 8px; font-size: 0.6rem; border-width: 1.5px; }
  .wf-btn.danger { border-color: #888; color: #888; }

  /* Cards / Boxes */
  .wf-card {
    border: 1px solid #ccc;
    border-radius: 3px;
    padding: 8px;
    background: #fafafa;
    margin-bottom: 7px;
  }
  .wf-card-title {
    font-size: 0.65rem;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 5px;
    margin-bottom: 6px;
    color: #333;
  }

  /* Stats / KPI Boxes */
  .wf-stats { display: flex; gap: 6px; margin-bottom: 10px; flex-wrap: wrap; }
  .wf-stat {
    flex: 1; min-width: 60px;
    border: 1.5px solid #1a1a1a;
    padding: 6px 8px;
    border-radius: 3px;
    text-align: center;
    background: #fff;
  }
  .wf-stat .val { font-size: 1.1rem; font-weight: 900; line-height: 1; }
  .wf-stat .lbl { font-size: 0.55rem; color: #888; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.3px; }

  /* Table */
  .wf-table { width: 100%; border-collapse: collapse; font-size: 0.6rem; }
  .wf-table th {
    background: #1a1a1a;
    color: #fff;
    padding: 4px 6px;
    text-align: left;
    font-weight: bold;
    letter-spacing: 0.3px;
  }
  .wf-table td {
    border-bottom: 1px solid #e8e8e8;
    padding: 4px 6px;
    color: #555;
  }
  .wf-table tr:nth-child(even) td { background: #f9f9f9; }

  /* Badge */
  .wf-badge {
    display: inline-block;
    border: 1px solid #aaa;
    padding: 1px 6px;
    border-radius: 10px;
    font-size: 0.55rem;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.3px;
  }
  .wf-badge.outline-dark { border-color: #1a1a1a; color: #1a1a1a; }
  .wf-badge.filled { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }
  .wf-badge.dash { border-style: dashed; }

  /* Divider */
  .wf-divider {
    border: none;
    border-top: 1px dashed #ccc;
    margin: 8px 0;
  }

  /* Queue ticket */
  .wf-ticket {
    border: 2px solid #1a1a1a;
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 10px;
  }
  .wf-ticket-top {
    background: #f0f0f0;
    padding: 8px 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px dashed #1a1a1a;
  }
  .wf-ticket-number {
    font-size: 2.5rem;
    font-weight: 900;
    text-align: center;
    line-height: 1;
    padding: 16px;
    border-bottom: 1px dashed #1a1a1a;
    letter-spacing: 2px;
  }
  .wf-ticket-bottom { padding: 8px 10px; display: flex; justify-content: space-between; font-size: 0.6rem; color: #888; }

  /* Progress Bar */
  .wf-progress-wrap { border: 1px solid #ccc; border-radius: 10px; overflow: hidden; height: 8px; margin-top: 4px; }
  .wf-progress-fill { height: 100%; background: repeating-linear-gradient(90deg, #555 0, #555 6px, transparent 6px, transparent 9px); }

  /* Bar chart placeholder */
  .wf-chart {
    border: 1.5px solid #ccc;
    border-radius: 3px;
    padding: 6px 8px;
    height: 70px;
    display: flex;
    align-items: flex-end;
    gap: 4px;
    background: #fafafa;
    margin-top: 6px;
  }
  .wf-bar {
    flex: 1;
    background: repeating-linear-gradient(180deg, #555 0, #555 3px, transparent 3px, transparent 5px);
    border: 1px solid #aaa;
    border-radius: 1px 1px 0 0;
  }

  /* POS Item Row */
  .wf-pos-item {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 5px 0;
    border-bottom: 1px solid #f0f0f0;
    font-size: 0.65rem;
  }
  .wf-pos-item .img-sq {
    width: 28px; height: 28px;
    border: 1.5px dashed #aaa;
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.5rem; color: #bbb;
  }
  .wf-pos-item .name { flex: 1; font-weight: bold; }
  .wf-pos-item .price { color: #555; }
  .wf-pos-item .qty-ctrl { display: flex; gap: 3px; align-items: center; }
  .wf-pos-item .qty-btn { border: 1px solid #ccc; width: 16px; height: 16px; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; cursor: pointer; }
  .wf-pos-item .qty-num { font-size: 0.65rem; font-weight: bold; min-width: 14px; text-align: center; }

  /* Stock level bar */
  .wf-stock-bar { display: flex; align-items: center; gap: 5px; margin-top: 3px; }
  .wf-stock-bar-inner { flex: 1; height: 6px; border: 1px solid #ccc; border-radius: 2px; overflow: hidden; }
  .wf-stock-fill { height: 100%; background: repeating-linear-gradient(90deg, #555 0, #555 3px, transparent 3px, transparent 5px); }
  .wf-stock-label { font-size: 0.55rem; color: #888; min-width: 28px; text-align: right; }

  /* Annotation box */
  .wf-annotation {
    margin: 6px 0;
    font-size: 0.6rem;
    color: #888;
    border-left: 2px solid #ccc;
    padding-left: 7px;
    font-style: italic;
  }

  /* Flow arrows section */
  .flow-section {
    padding: 16px 20px;
    background: #fff;
    border-top: 1px dashed #ccc;
  }
  .flow-title { font-size: 0.7rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; color: #555; }
  .flow-row {
    display: flex;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
    font-size: 0.65rem;
  }
  .flow-step {
    border: 1.5px solid #1a1a1a;
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: bold;
    background: #fff;
    white-space: nowrap;
  }
  .flow-arrow { color: #aaa; font-size: 0.9rem; }

  /* Footer */
  .wf-footer {
    text-align: center;
    padding: 20px;
    margin-top: 20px;
    border-top: 2px double #1a1a1a;
    font-size: 0.65rem;
    color: #aaa;
    letter-spacing: 1px;
  }

  /* Print / Export helpers */
  @media print {
    body { padding: 10px; }
    .page-nav { display: none; }
    .wf-section { break-inside: avoid; }
  }
</style>
</head>
<body>

<!-- ============================== COVER ============================== -->
<div class="cover">
  <h1>BARDIR</h1>
  <div class="subtitle">Lo-Fi Wireframe · Barbershop OS · TPDB Report</div>
  <div class="meta">
    <span>Ver: 1.0.0</span>
    <span>Date: <?= date('d M Y') ?></span>
    <span>Fidelity: Low</span>
    <span>Format: Grayscale</span>
    <span>Pages: 5</span>
  </div>
</div>

<!-- ============================== PAGE NAV ============================== -->
<div class="page-nav">
  <span class="label">JUMP TO SCREEN →</span>
  <a href="#screen-booking">① Booking Guest</a>
  <a href="#screen-ticket">② Tiket Antrean</a>
  <a href="#screen-dashboard">③ Dashboard Kasir</a>
  <a href="#screen-pos">④ POS Checkout</a>
  <a href="#screen-stok">⑤ Stok Log</a>
</div>

<!-- ================================================================== -->
<!-- SCREEN 1: BOOKING GUEST                                             -->
<!-- ================================================================== -->
<div class="wf-section" id="screen-booking">
  <div class="wf-section-header">
    <div class="num">1</div>
    <div class="info">
      <h2>Halaman Booking Guest</h2>
      <p>Pelanggan melakukan pemesanan antrian barbershop secara mandiri (publik, tanpa login)</p>
    </div>
    <div class="route-badge">GET /public/antrean/booking.php</div>
  </div>

  <div class="screens-row">

    <!-- STATE 1: Landing/Form -->
    <div class="device wide">
      <div class="device-label">State A: Form Input Booking</div>
      <!-- Navbar -->
      <div class="wf-navbar">
        <div class="logo-box">B</div>
        <div class="brand">BARDIR</div>
        <div class="wf-badge outline-dark">✦ LIVE</div>
        <span style="font-size:0.6rem; color:#888; margin-left: auto;">09:41</span>
      </div>
      <!-- Hero -->
      <div style="text-align:center; padding: 14px 12px 10px; border-bottom: 1px solid #eee;">
        <div class="wf-badge filled" style="margin-bottom:6px;">✦ BUKA SEKARANG</div>
        <div style="font-size: 1rem; font-weight: 900; letter-spacing:1px;">BOOKING ANTRIAN</div>
        <div style="font-size: 0.6rem; color: #888; margin-top: 4px;">Pilih layanan & barber favoritmu</div>
      </div>
      <!-- Stats Strip -->
      <div class="wf-stats" style="padding: 8px 10px; margin-bottom:0; border-bottom: 1px solid #eee;">
        <div class="wf-stat" style="min-width:50px;">
          <div class="val">3</div>
          <div class="lbl">Antrian</div>
        </div>
        <div class="wf-stat" style="min-width:50px;">
          <div class="val">±25m</div>
          <div class="lbl">Tunggu</div>
        </div>
        <div class="wf-stat" style="min-width:50px;">
          <div class="val">4</div>
          <div class="lbl">Barber</div>
        </div>
      </div>
      <!-- Form -->
      <div style="padding: 10px 12px;">
        <div class="wf-input-group">
          <span class="wf-label">Nama Tamu</span>
          <input class="wf-input" type="text" placeholder="Ketik nama lengkap..." readonly>
        </div>
        <div class="wf-input-group">
          <span class="wf-label">Pilih Barber</span>
          <select class="wf-select">
            <option>— Siapa saja —</option>
            <option>Barber A</option>
            <option>Barber B</option>
          </select>
        </div>
        <div class="wf-input-group">
          <span class="wf-label">Pilih Layanan</span>
        </div>
        <!-- Service cards -->
        <div style="display:flex; gap:5px; flex-wrap:wrap; margin-bottom:8px;">
          <div class="wf-card" style="flex:1; min-width:80px; border-style: dashed;">
            <div style="text-align:center; font-size:1rem;">✂</div>
            <div style="font-size:0.6rem; font-weight:bold; text-align:center; margin-top:3px;">Haircut</div>
            <div style="font-size:0.55rem; text-align:center; color:#888;">Rp 35.000</div>
          </div>
          <div class="wf-card" style="flex:1; min-width:80px; border: 2px solid #1a1a1a; background:#f0f0f0;">
            <div style="text-align:center; font-size:1rem;">🪒</div>
            <div style="font-size:0.6rem; font-weight:bold; text-align:center; margin-top:3px;">Cukur + Creambath</div>
            <div style="font-size:0.55rem; text-align:center; color:#888;">Rp 55.000</div>
          </div>
          <div class="wf-card" style="flex:1; min-width:80px; border-style: dashed;">
            <div style="text-align:center; font-size:1rem;">💆</div>
            <div style="font-size:0.6rem; font-weight:bold; text-align:center; margin-top:3px;">Pijat Kepala</div>
            <div style="font-size:0.55rem; text-align:center; color:#888;">Rp 25.000</div>
          </div>
        </div>
        <div class="wf-annotation">★ Selected state = thick border + bg filled</div>
        <button class="wf-btn primary full">AMBIL NOMOR ANTRIAN →</button>
      </div>
    </div>

    <!-- STATE 2: Barber chips & antrian aktif -->
    <div class="device">
      <div class="device-label">State B: Status Antrian Live</div>
      <div class="wf-navbar">
        <div class="logo-box">B</div>
        <div class="brand">BARDIR</div>
      </div>
      <div style="padding: 10px 10px 0;">
        <div class="wf-card-title">ANTRIAN AKTIF SEKARANG</div>
        <!-- Queue items -->
        <div style="display:flex; flex-direction:column; gap:5px; margin-bottom:8px;">
          <div style="display:flex; align-items:center; gap:6px; padding:6px 8px; border: 1.5px solid #1a1a1a; border-radius:3px; background:#f9f9f9;">
            <div style="font-size:1.1rem; font-weight:900; min-width:36px;">A-01</div>
            <div style="flex:1; font-size:0.6rem;">
              <div style="font-weight:bold;">Andi S.</div>
              <div style="color:#888;">Barber A · Haircut</div>
            </div>
            <div class="wf-badge filled">PROSES</div>
          </div>
          <div style="display:flex; align-items:center; gap:6px; padding:6px 8px; border: 1px dashed #aaa; border-radius:3px;">
            <div style="font-size:1.1rem; font-weight:900; min-width:36px; color:#aaa;">A-02</div>
            <div style="flex:1; font-size:0.6rem;">
              <div style="font-weight:bold; color:#aaa;">[name]</div>
              <div style="color:#ccc;">Barber B · Creambath</div>
            </div>
            <div class="wf-badge">TUNGGU</div>
          </div>
          <div style="display:flex; align-items:center; gap:6px; padding:6px 8px; border: 1px dashed #aaa; border-radius:3px;">
            <div style="font-size:1.1rem; font-weight:900; min-width:36px; color:#aaa;">A-03</div>
            <div style="flex:1; font-size:0.6rem;">
              <div style="font-weight:bold; color:#aaa;">[name]</div>
              <div style="color:#ccc;">Barber A · Haircut</div>
            </div>
            <div class="wf-badge">TUNGGU</div>
          </div>
        </div>

        <!-- Barber status chips -->
        <div class="wf-card-title">STATUS BARBER</div>
        <div style="display:flex; gap:5px; flex-wrap:wrap; margin-bottom:8px;">
          <div style="border: 1.5px solid #1a1a1a; padding: 5px 8px; border-radius:3px; font-size:0.6rem; background:#fff;">
            <div style="font-weight:bold;">Barber A</div>
            <div class="wf-badge outline-dark" style="margin-top:3px;">SIBUK</div>
          </div>
          <div style="border: 1px dashed #aaa; padding: 5px 8px; border-radius:3px; font-size:0.6rem; background:#fafafa;">
            <div style="font-weight:bold; color:#888;">Barber B</div>
            <div class="wf-badge dash" style="margin-top:3px;">SIAP</div>
          </div>
          <div style="border: 1px dashed #aaa; padding: 5px 8px; border-radius:3px; font-size:0.6rem; background:#fafafa;">
            <div style="font-weight:bold; color:#888;">Barber C</div>
            <div class="wf-badge dash" style="margin-top:3px;">SIAP</div>
          </div>
        </div>
        <div class="wf-annotation">↻ Auto-refresh setiap 15 detik via SSE</div>
      </div>
    </div>

    <!-- STATE 3: Mobile - Success -->
    <div class="device">
      <div class="device-label">State C: Konfirmasi Sukses</div>
      <div style="padding: 12px; text-align: center;">
        <div style="width:60px; height:60px; border: 3px solid #1a1a1a; border-radius:50%; display:flex; align-items:center; justify-content:center; margin: 0 auto 10px; font-size:1.6rem;">✓</div>
        <div style="font-size:0.7rem; font-weight:900; letter-spacing:1px; margin-bottom:4px;">ANTRIAN BERHASIL</div>
        <div style="font-size:0.6rem; color:#888; margin-bottom:12px;">Tiket Anda telah dibuat</div>
        <!-- Mini ticket preview -->
        <div class="wf-ticket" style="text-align:left;">
          <div class="wf-ticket-top">
            <span style="font-size:0.6rem; font-weight:bold;">BARDIR BARBERSHOP</span>
            <span style="font-size:0.55rem; color:#888;">TAX: xxx</span>
          </div>
          <div class="wf-ticket-number">A-04</div>
          <div style="padding: 6px 10px; font-size: 0.6rem; border-bottom: 1px dashed #ccc;">
            <div>Nama: <strong>[Guest Name]</strong></div>
            <div>Layanan: <strong>Haircut</strong></div>
            <div>Barber: <strong>Barber B</strong></div>
            <div>Posisi: <strong>#2 dalam antrian</strong></div>
          </div>
          <div class="wf-ticket-bottom">
            <span><?= date('d/m/Y') ?></span>
            <span>09:42 WIB</span>
          </div>
        </div>
        <button class="wf-btn primary full" style="margin-top:8px;">CETAK TIKET ↓</button>
        <button class="wf-btn full" style="margin-top:5px;">BUAT ANTRIAN BARU</button>
      </div>
    </div>

  </div><!-- /screens-row -->

  <!-- User Flow -->
  <div class="flow-section">
    <div class="flow-title">↳ User Flow — Screen 1</div>
    <div class="flow-row">
      <div class="flow-step">Buka URL Publik</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Isi Form</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Pilih Barber</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Pilih Layanan</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Submit</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Cetak / Screenshot Tiket</div>
    </div>
  </div>
</div>

<!-- ================================================================== -->
<!-- SCREEN 2: TIKET ANTREAN DISPLAY                                     -->
<!-- ================================================================== -->
<div class="wf-section" id="screen-ticket">
  <div class="wf-section-header">
    <div class="num">2</div>
    <div class="info">
      <h2>Display Tiket Antrean</h2>
      <p>Layar besar TV/monitor di ruang tunggu — update real-time via SSE, tanpa login</p>
    </div>
    <div class="route-badge">GET /public/antrean/display.php</div>
  </div>

  <div class="screens-row">

    <!-- Main TV Display -->
    <div class="device full">
      <div class="device-label">Layout TV / Monitor Besar (Landscape)</div>
      <!-- Header bar -->
      <div style="display:flex; align-items:center; padding: 8px 14px; border-bottom: 2px solid #1a1a1a; background: #1a1a1a; color:#fff;">
        <div style="font-size:1rem; font-weight:900; letter-spacing:2px; flex:1;">✦ BARDIR — DISPLAY ANTRIAN</div>
        <div style="font-size:0.65rem; font-family:'Courier New',monospace; border: 1px solid #555; padding: 3px 10px; border-radius:2px; letter-spacing:1px;">09:41:32 WIB</div>
        <div style="margin-left:10px; font-size:0.6rem; color:#aaa; border:1px solid #444; padding:3px 8px; border-radius:10px;">⬤ LIVE</div>
      </div>
      <!-- Content Grid -->
      <div style="display:grid; grid-template-columns: 1fr 2fr 1fr; gap:0; min-height: 240px;">

        <!-- Left: Now Serving -->
        <div style="border-right: 1px solid #e0e0e0; padding: 14px; background:#fafafa;">
          <div style="font-size:0.6rem; font-weight:bold; text-transform:uppercase; letter-spacing:1px; color:#888; margin-bottom:8px;">▶ SEDANG DILAYANI</div>
          <div style="border: 3px solid #1a1a1a; border-radius:4px; text-align:center; padding: 12px 8px; margin-bottom:8px; background:#fff;">
            <div style="font-size:0.55rem; color:#888; letter-spacing:1px; margin-bottom:4px;">NOMOR ANTRIAN</div>
            <div style="font-size:3.5rem; font-weight:900; letter-spacing:3px; line-height:1;">A-01</div>
            <hr style="border-color:#eee; margin:8px 0;">
            <div style="font-size:0.6rem; font-weight:bold;">Andi Santoso</div>
            <div style="font-size:0.55rem; color:#888;">Haircut · Barber A</div>
            <div class="wf-progress-wrap" style="margin-top:8px;">
              <div class="wf-progress-fill" style="width:65%;"></div>
            </div>
            <div style="font-size:0.5rem; color:#aaa; margin-top:3px;">Estimasi selesai: 15 menit</div>
          </div>
          <div style="border: 1.5px solid #1a1a1a; border-radius:4px; text-align:center; padding: 10px 8px; background:#fff;">
            <div style="font-size:0.55rem; color:#888; letter-spacing:1px; margin-bottom:4px;">BERIKUTNYA</div>
            <div style="font-size:2rem; font-weight:900; letter-spacing:2px;">A-02</div>
            <div style="font-size:0.55rem; color:#888; margin-top:3px;">Budi W. · Creambath</div>
          </div>
        </div>

        <!-- Center: Queue Board -->
        <div style="border-right: 1px solid #e0e0e0; padding: 14px;">
          <div style="font-size:0.6rem; font-weight:bold; text-transform:uppercase; letter-spacing:1px; color:#888; margin-bottom:8px;">📋 DAFTAR ANTRIAN</div>
          <table class="wf-table" style="width:100%;">
            <thead>
              <tr>
                <th>#</th>
                <th>No. Antrian</th>
                <th>Nama Tamu</th>
                <th>Layanan</th>
                <th>Barber</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td style="font-weight:900; font-size:0.75rem;">A-01</td>
                <td>Andi Santoso</td>
                <td>Haircut</td>
                <td>Barber A</td>
                <td><span class="wf-badge filled">PROSES</span></td>
              </tr>
              <tr>
                <td>2</td>
                <td style="font-weight:900; font-size:0.75rem;">A-02</td>
                <td>Budi Wicaksono</td>
                <td>Creambath</td>
                <td>Barber B</td>
                <td><span class="wf-badge outline-dark">TUNGGU</span></td>
              </tr>
              <tr>
                <td>3</td>
                <td style="font-weight:900; font-size:0.75rem;">A-03</td>
                <td>Catur Eka</td>
                <td>Pijat Kepala</td>
                <td>Barber A</td>
                <td><span class="wf-badge outline-dark">TUNGGU</span></td>
              </tr>
              <tr>
                <td>4</td>
                <td style="font-weight:900; font-size:0.75rem;">A-04</td>
                <td>[Guest]</td>
                <td>Haircut</td>
                <td>Barber C</td>
                <td><span class="wf-badge dash">TERDAFTAR</span></td>
              </tr>
              <tr>
                <td style="color:#ccc;">5</td>
                <td style="color:#ccc;">A-05</td>
                <td style="color:#ccc;">[empty slot]</td>
                <td style="color:#ccc;">—</td>
                <td style="color:#ccc;">—</td>
                <td>—</td>
              </tr>
            </tbody>
          </table>
          <div class="wf-annotation">↻ Server-Sent Events (SSE) refresh otomatis</div>
          <!-- mini chart -->
          <div style="font-size:0.55rem; font-weight:bold; text-transform:uppercase; color:#888; letter-spacing:1px; margin-top:10px;">Trafik Hari Ini</div>
          <div class="wf-chart">
            <div class="wf-bar" style="height:30%;"></div>
            <div class="wf-bar" style="height:60%;"></div>
            <div class="wf-bar" style="height:100%;"></div>
            <div class="wf-bar" style="height:80%;"></div>
            <div class="wf-bar" style="height:45%;"></div>
            <div class="wf-bar" style="height:65%;"></div>
            <div class="wf-bar" style="height:90%;"></div>
            <div class="wf-bar" style="height:70%;"></div>
          </div>
        </div>

        <!-- Right: Barber Status -->
        <div style="padding: 14px; background: #fafafa;">
          <div style="font-size:0.6rem; font-weight:bold; text-transform:uppercase; letter-spacing:1px; color:#888; margin-bottom:8px;">👤 STATUS BARBER</div>
          <div style="display:flex; flex-direction:column; gap:6px; margin-bottom:12px;">
            <div style="border: 2px solid #1a1a1a; border-radius:3px; padding: 7px 9px; background:#fff;">
              <div style="display:flex; justify-content:space-between; align-items:center;">
                <div style="font-size:0.65rem; font-weight:900;">Barber A</div>
                <div class="wf-badge filled">SIBUK</div>
              </div>
              <div style="font-size:0.55rem; color:#888; margin-top:2px;">Melayani: A-01</div>
              <div class="wf-progress-wrap" style="margin-top:4px;"><div class="wf-progress-fill" style="width:65%;"></div></div>
            </div>
            <div style="border: 1px dashed #aaa; border-radius:3px; padding: 7px 9px; background:#fff;">
              <div style="display:flex; justify-content:space-between; align-items:center;">
                <div style="font-size:0.65rem; font-weight:900; color:#555;">Barber B</div>
                <div class="wf-badge dash">SIAP</div>
              </div>
              <div style="font-size:0.55rem; color:#ccc; margin-top:2px;">Menunggu antrian</div>
            </div>
            <div style="border: 1px dashed #aaa; border-radius:3px; padding: 7px 9px; background:#fff;">
              <div style="display:flex; justify-content:space-between; align-items:center;">
                <div style="font-size:0.65rem; font-weight:900; color:#555;">Barber C</div>
                <div class="wf-badge dash">SIAP</div>
              </div>
              <div style="font-size:0.55rem; color:#ccc; margin-top:2px;">Menunggu antrian</div>
            </div>
          </div>

          <!-- Stats -->
          <hr class="wf-divider">
          <div style="font-size:0.55rem; font-weight:bold; text-transform:uppercase; color:#888; letter-spacing:1px; margin-bottom:6px;">STATISTIK HARI INI</div>
          <div style="display:flex; flex-direction:column; gap:4px;">
            <div style="display:flex; justify-content:space-between; font-size:0.6rem; padding:3px 0; border-bottom:1px dashed #eee;">
              <span>Total Selesai</span><strong>12</strong>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:0.6rem; padding:3px 0; border-bottom:1px dashed #eee;">
              <span>Dalam Antrian</span><strong>4</strong>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:0.6rem; padding:3px 0; border-bottom:1px dashed #eee;">
              <span>Rata-rata Waktu</span><strong>28 min</strong>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:0.6rem; padding:3px 0;">
              <span>Revenue Hari Ini</span><strong>Rp [X]</strong>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <div class="flow-section">
    <div class="flow-title">↳ Data Flow — Screen 2</div>
    <div class="flow-row">
      <div class="flow-step">SSE Event Stream</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Browser EventSource</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Update DOM</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Animasi Nomor Baru</div>
    </div>
  </div>
</div>

<!-- ================================================================== -->
<!-- SCREEN 3: DASHBOARD KASIR                                            -->
<!-- ================================================================== -->
<div class="wf-section" id="screen-dashboard">
  <div class="wf-section-header">
    <div class="num">3</div>
    <div class="info">
      <h2>Dashboard Kasir (Admin)</h2>
      <p>Overview operasional harian: revenue, antrian, stok, dan aktivitas barber</p>
    </div>
    <div class="route-badge">GET /index.php (role: kasir/admin)</div>
  </div>

  <div class="screens-row">

    <!-- Full Dashboard Layout -->
    <div class="device full">
      <div class="device-label">Dashboard Utama — Desktop View</div>

      <!-- Topbar -->
      <div class="wf-navbar" style="justify-content:space-between; padding: 8px 14px; border-bottom: 2px solid #1a1a1a;">
        <div style="display:flex; align-items:center; gap:8px;">
          <div class="logo-box">B</div>
          <div>
            <div class="brand" style="font-size:0.8rem;">BARDIR OS</div>
            <div style="font-size:0.5rem; color:#888; letter-spacing:1px;">BARBERSHOP MANAGEMENT</div>
          </div>
        </div>
        <div style="display:flex; gap:6px; font-size:0.65rem;">
          <div class="nav-item active">Dashboard</div>
          <div class="nav-item">Antrian</div>
          <div class="nav-item">Transaksi</div>
          <div class="nav-item">Stok</div>
          <div class="nav-item">Barber</div>
          <div class="nav-item">Pengaturan</div>
        </div>
        <div style="display:flex; align-items:center; gap:8px;">
          <span style="font-size:0.6rem; color:#888; border: 1px solid #eee; padding: 2px 8px; border-radius:2px;">Kasir: Admin</span>
          <div class="avatar">👤</div>
          <button class="wf-btn sm danger">Logout</button>
        </div>
      </div>

      <!-- Layout with sidebar -->
      <div class="wf-with-sidebar">
        <!-- Sidebar Nav -->
        <div class="wf-sidebar">
          <div class="s-item active">📊<br><span style="font-size:0.45rem;">Dashboard</span></div>
          <div class="s-item">🎫<br><span style="font-size:0.45rem;">Antrian</span></div>
          <div class="s-item">💳<br><span style="font-size:0.45rem;">POS</span></div>
          <div class="s-item">📦<br><span style="font-size:0.45rem;">Stok</span></div>
          <div class="s-item">👥<br><span style="font-size:0.45rem;">Barber</span></div>
          <div class="s-item">💰<br><span style="font-size:0.45rem;">Payroll</span></div>
          <div class="s-item" style="margin-top:auto;">⚙<br><span style="font-size:0.45rem;">Setting</span></div>
        </div>

        <!-- Main content -->
        <div class="wf-content">
          <!-- Greeting -->
          <div style="margin-bottom:10px; display:flex; justify-content:space-between; align-items:center;">
            <div>
              <div style="font-size:0.75rem; font-weight:900;">Selamat Pagi, Admin ✦</div>
              <div style="font-size:0.6rem; color:#888;"><?= date('l, d F Y') ?> · Shift Pagi</div>
            </div>
            <div style="display:flex; gap:5px;">
              <button class="wf-btn sm">Export PDF</button>
              <button class="wf-btn sm primary">+ Transaksi</button>
            </div>
          </div>

          <!-- KPI Cards Row -->
          <div class="wf-stats" style="margin-bottom:10px;">
            <div class="wf-stat">
              <div class="lbl">Revenue Hari Ini</div>
              <div class="val" style="font-size:0.9rem;">Rp [X]</div>
              <div style="font-size:0.5rem; color:#888; margin-top:3px;">▲ +12% vs kemarin</div>
            </div>
            <div class="wf-stat">
              <div class="lbl">Transaksi</div>
              <div class="val">12</div>
              <div style="font-size:0.5rem; color:#888; margin-top:3px;">5 pending</div>
            </div>
            <div class="wf-stat">
              <div class="lbl">Antrian Aktif</div>
              <div class="val">4</div>
              <div style="font-size:0.5rem; color:#888; margin-top:3px;">3 barber aktif</div>
            </div>
            <div class="wf-stat">
              <div class="lbl">Stok Kritis</div>
              <div class="val">2</div>
              <div style="font-size:0.5rem; color:#888; margin-top:3px;">⚠ perlu restock</div>
            </div>
            <div class="wf-stat">
              <div class="lbl">Payroll Pending</div>
              <div class="val">3</div>
              <div style="font-size:0.5rem; color:#888; margin-top:3px;">Bulan ini</div>
            </div>
          </div>

          <!-- Main Grid 2-col -->
          <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-bottom:10px;">

            <!-- Recent Transactions -->
            <div class="wf-card">
              <div class="wf-card-title">Transaksi Terbaru</div>
              <table class="wf-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Layanan</th>
                    <th>Barber</th>
                    <th>Nilai</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>#T001</td><td>Haircut</td><td>Barber A</td><td>Rp35K</td>
                    <td><span class="wf-badge filled">LUNAS</span></td>
                  </tr>
                  <tr>
                    <td>#T002</td><td>Creambath</td><td>Barber B</td><td>Rp55K</td>
                    <td><span class="wf-badge filled">LUNAS</span></td>
                  </tr>
                  <tr>
                    <td>#T003</td><td>Pijat</td><td>Barber C</td><td>Rp25K</td>
                    <td><span class="wf-badge outline-dark">PEND.</span></td>
                  </tr>
                  <tr>
                    <td>#T004</td><td>Haircut+</td><td>Barber A</td><td>Rp75K</td>
                    <td><span class="wf-badge outline-dark">PEND.</span></td>
                  </tr>
                </tbody>
              </table>
              <button class="wf-btn sm full" style="margin-top:6px;">Lihat Semua →</button>
            </div>

            <!-- Revenue Chart -->
            <div class="wf-card">
              <div class="wf-card-title">Revenue 7 Hari Terakhir</div>
              <div class="wf-chart" style="height:80px;">
                <div class="wf-bar" style="height:40%;"></div>
                <div class="wf-bar" style="height:70%;"></div>
                <div class="wf-bar" style="height:55%;"></div>
                <div class="wf-bar" style="height:90%;"></div>
                <div class="wf-bar" style="height:65%;"></div>
                <div class="wf-bar" style="height:80%;"></div>
                <div class="wf-bar" style="height:100%;"></div>
              </div>
              <div style="display:flex; justify-content:space-between; font-size:0.5rem; color:#aaa; margin-top:4px; padding: 0 2px;">
                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
              </div>
              <hr class="wf-divider">
              <div style="display:flex; gap:5px; flex-wrap:wrap; margin-top:4px;">
                <div class="wf-img" style="flex:1; min-height:50px; height:50px;" data-label="Pie Chart">
                  <span class="x-mark">✕</span>
                </div>
                <div style="flex:1; font-size:0.55rem;">
                  <div style="margin-bottom:3px;">█ Haircut <span style="color:#888;">45%</span></div>
                  <div style="margin-bottom:3px;">▒ Creambath <span style="color:#888;">30%</span></div>
                  <div>░ Lainnya <span style="color:#888;">25%</span></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Bottom Row 3-col -->
          <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:10px;">

            <!-- Antrian Live -->
            <div class="wf-card">
              <div class="wf-card-title">Antrian Live</div>
              <div style="display:flex; flex-direction:column; gap:4px;">
                <div style="display:flex; align-items:center; gap:5px; font-size:0.6rem; padding:4px 5px; border: 1px solid #1a1a1a; border-radius:2px; background:#f9f9f9;">
                  <strong style="min-width:28px;">A-01</strong>
                  <span style="flex:1;">Andi S.</span>
                  <span class="wf-badge filled">PROSES</span>
                </div>
                <div style="display:flex; align-items:center; gap:5px; font-size:0.6rem; padding:4px 5px; border: 1px dashed #aaa; border-radius:2px;">
                  <strong style="min-width:28px; color:#aaa;">A-02</strong>
                  <span style="flex:1; color:#aaa;">Budi W.</span>
                  <span class="wf-badge">TUNGGU</span>
                </div>
                <div style="display:flex; align-items:center; gap:5px; font-size:0.6rem; padding:4px 5px; border: 1px dashed #aaa; border-radius:2px;">
                  <strong style="min-width:28px; color:#aaa;">A-03</strong>
                  <span style="flex:1; color:#aaa;">Catur E.</span>
                  <span class="wf-badge">TUNGGU</span>
                </div>
              </div>
              <button class="wf-btn sm primary full" style="margin-top:6px;">Panggil Berikutnya</button>
            </div>

            <!-- Stok Alert -->
            <div class="wf-card">
              <div class="wf-card-title">⚠ Stok Kritis</div>
              <div style="display:flex; flex-direction:column; gap:5px;">
                <div style="font-size:0.6rem; padding:5px; border: 1.5px solid #1a1a1a; border-radius:2px; border-style: dashed;">
                  <div style="font-weight:bold;">Pomade Brand X</div>
                  <div class="wf-stock-bar">
                    <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:15%;"></div></div>
                    <div class="wf-stock-label">2 pcs</div>
                  </div>
                </div>
                <div style="font-size:0.6rem; padding:5px; border: 1.5px solid #1a1a1a; border-radius:2px; border-style: dashed;">
                  <div style="font-weight:bold;">Shampo Ketombe</div>
                  <div class="wf-stock-bar">
                    <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:25%;"></div></div>
                    <div class="wf-stock-label">1 btl</div>
                  </div>
                </div>
              </div>
              <button class="wf-btn sm full" style="margin-top:6px;">Kelola Stok →</button>
            </div>

            <!-- Barber Performance -->
            <div class="wf-card">
              <div class="wf-card-title">Performa Barber</div>
              <div style="display:flex; flex-direction:column; gap:4px;">
                <div style="font-size:0.6rem;">
                  <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                    <span style="font-weight:bold;">Barber A</span><span>8 tx · Rp280K</span>
                  </div>
                  <div class="wf-stock-bar">
                    <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:80%;"></div></div>
                  </div>
                </div>
                <div style="font-size:0.6rem;">
                  <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                    <span style="font-weight:bold;">Barber B</span><span>5 tx · Rp175K</span>
                  </div>
                  <div class="wf-stock-bar">
                    <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:50%;"></div></div>
                  </div>
                </div>
                <div style="font-size:0.6rem;">
                  <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                    <span style="font-weight:bold;">Barber C</span><span>3 tx · Rp90K</span>
                  </div>
                  <div class="wf-stock-bar">
                    <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:30%;"></div></div>
                  </div>
                </div>
              </div>
              <button class="wf-btn sm full" style="margin-top:6px;">Detail Payroll →</button>
            </div>

          </div>
        </div><!-- /wf-content -->
      </div><!-- /wf-with-sidebar -->
    </div><!-- /device full -->

  </div>

  <div class="flow-section">
    <div class="flow-title">↳ Data Relations — Screen 3</div>
    <div class="flow-row">
      <div class="flow-step">Login (role check)</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">API /dashboard.php</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Render KPI Cards</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Render Charts</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Render Tables</div>
    </div>
  </div>
</div>

<!-- ================================================================== -->
<!-- SCREEN 4: POS CHECKOUT                                               -->
<!-- ================================================================== -->
<div class="wf-section" id="screen-pos">
  <div class="wf-section-header">
    <div class="num">4</div>
    <div class="info">
      <h2>POS Checkout (Point of Sale)</h2>
      <p>Kasir melakukan checkout: pilih layanan, tambah produk, pilih pembayaran, cetak struk</p>
    </div>
    <div class="route-badge">Embedded /index.php #pos-section</div>
  </div>

  <div class="screens-row">

    <!-- Panel Kiri: Katalog Produk/Layanan -->
    <div class="device wide">
      <div class="device-label">Panel Kiri — Katalog & Pencarian</div>
      <div class="wf-navbar">
        <div class="logo-box">B</div>
        <div class="brand">POS Checkout</div>
        <div class="wf-badge outline-dark">Kasir: Admin</div>
      </div>
      <div style="padding: 10px;">
        <!-- Search -->
        <div class="wf-input-group">
          <input class="wf-input" type="text" placeholder="🔍 Cari layanan atau produk...">
        </div>

        <!-- Category Tabs -->
        <div style="display:flex; gap:4px; margin-bottom:8px; flex-wrap:wrap;">
          <button class="wf-btn sm primary">Semua</button>
          <button class="wf-btn sm">✂ Layanan</button>
          <button class="wf-btn sm">📦 Produk</button>
          <button class="wf-btn sm">🎁 Promo</button>
        </div>

        <!-- Service list -->
        <div class="wf-card-title">LAYANAN</div>
        <div style="display:flex; flex-direction:column; gap:4px; margin-bottom:10px;">
          <div class="wf-pos-item">
            <div class="img-sq">✂</div>
            <div class="name">Haircut Standard</div>
            <div class="price">Rp35K</div>
            <button class="wf-btn sm primary">+</button>
          </div>
          <div class="wf-pos-item">
            <div class="img-sq">✂</div>
            <div class="name">Haircut Premium</div>
            <div class="price">Rp75K</div>
            <button class="wf-btn sm primary">+</button>
          </div>
          <div class="wf-pos-item">
            <div class="img-sq">💆</div>
            <div class="name">Creambath</div>
            <div class="price">Rp45K</div>
            <button class="wf-btn sm primary">+</button>
          </div>
          <div class="wf-pos-item">
            <div class="img-sq">🪒</div>
            <div class="name">Cukur Jenggot</div>
            <div class="price">Rp25K</div>
            <button class="wf-btn sm primary">+</button>
          </div>
        </div>

        <!-- Product list -->
        <div class="wf-card-title">PRODUK (Add-on)</div>
        <div style="display:flex; flex-direction:column; gap:4px;">
          <div class="wf-pos-item">
            <div class="img-sq">📦</div>
            <div class="name">Pomade Deluxe</div>
            <div class="price">Rp85K</div>
            <button class="wf-btn sm primary">+</button>
          </div>
          <div class="wf-pos-item">
            <div class="img-sq">📦</div>
            <div class="name">Shampoo Anti Ketombe</div>
            <div class="price">Rp55K</div>
            <button class="wf-btn sm primary">+</button>
          </div>
          <div class="wf-pos-item">
            <div class="img-sq">📦</div>
            <div class="name">Hair Spray</div>
            <div class="price">Rp35K</div>
            <button class="wf-btn sm primary">+</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Panel Kanan: Cart & Pembayaran -->
    <div class="device wide">
      <div class="device-label">Panel Kanan — Cart & Pembayaran</div>
      <!-- Customer Info -->
      <div style="padding: 10px; border-bottom: 1px solid #eee;">
        <div class="wf-card-title">INFO PELANGGAN</div>
        <div style="display:flex; gap:6px;">
          <div style="flex:1;">
            <span class="wf-label">No. Antrian</span>
            <input class="wf-input" type="text" value="A-01" readonly>
          </div>
          <div style="flex:1;">
            <span class="wf-label">Barber</span>
            <input class="wf-input" type="text" value="Barber A" readonly>
          </div>
        </div>
        <div style="margin-top:5px;">
          <span class="wf-label">Nama Pelanggan</span>
          <input class="wf-input" type="text" value="Andi Santoso" readonly>
        </div>
      </div>

      <!-- Cart Items -->
      <div style="padding: 10px; border-bottom: 1px solid #eee;">
        <div class="wf-card-title">ITEM PESANAN</div>
        <div style="display:flex; flex-direction:column; gap:3px;">
          <div class="wf-pos-item">
            <div class="img-sq">✂</div>
            <div class="name">Haircut Standard</div>
            <div class="qty-ctrl">
              <div class="qty-btn">−</div>
              <div class="qty-num">1</div>
              <div class="qty-btn">+</div>
            </div>
            <div class="price" style="min-width:40px; text-align:right;">Rp35K</div>
            <button class="wf-btn sm danger">✕</button>
          </div>
          <div class="wf-pos-item">
            <div class="img-sq">📦</div>
            <div class="name">Pomade Deluxe</div>
            <div class="qty-ctrl">
              <div class="qty-btn">−</div>
              <div class="qty-num">1</div>
              <div class="qty-btn">+</div>
            </div>
            <div class="price" style="min-width:40px; text-align:right;">Rp85K</div>
            <button class="wf-btn sm danger">✕</button>
          </div>
          <!-- Empty slot -->
          <div style="padding: 6px; border: 1px dashed #e0e0e0; border-radius:2px; font-size:0.55rem; color:#ccc; text-align:center;">
            + Tambah item dari katalog
          </div>
        </div>
      </div>

      <!-- Summary -->
      <div style="padding: 10px; border-bottom: 1px solid #eee;">
        <div class="wf-card-title">RINGKASAN PEMBAYARAN</div>
        <div style="display:flex; flex-direction:column; gap:3px; font-size:0.65rem;">
          <div style="display:flex; justify-content:space-between; padding: 2px 0;">
            <span>Subtotal Layanan</span><span>Rp 35.000</span>
          </div>
          <div style="display:flex; justify-content:space-between; padding: 2px 0;">
            <span>Subtotal Produk</span><span>Rp 85.000</span>
          </div>
          <div style="display:flex; justify-content:space-between; padding: 2px 0; color:#888;">
            <span>Diskon</span><span>− Rp 0</span>
          </div>
          <hr class="wf-divider">
          <div style="display:flex; justify-content:space-between; padding: 3px 0; font-weight:900; font-size:0.75rem; border-top: 2px solid #1a1a1a;">
            <span>TOTAL</span><span>Rp 120.000</span>
          </div>
        </div>
        <!-- Discount input -->
        <div class="wf-input-group" style="margin-top:6px;">
          <span class="wf-label">Kode Diskon / Voucher</span>
          <div style="display:flex; gap:4px;">
            <input class="wf-input" type="text" placeholder="Masukkan kode..." style="flex:1;">
            <button class="wf-btn sm">Pakai</button>
          </div>
        </div>
      </div>

      <!-- Payment Method -->
      <div style="padding: 10px;">
        <div class="wf-card-title">METODE PEMBAYARAN</div>
        <div style="display:flex; gap:5px; margin-bottom:8px; flex-wrap:wrap;">
          <button class="wf-btn primary" style="flex:1; font-size:0.65rem; padding:6px;">💵 TUNAI</button>
          <button class="wf-btn" style="flex:1; font-size:0.65rem; padding:6px;">📱 QRIS</button>
          <button class="wf-btn" style="flex:1; font-size:0.65rem; padding:6px;">💳 TRANSFER</button>
        </div>
        <!-- Cash input (visible when TUNAI selected) -->
        <div class="wf-input-group">
          <span class="wf-label">Jumlah Uang Diterima</span>
          <input class="wf-input" type="text" placeholder="Rp 150.000">
        </div>
        <div style="display:flex; justify-content:space-between; font-size:0.65rem; padding: 4px 0; margin-bottom:6px;">
          <span>Kembalian</span>
          <strong>Rp 30.000</strong>
        </div>
        <button class="wf-btn primary full" style="font-size:0.8rem; padding: 10px; letter-spacing:2px;">
          ✓ PROSES PEMBAYARAN
        </button>
        <button class="wf-btn full" style="margin-top:5px; font-size:0.65rem;">🖨 Cetak Struk</button>
        <div class="wf-annotation">→ Stok otomatis berkurang saat transaksi selesai</div>
      </div>
    </div>

    <!-- Struk Preview -->
    <div class="device">
      <div class="device-label">Preview Struk Pembayaran</div>
      <div style="padding:12px; font-family:'Courier New',monospace;">
        <div style="text-align:center; border-bottom: 1px dashed #aaa; padding-bottom:8px; margin-bottom:8px;">
          <div style="font-size:0.9rem; font-weight:900; letter-spacing:3px;">BARDIR</div>
          <div style="font-size:0.55rem; color:#888;">Jl. [Alamat Barbershop]</div>
          <div style="font-size:0.55rem; color:#888;">Telp: [No. Telp]</div>
        </div>
        <div style="font-size:0.6rem; margin-bottom:6px;">
          <div>No: #TRX-<?= date('ymd') ?>-001</div>
          <div>Kasir: Admin</div>
          <div>Barber: Barber A</div>
          <div>Tgl: <?= date('d/m/Y H:i') ?></div>
        </div>
        <div style="border-top: 1px dashed #aaa; border-bottom: 1px dashed #aaa; padding: 6px 0; margin-bottom:6px; font-size:0.6rem;">
          <div style="display:flex; justify-content:space-between;"><span>Haircut Standard x1</span><span>35.000</span></div>
          <div style="display:flex; justify-content:space-between;"><span>Pomade Deluxe x1</span><span>85.000</span></div>
        </div>
        <div style="font-size:0.6rem;">
          <div style="display:flex; justify-content:space-between; border-bottom: 1px dashed #aaa; padding:3px 0;"><span>SUBTOTAL</span><span>120.000</span></div>
          <div style="display:flex; justify-content:space-between; border-bottom: 1px dashed #aaa; padding:3px 0;"><span>DISKON</span><span>0</span></div>
          <div style="display:flex; justify-content:space-between; font-weight:900; padding:4px 0; font-size:0.7rem;"><span>TOTAL</span><span>120.000</span></div>
          <div style="display:flex; justify-content:space-between; padding:2px 0;"><span>TUNAI</span><span>150.000</span></div>
          <div style="display:flex; justify-content:space-between; border-top: 1px dashed #aaa; margin-top:4px; padding-top:4px; font-weight:bold;"><span>KEMBALIAN</span><span>30.000</span></div>
        </div>
        <div style="text-align:center; margin-top:10px; padding-top:8px; border-top: 1px dashed #aaa; font-size:0.55rem; color:#888;">
          Terima kasih telah berkunjung!<br>
          ✦ BARDIR Barbershop ✦
        </div>
        <!-- QR placeholder -->
        <div class="wf-img" style="width:60px; height:60px; margin: 8px auto 0;" data-label="QR">
          <span style="font-size:1.5rem; color:#ccc;">▦</span>
        </div>
      </div>
    </div>

  </div>

  <div class="flow-section">
    <div class="flow-title">↳ User Flow — Screen 4</div>
    <div class="flow-row">
      <div class="flow-step">Pilih Antrian</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Tambah Item ke Cart</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Pilih Metode Bayar</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Konfirmasi Bayar</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Stok Berkurang (auto)</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Cetak Struk</div>
    </div>
  </div>
</div>

<!-- ================================================================== -->
<!-- SCREEN 5: STOK LOG                                                   -->
<!-- ================================================================== -->
<div class="wf-section" id="screen-stok">
  <div class="wf-section-header">
    <div class="num">5</div>
    <div class="info">
      <h2>Stok Log (Manajemen Inventaris)</h2>
      <p>Tracking stok produk: masuk, keluar, restock, level kritis, dan riwayat mutasi</p>
    </div>
    <div class="route-badge">GET /api/stock.php</div>
  </div>

  <div class="screens-row">

    <!-- Main Stock Page -->
    <div class="device full">
      <div class="device-label">Halaman Stok — Desktop View</div>

      <!-- Topbar -->
      <div class="wf-navbar" style="justify-content:space-between; padding: 8px 14px; border-bottom: 2px solid #1a1a1a;">
        <div style="display:flex; align-items:center; gap:8px;">
          <div class="logo-box">B</div>
          <div class="brand">BARDIR OS</div>
        </div>
        <div style="display:flex; gap:6px; font-size:0.65rem;">
          <div class="nav-item">Dashboard</div>
          <div class="nav-item">Antrian</div>
          <div class="nav-item">Transaksi</div>
          <div class="nav-item active">Stok</div>
          <div class="nav-item">Barber</div>
          <div class="nav-item">Pengaturan</div>
        </div>
        <div style="display:flex; gap:5px;">
          <button class="wf-btn sm">Export CSV</button>
          <button class="wf-btn sm primary">+ Tambah Stok</button>
        </div>
      </div>

      <!-- Content -->
      <div style="padding:14px;">

        <!-- Summary Cards -->
        <div class="wf-stats" style="margin-bottom:12px;">
          <div class="wf-stat">
            <div class="lbl">Total Produk</div>
            <div class="val">18</div>
            <div style="font-size:0.5rem; color:#888; margin-top:2px;">6 kategori</div>
          </div>
          <div class="wf-stat">
            <div class="lbl">Stok Normal</div>
            <div class="val">14</div>
            <div style="font-size:0.5rem; color:#888; margin-top:2px;">Aman</div>
          </div>
          <div class="wf-stat">
            <div class="lbl">Stok Menipis</div>
            <div class="val">2</div>
            <div style="font-size:0.5rem; color:#888; margin-top:2px;">Perhatian</div>
          </div>
          <div class="wf-stat">
            <div class="lbl">Stok Kritis</div>
            <div class="val">2</div>
            <div style="font-size:0.5rem; color:#888; margin-top:2px;">⚠ Restock!</div>
          </div>
          <div class="wf-stat">
            <div class="lbl">Nilai Inventaris</div>
            <div class="val" style="font-size:0.8rem;">Rp[X]</div>
            <div style="font-size:0.5rem; color:#888; margin-top:2px;">Total HPP</div>
          </div>
        </div>

        <!-- Main 2-col Grid -->
        <div style="display:grid; grid-template-columns: 1.6fr 1fr; gap:12px;">

          <!-- Left: Stock Table + Filter -->
          <div>
            <!-- Filter Row -->
            <div style="display:flex; gap:6px; margin-bottom:8px; flex-wrap:wrap; align-items:center;">
              <input class="wf-input" type="text" placeholder="🔍 Cari produk..." style="flex:1; min-width:120px;">
              <select class="wf-select" style="width:auto; flex:0 0 auto;">
                <option>Semua Kategori</option>
                <option>Pomade</option>
                <option>Shampoo</option>
                <option>Alat</option>
              </select>
              <select class="wf-select" style="width:auto; flex:0 0 auto;">
                <option>Semua Status</option>
                <option>Kritis</option>
                <option>Menipis</option>
                <option>Normal</option>
              </select>
              <button class="wf-btn sm">Filter</button>
            </div>

            <!-- Stock Table -->
            <table class="wf-table" style="margin-bottom:8px;">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nama Produk</th>
                  <th>Kategori</th>
                  <th>Stok</th>
                  <th>Min. Stok</th>
                  <th>Level</th>
                  <th>Terakhir Update</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td style="font-weight:bold;">Pomade Brand X</td>
                  <td>Pomade</td>
                  <td><strong>2</strong></td>
                  <td>5</td>
                  <td>
                    <div class="wf-stock-bar" style="min-width:60px;">
                      <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:15%;"></div></div>
                      <span class="wf-badge" style="border-color:#888; font-size:0.5rem;">KRITIS</span>
                    </div>
                  </td>
                  <td style="color:#888;"><?= date('d/m/Y') ?></td>
                  <td>
                    <button class="wf-btn sm">Edit</button>
                    <button class="wf-btn sm primary" style="margin-left:2px;">+Stok</button>
                  </td>
                </tr>
                <tr>
                  <td>2</td>
                  <td style="font-weight:bold;">Shampoo Anti Ketombe</td>
                  <td>Shampoo</td>
                  <td><strong>1</strong></td>
                  <td>3</td>
                  <td>
                    <div class="wf-stock-bar" style="min-width:60px;">
                      <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:10%;"></div></div>
                      <span class="wf-badge" style="border-color:#888; font-size:0.5rem;">KRITIS</span>
                    </div>
                  </td>
                  <td style="color:#888;"><?= date('d/m/Y') ?></td>
                  <td>
                    <button class="wf-btn sm">Edit</button>
                    <button class="wf-btn sm primary" style="margin-left:2px;">+Stok</button>
                  </td>
                </tr>
                <tr>
                  <td>3</td>
                  <td style="font-weight:bold;">Hair Spray Pro</td>
                  <td>Styling</td>
                  <td><strong>4</strong></td>
                  <td>5</td>
                  <td>
                    <div class="wf-stock-bar" style="min-width:60px;">
                      <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:40%;"></div></div>
                      <span class="wf-badge dash" style="font-size:0.5rem;">TIPIS</span>
                    </div>
                  </td>
                  <td style="color:#888;"><?= date('d/m/Y') ?></td>
                  <td>
                    <button class="wf-btn sm">Edit</button>
                    <button class="wf-btn sm primary" style="margin-left:2px;">+Stok</button>
                  </td>
                </tr>
                <tr>
                  <td>4</td>
                  <td style="font-weight:bold;">Clipper Oil</td>
                  <td>Alat</td>
                  <td><strong>10</strong></td>
                  <td>5</td>
                  <td>
                    <div class="wf-stock-bar" style="min-width:60px;">
                      <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:90%;"></div></div>
                      <span class="wf-badge outline-dark" style="font-size:0.5rem;">NORMAL</span>
                    </div>
                  </td>
                  <td style="color:#888;"><?= date('d/m/Y') ?></td>
                  <td>
                    <button class="wf-btn sm">Edit</button>
                    <button class="wf-btn sm primary" style="margin-left:2px;">+Stok</button>
                  </td>
                </tr>
                <tr>
                  <td>5</td>
                  <td style="font-weight:bold;">Razor Blade (set)</td>
                  <td>Alat</td>
                  <td><strong>25</strong></td>
                  <td>10</td>
                  <td>
                    <div class="wf-stock-bar" style="min-width:60px;">
                      <div class="wf-stock-bar-inner"><div class="wf-stock-fill" style="width:100%;"></div></div>
                      <span class="wf-badge outline-dark" style="font-size:0.5rem;">NORMAL</span>
                    </div>
                  </td>
                  <td style="color:#888;"><?= date('d/m/Y') ?></td>
                  <td>
                    <button class="wf-btn sm">Edit</button>
                    <button class="wf-btn sm primary" style="margin-left:2px;">+Stok</button>
                  </td>
                </tr>
                <tr>
                  <td style="color:#ccc;">6</td>
                  <td style="color:#ccc;" colspan="6">[...item lainnya...]</td>
                  <td></td>
                </tr>
              </tbody>
            </table>
            <!-- Pagination -->
            <div style="display:flex; gap:3px; align-items:center; font-size:0.6rem; color:#888;">
              <span>Halaman:</span>
              <button class="wf-btn sm primary">1</button>
              <button class="wf-btn sm">2</button>
              <button class="wf-btn sm">3</button>
              <span>dari 4 halaman · 18 total item</span>
            </div>
          </div>

          <!-- Right: Log Mutasi Stok -->
          <div>
            <div class="wf-card">
              <div class="wf-card-title">📋 LOG MUTASI STOK</div>
              <div style="display:flex; gap:4px; margin-bottom:8px;">
                <button class="wf-btn sm primary">Semua</button>
                <button class="wf-btn sm">Masuk</button>
                <button class="wf-btn sm">Keluar</button>
              </div>
              <div style="display:flex; flex-direction:column; gap:4px; font-size:0.6rem; max-height:200px; overflow:hidden;">

                <div style="display:flex; gap:6px; padding:5px 6px; border: 1px solid #eee; border-radius:2px; align-items:flex-start;">
                  <span style="min-width:10px; font-weight:900; color:#555;">↓</span>
                  <div style="flex:1;">
                    <div style="font-weight:bold;">Pomade Brand X</div>
                    <div style="color:#888;">POS Checkout #TRX-001</div>
                    <div style="color:#aaa;"><?= date('d/m/Y H:i') ?></div>
                  </div>
                  <div style="text-align:right;">
                    <div style="font-weight:bold; color:#555;">−1 pcs</div>
                    <div style="color:#aaa;">Sisa: 2</div>
                  </div>
                </div>

                <div style="display:flex; gap:6px; padding:5px 6px; border: 1px solid #eee; border-radius:2px; align-items:flex-start;">
                  <span style="min-width:10px; font-weight:900; color:#555;">↑</span>
                  <div style="flex:1;">
                    <div style="font-weight:bold;">Clipper Oil</div>
                    <div style="color:#888;">Restock Manual · Admin</div>
                    <div style="color:#aaa;"><?= date('d/m/Y') ?> 08:15</div>
                  </div>
                  <div style="text-align:right;">
                    <div style="font-weight:bold; color:#555;">+5 btl</div>
                    <div style="color:#aaa;">Sisa: 10</div>
                  </div>
                </div>

                <div style="display:flex; gap:6px; padding:5px 6px; border: 1px solid #eee; border-radius:2px; align-items:flex-start;">
                  <span style="min-width:10px; font-weight:900; color:#555;">↓</span>
                  <div style="flex:1;">
                    <div style="font-weight:bold;">Shampoo Anti Ketombe</div>
                    <div style="color:#888;">POS Checkout #TRX-002</div>
                    <div style="color:#aaa;"><?= date('d/m/Y') ?> 10:30</div>
                  </div>
                  <div style="text-align:right;">
                    <div style="font-weight:bold; color:#555;">−1 btl</div>
                    <div style="color:#aaa;">Sisa: 1</div>
                  </div>
                </div>

                <div style="display:flex; gap:6px; padding:5px 6px; border: 1px solid #eee; border-radius:2px; align-items:flex-start;">
                  <span style="min-width:10px; font-weight:900; color:#555;">↑</span>
                  <div style="flex:1;">
                    <div style="font-weight:bold;">Razor Blade</div>
                    <div style="color:#888;">Restock · Admin</div>
                    <div style="color:#aaa;"><?= date('d/m/Y') ?> 07:00</div>
                  </div>
                  <div style="text-align:right;">
                    <div style="font-weight:bold; color:#555;">+25 set</div>
                    <div style="color:#aaa;">Sisa: 25</div>
                  </div>
                </div>

                <div style="text-align:center; padding:4px; font-size:0.55rem; color:#ccc; border: 1px dashed #eee; border-radius:2px;">
                  [...riwayat lainnya...]
                </div>
              </div>
              <button class="wf-btn sm full" style="margin-top:6px;">Lihat Semua Log →</button>
            </div>

            <!-- Add Restock Form -->
            <div class="wf-card" style="margin-top:10px;">
              <div class="wf-card-title">+ RESTOCK CEPAT</div>
              <div class="wf-input-group">
                <span class="wf-label">Pilih Produk</span>
                <select class="wf-select">
                  <option>— Pilih produk —</option>
                  <option>Pomade Brand X</option>
                  <option>Shampoo Anti Ketombe</option>
                </select>
              </div>
              <div style="display:flex; gap:5px;">
                <div class="wf-input-group" style="flex:1; margin-bottom:0;">
                  <span class="wf-label">Jumlah</span>
                  <input class="wf-input" type="text" placeholder="0">
                </div>
                <div class="wf-input-group" style="flex:1; margin-bottom:0;">
                  <span class="wf-label">Satuan</span>
                  <select class="wf-select">
                    <option>pcs</option>
                    <option>botol</option>
                    <option>set</option>
                  </select>
                </div>
              </div>
              <div class="wf-input-group" style="margin-top:5px;">
                <span class="wf-label">Catatan (opsional)</span>
                <input class="wf-input" type="text" placeholder="Sumber / supplier...">
              </div>
              <button class="wf-btn primary full" style="margin-top:6px;">SIMPAN RESTOCK →</button>
              <div class="wf-annotation">→ Log mutasi akan otomatis tercatat</div>
            </div>
          </div>

        </div><!-- /grid -->
      </div><!-- /padding -->
    </div><!-- /device full -->

  </div>

  <div class="flow-section">
    <div class="flow-title">↳ Data Flow — Screen 5</div>
    <div class="flow-row">
      <div class="flow-step">Transaksi POS Selesai</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Stok Auto Kurang</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Cek Level Kritis</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Alert Dashboard</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Admin Restock</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Log Mutasi Tercatat</div>
    </div>
  </div>
</div>

<!-- ================================================================== -->
<!-- SCREEN 6: STOK — EDIT MODAL (CRUD: UPDATE)                          -->
<!-- ================================================================== -->
<div class="wf-section" id="screen-stok-edit">
  <div class="wf-section-header">
    <div class="num">6</div>
    <div class="info">
      <h2>Stok Edit — CRUD: Update</h2>
      <p>Kasir/Admin mengedit data produk stok: nama, kategori, stok minimal, dan harga beli</p>
    </div>
    <div class="route-badge">PATCH /api/stock.php?id={id}</div>
  </div>

  <div class="screens-row">

    <!-- State A: Tabel Stok dengan tombol Edit di-highlight -->
    <div class="device wide">
      <div class="device-label">State A: Tabel Stok — Klik Tombol "Edit"</div>
      <div class="wf-navbar">
        <div class="logo-box">B</div>
        <div class="brand">BARDIR OS · Stok</div>
        <div class="wf-badge outline-dark">Kasir: Admin</div>
      </div>
      <div style="padding:10px;">
        <div class="wf-card-title">DAFTAR STOK PRODUK</div>
        <table class="wf-table" style="margin-bottom:8px;">
          <thead>
            <tr><th>#</th><th>Nama Produk</th><th>Kategori</th><th>Stok</th><th>Min.</th><th>Harga Beli</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td><td style="font-weight:bold;">Pomade Brand X</td><td>Pomade</td><td>2</td><td>5</td><td>Rp 40K</td>
              <td>
                <!-- Edit button highlighted dengan border tebal -->
                <button class="wf-btn sm primary" style="border: 2.5px solid #1a1a1a; position:relative;">
                  ✎ Edit
                  <!-- Annotation arrow -->
                  <span style="position:absolute; top:-18px; left:50%; transform:translateX(-50%); font-size:0.5rem; color:#1a1a1a; white-space:nowrap; border: 1px dashed #aaa; padding: 1px 4px; background:#fff;">← Klik ini</span>
                </button>
                <button class="wf-btn sm danger" style="margin-left:2px;">✕ Hapus</button>
              </td>
            </tr>
            <tr>
              <td>2</td><td>Shampoo Anti Ketombe</td><td>Shampoo</td><td>1</td><td>3</td><td>Rp 30K</td>
              <td><button class="wf-btn sm">✎ Edit</button> <button class="wf-btn sm danger">✕</button></td>
            </tr>
            <tr style="color:#ccc;">
              <td>3</td><td colspan="5">[...item lainnya...]</td><td></td>
            </tr>
          </tbody>
        </table>
        <div class="wf-annotation">→ Klik "Edit" pada baris produk untuk membuka modal form edit</div>
      </div>
    </div>

    <!-- State B: Modal Edit Terbuka (overlay) -->
    <div class="device wide">
      <div class="device-label">State B: Modal Edit Produk (overlay aktif)</div>
      <!-- Background dimmed -->
      <div style="position:relative; background: #e8e8e8; min-height: 380px; padding: 10px;">
        <!-- Dimmed background hint -->
        <div style="font-size:0.55rem; color:#aaa; text-align:center; padding: 6px; border: 1px dashed #ccc; border-radius:3px; margin-bottom:8px; background:#f5f5f5;">
          [ Konten halaman di-blur / dimmed saat modal aktif ]
        </div>

        <!-- Modal box -->
        <div style="background:#fff; border: 2px solid #1a1a1a; border-radius:5px; padding: 14px; box-shadow: 4px 4px 0 #1a1a1a; max-width: 320px; margin: 0 auto;">
          <!-- Modal header -->
          <div style="display:flex; justify-content:space-between; align-items:center; border-bottom: 1.5px solid #1a1a1a; padding-bottom: 8px; margin-bottom: 12px;">
            <div>
              <div style="font-size:0.75rem; font-weight:900; letter-spacing:1px;">✎ EDIT PRODUK</div>
              <div style="font-size:0.55rem; color:#888; margin-top:2px;">ID: #STK-001 · Pomade Brand X</div>
            </div>
            <button class="wf-btn sm danger">✕</button>
          </div>

          <!-- Form fields -->
          <div class="wf-input-group">
            <span class="wf-label">Nama Produk</span>
            <input class="wf-input" type="text" value="Pomade Brand X">
          </div>
          <div class="wf-input-group">
            <span class="wf-label">Kategori</span>
            <select class="wf-select">
              <option selected>Pomade</option>
              <option>Shampoo</option>
              <option>Alat</option>
              <option>Styling</option>
            </select>
          </div>
          <div style="display:flex; gap:6px;">
            <div class="wf-input-group" style="flex:1;">
              <span class="wf-label">Stok Saat Ini</span>
              <input class="wf-input" type="text" value="2" style="background:#f5f5f5; color:#aaa;" readonly>
              <span style="font-size:0.5rem; color:#aaa;">(tidak bisa diedit langsung)</span>
            </div>
            <div class="wf-input-group" style="flex:1;">
              <span class="wf-label">Stok Minimal</span>
              <input class="wf-input" type="text" value="5">
            </div>
          </div>
          <div class="wf-input-group">
            <span class="wf-label">Harga Beli (HPP)</span>
            <input class="wf-input" type="text" value="40000">
          </div>
          <div class="wf-input-group">
            <span class="wf-label">Harga Jual</span>
            <input class="wf-input" type="text" value="85000">
          </div>
          <div class="wf-input-group">
            <span class="wf-label">Satuan</span>
            <select class="wf-select">
              <option>pcs</option>
              <option>botol</option>
              <option>set</option>
            </select>
          </div>
          <div class="wf-input-group">
            <span class="wf-label">Catatan</span>
            <input class="wf-input" type="text" placeholder="Catatan tambahan...">
          </div>

          <hr class="wf-divider">
          <!-- Modal actions -->
          <div style="display:flex; gap:6px;">
            <button class="wf-btn" style="flex:1;">Batal</button>
            <button class="wf-btn primary" style="flex:2; text-align:center;">✓ SIMPAN PERUBAHAN</button>
          </div>
          <div class="wf-annotation">→ Validasi: semua field wajib diisi</div>
        </div>
      </div>
    </div>

    <!-- State C: Sukses Update -->
    <div class="device">
      <div class="device-label">State C: Toast Sukses Update</div>
      <div style="padding: 10px;">
        <!-- Toast notification -->
        <div style="border: 2px solid #1a1a1a; border-radius:4px; padding: 10px 12px; background:#fff; margin-bottom:10px; display:flex; gap:8px; align-items:flex-start; box-shadow: 2px 2px 0 #1a1a1a;">
          <div style="width:20px; height:20px; border: 2px solid #1a1a1a; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.6rem; font-weight:900; flex-shrink:0;">✓</div>
          <div>
            <div style="font-size:0.65rem; font-weight:900;">Data Berhasil Diperbarui!</div>
            <div style="font-size:0.55rem; color:#888; margin-top:2px;">Pomade Brand X telah diperbarui</div>
            <div style="font-size:0.5rem; color:#aaa; margin-top:1px;"><?= date('H:i:s') ?> WIB</div>
          </div>
        </div>
        <!-- Updated table row highlight -->
        <div class="wf-card-title">TABEL DIPERBARUI</div>
        <table class="wf-table">
          <thead><tr><th>Nama</th><th>Stok</th><th>Min.</th><th>Harga</th></tr></thead>
          <tbody>
            <tr style="background:#f0f0f0;">
              <td style="font-weight:bold;">Pomade Brand X <span class="wf-badge filled" style="font-size:0.45rem; margin-left:3px;">UPDATED</span></td>
              <td>2</td><td><strong>5</strong></td><td>Rp 85K</td>
            </tr>
            <tr><td style="color:#aaa;">Shampoo...</td><td style="color:#aaa;">1</td><td style="color:#aaa;">3</td><td style="color:#aaa;">Rp 30K</td></tr>
          </tbody>
        </table>
        <div class="wf-annotation">→ Log mutasi otomatis tercatat di Stok Log</div>
      </div>
    </div>

  </div>

  <!-- CRUD label -->
  <div class="flow-section">
    <div class="flow-title">↳ CRUD Flow: UPDATE — Screen 6</div>
    <div class="flow-row">
      <div class="flow-step">Read: Tabel Stok</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Klik "Edit"</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Modal Edit Terbuka</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Ubah Data</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">PATCH /api/stock.php</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Toast Sukses + Tabel Refresh</div>
    </div>
  </div>
</div>

<!-- ================================================================== -->
<!-- SCREEN 7: STOK — DELETE CONFIRM (CRUD: DELETE)                      -->
<!-- ================================================================== -->
<div class="wf-section" id="screen-stok-delete">
  <div class="wf-section-header">
    <div class="num">7</div>
    <div class="info">
      <h2>Stok Delete — CRUD: Delete</h2>
      <p>Konfirmasi penghapusan produk stok dengan dialog peringatan, mencegah hapus tidak sengaja</p>
    </div>
    <div class="route-badge">DELETE /api/stock.php?id={id}</div>
  </div>

  <div class="screens-row">

    <!-- State A: Tabel + tombol Hapus di-highlight -->
    <div class="device wide">
      <div class="device-label">State A: Tabel Stok — Klik Tombol "Hapus"</div>
      <div class="wf-navbar">
        <div class="logo-box">B</div>
        <div class="brand">BARDIR OS · Stok</div>
        <div class="wf-badge outline-dark">Kasir: Admin</div>
      </div>
      <div style="padding:10px;">
        <div class="wf-card-title">DAFTAR STOK PRODUK</div>
        <table class="wf-table" style="margin-bottom:8px;">
          <thead>
            <tr><th>#</th><th>Nama Produk</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td><td style="font-weight:bold;">Pomade Brand X</td><td>Pomade</td><td>2</td>
              <td>
                <button class="wf-btn sm">✎ Edit</button>
                <!-- Hapus button highlighted -->
                <button class="wf-btn sm" style="border: 2.5px solid #1a1a1a; margin-left:2px; font-weight:900; position:relative;">
                  ✕ Hapus
                  <span style="position:absolute; top:-18px; left:50%; transform:translateX(-50%); font-size:0.5rem; color:#1a1a1a; white-space:nowrap; border: 1px dashed #aaa; padding: 1px 4px; background:#fff;">← Klik ini</span>
                </button>
              </td>
            </tr>
            <tr>
              <td>2</td><td>Shampoo Anti Ketombe</td><td>Shampoo</td><td>1</td>
              <td><button class="wf-btn sm">✎ Edit</button> <button class="wf-btn sm">✕ Hapus</button></td>
            </tr>
            <tr style="color:#ccc;"><td>3</td><td colspan="3">[...item lainnya...]</td><td></td></tr>
          </tbody>
        </table>
        <div class="wf-annotation">→ Klik "Hapus" memunculkan dialog konfirmasi sebelum data dihapus</div>
      </div>
    </div>

    <!-- State B: Dialog Konfirmasi Hapus -->
    <div class="device wide">
      <div class="device-label">State B: Dialog Konfirmasi Hapus (Destructive Action)</div>
      <div style="position:relative; background: #e8e8e8; min-height: 340px; padding: 10px;">
        <div style="font-size:0.55rem; color:#aaa; text-align:center; padding: 6px; border: 1px dashed #ccc; border-radius:3px; margin-bottom:8px; background:#f5f5f5;">
          [ Konten halaman di-blur / overlay aktif ]
        </div>

        <!-- Confirmation Dialog -->
        <div style="background:#fff; border: 2.5px solid #1a1a1a; border-radius:5px; padding: 16px; box-shadow: 4px 4px 0 #1a1a1a; max-width: 300px; margin: 0 auto;">
          <!-- Icon Warning -->
          <div style="text-align:center; margin-bottom:12px;">
            <div style="width:44px; height:44px; border: 2.5px solid #1a1a1a; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.3rem; margin: 0 auto; font-weight:900;">!</div>
          </div>

          <!-- Title -->
          <div style="text-align:center; margin-bottom:10px;">
            <div style="font-size:0.8rem; font-weight:900; letter-spacing:0.5px; margin-bottom:4px;">HAPUS PRODUK?</div>
            <div style="font-size:0.6rem; color:#555;">Anda akan menghapus:</div>
            <!-- Product detail box -->
            <div style="border: 1.5px dashed #1a1a1a; border-radius:3px; padding: 6px 10px; margin: 6px auto; background:#f9f9f9;">
              <div style="font-size:0.7rem; font-weight:900;">Pomade Brand X</div>
              <div style="font-size:0.55rem; color:#888; margin-top:2px;">Kategori: Pomade · Stok: 2 pcs</div>
              <div style="font-size:0.55rem; color:#888;">ID: #STK-001</div>
            </div>
          </div>

          <!-- Warning note -->
          <div style="border: 1.5px dashed #aaa; border-radius:3px; padding: 7px 9px; background:#f5f5f5; margin-bottom:12px;">
            <div style="font-size:0.6rem; font-weight:bold; margin-bottom:3px;">⚠ PERINGATAN:</div>
            <div style="font-size:0.55rem; color:#555; line-height:1.4;">
              Tindakan ini <strong>tidak dapat dibatalkan</strong>. Seluruh data stok dan riwayat mutasi produk ini akan dihapus permanen dari sistem.
            </div>
          </div>

          <!-- Checkbox konfirmasi -->
          <div style="display:flex; align-items:flex-start; gap:6px; margin-bottom:12px;">
            <div style="width:13px; height:13px; border: 1.5px solid #1a1a1a; border-radius:2px; flex-shrink:0; margin-top:1px; display:flex; align-items:center; justify-content:center; font-size:0.6rem;"></div>
            <span style="font-size:0.55rem; color:#555; line-height:1.4;">Saya memahami bahwa data ini akan dihapus secara permanen</span>
          </div>

          <!-- Action buttons -->
          <div style="display:flex; gap:6px;">
            <button class="wf-btn" style="flex:1; text-align:center;">✕ Batal</button>
            <button class="wf-btn primary" style="flex:1.5; text-align:center; border-style: dashed; color:#ccc; background:#f0f0f0; border-color:#aaa; cursor:not-allowed;" title="Aktif setelah checkbox dicentang">
              🗑 Hapus
            </button>
          </div>
          <div style="font-size:0.5rem; text-align:center; color:#aaa; margin-top:5px;">Tombol "Hapus" aktif setelah checkbox dicentang</div>
        </div>
      </div>
    </div>

    <!-- State C: Setelah checkbox dicentang + State D: Sukses hapus -->
    <div class="device">
      <div class="device-label">State C & D: Checkbox Aktif → Sukses Hapus</div>
      <div style="padding:10px;">

        <!-- State C mini: Checkbox checked, button aktif -->
        <div style="border: 1.5px solid #1a1a1a; border-radius:4px; padding:8px; margin-bottom:10px; background:#fafafa;">
          <div style="font-size:0.6rem; font-weight:bold; margin-bottom:6px; letter-spacing:0.5px;">STATE C: Checkbox Dicentang</div>
          <div style="display:flex; align-items:center; gap:5px; margin-bottom:6px;">
            <div style="width:13px; height:13px; border: 1.5px solid #1a1a1a; border-radius:2px; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:0.6rem; background:#1a1a1a; color:#fff;">✓</div>
            <span style="font-size:0.55rem; color:#555;">Saya memahami data akan dihapus permanen</span>
          </div>
          <div style="display:flex; gap:4px;">
            <button class="wf-btn sm" style="flex:1; text-align:center;">Batal</button>
            <button class="wf-btn sm primary" style="flex:1.5; text-align:center;">🗑 Hapus</button>
          </div>
        </div>

        <!-- State D: Sukses -->
        <div style="border: 2px solid #1a1a1a; border-radius:4px; padding:10px; background:#fff; box-shadow: 2px 2px 0 #1a1a1a; margin-bottom:8px;">
          <div style="text-align:center; margin-bottom:8px;">
            <div style="width:28px; height:28px; border: 2px solid #1a1a1a; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.8rem; margin: 0 auto 5px; font-weight:900;">✓</div>
            <div style="font-size:0.65rem; font-weight:900;">PRODUK DIHAPUS!</div>
            <div style="font-size:0.55rem; color:#888; margin-top:2px;">Pomade Brand X berhasil dihapus dari sistem</div>
          </div>
          <div style="font-size:0.55rem; color:#aaa; text-align:center; border: 1px dashed #eee; padding: 3px;">
            <?= date('d/m/Y H:i:s') ?> WIB
          </div>
        </div>

        <!-- Updated table -->
        <div class="wf-card-title">TABEL DIPERBARUI</div>
        <table class="wf-table">
          <thead><tr><th>Nama</th><th>Stok</th><th>Status</th></tr></thead>
          <tbody>
            <tr style="background:#f9f9f9; position:relative;">
              <td style="color:#ccc; text-decoration:line-through;">Pomade Brand X</td>
              <td style="color:#ccc;">—</td>
              <td><span class="wf-badge" style="font-size:0.45rem; border-style:dashed;">DELETED</span></td>
            </tr>
            <tr><td>Shampoo Anti Ketombe</td><td>1</td><td><span class="wf-badge dash">KRITIS</span></td></tr>
          </tbody>
        </table>
        <div class="wf-annotation">→ Data hilang dari tabel, log aktivitas tercatat</div>
      </div>
    </div>

  </div>

  <div class="flow-section">
    <div class="flow-title">↳ CRUD Flow: DELETE — Screen 7</div>
    <div class="flow-row">
      <div class="flow-step">Read: Tabel Stok</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Klik "Hapus"</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Dialog Konfirmasi</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Centang Checkbox</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Klik "Hapus" (aktif)</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">DELETE /api/stock.php</div>
      <div class="flow-arrow">→</div>
      <div class="flow-step">Toast Sukses + Baris Hilang</div>
    </div>
  </div>
</div>

<!-- ================================================================== -->
<!-- RANGKUMAN CRUD COVERAGE                                              -->
<!-- ================================================================== -->
<div class="wf-section" id="crud-summary" style="margin-bottom:24px;">
  <div class="wf-section-header" style="background:#444;">
    <div class="num" style="border-color:#ddd;">✦</div>
    <div class="info">
      <h2>Rangkuman CRUD Coverage — Fungsi Utama: Manajemen Stok</h2>
      <p>Seluruh operasi CRUD telah terdokumentasi dalam wireframe Lo-Fi untuk laporan TPDB</p>
    </div>
    <div class="route-badge" style="border-color:#666;">/api/stock.php (REST)</div>
  </div>
  <div style="padding: 16px 20px; background:#fff;">
    <table class="wf-table" style="max-width: 700px;">
      <thead>
        <tr>
          <th style="width:80px;">Operasi</th>
          <th>HTTP Method</th>
          <th>Endpoint</th>
          <th>Screen</th>
          <th>Keterangan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="font-weight:900;">CREATE</td>
          <td>POST</td>
          <td style="font-family:'Courier New',monospace; font-size:0.6rem;">/api/stock.php</td>
          <td>Screen 5 — Form Restock</td>
          <td>Tambah produk baru / restock stok</td>
          <td><span class="wf-badge filled">✓ ADA</span></td>
        </tr>
        <tr>
          <td style="font-weight:900;">READ</td>
          <td>GET</td>
          <td style="font-family:'Courier New',monospace; font-size:0.6rem;">/api/stock.php</td>
          <td>Screen 5 — Tabel Stok + Filter</td>
          <td>Lihat daftar stok, filter, pagination, log mutasi</td>
          <td><span class="wf-badge filled">✓ ADA</span></td>
        </tr>
        <tr>
          <td style="font-weight:900;">UPDATE</td>
          <td>PATCH</td>
          <td style="font-family:'Courier New',monospace; font-size:0.6rem;">/api/stock.php?id=X</td>
          <td>Screen 6 — Modal Edit</td>
          <td>Edit nama, kategori, stok minimal, harga produk</td>
          <td><span class="wf-badge filled">✓ ADA</span></td>
        </tr>
        <tr>
          <td style="font-weight:900;">DELETE</td>
          <td>DELETE</td>
          <td style="font-family:'Courier New',monospace; font-size:0.6rem;">/api/stock.php?id=X</td>
          <td>Screen 7 — Dialog Konfirmasi</td>
          <td>Hapus produk dengan konfirmasi checkbox + warning</td>
          <td><span class="wf-badge filled">✓ ADA</span></td>
        </tr>
      </tbody>
    </table>
    <div style="margin-top:12px; padding: 10px 14px; border: 1.5px dashed #1a1a1a; border-radius:4px; background:#fafafa; max-width:700px;">
      <div style="font-size:0.65rem; font-weight:bold; margin-bottom:4px; letter-spacing:0.5px;">📋 TOTAL FRAME UNTUK FIGMA:</div>
      <div style="font-size:0.6rem; color:#555; line-height:1.8;">
        • <strong>01–03</strong> Booking Guest (Form, Live Status, Sukses) &nbsp;|&nbsp;
        <strong>04–06</strong> Display Antrian (TV Layout) &nbsp;|&nbsp;
        <strong>07–09</strong> Dashboard Kasir (Overview, Chart, Tables)<br>
        • <strong>10–12</strong> POS Checkout (Katalog, Cart, Struk) &nbsp;|&nbsp;
        <strong>13–15</strong> Stok Log (Tabel, Log, Restock) &nbsp;|&nbsp;
        <strong>16–18</strong> Stok Edit CRUD &nbsp;|&nbsp;
        <strong>19–22</strong> Stok Delete CRUD<br>
        • <strong>Total: ~20 frame</strong> · 7 alur utama · CRUD lengkap ✓
      </div>
    </div>
  </div>
</div>

<!-- ============================== FOOTER ============================== -->
<div class="wf-footer">
  ✦ &nbsp; BARDIR BARBERSHOP OS &nbsp; · &nbsp; Lo-Fi Wireframe &nbsp; · &nbsp; TPDB <?= date('Y') ?> &nbsp; · &nbsp; 7 Screens · CRUD Complete &nbsp; ✦
  <br><br>
  <span style="font-size:0.55rem; display:block; margin-top:4px;">
    Screens: Booking Guest · Tiket Antrean · Dashboard Kasir · POS Checkout · Stok Log · <strong>Stok Edit (U) · Stok Delete (D)</strong>
  </span>
  <span style="font-size:0.55rem; display:block; margin-top:3px; color:#ccc;">
    Generated: <?= date('d F Y, H:i') ?> WIB
  </span>
</div>

</body>
</html>

