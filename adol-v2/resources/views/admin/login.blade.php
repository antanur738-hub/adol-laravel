<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin — ADOL</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Inter',sans-serif;background:linear-gradient(135deg,#0D47A1 0%,#1565C0 50%,#1976D2 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
.login-wrap{background:#fff;border-radius:24px;padding:48px 40px;width:100%;max-width:420px;box-shadow:0 24px 64px rgba(0,0,0,.2);}
.login-logo{text-align:center;margin-bottom:32px;}
.logo-icon{width:72px;height:72px;background:linear-gradient(135deg,#1565C0,#1976D2);border-radius:20px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:32px;font-weight:900;margin-bottom:14px;font-family:inherit;}
.login-logo h1{font-size:22px;font-weight:800;color:#0F172A;}
.login-logo p{font-size:13px;color:#64748B;margin-top:4px;}
.form-group{margin-bottom:18px;}
.form-group label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:7px;}
.form-group input{width:100%;padding:12px 16px;border:1.5px solid #E2E8F0;border-radius:12px;font-size:14px;outline:none;transition:border .2s;}
.form-group input:focus{border-color:#1565C0;box-shadow:0 0 0 3px rgba(21,101,192,.1);}
.error-msg{color:#DC2626;font-size:12px;margin-top:5px;}
.btn-login{width:100%;padding:14px;background:linear-gradient(135deg,#1565C0,#1976D2);color:#fff;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;transition:all .2s;margin-top:8px;}
.btn-login:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(21,101,192,.4);}
.login-footer{text-align:center;margin-top:20px;font-size:12px;color:#94a3b8;}
</style>
</head>
<body>
<div class="login-wrap">
  <div class="login-logo">
    <div class="logo-icon">A</div>
    <h1>ADOL Admin</h1>
    <p>Panel pengelola Super App Kota Bengkulu</p>
  </div>
  @if($errors->any())
  <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:12px 16px;margin-bottom:18px;font-size:13px;color:#DC2626;">
    <i class="fas fa-circle-exclamation"></i> {{ $errors->first() }}
  </div>
  @endif
  <form method="POST" action="{{ route('admin.login.submit') }}">
    @csrf
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@adol.bengkulukota.go.id" required autofocus>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-login"><i class="fas fa-right-to-bracket"></i> Masuk ke Panel Admin</button>
  </form>
  <div class="login-footer">© {{ date('Y') }} ADOL — Diskominfo Kota Bengkulu</div>
</div>
</body>
</html>