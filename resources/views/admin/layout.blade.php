<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin ADOL — @yield('title','Dashboard')</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=Roboto+Condensed:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Roboto',sans-serif;background:#F0F4FF;color:#0F172A;display:flex;min-height:100vh;}
.sb{width:240px;background:#0D47A1;min-height:100vh;position:fixed;top:0;left:0;z-index:100;display:flex;flex-direction:column;overflow-y:auto;}
.sbb{padding:20px 16px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:10px;}
.sblo{width:38px;height:38px;background:rgba(255,255,255,.15);border-radius:10px;color:white;font-family:'Roboto Condensed',sans-serif;font-size:20px;font-weight:900;display:flex;align-items:center;justify-content:center;}
.sbn{color:white;font-family:'Roboto Condensed',sans-serif;font-size:17px;font-weight:900;}
.sbs{color:rgba(255,255,255,.4);font-size:10px;}
.nav-s{padding:12px 0;flex:1;}
.ns{padding:9px 16px 3px;font-size:10px;font-weight:700;color:rgba(255,255,255,.35);letter-spacing:1px;text-transform:uppercase;}
.na{display:flex;align-items:center;gap:10px;padding:10px 16px;color:rgba(255,255,255,.65);font-size:13px;font-weight:500;text-decoration:none;margin:1px 8px;border-radius:8px;transition:all .2s;}
.na:hover{background:rgba(255,255,255,.1);color:white;}
.na.on{background:rgba(255,255,255,.15);color:white;border-left:3px solid #42A5F5;}
.na i{width:18px;text-align:center;font-size:14px;}
.nb{background:#42A5F5;color:#0D47A1;font-size:10px;font-weight:700;padding:1px 6px;border-radius:6px;margin-left:auto;}
.main{margin-left:240px;flex:1;}
.tb{background:#1565C0;height:58px;display:flex;align-items:center;padding:0 24px;gap:16px;box-shadow:0 2px 12px rgba(13,71,161,.3);position:sticky;top:0;z-index:50;}
.pt{font-family:'Roboto Condensed',sans-serif;font-size:18px;font-weight:900;flex:1;color:white;}
.ua{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:500;color:rgba(255,255,255,.8);}
.av{width:34px;height:34px;background:rgba(255,255,255,.2);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:13px;}
.ct{padding:24px;}
.sr{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;margin-bottom:24px;}
.sc{background:white;border-radius:12px;padding:16px;border-left:4px solid #1565C0;box-shadow:0 2px 8px rgba(21,101,192,.08);}
.sv{font-family:'Roboto Condensed',sans-serif;font-size:24px;font-weight:900;color:#0D47A1;}
.sl{font-size:11px;color:#64748B;font-weight:500;margin-top:3px;}
.card{background:white;border-radius:12px;padding:20px;box-shadow:0 2px 8px rgba(21,101,192,.06);margin-bottom:20px;border:1px solid #DBEAFE;}
.ch{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #EFF6FF;}
.ch h3{font-size:15px;font-weight:700;font-family:'Roboto Condensed',sans-serif;color:#0D47A1;}
.g2{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
table{width:100%;border-collapse:collapse;font-size:13px;}
thead{background:#EFF6FF;}
th{padding:10px 12px;text-align:left;font-weight:700;font-size:11px;color:#1565C0;text-transform:uppercase;letter-spacing:.5px;}
td{padding:10px 12px;border-bottom:1px solid #F1F5F9;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:#F8FAFF;}
.fg2{display:flex;flex-direction:column;gap:5px;margin-bottom:14px;}
.fg2 label{font-size:13px;font-weight:700;color:#374151;}
.fg2 input,.fg2 select,.fg2 textarea{padding:10px 12px;border:1.5px solid #DBEAFE;border-radius:9px;font-size:14px;font-family:'Roboto',sans-serif;outline:none;transition:border-color .2s;}
.fg2 input:focus,.fg2 select:focus,.fg2 textarea:focus{border-color:#1565C0;}
.fgr{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.s2{grid-column:span 2;}
.btn{display:inline-flex;align-items:center;gap:7px;padding:8px 14px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;border:none;font-family:'Roboto',sans-serif;text-decoration:none;transition:all .2s;}
.bp{background:#1565C0;color:white;}.bp:hover{background:#0D47A1;}
.bo{background:#EFF6FF;color:#1565C0;}.bd{background:#FEE2E2;color:#DC2626;}
.bsm{padding:6px 11px;font-size:12px;border-radius:7px;}
.bge{padding:3px 9px;border-radius:7px;font-size:11px;font-weight:700;}
.bi{background:#EFF6FF;color:#1565C0;}.bs{background:#DCFCE7;color:#166534;}.bdc{background:#FEE2E2;color:#DC2626;}.bw{background:#FEF9C3;color:#92400E;}
.aok{background:#DCFCE7;color:#166534;border-left:4px solid #22C55E;padding:12px 16px;border-radius:9px;margin-bottom:16px;font-size:13px;font-weight:600;}
.aer{background:#FEE2E2;color:#991B1B;border-left:4px solid #EF4444;padding:12px 16px;border-radius:9px;margin-bottom:16px;font-size:13px;}
@media(max-width:768px){.sb{transform:translateX(-100%)}.main{margin-left:0}.sr{grid-template-columns:repeat(2,1fr)}.g2{grid-template-columns:1fr}.fgr{grid-template-columns:1fr}.s2{grid-column:span 1}}
</style>
@stack('styles')
</head>
<body>
<aside class="sb">
  <div class="sbb"><div class="sblo">A</div><div><div class="sbn">ADOL Admin</div><div class="sbs">Akses Awal Panel</div></div></div>
  <nav class="nav-s">
    <div class="ns">MENU</div>
    <a href="{{ route('admin.dashboard') }}" class="na {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}"><i class="fas fa-gauge"></i> Dashboard</a>
    <a href="{{ route('admin.fitur.index') }}" class="na {{ request()->routeIs('admin.fitur*') ? 'on' : '' }}"><i class="fas fa-th-large"></i> Fitur / Layanan</a>
    <a href="{{ route('admin.instansi.index') }}" class="na {{ request()->routeIs('admin.instansi*') ? 'on' : '' }}"><i class="fas fa-building"></i> Instansi Resmi</a>
    <a href="{{ route('admin.tentang.index') }}" class="na {{ request()->routeIs('admin.tentang*') ? 'on' : '' }}"><i class="fas fa-info-circle"></i> Tentang Kami</a>
    <a href="{{ route('admin.bantuan.index') }}" class="na {{ request()->routeIs('admin.bantuan*') ? 'on' : '' }}"><i class="fas fa-life-ring"></i> Bantuan</a>
    <a href="{{ route('admin.faq.index') }}" class="na {{ request()->routeIs('admin.faq*') ? 'on' : '' }}"><i class="fas fa-circle-question"></i> FAQ</a>
    <a href="{{ route('admin.ulasan.index') }}" class="na {{ request()->routeIs('admin.ulasan*') ? 'on' : '' }}"><i class="fas fa-star"></i> Ulasan Play Store</a>
    <a href="{{ route('admin.playstore.index') }}" class="na {{ request()->routeIs('admin.playstore*') ? 'on' : '' }}"><i class="fab fa-google-play"></i> Data Play Store</a>
    <a href="{{ route('admin.kontak.index') }}" class="na {{ request()->routeIs('admin.kontak*') ? 'on' : '' }}"><i class="fas fa-envelope"></i> Pesan Masuk
      @php $baru = \DB::table('kontak')->where('status','baru')->count(); @endphp
      @if($baru > 0)<span class="nb">{{ $baru }}</span>@endif
    </a>
    <div class="ns">PENGATURAN</div>
    <a href="{{ route('admin.settings.index') }}" class="na {{ request()->routeIs('admin.settings*') ? 'on' : '' }}"><i class="fas fa-gear"></i> Settings & Background</a>
    <a href="{{ route('home') }}" class="na" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a>
    <a href="{{ route('admin.logout') }}" class="na" style="color:#93C5FD;margin-top:8px;" onclick="return confirm('Keluar dari Admin?')"><i class="fas fa-right-from-bracket"></i> Keluar</a>
  </nav>
</aside>
<div class="main">
  <div class="tb">
    <div class="pt">@yield('title','Dashboard')</div>
    <div class="ua"><div class="av">{{ strtoupper(substr(session('admin_nama','A'),0,1)) }}</div> {{ session('admin_nama','Admin') }}</div>
  </div>
  <div class="ct">
    @if(session('success'))<div class="aok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
    @if(session('error'))<div class="aer"><i class="fas fa-xmark-circle"></i> {{ session('error') }}</div>@endif
    @yield('content')
  </div>
</div>
@stack('scripts')
</body>
</html>
