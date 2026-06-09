<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login Admin ADOL</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=Roboto+Condensed:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Roboto',sans-serif;background:linear-gradient(135deg,#0D47A1,#1565C0,#1976D2);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
.lc{background:white;border-radius:20px;padding:36px;width:100%;max-width:380px;box-shadow:0 30px 80px rgba(13,71,161,.3);}
.lt{text-align:center;margin-bottom:24px;}
.lo{width:54px;height:54px;background:linear-gradient(135deg,#1565C0,#1976D2);border-radius:14px;font-family:'Roboto Condensed',sans-serif;font-size:26px;font-weight:900;color:white;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;}
.lt h1{font-family:'Roboto Condensed',sans-serif;font-size:22px;font-weight:900;color:#1565C0;}
.lt p{font-size:13px;color:#6B7280;margin-top:4px;}
.fg{margin-bottom:14px;}
.fg label{display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:5px;}
.fg input{width:100%;padding:12px 14px;border:1.5px solid #DBEAFE;border-radius:10px;font-size:14px;font-family:'Roboto',sans-serif;outline:none;}
.fg input:focus{border-color:#1565C0;}
.btn-l{width:100%;background:linear-gradient(135deg,#1565C0,#1976D2);color:white;padding:13px;border-radius:10px;font-size:15px;font-weight:700;border:none;cursor:pointer;font-family:'Roboto',sans-serif;}
.btn-l:hover{background:#0D47A1;}
.err{background:#FEE2E2;color:#DC2626;border-left:4px solid #EF4444;padding:11px;border-radius:8px;font-size:13px;margin-bottom:14px;}
.bk{text-align:center;margin-top:16px;font-size:13px;}
.bk a{color:#1565C0;font-weight:700;text-decoration:none;}
.demo{background:#EFF6FF;border-radius:10px;padding:11px;margin-top:14px;font-size:12px;color:#1565C0;}
</style>
</head>
<body>
<div class="lc">
  <div class="lt">
    <div class="lo">A</div>
    <h1>Admin ADOL</h1>
    <p>Akses Awal — Panel Manajemen</p>
  </div>
  @if($errors->any())
  <div class="err"><i class="fas fa-xmark-circle"></i> {{ $errors->first() }}</div>
  @endif
  @if(session('error'))
  <div class="err"><i class="fas fa-xmark-circle"></i> {{ session('error') }}</div>
  @endif
  <form method="POST" action="{{ route('admin.login.submit') }}">
    @csrf
    <div class="fg"><label>Email</label><input type="email" name="email" placeholder="admin@adol.bengkulukota.go.id" value="{{ old('email') }}" required></div>
    <div class="fg"><label>Password</label><input type="password" name="password" placeholder="••••••••" required></div>
    <button type="submit" class="btn-l"><i class="fas fa-right-to-bracket"></i> Masuk ke Panel</button>
  </form>
  <div class="bk"><a href="{{ route('home') }}">← Kembali ke Website</a></div>
  <div class="demo"><b>Demo:</b> admin@adol.bengkulukota.go.id / password</div>
</div>
</body>
</html>
