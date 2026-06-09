<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title','Dashboard') — ADOL Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
:root{--primary:#1565C0;--primary-dark:#0D47A1;--sidebar-w:260px;}
body{font-family:'Inter',sans-serif;background:#F1F5F9;color:#0F172A;font-size:15px;}

/* SIDEBAR */
.sidebar{position:fixed;top:0;left:0;width:var(--sidebar-w);height:100vh;background:var(--primary-dark);overflow-y:auto;z-index:100;display:flex;flex-direction:column;}
.sb-brand{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:12px;}
.sb-logo{width:42px;height:42px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;font-weight:800;}
.sb-brand-text strong{display:block;color:#fff;font-size:17px;font-weight:800;}
.sb-brand-text span{color:rgba(255,255,255,.55);font-size:13px;}
.sb-nav{flex:1;padding:16px 12px;}
.sb-section{font-size:12px;font-weight:700;color:rgba(255,255,255,.35);letter-spacing:1px;text-transform:uppercase;padding:12px 10px 6px;margin-top:8px;}
.sb-item{display:flex;align-items:center;gap:11px;padding:11px 14px;border-radius:10px;color:rgba(255,255,255,.7);text-decoration:none;font-size:15px;font-weight:500;transition:all .2s;margin-bottom:2px;}
.sb-item:hover,.sb-item.active{background:rgba(255,255,255,.12);color:#fff;}
.sb-item i{width:18px;text-align:center;font-size:15px;}
.sb-badge{margin-left:auto;background:#E53935;color:#fff;font-size:11px;font-weight:700;padding:2px 7px;border-radius:20px;}
.sb-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.1);}
.sb-footer a{display:flex;align-items:center;gap:8px;color:rgba(255,255,255,.6);font-size:14px;text-decoration:none;}
.sb-footer a:hover{color:#fff;}

/* TOPBAR */
.topbar{position:fixed;top:0;left:var(--sidebar-w);right:0;height:68px;background:#fff;border-bottom:1px solid #E2E8F0;display:flex;align-items:center;justify-content:space-between;padding:0 28px;z-index:99;}
.tb-title{font-size:19px;font-weight:700;color:#0F172A;}
.tb-right{display:flex;align-items:center;gap:14px;}
.tb-admin{display:flex;align-items:center;gap:10px;}
.tb-av{width:36px;height:36px;background:linear-gradient(135deg,#1565C0,#1976D2);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px;font-weight:700;}
.tb-admin strong{font-size:14px;color:#0F172A;font-weight:600;}
.tb-admin span{font-size:12px;color:#94a3b8;}
.tb-link{display:flex;align-items:center;gap:6px;background:#EFF6FF;color:#1565C0;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;}
.tb-link:hover{background:#DBEAFE;}

/* MAIN */
.main{margin-left:var(--sidebar-w);padding-top:68px;min-height:100vh;}
.main-inner{padding:28px;}

/* CARD */
.card{background:#fff;border-radius:16px;padding:24px;margin-bottom:20px;border:1px solid #E2E8F0;}
.ch{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;}
.ch h3{font-size:17px;font-weight:700;color:#0F172A;display:flex;align-items:center;gap:9px;}

/* ALERT */
.alert{padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:15px;display:flex;align-items:center;gap:10px;}
.alert.success{background:#F0FDF4;border:1px solid #BBF7D0;color:#15803D;}
.alert.error{background:#FEF2F2;border:1px solid #FECACA;color:#DC2626;}

/* TABLE */
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
th{background:#F8FAFC;font-size:14px;font-weight:700;color:#64748B;padding:13px 16px;text-align:left;border-bottom:1px solid #E2E8F0;}
td{padding:14px 16px;font-size:15px;border-bottom:1px solid #F1F5F9;vertical-align:middle;}
tr:hover td{background:#F8FAFC;}

/* FORM */
.fg2{display:flex;flex-direction:column;gap:5px;margin-bottom:14px;}
.fg2 label{font-size:14px;font-weight:600;color:#374151;}
.fg2 input,.fg2 select,.fg2 textarea{padding:11px 14px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:15px;font-family:inherit;outline:none;transition:border .2s;}
.fg2 input:focus,.fg2 select:focus,.fg2 textarea:focus{border-color:#1565C0;}
.fgr{display:grid;grid-template-columns:1fr 1fr;gap:12px;}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;border:none;transition:all .2s;text-decoration:none;}
.btn:hover{opacity:.9;transform:translateY(-1px);}
.bp{background:linear-gradient(135deg,#1565C0,#1976D2);color:#fff;}
.bd{background:#E53935;color:#fff;}
.bo{background:#F1F5F9;color:#374151;border:1.5px solid #E2E8F0;}
.bs{background:#F0FDF4;color:#15803D;border:1.5px solid #BBF7D0;}

/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal{background:#fff;border-radius:20px;padding:28px;width:90%;max-width:560px;max-height:90vh;overflow-y:auto;}
.modal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;}
.modal-head h3{font-size:17px;font-weight:700;}
.modal-close{background:none;border:none;font-size:22px;cursor:pointer;color:#94a3b8;}
</style>
@stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sb-brand">
    <div class="sb-logo">A</div>
    <div class="sb-brand-text"><strong>ADOL Admin</strong><span>Panel Pengelola</span></div>
  </div>
  <nav class="sb-nav">
    <div class="sb-section">Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="sb-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge"></i> Dashboard</a>

    <div class="sb-section">Konten</div>
    <a href="{{ route('admin.fitur.index') }}" class="sb-item {{ request()->routeIs('admin.fitur*') ? 'active' : '' }}"><i class="fas fa-th-large"></i> Fitur Layanan</a>
    <a href="{{ route('admin.tentang.index') }}" class="sb-item {{ request()->routeIs('admin.tentang*') ? 'active' : '' }}"><i class="fas fa-circle-info"></i> Tentang Kami</a>
    <a href="{{ route('admin.faq.index') }}" class="sb-item {{ request()->routeIs('admin.faq*') ? 'active' : '' }}"><i class="fas fa-circle-question"></i> FAQ</a>
    <a href="{{ route('admin.ulasan.index') }}" class="sb-item {{ request()->routeIs('admin.ulasan*') ? 'active' : '' }}"><i class="fas fa-star"></i> Ulasan</a>
    <a href="{{ route('admin.instansi.index') }}" class="sb-item {{ request()->routeIs('admin.instansi*') ? 'active' : '' }}"><i class="fas fa-building"></i> Instansi</a>

    <div class="sb-section">Komunikasi</div>
    @php $kontakBaru = \Illuminate\Support\Facades\DB::table('kontak')->where('status','baru')->count(); @endphp
    <a href="{{ route('admin.kontak.index') }}" class="sb-item {{ request()->routeIs('admin.kontak*') ? 'active' : '' }}">
      <i class="fas fa-envelope"></i> Pesan Masuk
      @if($kontakBaru > 0)<span class="sb-badge">{{ $kontakBaru }}</span>@endif
    </a>

    <div class="sb-section">Konfigurasi</div>
    <a href="{{ route('admin.playstore.index') }}" class="sb-item {{ request()->routeIs('admin.playstore*') ? 'active' : '' }}"><i class="fab fa-google-play"></i> Data Play Store</a>
    <a href="{{ route('admin.media.index') }}" class="sb-item {{ request()->routeIs('admin.media*') ? 'active' : '' }}"><i class="fas fa-images"></i> Media / Foto</a>
    <a href="{{ route('admin.settings.index') }}" class="sb-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}"><i class="fas fa-gear"></i> Pengaturan</a>
  </nav>
  <div class="sb-footer">
    <a href="{{ route('admin.logout') }}"><i class="fas fa-right-from-bracket"></i> Keluar</a>
  </div>
</aside>

<!-- TOPBAR -->
<header class="topbar">
  <div class="tb-title">@yield('title','Dashboard')</div>
  <div class="tb-right">
    <a href="{{ route('home') }}" target="_blank" class="tb-link"><i class="fas fa-arrow-up-right-from-square"></i> Lihat Website</a>
    <div class="tb-admin">
      <div class="tb-av">{{ strtoupper(substr(session('admin_nama','A'),0,1)) }}</div>
      <div><strong>{{ session('admin_nama') }}</strong><span>{{ session('admin_role') }}</span></div>
    </div>
  </div>
</header>

<!-- MAIN -->
<main class="main">
  <div class="main-inner">
    @if(session('success'))
    <div class="alert success"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert error"><i class="fas fa-circle-exclamation"></i> {{ session('error') }}</div>
    @endif
    @yield('content')
  </div>
</main>

<script>
function openModal(id){ document.getElementById(id).classList.add('open'); }
function closeModal(id){ document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(function(m){
  m.addEventListener('click', function(e){ if(e.target===m) m.classList.remove('open'); });
});
</script>
@stack('scripts')
</body>
</html>