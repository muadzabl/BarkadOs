<?php
date_default_timezone_set('Asia/Jakarta');
$baseUrl=(isset($_SERVER["HTTPS"])&&$_SERVER["HTTPS"]==="on"?"https":"http")."://".$_SERVER["HTTP_HOST"];
$appRoot=rtrim(str_replace("\\","/",dirname($_SERVER["SCRIPT_NAME"],3)),"/");
$apiBase=$baseUrl.$appRoot;
?><!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BARDIR - Booking Antrian</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800;900&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
<style>
:root{--bg:#080c16;--bg2:#0d1221;--card:#111828;--card2:#161f33;--border:rgba(255,255,255,0.07);--border2:rgba(255,255,255,0.12);--gold:#f5c842;--green:#22c55e;--blue:#3b82f6;--slate:#94a3b8;--slate2:#64748b;--white:#f1f5f9;--radius:18px;}
*{margin:0;padding:0;box-sizing:border-box;}html{scroll-behavior:smooth;}
body{font-family:Inter,sans-serif;background:var(--bg);color:var(--white);min-height:100vh;overflow-x:hidden;}
.bg-orb{position:fixed;pointer-events:none;border-radius:50%;filter:blur(100px);opacity:.12;z-index:0;}
.bg-orb-1{width:500px;height:500px;background:#f5c842;top:-150px;right:-100px;}
.bg-orb-2{width:400px;height:400px;background:#3b82f6;bottom:-100px;left:-100px;}
.header{position:sticky;top:0;z-index:50;background:rgba(8,12,22,0.85);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:14px 24px;display:flex;align-items:center;justify-content:space-between;}
.logo{display:flex;align-items:center;gap:12px;}
.logo-icon{width:44px;height:44px;border-radius:13px;background:linear-gradient(135deg,#f5c842,#ff9800);display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:900;color:#000;box-shadow:0 4px 20px rgba(245,200,66,0.35);}
.logo-text{font-size:20px;font-weight:900;letter-spacing:-0.5px;}
.logo-sub{font-size:10px;color:var(--slate);font-weight:600;letter-spacing:1.5px;text-transform:uppercase;}
.header-right{display:flex;align-items:center;gap:12px;}
.header-clock{font-family:JetBrains Mono,monospace;font-size:14px;font-weight:700;color:var(--gold);background:rgba(245,200,66,0.08);border:1px solid rgba(245,200,66,0.2);padding:6px 12px;border-radius:10px;letter-spacing:1px;}
.live-badge{display:flex;align-items:center;gap:6px;background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.25);border-radius:20px;padding:5px 12px;font-size:11px;font-weight:700;color:var(--green);}
.live-dot{width:7px;height:7px;border-radius:50%;background:var(--green);animation:pdot 1.4s infinite;}
@keyframes pdot{0%,100%{opacity:1;transform:scale(1);}50%{opacity:.4;transform:scale(.7);}}
.container{position:relative;z-index:1;max-width:980px;margin:0 auto;padding:32px 20px 60px;}
.hero{text-align:center;margin-bottom:32px;}
.hero-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(245,200,66,0.1);border:1px solid rgba(245,200,66,0.25);border-radius:20px;padding:6px 16px;font-size:11px;font-weight:700;color:var(--gold);letter-spacing:1px;margin-bottom:16px;}
.hero h1{font-size:clamp(26px,5vw,46px);font-weight:900;line-height:1.1;background:linear-gradient(135deg,#fff,#94a3b8);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:10px;}
.hero h1 span{background:linear-gradient(135deg,#f5c842,#ff9800);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.hero p{color:var(--slate);font-size:15px;max-width:500px;margin:0 auto;}
.stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:28px;}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:18px 20px;text-align:center;transition:transform .2s;}
.stat-card:hover{transform:translateY(-2px);}
.stat-num{font-family:JetBrains Mono,monospace;font-size:32px;font-weight:700;color:var(--gold);line-height:1;text-shadow:0 0 30px rgba(245,200,66,0.3);}
.stat-label{font-size:11px;color:var(--slate);font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-top:5px;}
.main-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;}
@media(max-width:640px){.main-grid{grid-template-columns:1fr;}}
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;}
.card-header{display:flex;align-items:center;gap:10px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border);}
.card-icon{width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,rgba(245,200,66,.15),rgba(255,152,0,.1));border:1px solid rgba(245,200,66,0.2);display:flex;align-items:center;justify-content:center;font-size:16px;}
.card-title{font-size:15px;font-weight:800;color:var(--white);}
.card-sub{font-size:11px;color:var(--slate);margin-top:1px;}
.form-group{margin-bottom:16px;}
label{display:block;font-size:12px;font-weight:700;color:var(--slate2);letter-spacing:.5px;text-transform:uppercase;margin-bottom:8px;}
input[type=text],select{width:100%;padding:12px 14px;background:var(--bg2);border:1.5px solid var(--border2);border-radius:11px;color:var(--white);font-size:14px;font-family:Inter,sans-serif;outline:none;transition:border-color .2s,box-shadow .2s;appearance:none;-webkit-appearance:none;}
input[type=text]:focus,select:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(245,200,66,.12);}
input::placeholder{color:var(--slate2);}
.btn{width:100%;padding:14px;border:none;border-radius:12px;cursor:pointer;font-size:15px;font-weight:800;font-family:Inter,sans-serif;transition:all .25s cubic-bezier(.34,1.56,.64,1);display:flex;align-items:center;justify-content:center;gap:8px;}
.btn-primary{background:linear-gradient(135deg,#f5c842,#ff9800);color:#000;box-shadow:0 4px 20px rgba(245,200,66,0.3);}
.btn-primary:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 30px rgba(245,200,66,0.45);}
.btn-primary:disabled{opacity:.5;cursor:not-allowed;}
.btn-outline{background:transparent;border:1.5px solid var(--border2);color:var(--slate);margin-top:10px;}
.btn-outline:hover{border-color:var(--gold);color:var(--gold);}
.error-msg{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);border-radius:10px;padding:10px 14px;font-size:13px;color:#fca5a5;margin-bottom:14px;display:none;}
.error-msg.show{display:block;}
#ticketView{display:none;}#ticketView.show{display:block;}
.ticket{background:linear-gradient(145deg,var(--card),var(--card2));border:1px solid rgba(245,200,66,0.25);border-radius:var(--radius);overflow:hidden;margin-bottom:20px;box-shadow:0 20px 60px rgba(0,0,0,0.5);}
.ticket-top{background:linear-gradient(135deg,#f5c842,#ff9800);padding:24px;text-align:center;}
.ticket-top-label{font-size:11px;font-weight:800;color:rgba(0,0,0,0.6);letter-spacing:2px;text-transform:uppercase;}
.ticket-number{font-family:JetBrains Mono,monospace;font-size:80px;font-weight:700;color:#000;line-height:1;}
.ticket-name{font-size:18px;font-weight:800;color:#000;margin-top:4px;opacity:.8;}
.ticket-body{padding:20px 24px;}
.ticket-row{display:flex;align-items:center;justify-content:space-between;padding:11px 0;border-bottom:1px dashed var(--border);}
.ticket-row:last-child{border-bottom:none;}
.ticket-row-label{font-size:11px;font-weight:700;color:var(--slate);text-transform:uppercase;letter-spacing:.5px;}
.ticket-row-value{font-size:13px;font-weight:700;color:var(--white);}
.live-status{background:var(--card2);border:1px solid var(--border);border-radius:var(--radius);padding:20px 24px;margin-bottom:20px;}
.live-status-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;}
.live-title{font-size:13px;font-weight:800;color:var(--white);display:flex;align-items:center;gap:8px;}
.live-dot-sm{width:7px;height:7px;border-radius:50%;background:var(--green);animation:pdot 1.4s infinite;}
.update-time{font-size:11px;color:var(--slate);}
.ahead-display{text-align:center;padding:16px 0;}
.ahead-num{font-family:JetBrains Mono,monospace;font-size:56px;font-weight:700;line-height:1;transition:all .4s;}
.ahead-num.safe{color:var(--green);text-shadow:0 0 30px rgba(34,197,94,.3);}
.ahead-num.warn{color:var(--gold);text-shadow:0 0 30px rgba(245,200,66,.3);}
.ahead-num.now{color:#ff9800;animation:pnum 1s infinite;}
@keyframes pnum{0%,100%{opacity:1;}50%{opacity:.5;}}
.ahead-label{font-size:13px;color:var(--slate);margin-top:6px;}
.status-bar{display:flex;gap:10px;margin-top:14px;flex-wrap:wrap;}
.status-pill{display:flex;align-items:center;gap:6px;background:rgba(255,255,255,.04);border:1px solid var(--border);border-radius:20px;padding:6px 12px;font-size:12px;font-weight:600;flex:1;min-width:0;justify-content:center;}
.pill-dot{width:7px;height:7px;border-radius:50%;}.pill-dot.green{background:var(--green);}.pill-dot.gold{background:var(--gold);}
.serving-card{background:rgba(245,200,66,0.06);border:1px solid rgba(245,200,66,0.15);border-radius:12px;padding:14px 16px;margin-top:12px;}
.serving-title{font-size:11px;font-weight:700;color:var(--gold);letter-spacing:.5px;text-transform:uppercase;margin-bottom:8px;}
.serving-item{display:flex;align-items:center;gap:10px;font-size:13px;color:var(--white);margin-top:6px;}
.serving-num{min-width:34px;height:34px;border-radius:9px;background:rgba(245,200,66,0.15);color:var(--gold);font-family:JetBrains Mono,monospace;font-size:13px;font-weight:700;display:flex;align-items:center;justify-content:center;}
#calledOverlay{position:fixed;inset:0;z-index:999;background:rgba(0,0,0,0.9);backdrop-filter:blur(10px);display:none;align-items:center;justify-content:center;}
#calledOverlay.show{display:flex;}
.called-box{background:linear-gradient(145deg,#131d35,#1a2a50);border:2px solid var(--gold);border-radius:28px;padding:44px 52px;text-align:center;box-shadow:0 0 80px rgba(245,200,66,0.4);animation:zIn .5s cubic-bezier(.34,1.56,.64,1);max-width:400px;width:90%;}
@keyframes zIn{from{transform:scale(.4);opacity:0;}to{transform:scale(1);opacity:1;}}
.called-label{font-size:13px;font-weight:700;color:var(--slate);letter-spacing:2px;text-transform:uppercase;margin-bottom:8px;}
.called-num{font-family:JetBrains Mono,monospace;font-size:90px;font-weight:700;color:var(--gold);line-height:1;animation:fl .6s ease 3;}
@keyframes fl{0%,100%{opacity:1;}50%{opacity:.3;}}
.called-name{font-size:24px;font-weight:800;color:var(--white);margin-top:8px;}
.called-sub{font-size:14px;color:var(--slate);margin-top:6px;}
.called-dismiss{margin-top:24px;padding:11px 28px;background:var(--gold);color:#000;border:none;border-radius:10px;font-size:14px;font-weight:800;cursor:pointer;font-family:Inter,sans-serif;transition:transform .2s;}
.called-dismiss:hover{transform:scale(1.05);}
.queue-list-section{margin-top:20px;}
.section-label{font-size:12px;font-weight:700;color:var(--slate);letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;display:flex;align-items:center;gap:8px;}
.queue-scroll{display:flex;flex-direction:column;gap:8px;max-height:320px;overflow-y:auto;scrollbar-width:thin;scrollbar-color:var(--border) transparent;}
.queue-item{display:flex;align-items:center;gap:12px;background:var(--card);border:1px solid var(--border);border-radius:12px;padding:12px 14px;transition:all .3s;}
.queue-item.my-row{border-color:rgba(245,200,66,.35);background:rgba(245,200,66,.05);}
.queue-item.serving-row{border-color:rgba(34,197,94,.25);background:rgba(34,197,94,.04);}
.q-num{min-width:38px;height:38px;border-radius:9px;background:rgba(245,200,66,.1);border:1px solid rgba(245,200,66,.2);color:var(--gold);font-family:JetBrains Mono,monospace;font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.q-num.serving{background:rgba(34,197,94,.1);border-color:rgba(34,197,94,.25);color:var(--green);}
.q-info{flex:1;min-width:0;}.q-name{font-size:13px;font-weight:700;color:var(--white);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.q-svc{font-size:11px;color:var(--slate);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.q-badge{font-size:10px;font-weight:700;padding:3px 8px;border-radius:6px;white-space:nowrap;flex-shrink:0;}
.q-badge.b-serving{background:rgba(34,197,94,.15);color:var(--green);border:1px solid rgba(34,197,94,.25);}
.q-badge.b-waiting{background:rgba(245,200,66,.1);color:var(--gold);border:1px solid rgba(245,200,66,.2);}
.q-badge.b-mine{background:rgba(59,130,246,.15);color:#93c5fd;border:1px solid rgba(59,130,246,.25);}
.page-footer{text-align:center;margin-top:48px;padding-top:24px;border-top:1px solid var(--border);font-size:12px;color:var(--slate2);}
</style></head><body>
<!-- CALLED OVERLAY -->
<div id="calledOverlay">
  <div class="called-box">
    <div class="called-label">&#128483; Giliran Anda!</div>
    <div class="called-num" id="calledNum">#01</div>
    <div class="called-name" id="calledName"></div>
    <div class="called-sub" id="calledSub">Silakan menuju kursi kapster</div>
    <button class="called-dismiss" onclick="dismissCalled()">Mengerti</button>
  </div>
</div>
<header class="header">
  <div class="logo">
    <div class="logo-icon">&#9986;</div>
    <div><div class="logo-text">BARDIR</div><div class="logo-sub">Booking Antrian</div></div>
  </div>
  <div class="header-right">
    <div class="live-badge"><span class="live-dot"></span> LIVE</div>
    <div class="header-clock" id="headerClock">--:--:--</div>
  </div>
</header>
<main class="container">
  <div class="hero">
    <div class="hero-badge">&#9986; BARDIR Barbershop</div>
    <h1>Booking <span>Antrian Online</span></h1>
    <p>Daftar antrian dari sini, pantau posisi Anda secara <strong>real-time</strong> tanpa perlu menunggu lama di depan pintu.</p>
  </div>
  <div class="stats-row">
    <div class="stat-card"><div class="stat-num" id="statWaiting">-</div><div class="stat-label">Menunggu</div></div>
    <div class="stat-card"><div class="stat-num" id="statServing">-</div><div class="stat-label">Dilayani</div></div>
    <div class="stat-card"><div class="stat-num" id="statDone">-</div><div class="stat-label">Selesai Hari Ini</div></div>
  </div>
  <div id="formView">
    <div class="main-grid">
      <div class="card">
        <div class="card-header">
          <div class="card-icon">&#128203;</div>
          <div><div class="card-title">Daftar Antrian</div><div class="card-sub">Isi data, langsung dapat nomor</div></div>
        </div>
        <div class="error-msg" id="errorMsg"></div>
        <form id="bookingForm" onsubmit="submitBooking(event)">
          <div class="form-group">
            <label for="custName">Nama Lengkap *</label>
            <input type="text" id="custName" placeholder="Contoh: Budi Santoso" autocomplete="name" required>
          </div>
          <div class="form-group">
            <label for="serviceSelect">Pilih Layanan</label>
            <select id="serviceSelect"><option value="">- Pilih Layanan (opsional) -</option></select>
          </div>
          <div class="form-group">
            <label for="barberSelect">Pilih Kapster</label>
            <select id="barberSelect"><option value="">- Bebas / Siapa Saja -</option></select>
          </div>
          <button type="submit" class="btn btn-primary" id="submitBtn"><span>&#127903;</span> Ambil Nomor Antrian</button>
        </form>
      </div>
      <div class="card">
        <div class="card-header">
          <div class="card-icon">&#128101;</div>
          <div><div class="card-title">Antrian Saat Ini</div><div class="card-sub">Update otomatis real-time</div></div>
        </div>
        <div class="queue-scroll" id="queuePreview">
          <p style="color:var(--slate);font-size:13px;text-align:center;padding:20px 0;">Memuat antrian...</p>
        </div>
      </div>
    </div>
  </div>
  <div id="ticketView">
    <div class="main-grid">
      <div>
        <div class="ticket">
          <div class="ticket-top">
            <div class="ticket-top-label">&#9986; BARDIR - Nomor Antrian Anda</div>
            <div class="ticket-number" id="tNum">-</div>
            <div class="ticket-name" id="tName">-</div>
          </div>
          <div class="ticket-body">
            <div class="ticket-row"><span class="ticket-row-label">Layanan</span><span class="ticket-row-value" id="tService">-</span></div>
            <div class="ticket-row"><span class="ticket-row-label">Kapster</span><span class="ticket-row-value" id="tBarber">-</span></div>
            <div class="ticket-row"><span class="ticket-row-label">Waktu Daftar</span><span class="ticket-row-value" id="tTime">-</span></div>
          </div>
        </div>
        <button class="btn btn-outline" onclick="newBooking()">&#8592; Booking Lagi</button>
      </div>
      <div>
        <div class="live-status">
          <div class="live-status-header">
            <div class="live-title"><span class="live-dot-sm"></span> Status Antrian Live</div>
            <div class="update-time" id="lastUpdate">-</div>
          </div>
          <div class="ahead-display">
            <div class="ahead-num safe" id="aheadNum">-</div>
            <div class="ahead-label" id="aheadLabel">orang di depan Anda</div>
          </div>
          <div class="status-bar">
            <div class="status-pill"><span class="pill-dot gold"></span><span id="liveStat1">-</span>&nbsp;Menunggu</div>
            <div class="status-pill"><span class="pill-dot green"></span><span id="liveStat2">-</span>&nbsp;Dilayani</div>
          </div>
          <div id="servingNow"></div>
        </div>
        <div class="queue-list-section">
          <div class="section-label">Daftar Antrian Hari Ini</div>
          <div class="queue-scroll" id="queueList"><p style="color:var(--slate);font-size:13px;text-align:center;padding:16px 0;">Memuat...</p></div>
        </div>
      </div>
    </div>
  </div>
</main>
<footer class="page-footer">&#169; 2026 BARDIR Barbershop</footer>
<script>
const API_BASE    = '<?php echo $apiBase; ?>';
const BOOKING_API = API_BASE + '/api/queue-booking.php';
const SSE_URL     = API_BASE + '/api/queue-events.php';

let myQueueId  = null;
let myQueueNum = null;
let evtSource  = null;
let reconnTimer= null;
let lastCallId = 0;
let allBarbers = {};
let calledTimer= null;

// Clock
function updateClock(){
  const n=new Date(),h=String(n.getHours()).padStart(2,'0'),m=String(n.getMinutes()).padStart(2,'0'),s=String(n.getSeconds()).padStart(2,'0');
  document.getElementById('headerClock').textContent=h+':'+m+':'+s;
}
setInterval(updateClock,1000); updateClock();

// Audio
let audioCtx=null;
function ensureAudio(){if(!audioCtx)audioCtx=new(window.AudioContext||window.webkitAudioContext)();if(audioCtx.state==='suspended')audioCtx.resume();}
function playChime(){
  try{
    ensureAudio();
    [{f:880,s:0,d:.3},{f:1100,s:.25,d:.3},{f:880,s:.5,d:.5},{f:660,s:.9,d:.6}].forEach(function(n){
      var o=audioCtx.createOscillator(),g=audioCtx.createGain();
      o.connect(g);g.connect(audioCtx.destination);o.type='sine';
      o.frequency.setValueAtTime(n.f,audioCtx.currentTime+n.s);
      g.gain.setValueAtTime(0.5,audioCtx.currentTime+n.s);
      g.gain.exponentialRampToValueAtTime(0.001,audioCtx.currentTime+n.s+n.d);
      o.start(audioCtx.currentTime+n.s);o.stop(audioCtx.currentTime+n.s+n.d+.05);
    });
  }catch(e){}
}
document.body.addEventListener('click',function(){try{ensureAudio();}catch(e){}});

function esc(s){if(!s)return'';return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}
function fmt(p){return'Rp '+Number(p).toLocaleString('id-ID');}

// Load form data (services + barbers)
async function loadFormData(){
  try{
    var res=await fetch(BOOKING_API),data=await res.json();
    if(!data.success)return;
    var svcs=data.data.services||[],barbs=data.data.barbers||[],stats=data.data.stats||{};
    barbs.forEach(function(b){allBarbers[b.id]=b;});
    var sEl=document.getElementById('serviceSelect');
    sEl.innerHTML='<option value="">- Pilih Layanan (opsional) -</option>';
    svcs.forEach(function(s){var o=document.createElement('option');o.value=s.id;o.textContent=s.name+' - '+fmt(s.price);sEl.appendChild(o);});
    var bEl=document.getElementById('barberSelect');
    bEl.innerHTML='<option value="">- Bebas / Siapa Saja -</option>';
    barbs.forEach(function(b){var o=document.createElement('option');o.value=b.id;o.textContent=b.name;bEl.appendChild(o);});
    updateStats(stats);
  }catch(e){console.warn('loadFormData:',e);}
}

function updateStats(s){
  document.getElementById('statWaiting').textContent=s.waiting??'0';
  document.getElementById('statServing').textContent=s.serving??'0';
  document.getElementById('statDone').textContent=s.done??'0';
}

// Submit booking
async function submitBooking(e){
  e.preventDefault();
  var btn=document.getElementById('submitBtn'),errEl=document.getElementById('errorMsg');
  var custName=document.getElementById('custName').value.trim();
  var serviceId=document.getElementById('serviceSelect').value;
  var barberId=document.getElementById('barberSelect').value;
  errEl.classList.remove('show');
  if(!custName){errEl.textContent='Nama tidak boleh kosong.';errEl.classList.add('show');return;}
  btn.disabled=true;btn.innerHTML='<span>&#9203;</span> Mendaftarkan...';
  try{
    var res=await fetch(BOOKING_API,{method:'POST',headers:{'Content-Type':'application/json'},
      body:JSON.stringify({customer_name:custName,service_id:serviceId||null,barber_id:barberId||null})});
    var result=await res.json();
    if(!result.success){
      errEl.textContent=result.message||'Terjadi kesalahan.';errEl.classList.add('show');
      btn.disabled=false;btn.innerHTML='<span>&#127903;</span> Ambil Nomor Antrian';return;
    }
    var d=result.data;
    myQueueId=d.id;myQueueNum=d.queue_number;
    document.getElementById('tNum').textContent='#'+String(d.queue_number).padStart(2,'0');
    document.getElementById('tName').textContent=d.customer_name;
    document.getElementById('tService').textContent=d.service_note||'Layanan Umum';
    document.getElementById('tBarber').textContent=(barberId&&allBarbers[barberId])?allBarbers[barberId].name:'Bebas / Siapa Saja';
    document.getElementById('tTime').textContent=new Date().toLocaleTimeString('id-ID');
    document.getElementById('formView').style.display='none';
    document.getElementById('ticketView').classList.add('show');
    if(evtSource){evtSource.close();evtSource=null;}
    connectSSE();
    pollStatus();
    btn.disabled=false;btn.innerHTML='<span>&#127903;</span> Ambil Nomor Antrian';
  }catch(err){
    errEl.textContent='Gagal terhubung ke server.';errEl.classList.add('show');
    btn.disabled=false;btn.innerHTML='<span>&#127903;</span> Ambil Nomor Antrian';
  }
}

// Poll my queue status
async function pollStatus(){
  if(!myQueueId)return;
  try{
    var res=await fetch(BOOKING_API+'?action=status&queue_id='+myQueueId);
    var data=await res.json();
    if(data.success)renderMyStatus(data.data);
  }catch(e){}
  setTimeout(pollStatus,4000);
}

function renderMyStatus(d){
  var myQ=d.my_queue,ahead=d.ahead??0,serving=d.serving??[];
  var aNum=document.getElementById('aheadNum'),aLab=document.getElementById('aheadLabel');
  if(myQ.status==='serving'){aNum.textContent='&#9986;';aNum.className='ahead-num now';aLab.textContent='Giliran Anda sekarang!';}
  else if(myQ.status==='done'){aNum.textContent='&#10003;';aNum.className='ahead-num safe';aLab.textContent='Antrian Anda selesai. Terima kasih!';}
  else if(myQ.status==='skipped'){aNum.textContent='!';aNum.className='ahead-num warn';aLab.textContent='Antrian Anda dilewati. Hubungi kasir.';}
  else{
    aNum.textContent=ahead;
    aNum.className='ahead-num '+(ahead===0?'warn':ahead<=2?'warn':'safe');
    aLab.textContent=ahead===0?'Hampir giliran Anda!':'orang di depan Anda';
  }
  document.getElementById('lastUpdate').textContent='Update: '+new Date().toLocaleTimeString('id-ID');
  document.getElementById('liveStat1').textContent=(d.stats&&d.stats.waiting)||ahead+1;
  var sNow=document.getElementById('servingNow');
  if(serving.length>0){
    sNow.innerHTML='<div class="serving-card"><div class="serving-title">&#9986; Sedang Dilayani</div>'+
      serving.map(function(s){return'<div class="serving-item"><div class="serving-num">#'+String(s.queue_number).padStart(2,'0')+'</div><div><strong>'+esc(s.customer_name)+'</strong>'+(s.barber_name?' <span style="color:var(--slate);font-size:12px;">- '+esc(s.barber_name)+'</span>':'')+'</div></div>';}).join('')+'</div>';
  }else{sNow.innerHTML='';}
}

// SSE Connection
function connectSSE(){
  if(evtSource){evtSource.close();evtSource=null;}
  clearTimeout(reconnTimer);
  evtSource=new EventSource(SSE_URL);
  evtSource.addEventListener('queue_update',function(e){
    try{
      var data=JSON.parse(e.data),queue=data.queue||[],stats=data.stats||{};
      updateStats(stats);
      document.getElementById('liveStat1').textContent=stats.waiting??0;
      document.getElementById('liveStat2').textContent=stats.serving??0;
      renderQueueList(queue);
      renderQueuePreview(queue);
    }catch(err){}
  });
  evtSource.addEventListener('queue_called',function(e){
    try{
      var data=JSON.parse(e.data),callId=Number(data.call_event_id);
      if(callId<=lastCallId)return;
      lastCallId=callId;
      if(myQueueNum&&data.queue_number==myQueueNum)showCalledOverlay(data);
    }catch(err){}
  });
  evtSource.addEventListener('close',function(){evtSource.close();reconnTimer=setTimeout(connectSSE,3000);});
  evtSource.addEventListener('error',function(){if(evtSource){evtSource.close();evtSource=null;}reconnTimer=setTimeout(connectSSE,5000);});
}

function connectSSEPreview(){
  if(evtSource){evtSource.close();evtSource=null;}
  evtSource=new EventSource(SSE_URL);
  evtSource.addEventListener('queue_update',function(e){
    try{var data=JSON.parse(e.data);updateStats(data.stats||{});renderQueuePreview(data.queue||[]);}catch(err){}
  });
  evtSource.addEventListener('close',function(){evtSource.close();setTimeout(connectSSEPreview,3000);});
  evtSource.addEventListener('error',function(){if(evtSource){evtSource.close();evtSource=null;}setTimeout(connectSSEPreview,5000);});
}

function renderQueueList(queue){
  var el=document.getElementById('queueList');
  if(!queue||!queue.length){el.innerHTML='<p style="color:var(--slate);font-size:13px;text-align:center;padding:16px 0;">Belum ada antrian hari ini.</p>';return;}
  var html=queue.map(function(q){
    var isMe=q.id==myQueueId,isSrv=q.status==='serving',isDone=q.status==='done'||q.status==='skipped';
    if(isDone&&!isMe)return'';
    var badge=isSrv?'<span class="q-badge b-serving">&#9986; Dilayani</span>':(isMe?'<span class="q-badge b-mine">&#9679; Saya</span>':'<span class="q-badge b-waiting">&#9203;</span>');
    var row=isMe?'queue-item my-row':isSrv?'queue-item serving-row':'queue-item';
    var numCls=isSrv?'q-num serving':'q-num';
    return'<div class="'+row+'"><div class="'+numCls+'">#'+String(q.queue_number).padStart(2,'0')+'</div><div class="q-info"><div class="q-name">'+esc(q.customer_name)+'</div><div class="q-svc">'+esc(q.service_name||'Layanan Umum')+(q.barber_name?' - '+esc(q.barber_name):'')+'</div></div>'+badge+'</div>';
  }).join('');
  el.innerHTML=html||'<p style="color:var(--slate);font-size:13px;text-align:center;padding:16px 0;">Belum ada antrian aktif.</p>';
}

function renderQueuePreview(queue){
  var el=document.getElementById('queuePreview');
  var active=(queue||[]).filter(function(q){return q.status==='waiting'||q.status==='serving';});
  if(!active.length){el.innerHTML='<p style="color:var(--slate);font-size:13px;text-align:center;padding:16px 0;">Antrian kosong, Anda akan jadi yang pertama!</p>';return;}
  el.innerHTML=active.map(function(q){
    var isSrv=q.status==='serving';
    var badge=isSrv?'<span class="q-badge b-serving">&#9986;</span>':'<span class="q-badge b-waiting">&#9203;</span>';
    return'<div class="queue-item'+(isSrv?' serving-row':'')+'"><div class="q-num'+(isSrv?' serving':'')+'">#'+String(q.queue_number).padStart(2,'0')+'</div><div class="q-info"><div class="q-name">'+esc(q.customer_name)+'</div><div class="q-svc">'+esc(q.service_name||'Layanan Umum')+'</div></div>'+badge+'</div>';
  }).join('');
}

function showCalledOverlay(data){
  document.getElementById('calledNum').textContent='#'+String(data.queue_number).padStart(2,'0');
  document.getElementById('calledName').textContent=data.customer_name||'';
  document.getElementById('calledSub').textContent=data.barber_name?'Menuju kapster: '+data.barber_name:'Silakan menuju kursi kapster';
  document.getElementById('calledOverlay').classList.add('show');
  playChime();setTimeout(playChime,1500);
  clearTimeout(calledTimer);calledTimer=setTimeout(function(){document.getElementById('calledOverlay').classList.remove('show');},10000);
}
function dismissCalled(){document.getElementById('calledOverlay').classList.remove('show');clearTimeout(calledTimer);}

function newBooking(){
  myQueueId=null;myQueueNum=null;
  if(evtSource){evtSource.close();evtSource=null;}
  document.getElementById('ticketView').classList.remove('show');
  document.getElementById('formView').style.display='';
  document.getElementById('bookingForm').reset();
  document.getElementById('errorMsg').classList.remove('show');
  connectSSEPreview();
}

// Init
(async function(){
  await loadFormData();
  try{
    var res=await fetch(API_BASE+'/api/queue-public.php'),data=await res.json();
    if(data.success){renderQueuePreview(data.data.queue||[]);updateStats(data.data.stats||{});}
  }catch(e){}
  connectSSEPreview();
})();
</script>
</body>
</html>
