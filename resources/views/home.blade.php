<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $settings['site_fullname'] ?? 'ADOL — Akses Awal Super App Kota Bengkulu' }}</title>
<meta name="description" content="ADOL (Akses Awal) adalah Super App resmi Kota Bengkulu. 50+ layanan publik dalam genggaman.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;0,900;1,400&family=Roboto+Condensed:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ============================================================
   ADOL LARAVEL — BLUE THEME
   ============================================================ */
*{box-sizing:border-box;margin:0;padding:0;}
:root{
  --primary:#1565C0;--primary-dark:#0D47A1;--primary-light:#1976D2;
  --accent:#42A5F5;--accent2:#64B5F6;
  --red:#E53935;--white:#fff;--gray50:#F8FAFC;--gray100:#F1F5F9;
  --gray200:#E2E8F0;--gray600:#475569;--gray900:#0F172A;
  --font:'Roboto',sans-serif;--fontc:'Roboto Condensed',sans-serif;
}
html{scroll-behavior:smooth;}
body{font-family:var(--font);color:var(--gray900);background:#fff;overflow-x:hidden;}

/* ---- NAVBAR ---- */
.navbar{position:fixed;top:0;left:0;right:0;z-index:999;background:rgba(13,71,161,0.97);backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.1);transition:all .3s;}
.navbar.scrolled{background:rgba(21,101,192,0.98);box-shadow:0 4px 30px rgba(13,71,161,.4);}
.nav-inner{max-width:1280px;margin:0 auto;padding:0 24px;height:64px;display:flex;align-items:center;gap:20px;}
.nav-brand{display:flex;align-items:center;gap:10px;text-decoration:none;}
.brand-logo{width:40px;height:40px;background:linear-gradient(135deg,#fff 0%,rgba(255,255,255,.85) 100%);border-radius:10px;color:var(--primary);font-family:var(--fontc);font-size:22px;font-weight:900;display:flex;align-items:center;justify-content:center;}
.brand-text{display:flex;flex-direction:column;}
.brand-name{color:#fff;font-family:var(--fontc);font-size:18px;font-weight:900;line-height:1;}
.brand-sub{color:rgba(255,255,255,.6);font-size:10px;font-weight:500;}
.nav-links{display:flex;list-style:none;gap:4px;flex:1;justify-content:center;}
.nav-links a{color:rgba(255,255,255,.8);text-decoration:none;font-size:14px;font-weight:500;padding:7px 13px;border-radius:8px;transition:all .2s;}
.nav-links a:hover{background:rgba(255,255,255,.12);color:#fff;}
.nav-actions{display:flex;align-items:center;gap:10px;}
.btn-nav-dl{display:flex;align-items:center;gap:8px;background:linear-gradient(135deg,var(--accent),var(--accent2));color:var(--primary-dark);padding:9px 18px;border-radius:10px;font-weight:700;font-size:13px;text-decoration:none;transition:all .2s;}
.btn-nav-dl:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(66,165,245,.4);}
.btn-nav-admin{width:38px;height:38px;background:rgba(255,255,255,.12);color:#fff;border-radius:9px;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;transition:all .2s;}
.btn-nav-admin:hover{background:rgba(255,255,255,.2);}
.nav-burger{display:none;background:none;border:none;cursor:pointer;padding:6px;flex-direction:column;gap:5px;}
.nav-burger span{display:block;width:22px;height:2px;background:#fff;border-radius:2px;transition:all .3s;}

/* ---- HERO ---- */
.hero{min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;background:linear-gradient(135deg,var(--primary-dark) 0%,var(--primary) 50%,var(--primary-light) 100%);}
@keyframes heroBg{0%,100%{opacity:.6;}50%{opacity:1;}}
.hero-bg{position:absolute;inset:0;z-index:0;}
.hero-pattern{position:absolute;inset:0;background-image:radial-gradient(circle at 2px 2px,rgba(255,255,255,.06) 1px,transparent 0);background-size:32px 32px;}
.hero-glow{position:absolute;border-radius:50%;filter:blur(80px);}
.hero-glow.g1{width:600px;height:600px;background:radial-gradient(circle,rgba(66,165,245,.3),transparent 70%);top:-100px;right:-100px;}
.hero-glow.g2{width:400px;height:400px;background:radial-gradient(circle,rgba(255,255,255,.08),transparent 70%);bottom:0;left:0;}
.hero-inner{max-width:1280px;margin:0 auto;padding:100px 24px 60px;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;position:relative;z-index:1;}
/* Custom hero background */
.hero.has-bg{background-size:cover!important;background-position:center!important;background-repeat:no-repeat!important;}
.hero.has-bg::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(13,71,161,.88),rgba(21,101,192,.80));z-index:0;}
.hero-eyebrow{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.9);font-size:12px;font-weight:600;padding:6px 14px;border-radius:20px;margin-bottom:20px;letter-spacing:.5px;}
.dot-pulse{width:8px;height:8px;background:#42A5F5;border-radius:50%;animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1);}50%{opacity:.5;transform:scale(1.4);}}
.hero-title{font-family:var(--fontc);color:#fff;margin-bottom:20px;line-height:1.1;}
.ht-app{display:block;font-size:72px;font-weight:900;letter-spacing:-2px;background:linear-gradient(135deg,#fff,var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.ht-tagline{display:block;font-size:28px;font-weight:700;color:rgba(255,255,255,.75);letter-spacing:4px;text-transform:uppercase;margin-bottom:8px;}
.ht-desc{display:block;font-size:32px;font-weight:700;color:#fff;}
.hero-lead{font-size:17px;color:rgba(255,255,255,.8);line-height:1.7;margin-bottom:28px;max-width:500px;}
.hero-lead strong{color:#fff;}
.hero-pills{display:flex;align-items:center;gap:12px;margin-bottom:32px;flex-wrap:wrap;}
.pill{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);border-radius:12px;padding:10px 16px;}
.pill i{color:var(--accent);font-size:14px;}
.pill strong{color:#fff;font-size:15px;}
.pill span{color:rgba(255,255,255,.65);font-size:11px;}
.pill-div{width:1px;height:32px;background:rgba(255,255,255,.15);}
.hero-cta{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:20px;}
.btn-hero-primary{display:flex;align-items:center;gap:12px;background:linear-gradient(135deg,var(--accent),#42A5F5);color:var(--primary-dark);padding:14px 24px;border-radius:14px;text-decoration:none;font-weight:700;transition:all .3s;}
.btn-hero-primary:hover{transform:translateY(-2px);box-shadow:0 12px 30px rgba(66,165,245,.5);}
.btn-hero-primary i{font-size:22px;}
.btn-hero-primary div{display:flex;flex-direction:column;line-height:1.2;}
.btn-hero-primary div span{font-size:11px;font-weight:500;opacity:.8;}
.btn-hero-primary div strong{font-size:16px;}
.btn-hero-outline{display:flex;align-items:center;gap:8px;border:2px solid rgba(255,255,255,.4);color:#fff;padding:14px 22px;border-radius:14px;text-decoration:none;font-weight:600;font-size:14px;transition:all .3s;}
.btn-hero-outline:hover{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.7);}
.hero-official{color:rgba(255,255,255,.6);font-size:13px;display:flex;align-items:center;gap:6px;}
.hero-official i{color:var(--accent);}
.hero-wave{position:absolute;bottom:0;left:0;right:0;}
.hero-wave svg{display:block;}

/* ---- PHONE MOCKUP ---- */
.hero-visual{display:flex;justify-content:center;}
.phone-wrap{position:relative;width:280px;}
.phone-outer{background:linear-gradient(145deg,#1a1a2a,#0d0d1a);border-radius:44px;padding:14px;box-shadow:0 40px 80px rgba(0,0,0,.5),inset 0 0 0 1px rgba(255,255,255,.08);}
.phone-screen{background:#F0F4FF;border-radius:32px;overflow:hidden;height:500px;position:relative;}
.mock-statusbar{display:flex;justify-content:space-between;align-items:center;padding:8px 16px;font-size:11px;color:#1565C0;font-weight:700;background:#fff;}
.mock-statusbar i{font-size:10px;margin-left:4px;}
.mock-header{background:linear-gradient(135deg,#0D47A1,#1565C0);padding:10px 14px;display:flex;justify-content:space-between;align-items:center;}
.mock-airbadge{background:rgba(255,255,255,.15);border-radius:8px;padding:3px 8px;font-size:11px;color:#fff;font-weight:600;}
.ab-good{color:#81C784;margin-left:4px;}
.mock-logo{color:#fff;font-family:var(--fontc);font-size:16px;font-weight:900;}
.mock-hero{background:linear-gradient(135deg,#1565C0,#1976D2);padding:14px;text-align:center;}
.mock-title{color:#fff;font-family:var(--fontc);font-size:14px;font-weight:900;letter-spacing:2px;}
.mock-title span{color:#42A5F5;}
.mock-search{background:#fff;margin:10px;border-radius:10px;padding:9px 12px;display:flex;align-items:center;gap:8px;font-size:12px;color:#94a3b8;box-shadow:0 2px 8px rgba(0,0,0,.06);}
.mock-search i{color:#1565C0;}
.mock-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;padding:0 10px;}
.mock-item{display:flex;flex-direction:column;align-items:center;gap:4px;padding:8px 4px;background:#fff;border-radius:10px;font-size:9px;color:#1565C0;font-weight:700;box-shadow:0 2px 6px rgba(0,0,0,.05);}
.mock-icon{width:28px;height:28px;background:linear-gradient(135deg,#E3F2FD,#BBDEFB);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;}
.mock-nav{display:flex;justify-content:space-around;align-items:center;padding:10px;background:#fff;position:absolute;bottom:0;left:0;right:0;border-top:1px solid #E3F2FD;}
.mn{display:flex;flex-direction:column;align-items:center;gap:2px;font-size:9px;color:#94a3b8;font-weight:600;cursor:pointer;}
.mn.active{color:#1565C0;}
.mn i{font-size:16px;}
.mn-center{width:42px;height:42px;background:linear-gradient(135deg,#1565C0,#1976D2);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;margin-top:-20px;box-shadow:0 4px 12px rgba(21,101,192,.4);}
.phone-glow-ring{position:absolute;top:-10px;left:50%;transform:translateX(-50%);width:260px;height:260px;border-radius:50%;background:radial-gradient(circle,rgba(66,165,245,.2),transparent 70%);pointer-events:none;}
.fc{position:absolute;background:white;border-radius:14px;padding:10px 14px;display:flex;align-items:center;gap:10px;box-shadow:0 8px 30px rgba(0,0,0,.15);font-size:13px;}
.fc i{font-size:20px;color:var(--primary);}
.fc b{display:block;font-weight:700;color:var(--gray900);font-size:14px;}
.fc small{color:var(--gray600);font-size:11px;}
.fc-1{bottom:120px;left:-60px;}
.fc-2{top:80px;right:-50px;}
.fc-3{bottom:200px;right:-55px;}

/* ---- LOGO BAR / INSTANSI ---- */
.logobar{background:#EFF6FF;padding:20px 0;border-bottom:1px solid #DBEAFE;}
.logobar .container{max-width:1280px;margin:0 auto;padding:0 24px;}
.lb-label{font-size:12px;color:#1565C0;font-weight:700;text-align:center;margin-bottom:16px;letter-spacing:.5px;text-transform:uppercase;}
.lb-list{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;}
.lb-item{display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #DBEAFE;border-radius:10px;padding:8px 16px;font-size:13px;font-weight:700;color:#1565C0;cursor:pointer;transition:all .2s;text-decoration:none;}
.lb-item:hover{background:#1565C0;color:#fff;border-color:#1565C0;transform:translateY(-2px);box-shadow:0 4px 12px rgba(21,101,192,.2);}

/* ---- SECTION COMMONS ---- */
.section{padding:80px 0;}
.container{max-width:1280px;margin:0 auto;padding:0 24px;}
.sec-head{text-align:center;margin-bottom:52px;}
.sec-chip{display:inline-flex;align-items:center;background:#EFF6FF;color:#1565C0;font-size:12px;font-weight:700;padding:6px 16px;border-radius:20px;margin-bottom:14px;letter-spacing:.5px;text-transform:uppercase;}
.sec-chip.light{background:rgba(255,255,255,.15);color:rgba(255,255,255,.9);}
.sec-title{font-family:var(--fontc);font-size:40px;font-weight:900;color:var(--gray900);line-height:1.15;margin-bottom:14px;}
.sec-title span{background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.sec-title.white{color:#fff;}
.sec-desc{font-size:16px;color:var(--gray600);max-width:580px;margin:0 auto;line-height:1.7;}
.sec-desc.light{color:rgba(255,255,255,.75);}
.sec-more{text-align:center;margin-top:40px;}

/* ---- FITUR GRID ---- */
.fitur-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
.fitur-card{background:#fff;border-radius:20px;padding:28px 22px;box-shadow:0 2px 12px rgba(0,0,0,.05);border:1px solid var(--gray100);transition:all .3s;position:relative;overflow:hidden;}
.fitur-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(135deg,var(--primary),var(--accent));}
.fitur-card:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(21,101,192,.12);border-color:#DBEAFE;}
.fc-icon{width:52px;height:52px;background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;color:var(--primary);margin-bottom:16px;}
.fitur-card h3{font-size:16px;font-weight:700;margin-bottom:8px;color:var(--gray900);}
.fitur-card p{font-size:13px;color:var(--gray600);line-height:1.6;}
.fc-arr{position:absolute;bottom:16px;right:20px;width:28px;height:28px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;opacity:0;transition:opacity .2s;}
.fitur-card:hover .fc-arr{opacity:1;}
.fitur-card.has-link{cursor:pointer;}

/* ---- STEPS ---- */
.steps-section{background:var(--gray50);}
.steps{display:flex;align-items:center;justify-content:center;gap:0;}
.step{text-align:center;flex:1;max-width:220px;padding:0 16px;}
.step-num{font-family:var(--fontc);font-size:52px;font-weight:900;color:#DBEAFE;line-height:1;margin-bottom:10px;}
.step-icon{width:64px;height:64px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:24px;color:#fff;margin:0 auto 14px;}
.step h3{font-size:18px;font-weight:700;margin-bottom:8px;}
.step p{font-size:14px;color:var(--gray600);line-height:1.6;}
.step-line{width:80px;height:2px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:2px;}

/* ---- TENTANG ---- */
.tentang-section{background:linear-gradient(135deg,var(--primary-dark),var(--primary));position:relative;padding:80px 0;}
.tentang-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:40px;}
.tentang-card{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:18px;padding:28px 22px;transition:all .3s;}
.tentang-card:hover{background:rgba(255,255,255,.14);transform:translateY(-4px);}
.tc-icon{width:48px;height:48px;background:rgba(255,255,255,.15);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#fff;margin-bottom:14px;}
.tentang-card h3{font-size:16px;font-weight:700;color:#fff;margin-bottom:8px;}
.tentang-card p{font-size:13px;color:rgba(255,255,255,.7);line-height:1.6;}
.ps-data-row{background:rgba(0,0,0,.2);border-radius:16px;padding:24px;}
.psd-header{font-size:12px;color:rgba(255,255,255,.55);margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.psd-header i{color:var(--accent2);}
.psd-items{display:flex;gap:30px;flex-wrap:wrap;}
.psd-item{display:flex;flex-direction:column;gap:2px;}
.psd-item strong{font-family:var(--fontc);font-size:28px;font-weight:900;color:#fff;}
.psd-item span{font-size:12px;color:rgba(255,255,255,.6);}
.psd-item small{font-size:10px;color:rgba(255,255,255,.35);}

/* ---- DOWNLOAD ---- */
.dl-section{background:var(--gray50);}
.dl-inner{background:#fff;border-radius:24px;padding:52px;display:grid;grid-template-columns:1fr auto;gap:50px;align-items:center;box-shadow:0 8px 40px rgba(21,101,192,.08);border:1px solid #DBEAFE;}
.dl-text .sec-title{text-align:left;margin-bottom:16px;}
.dl-text p{font-size:16px;color:var(--gray600);margin-bottom:20px;}
.dl-source{display:flex;align-items:center;gap:16px;background:#EFF6FF;border-radius:12px;padding:14px 18px;margin-bottom:28px;flex-wrap:wrap;}
.dl-source i{font-size:20px;color:var(--primary);}
.dl-source strong{display:block;font-size:14px;color:var(--gray900);}
.dl-source span{font-size:12px;color:var(--gray600);}
.dl-sep{color:var(--gray200);}
.dl-free{font-size:12px;color:var(--gray600);margin-top:14px;display:flex;align-items:center;gap:6px;}
.dl-free i{color:var(--primary);}
.qr-box{background:#EFF6FF;border-radius:18px;padding:30px;text-align:center;border:2px dashed #DBEAFE;min-width:180px;}
.qr-box i{font-size:70px;color:var(--primary);margin-bottom:12px;display:block;}
.qr-box p{font-weight:700;color:var(--gray900);margin-bottom:4px;}
.qr-box small{font-size:12px;color:var(--gray600);}
.qr-box code{display:block;margin-top:10px;font-size:11px;color:var(--primary);background:#fff;padding:6px;border-radius:6px;}

/* ---- ULASAN ---- */
.ulasan-section{background:var(--gray50);}
.ulasan-src-badge,.news-src-badge{display:inline-flex;align-items:center;gap:8px;background:#EFF6FF;border:1px solid #DBEAFE;color:#1565C0;font-size:12px;padding:6px 14px;border-radius:8px;margin-top:10px;}
.ulasan-src-badge a,.news-src-badge a{color:var(--primary);font-weight:700;}
.rating-row{display:flex;justify-content:center;margin-bottom:36px;}
.rating-box{text-align:center;background:#fff;border-radius:18px;padding:28px 40px;box-shadow:0 2px 12px rgba(0,0,0,.06);border:1px solid #DBEAFE;}
.rating-num{font-family:var(--fontc);font-size:56px;font-weight:900;color:var(--primary);}
.rating-stars{color:#FFC107;font-size:22px;margin:6px 0;}
.rating-count{display:block;font-size:14px;color:var(--gray600);}
.rating-link{display:inline-flex;align-items:center;gap:6px;color:var(--primary);font-size:13px;font-weight:700;text-decoration:none;margin-top:10px;}
.ulasan-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.ulasan-card{background:#fff;border-radius:18px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,.05);border:1px solid #F1F5F9;transition:all .3s;}
.ulasan-card:hover{transform:translateY(-4px);box-shadow:0 12px 30px rgba(21,101,192,.1);}
.uc-stars{color:#FFC107;font-size:14px;margin-bottom:12px;}
.uc-text{font-size:14px;color:var(--gray600);line-height:1.7;font-style:italic;margin-bottom:16px;}
.uc-author{display:flex;align-items:center;gap:12px;}
.uc-av{width:38px;height:38px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;}
.uc-author strong{display:block;font-size:14px;font-weight:700;}
.uc-author span{font-size:11px;color:var(--gray600);}
.uc-note{margin-top:12px;font-size:11px;color:#94a3b8;padding-top:10px;border-top:1px solid var(--gray100);}

/* ---- FAQ ---- */
.faq-section{background:#fff;}
.faq-wrap{display:grid;grid-template-columns:360px 1fr;gap:60px;align-items:start;}
.faq-filters{display:flex;flex-wrap:wrap;gap:8px;margin-top:16px;}
.ff-btn{padding:7px 16px;border-radius:20px;border:2px solid #DBEAFE;background:#fff;color:var(--primary);font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;}
.ff-btn.active,.ff-btn:hover{background:var(--primary);border-color:var(--primary);color:#fff;}
.faq-item{border:1px solid var(--gray100);border-radius:14px;overflow:hidden;margin-bottom:10px;transition:border-color .2s;}
.faq-item:hover{border-color:#DBEAFE;}
.faq-q{width:100%;background:#fff;border:none;padding:18px 20px;text-align:left;font-size:15px;font-weight:600;color:var(--gray900);cursor:pointer;display:flex;align-items:center;gap:12px;font-family:var(--font);}
.fq-kat{font-size:10px;background:#EFF6FF;color:var(--primary);padding:2px 8px;border-radius:6px;font-weight:700;flex-shrink:0;}
.fq-icon{margin-left:auto;color:var(--primary);font-size:14px;flex-shrink:0;transition:transform .3s;}
.faq-item.open .fq-icon{transform:rotate(45deg);}
.faq-a{display:none;padding:0 20px 18px;font-size:14px;color:var(--gray600);line-height:1.7;}
.faq-item.open .faq-a{display:block;}

/* ---- KONTAK ---- */
.kontak-section{background:var(--gray50);}
.kontak-wrap{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start;}
.ki-list{display:flex;flex-direction:column;gap:14px;margin-top:24px;margin-bottom:28px;}
.ki-item{display:flex;gap:14px;align-items:flex-start;}
.ki-icon{width:42px;height:42px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;flex-shrink:0;}
.ki-item strong{display:block;font-size:13px;font-weight:700;color:var(--gray900);}
.ki-item span{font-size:13px;color:var(--gray600);}
.socials{display:flex;gap:10px;}
.soc-btn{width:42px;height:42px;background:#fff;border:2px solid #DBEAFE;color:var(--primary);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:16px;text-decoration:none;transition:all .2s;}
.soc-btn:hover{background:var(--primary);border-color:var(--primary);color:#fff;}
.kontak-form-wrap{background:#fff;border-radius:20px;padding:36px;box-shadow:0 4px 24px rgba(0,0,0,.06);border:1px solid #DBEAFE;}
.form-success{background:#EFF6FF;border-left:4px solid var(--primary);border-radius:12px;padding:16px;display:flex;gap:14px;align-items:flex-start;margin-bottom:20px;}
.form-success i{color:var(--primary);font-size:22px;margin-top:2px;}
.form-success strong{display:block;font-size:14px;font-weight:700;}
.form-success p{font-size:13px;color:var(--gray600);}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-group{margin-bottom:16px;}
.form-group label{display:block;font-size:13px;font-weight:700;color:var(--gray900);margin-bottom:6px;}
.form-group input,.form-group textarea{width:100%;padding:12px 14px;border:1.5px solid var(--gray200);border-radius:10px;font-size:14px;font-family:var(--font);outline:none;transition:border-color .2s;}
.form-group input:focus,.form-group textarea:focus{border-color:var(--primary);}
.btn-submit{display:flex;align-items:center;gap:8px;background:linear-gradient(135deg,var(--primary),var(--accent));color:#fff;border:none;padding:14px 28px;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;font-family:var(--font);transition:all .2s;}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(21,101,192,.3);}
.btn-outline-blue{display:inline-flex;align-items:center;gap:8px;border:2px solid var(--primary);color:var(--primary);padding:12px 24px;border-radius:12px;text-decoration:none;font-weight:700;font-size:14px;transition:all .2s;}
.btn-outline-blue:hover{background:var(--primary);color:#fff;}

/* ---- FOOTER ---- */
.footer{background:linear-gradient(135deg,var(--primary-dark),var(--primary));}
.footer-inner{padding:56px 0 40px;}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;}
.footer-brand p{font-size:13px;color:rgba(255,255,255,.65);line-height:1.7;margin:14px 0 20px;}
.footer-logo-wrap{display:flex;align-items:center;gap:10px;}
.brand-logo.sm{width:36px;height:36px;font-size:18px;background:rgba(255,255,255,.15);}
.brand-name.sm{font-size:16px;color:#fff;}
.brand-sub.sm{color:rgba(255,255,255,.5);font-size:9px;}
.footer-dl{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;padding:10px 16px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;}
.footer-dl:hover{background:rgba(255,255,255,.2);}
.footer-col h4{font-family:var(--fontc);font-size:14px;font-weight:700;color:#fff;margin-bottom:16px;letter-spacing:.5px;}
.footer-col ul{list-style:none;}
.footer-col ul li{margin-bottom:10px;}
.footer-col ul li a{font-size:13px;color:rgba(255,255,255,.6);text-decoration:none;transition:color .2s;}
.footer-col ul li a:hover{color:#fff;}
.footer-socials{display:flex;flex-direction:column;gap:8px;}
.footer-socials a{display:flex;align-items:center;gap:8px;font-size:13px;color:rgba(255,255,255,.6);text-decoration:none;transition:color .2s;}
.footer-socials a:hover{color:#fff;}
.footer-socials i{width:16px;}
.emergency-btn{display:inline-flex;align-items:center;gap:8px;background:rgba(229,57,53,.8);color:#fff;padding:9px 16px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;margin-top:14px;transition:all .2s;}
.emergency-btn:hover{background:#E53935;}
.footer-bottom{border-top:1px solid rgba(255,255,255,.1);padding:20px 0;text-align:center;}
.footer-bottom p{font-size:12px;color:rgba(255,255,255,.45);margin-bottom:4px;}
.back-top{position:fixed;bottom:28px;right:28px;width:44px;height:44px;background:linear-gradient(135deg,var(--primary),var(--accent));color:#fff;border:none;border-radius:12px;cursor:pointer;font-size:16px;box-shadow:0 4px 16px rgba(21,101,192,.4);transition:all .3s;z-index:500;display:none;}
.back-top.show{display:flex;align-items:center;justify-content:center;}
.back-top:hover{transform:translateY(-3px);}

/* App store badges */
.hero-stores{display:flex;gap:12px;margin-bottom:12px;flex-wrap:wrap;}
.store-badge{display:flex;align-items:center;gap:10px;background:rgba(0,0,0,.6);border:1px solid rgba(255,255,255,.2);color:#fff;padding:10px 18px;border-radius:12px;text-decoration:none;transition:all .2s;}
.store-badge:hover{background:rgba(0,0,0,.8);transform:translateY(-2px);}
.store-badge i{font-size:22px;}
.store-badge div{display:flex;flex-direction:column;line-height:1.2;}
.store-badge div span{font-size:10px;opacity:.7;}
.store-badge div strong{font-size:14px;}

@media(max-width:1024px){
  .hero-inner{grid-template-columns:1fr;text-align:center;}
  .hero-visual{display:none;}
  .fitur-grid{grid-template-columns:repeat(2,1fr);}
  .tentang-grid{grid-template-columns:repeat(2,1fr);}
  .footer-grid{grid-template-columns:1fr 1fr;}
  .faq-wrap{grid-template-columns:1fr;}
  .kontak-wrap{grid-template-columns:1fr;}
  .dl-inner{grid-template-columns:1fr;}
  .dl-qr{display:none;}
  .ulasan-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:768px){
  .nav-links{display:none;}
  .nav-burger{display:flex;}
  .nav-links.open{display:flex;flex-direction:column;position:fixed;top:64px;left:0;right:0;background:var(--primary-dark);padding:20px;gap:4px;z-index:999;}
  .ht-app{font-size:52px;}
  .ht-desc{font-size:22px;}
  .sec-title{font-size:30px;}
  .fitur-grid{grid-template-columns:1fr;}
  .tentang-grid{grid-template-columns:1fr;}
  .ulasan-grid{grid-template-columns:1fr;}
  .footer-grid{grid-template-columns:1fr;}
  .steps{flex-direction:column;gap:20px;}
  .step-line{width:2px;height:40px;}
  .form-row{grid-template-columns:1fr;}
  .hero-lead{font-size:15px;}
}
/* AOS simple */
[data-aos]{opacity:0;transform:translateY(30px);transition:all .7s ease;}
[data-aos].aos-animate{opacity:1;transform:translateY(0);}
[data-aos="left"]{transform:translateX(40px);}
[data-aos="left"].aos-animate{transform:translateX(0);}
[data-aos="right"]{transform:translateX(-40px);}
[data-aos="right"].aos-animate{transform:translateX(0);}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="#" class="nav-brand">
      <div class="brand-logo">A</div>
      <div class="brand-text"><span class="brand-name">ADOL</span><span class="brand-sub">Akses Awal</span></div>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="#fitur">Fitur</a></li>
      <li><a href="#tentang">Tentang Kami</a></li>
      <li><a href="#ulasan">Ulasan</a></li>
      <li><a href="#faq">Bantuan</a></li>
      <li><a href="#kontak">Kontak</a></li>
    </ul>
    <div class="nav-actions">
      @php $psLink = $settings['playstore_url'] ?? 'https://play.google.com/store/apps/details?id=id.go.bengkulukota.adol'; @endphp
      <a href="{{ $psLink }}" class="btn-nav-dl" target="_blank" rel="noopener"><i class="fab fa-google-play"></i> Unduh Gratis</a>
      <a href="{{ route('admin.login') }}" class="btn-nav-admin" title="Admin"><i class="fas fa-lock"></i></a>
      <button class="nav-burger" id="navBurger" onclick="toggleNav()"><span></span><span></span><span></span></button>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero{{ isset($settings['hero_background']) && $settings['hero_background'] ? ' has-bg' : '' }}" id="home"
  @if(isset($settings['hero_background']) && $settings['hero_background'])
    style="background-image:url('{{ $settings['hero_background'] }}')"
  @endif>
  <div class="hero-bg"><div class="hero-pattern"></div><div class="hero-glow g1"></div><div class="hero-glow g2"></div></div>
  <div class="hero-inner">
    <div class="hero-text" data-aos="up">
      <div class="hero-eyebrow"><span class="dot-pulse"></span>Super App Kota Bengkulu — Tersedia Gratis</div>
      <h1 class="hero-title">
        <span class="ht-app">ADOL</span>
        <span class="ht-tagline">Akses Awal</span>
        <span class="ht-desc">Semua Layanan Kota<br>Dalam Satu Genggaman</span>
      </h1>
      <p class="hero-lead"><strong>ADOL</strong> menghadirkan <strong>50+ layanan publik</strong> Kota Bengkulu langsung di HP Anda. Gratis, cepat, dan terpercaya untuk seluruh warga.</p>
      <div class="hero-pills">
        <div class="pill"><i class="fas fa-download"></i><strong>{{ $psMap->get('total_installs')?->metric_value ?? '250Rb+' }}</strong><span>Unduhan</span></div>
        <div class="pill-div"></div>
        <div class="pill"><i class="fas fa-star"></i><strong>{{ $psMap->get('rating')?->metric_value ?? '4.8' }}</strong><span>Rating</span></div>
        <div class="pill-div"></div>
        <div class="pill"><i class="fas fa-th"></i><strong>50+</strong><span>Layanan</span></div>
      </div>
      <!-- Download Buttons: Play Store + App Store -->
      <div class="hero-stores">
        <a href="{{ $psLink }}" class="store-badge" target="_blank" rel="noopener">
          <i class="fab fa-google-play"></i>
          <div><span>Unduh di</span><strong>Google Play</strong></div>
        </a>
        <a href="{{ $settings['appstore_url'] ?? '#' }}" class="store-badge" target="_blank" rel="noopener">
          <i class="fab fa-apple"></i>
          <div><span>Unduh di</span><strong>App Store</strong></div>
        </a>
      </div>
      <div class="hero-cta">
        <a href="#fitur" class="btn-hero-outline">Lihat Fitur <i class="fas fa-arrow-down"></i></a>
      </div>
      <p class="hero-official"><i class="fas fa-shield-halved"></i> Aplikasi resmi Pemerintah Kota Bengkulu</p>
    </div>
    <div class="hero-visual" data-aos="left">
      <div class="phone-wrap">
        <div class="phone-outer"><div class="phone-screen">
          <div class="mock-statusbar"><span>14:43</span><div><i class="fas fa-wifi"></i><i class="fas fa-battery-three-quarters"></i></div></div>
          <div class="mock-header"><div class="mock-airbadge"><i class="fas fa-cloud"></i> 32° <span class="ab-good">Baik</span></div><div class="mock-logo">ADOL</div></div>
          <div class="mock-hero"><div class="mock-title">BENGKULU <span>BAHAGIA</span></div></div>
          <div class="mock-search"><i class="fas fa-search"></i><span>Cari layanan...</span></div>
          <div class="mock-grid">
            @foreach([['fas fa-building-columns','MPP'],['fas fa-coins','PAJAK'],['fas fa-basket-shopping','BAPOK'],['fas fa-hand-holding-heart','BANTUAN'],['fas fa-graduation-cap','PPDB'],['fas fa-video','CCTV'],['fas fa-bullhorn','WBS'],['fas fa-th','SEMUA']] as $g)
            <div class="mock-item"><div class="mock-icon"><i class="{{ $g[0] }}"></i></div><span>{{ $g[1] }}</span></div>
            @endforeach
          </div>
          <div class="mock-nav">
            <div class="mn active"><i class="fas fa-home"></i><span>Beranda</span></div>
            <div class="mn"><i class="fas fa-clock"></i><span>Aktivitas</span></div>
            <div class="mn-center"><i class="fas fa-sparkles"></i></div>
            <div class="mn"><i class="fas fa-bell"></i><span>Notif</span></div>
            <div class="mn"><i class="fas fa-user"></i><span>Profil</span></div>
          </div>
        </div></div>
        <div class="phone-glow-ring"></div>
        <div class="fc fc-1"><i class="fas fa-star"></i><div><b>{{ $psMap->get('rating')?->metric_value ?? '4.8' }}</b><small>Play Store</small></div></div>
        <div class="fc fc-2"><i class="fas fa-download"></i><div><b>{{ $psMap->get('total_installs')?->metric_value ?? '250Rb+' }}</b><small>Unduhan</small></div></div>
        <div class="fc fc-3"><i class="fas fa-shield-halved"></i><div><b>Resmi</b><small>Pemkot</small></div></div>
      </div>
    </div>
  </div>
  <div class="hero-wave"><svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg"><path d="M0,50 C300,90 900,10 1440,50 L1440,80 L0,80 Z" fill="#F8FAFC"/></svg></div>
</section>

<!-- INSTANSI RESMI -->
@if($instansi->count() > 0)
<section class="logobar">
  <div class="container">
    <p class="lb-label">Terintegrasi dengan instansi resmi</p>
    <div class="lb-list">
      @foreach($instansi as $inst)
      <a href="{{ $inst->url }}" class="lb-item" target="_blank" rel="noopener">
        <i class="{{ $inst->icon }}"></i> {{ $inst->nama }}
      </a>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- FITUR -->
<section class="section" id="fitur">
  <div class="container">
    <div class="sec-head" data-aos="up">
      <div class="sec-chip">Fitur Unggulan</div>
      <h2 class="sec-title">Semua Kebutuhan Kota<br><span>Dalam Satu Aplikasi</span></h2>
      <p class="sec-desc">Dari pelayanan administratif hingga pengaduan masyarakat — ADOL hadir untuk mempermudah kehidupan warga Bengkulu setiap hari.</p>
    </div>
    <div class="fitur-grid">
      @foreach($fitur as $i => $f)
      <div class="fitur-card{{ $f->url_instansi ? ' has-link' : '' }}" data-aos="up" data-aos-delay="{{ $i * 50 }}"
        @if($f->url_instansi) onclick="window.open('{{ $f->url_instansi }}','_blank')" title="Kunjungi {{ $f->nama }}" @endif>
        <div class="fc-icon"><i class="{{ $f->icon }}"></i></div>
        <h3>{{ $f->nama }}</h3>
        <p>{{ $f->deskripsi }}</p>
        @if($f->url_instansi)
        <div class="fc-arr"><i class="fas fa-arrow-right"></i></div>
        @endif
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- CARA KERJA -->
<section class="section steps-section">
  <div class="container">
    <div class="sec-head" data-aos="up">
      <div class="sec-chip">Cara Pakai</div>
      <h2 class="sec-title">Mulai dalam<br><span>3 Langkah Mudah</span></h2>
    </div>
    <div class="steps">
      <div class="step" data-aos="up"><div class="step-num">01</div><div class="step-icon"><i class="fas fa-download"></i></div><h3>Unduh Gratis</h3><p>Download ADOL gratis di Google Play atau App Store.</p></div>
      <div class="step-line"></div>
      <div class="step" data-aos="up" data-aos-delay="100"><div class="step-num">02</div><div class="step-icon"><i class="fas fa-id-card"></i></div><h3>Daftar NIK</h3><p>Daftarkan diri menggunakan NIK KTP Anda. Cepat dan aman.</p></div>
      <div class="step-line"></div>
      <div class="step" data-aos="up" data-aos-delay="200"><div class="step-num">03</div><div class="step-icon"><i class="fas fa-rocket"></i></div><h3>Nikmati Layanan</h3><p>Akses 50+ layanan kota kapan saja, di mana saja!</p></div>
    </div>
  </div>
</section>

<!-- TENTANG KAMI -->
<section class="tentang-section" id="tentang">
  <div class="container">
    <div class="sec-head light" data-aos="up">
      <div class="sec-chip light">Tentang Kami</div>
      <h2 class="sec-title white">Mengenal <span>ADOL</span><br>Lebih Dekat</h2>
      <p class="sec-desc light">{{ $settings['tentang_desc'] ?? 'ADOL (Akses Awal) adalah Super App resmi Pemerintah Kota Bengkulu.' }}</p>
    </div>
    <div class="tentang-grid">
      @foreach($tentang as $t)
      <div class="tentang-card" data-aos="up">
        <div class="tc-icon"><i class="{{ $t->icon }}"></i></div>
        <h3>{{ $t->judul }}</h3>
        <p>{{ $t->konten }}</p>
      </div>
      @endforeach
    </div>
    <div class="ps-data-row" data-aos="up">
      <div class="psd-header"><i class="fab fa-google-play"></i> Data resmi bersumber dari Google Play Console & Google Play Store Publik</div>
      <div class="psd-items">
        @foreach($psMap as $ps)
        <div class="psd-item">
          <strong>{{ $ps->metric_value }}</strong>
          <span>{{ $ps->metric_label }}</span>
          <small><i class="fas fa-info-circle"></i> {{ mb_substr($ps->sumber ?? '', 0, 50) }}...</small>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<!-- DOWNLOAD -->
<section class="section dl-section" id="download">
  <div class="container">
    <div class="dl-inner" data-aos="up">
      <div class="dl-text">
        <div class="sec-chip">Unduh Sekarang</div>
        <h2 class="sec-title">Bergabung dengan<br><span>{{ $psMap->get('total_installs')?->metric_value ?? '250.000+' }} Warga</span></h2>
        <p>Jadilah bagian dari revolusi layanan publik digital Kota Bengkulu!</p>
        <div class="dl-source">
          <i class="fab fa-google-play"></i>
          <div><strong>{{ $psMap->get('total_installs')?->metric_value ?? '250.000+' }} unduhan</strong><span>Sumber: Google Play Console — Diskominfo Kota Bengkulu</span></div>
          <span class="dl-sep">|</span>
          <div><strong>Rating {{ $psMap->get('rating')?->metric_value ?? '4.8' }} ★</strong><span>dari {{ $psMap->get('total_reviews')?->metric_value ?? '12.000+' }} ulasan</span></div>
        </div>
        <div class="hero-stores">
          <a href="{{ $psLink }}" class="store-badge" target="_blank" rel="noopener">
            <i class="fab fa-google-play"></i><div><span>Unduh di</span><strong>Google Play</strong></div>
          </a>
          <a href="{{ $settings['appstore_url'] ?? '#' }}" class="store-badge" target="_blank" rel="noopener">
            <i class="fab fa-apple"></i><div><span>Unduh di</span><strong>App Store</strong></div>
          </a>
        </div>
        <p class="dl-free"><i class="fas fa-lock"></i> 100% Gratis · Tidak ada biaya tersembunyi</p>
      </div>
      <div class="dl-qr">
        <div class="qr-box"><i class="fas fa-qrcode"></i><p>Scan QR Code</p><small>Arahkan kamera ke QR untuk langsung ke Play Store</small><code>id.go.bengkulukota.adol</code></div>
      </div>
    </div>
  </div>
</section>

<!-- ULASAN -->
<section class="section ulasan-section" id="ulasan">
  <div class="container">
    <div class="sec-head" data-aos="up">
      <div class="sec-chip">Ulasan Warga</div>
      <h2 class="sec-title">Kata Mereka tentang <span>ADOL</span></h2>
      <div class="ulasan-src-badge"><i class="fab fa-google-play"></i> Ulasan dikurasi dari <a href="{{ $psLink }}" target="_blank" rel="noopener">halaman publik Google Play Store</a> — nama dianonimkan sesuai kebijakan privasi</div>
    </div>
    <div class="rating-row" data-aos="up">
      <div class="rating-box">
        <span class="rating-num">{{ $psMap->get('rating')?->metric_value ?? '4.8' }}</span>
        <div class="rating-stars">
          @for($i=1; $i<=5; $i++)<i class="{{ $i <= 4 ? 'fas' : 'far' }} fa-star"></i>@endfor
        </div>
        <span class="rating-count">{{ $psMap->get('total_reviews')?->metric_value ?? '12.000+' }} ulasan</span>
        <a href="{{ $psLink }}" target="_blank" rel="noopener" class="rating-link"><i class="fab fa-google-play"></i> Lihat di Play Store</a>
      </div>
    </div>
    <div class="ulasan-grid">
      @foreach($ulasan as $i => $u)
      <div class="ulasan-card" data-aos="up" data-aos-delay="{{ $i * 60 }}">
        <div class="uc-stars">@for($r=0; $r<$u->rating; $r++)<i class="fas fa-star"></i>@endfor</div>
        <p class="uc-text">"{{ $u->ulasan }}"</p>
        <div class="uc-author">
          <div class="uc-av"><i class="fab fa-android"></i></div>
          <div><strong>{{ $u->reviewer_alias ?? 'Pengguna Android' }}</strong>
          <span><i class="fab fa-google-play" style="color:#34A853;font-size:10px"></i> Play Store · {{ $u->tanggal_ulasan ? \Carbon\Carbon::parse($u->tanggal_ulasan)->translatedFormat('M Y') : '' }}</span></div>
        </div>
        <div class="uc-note"><i class="fas fa-info-circle"></i> {{ $u->sumber_note ?? '' }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- BANTUAN / FAQ -->
<section class="section faq-section" id="faq">
  <div class="container">
    <div class="faq-wrap">
      <div class="faq-left" data-aos="right">
        <div class="sec-chip">Bantuan</div>
        <h2 class="sec-title">Pertanyaan<br>yang Sering<br><span>Ditanyakan</span></h2>
        <p>Tidak menemukan jawaban? Hubungi tim kami langsung.</p>
        <div class="faq-filters">
          <button class="ff-btn active" onclick="filterFAQ('semua',this)">Semua</button>
          @foreach($faqKats as $kat)
          <button class="ff-btn" onclick="filterFAQ('{{ $kat }}',this)">{{ $kat }}</button>
          @endforeach
        </div>
        <a href="#kontak" class="btn-outline-blue" style="margin-top:20px;display:inline-flex;align-items:center;gap:8px;">Hubungi Kami <i class="fas fa-arrow-right"></i></a>
      </div>
      <div class="faq-right" data-aos="left">
        @foreach($faq as $f)
        <div class="faq-item" data-kat="{{ $f->kategori }}">
          <button class="faq-q" onclick="toggleFaq(this)">
            <span class="fq-kat">{{ $f->kategori }}</span>
            {{ $f->pertanyaan }}
            <i class="fas fa-plus fq-icon"></i>
          </button>
          <div class="faq-a"><p>{!! nl2br(e($f->jawaban)) !!}</p></div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<!-- KONTAK -->
<section class="section kontak-section" id="kontak">
  <div class="container">
    <div class="kontak-wrap">
      <div class="kontak-info" data-aos="right">
        <div class="sec-chip">Kontak</div>
        <h2 class="sec-title">Hubungi<br><span>Tim Kami</span></h2>
        <p>Ada pertanyaan atau saran? Kami siap membantu Anda.</p>
        <div class="ki-list">
          <div class="ki-item"><div class="ki-icon"><i class="fas fa-location-dot"></i></div><div><strong>Alamat</strong><span>{{ $settings['alamat'] ?? '' }}</span></div></div>
          <div class="ki-item"><div class="ki-icon"><i class="fas fa-envelope"></i></div><div><strong>Email</strong><span>{{ $settings['email_kontak'] ?? '' }}</span></div></div>
          <div class="ki-item"><div class="ki-icon"><i class="fas fa-phone"></i></div><div><strong>Telepon</strong><span>{{ $settings['telepon'] ?? '' }}</span></div></div>
        </div>
        <div class="socials">
          <a href="{{ $settings['instagram'] ?? '#' }}" class="soc-btn" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="{{ $settings['facebook'] ?? '#' }}" class="soc-btn" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="{{ $settings['twitter'] ?? '#' }}" class="soc-btn" target="_blank"><i class="fab fa-twitter"></i></a>
          <a href="{{ $settings['youtube'] ?? '#' }}" class="soc-btn" target="_blank"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
      <div class="kontak-form-wrap" data-aos="left">
        @if(session('kontak_success'))
        <div class="form-success"><i class="fas fa-check-circle"></i><div><strong>Pesan Terkirim!</strong><p>Tim kami akan menghubungi Anda dalam 1x24 jam.</p></div></div>
        @endif
        <form method="POST" action="{{ route('kontak.submit') }}">
          @csrf
          <div class="form-row">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="kontak_nama" placeholder="Nama Anda" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="kontak_email" placeholder="email@domain.com"></div>
          </div>
          <div class="form-group"><label>Subjek</label><input type="text" name="kontak_subjek" placeholder="Tentang apa?"></div>
          <div class="form-group"><label>Pesan</label><textarea name="kontak_pesan" rows="5" placeholder="Tulis pesan Anda..." required></textarea></div>
          <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Kirim Pesan</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-inner">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="footer-logo-wrap"><div class="brand-logo sm">A</div><div><span class="brand-name sm">ADOL</span><span class="brand-sub sm">Akses Awal</span></div></div>
          <p>Super App resmi Pemerintah Kota Bengkulu. Layanan publik yang cepat, mudah, dan transparan.</p>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ $psLink }}" class="footer-dl" target="_blank" rel="noopener"><i class="fab fa-google-play"></i> Google Play</a>
            <a href="{{ $settings['appstore_url'] ?? '#' }}" class="footer-dl" target="_blank" rel="noopener"><i class="fab fa-apple"></i> App Store</a>
          </div>
        </div>
        <div class="footer-col"><h4>Layanan</h4><ul>
          @foreach($fitur->take(6) as $f)
          <li><a href="{{ $f->url_instansi ?? '#' }}" {{ $f->url_instansi ? 'target="_blank"' : '' }}>{{ $f->nama }}</a></li>
          @endforeach
        </ul></div>
        <div class="footer-col"><h4>Informasi</h4><ul>
          <li><a href="#tentang">Tentang Kami</a></li>
          <li><a href="#faq">Bantuan / FAQ</a></li>
          <li><a href="#kontak">Kontak</a></li>
        </ul></div>
        <div class="footer-col"><h4>Sosial Media</h4>
          <div class="footer-socials">
            <a href="{{ $settings['instagram'] ?? '#' }}" target="_blank"><i class="fab fa-instagram"></i> Instagram</a>
            <a href="{{ $settings['facebook'] ?? '#' }}" target="_blank"><i class="fab fa-facebook-f"></i> Facebook</a>
            <a href="{{ $settings['youtube'] ?? '#' }}" target="_blank"><i class="fab fa-youtube"></i> YouTube</a>
          </div>
          <a href="tel:112" class="emergency-btn"><i class="fas fa-phone"></i> 112 — Darurat</a>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom"><div class="container">
    <p>© {{ date('Y') }} ADOL (Akses Awal) — Super App Kota Bengkulu · Diskominfo Kota Bengkulu</p>
    <p>Melayani dengan <i class="fas fa-heart" style="color:#E53935"></i> untuk seluruh Warga Bengkulu</p>
  </div></div>
</footer>

<button class="back-top" id="backTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fas fa-chevron-up"></i></button>

<script>
// Navbar scroll
window.addEventListener('scroll',()=>{
  document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>50);
  document.getElementById('backTop').classList.toggle('show',window.scrollY>300);
});
// Toggle nav mobile
function toggleNav(){document.getElementById('navLinks').classList.toggle('open');}
// FAQ
function toggleFaq(btn){const item=btn.closest('.faq-item');item.classList.toggle('open');}
function filterFAQ(kat,btn){
  document.querySelectorAll('.ff-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.faq-item').forEach(item=>{
    item.style.display=(kat==='semua'||item.dataset.kat===kat)?'block':'none';
  });
}
// AOS simple
const obs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('aos-animate');});
},{threshold:.12});
document.querySelectorAll('[data-aos]').forEach(el=>{
  const delay=el.dataset.aosDelay||0;
  el.style.transitionDelay=delay+'ms';
  obs.observe(el);
});
</script>
</body>
</html>
