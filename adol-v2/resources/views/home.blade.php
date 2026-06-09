<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $settings['site_fullname'] ?? 'ADOL — Super App Kota Bengkulu' }}</title>
<meta name="description" content="ADOL adalah Super App resmi Kota Bengkulu. 50+ layanan publik dalam genggaman.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
:root{--blue:#1565C0;--blue-dark:#0D47A1;--blue-light:#1976D2;--accent:#42A5F5;--white:#fff;--gray50:#F8FAFC;--gray100:#F1F5F9;--gray200:#E2E8F0;--gray600:#475569;--gray900:#0F172A;--font:'Inter',sans-serif;}
html{scroll-behavior:smooth;}
body{font-family:var(--font);color:var(--gray900);background:#fff;overflow-x:hidden;}
.navbar{position:fixed;top:0;left:0;right:0;z-index:999;background:rgba(13,71,161,0.97);backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.1);transition:all .3s;}
.navbar.scrolled{box-shadow:0 4px 30px rgba(13,71,161,.4);}
.nav-inner{max-width:1280px;margin:0 auto;padding:0 24px;height:68px;display:flex;align-items:center;gap:16px;}
.nav-brand{display:flex;align-items:center;gap:10px;text-decoration:none;margin-right:16px;}
.brand-logo{width:42px;height:42px;background:rgba(255,255,255,.15);border-radius:12px;color:#fff;font-size:20px;font-weight:900;display:flex;align-items:center;justify-content:center;}
.brand-name{color:#fff;font-size:18px;font-weight:800;line-height:1;}
.brand-sub{color:rgba(255,255,255,.55);font-size:10px;}
.nav-links{display:flex;list-style:none;gap:2px;flex:1;justify-content:center;}
.nav-links a{color:rgba(255,255,255,.8);text-decoration:none;font-size:13.5px;font-weight:500;padding:8px 14px;border-radius:8px;transition:all .2s;}
.nav-links a:hover{background:rgba(255,255,255,.12);color:#fff;}
.nav-actions{display:flex;align-items:center;gap:10px;}
.btn-dl{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);color:#fff;padding:9px 18px;border-radius:10px;font-weight:600;font-size:13px;text-decoration:none;transition:all .2s;}
.btn-dl:hover{background:rgba(255,255,255,.25);}
.btn-admin{width:36px;height:36px;background:rgba(255,255,255,.1);color:rgba(255,255,255,.7);border-radius:9px;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;transition:all .2s;}
.btn-admin:hover{background:rgba(255,255,255,.2);color:#fff;}
.nav-burger{display:none;background:none;border:none;cursor:pointer;padding:6px;flex-direction:column;gap:5px;}
.nav-burger span{display:block;width:22px;height:2px;background:#fff;border-radius:2px;transition:all .3s;}
.hero{min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;background:linear-gradient(135deg,var(--blue-dark) 0%,var(--blue) 55%,var(--blue-light) 100%);}
.hero.has-bg{background-size:cover!important;background-position:center!important;}
.hero.has-bg::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(13,71,161,.9),rgba(21,101,192,.82));z-index:0;}
.hero-bg{position:absolute;inset:0;z-index:0;}
.hero-pattern{position:absolute;inset:0;background-image:radial-gradient(circle at 2px 2px,rgba(255,255,255,.05) 1px,transparent 0);background-size:36px 36px;}
.hero-glow{position:absolute;border-radius:50%;filter:blur(90px);}
.g1{width:600px;height:600px;background:radial-gradient(circle,rgba(66,165,245,.25),transparent 70%);top:-100px;right:-100px;}
.g2{width:400px;height:400px;background:radial-gradient(circle,rgba(255,255,255,.07),transparent 70%);bottom:-50px;left:-50px;}
.hero-inner{max-width:1280px;margin:0 auto;padding:100px 24px 80px;display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;position:relative;z-index:1;width:100%;}
.hero-eyebrow{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.9);font-size:12px;font-weight:600;padding:6px 14px;border-radius:20px;margin-bottom:20px;letter-spacing:.5px;}
.dot{width:7px;height:7px;background:#42A5F5;border-radius:50%;animation:blink 2s infinite;}
@keyframes blink{0%,100%{opacity:1;}50%{opacity:.3;}}
.hero-title{color:#fff;margin-bottom:20px;line-height:1.1;}
.ht-app{display:block;font-size:80px;font-weight:900;letter-spacing:-3px;background:linear-gradient(135deg,#fff,#90CAF9);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.ht-tag{display:block;font-size:13px;font-weight:700;color:rgba(255,255,255,.6);letter-spacing:5px;text-transform:uppercase;margin-bottom:6px;}
.ht-sub{display:block;font-size:30px;font-weight:700;color:#fff;}
.hero-lead{font-size:16px;color:rgba(255,255,255,.78);line-height:1.75;margin-bottom:28px;max-width:480px;}
.hero-pills{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:28px;}
.pill{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.14);border-radius:12px;padding:9px 15px;}
.pill i{color:var(--accent);font-size:13px;}
.pill strong{color:#fff;font-size:14px;font-weight:700;}
.pill small{color:rgba(255,255,255,.6);font-size:11px;}
.sep{width:1px;height:30px;background:rgba(255,255,255,.14);}
.store-btns{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;}
.store-btn{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.12);border:1.5px solid rgba(255,255,255,.25);color:#fff;padding:12px 22px;border-radius:13px;text-decoration:none;transition:all .3s;}
.store-btn:hover{background:rgba(255,255,255,.22);transform:translateY(-2px);}
.store-btn i{font-size:24px;}
.store-btn div span{display:block;font-size:11px;opacity:.7;}
.store-btn div strong{display:block;font-size:15px;font-weight:700;}
.hero-legal{color:rgba(255,255,255,.55);font-size:12px;display:flex;align-items:center;gap:6px;}
.hero-legal i{color:var(--accent);}
.hero-visual{display:flex;justify-content:center;}
.phone-wrap{position:relative;width:280px;}
.phone-outer{background:linear-gradient(145deg,#151520,#0a0a14);border-radius:44px;padding:14px;box-shadow:0 40px 80px rgba(0,0,0,.5),inset 0 0 0 1px rgba(255,255,255,.08);}
.phone-screen{background:#EFF6FF;border-radius:32px;overflow:hidden;height:500px;position:relative;}
.mock-sb{display:flex;justify-content:space-between;padding:8px 16px;font-size:11px;color:#1565C0;font-weight:700;background:#fff;}
.mock-hd{background:linear-gradient(135deg,#0D47A1,#1565C0);padding:10px 14px;display:flex;justify-content:space-between;align-items:center;}
.mock-badge{background:rgba(255,255,255,.15);border-radius:7px;padding:3px 8px;font-size:11px;color:#fff;font-weight:600;}
.mock-logo{color:#fff;font-size:16px;font-weight:900;}
.mock-hero-bar{background:linear-gradient(135deg,#1565C0,#1976D2);padding:14px;text-align:center;font-family:var(--font);font-size:13px;font-weight:900;color:#fff;letter-spacing:2px;}
.mock-hero-bar span{color:#90CAF9;}
.mock-search{background:#fff;margin:10px;border-radius:10px;padding:9px 12px;display:flex;align-items:center;gap:8px;font-size:12px;color:#94a3b8;box-shadow:0 2px 8px rgba(0,0,0,.05);}
.mock-search i{color:#1565C0;}
.mock-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;padding:0 10px;}
.mock-item{display:flex;flex-direction:column;align-items:center;gap:4px;padding:8px 4px;background:#fff;border-radius:10px;font-size:9px;color:#1565C0;font-weight:700;box-shadow:0 2px 6px rgba(0,0,0,.04);}
.mock-ic{width:28px;height:28px;background:linear-gradient(135deg,#E3F2FD,#BBDEFB);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;}
.mock-nav{display:flex;justify-content:space-around;align-items:center;padding:10px;background:#fff;position:absolute;bottom:0;left:0;right:0;border-top:1px solid #E3F2FD;}
.mn{display:flex;flex-direction:column;align-items:center;gap:2px;font-size:9px;color:#94a3b8;font-weight:600;}
.mn.active{color:#1565C0;}
.mn i{font-size:16px;}
.mn-center{width:42px;height:42px;background:linear-gradient(135deg,#1565C0,#1976D2);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;margin-top:-20px;box-shadow:0 4px 12px rgba(21,101,192,.4);}
.phone-ring{position:absolute;top:-10px;left:50%;transform:translateX(-50%);width:260px;height:260px;border-radius:50%;background:radial-gradient(circle,rgba(66,165,245,.18),transparent 70%);pointer-events:none;}
.fc{position:absolute;background:#fff;border-radius:14px;padding:10px 14px;display:flex;align-items:center;gap:10px;box-shadow:0 8px 30px rgba(0,0,0,.15);font-size:13px;}
.fc i{font-size:20px;color:var(--blue);}
.fc b{display:block;font-weight:700;color:var(--gray900);font-size:14px;}
.fc small{color:var(--gray600);font-size:11px;}
.fc1{bottom:130px;left:-60px;}
.fc2{top:90px;right:-50px;}
.fc3{bottom:210px;right:-55px;}
.hero-wave{position:absolute;bottom:0;left:0;right:0;}
.logobar{background:#EFF6FF;padding:20px 0;border-top:1px solid #DBEAFE;border-bottom:1px solid #DBEAFE;}
.container{max-width:1280px;margin:0 auto;padding:0 24px;}
.lb-label{font-size:11px;color:#1565C0;font-weight:700;text-align:center;margin-bottom:14px;letter-spacing:.5px;text-transform:uppercase;}
.lb-list{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;}
.lb-item{display:flex;align-items:center;gap:7px;background:#fff;border:1px solid #DBEAFE;border-radius:10px;padding:7px 14px;font-size:13px;font-weight:700;color:#1565C0;text-decoration:none;transition:all .2s;}
.lb-item:hover{background:#1565C0;color:#fff;transform:translateY(-2px);box-shadow:0 4px 12px rgba(21,101,192,.2);}
.section{padding:80px 0;}
.sec-head{text-align:center;margin-bottom:52px;}
.sec-chip{display:inline-flex;align-items:center;gap:7px;background:#EFF6FF;color:#1565C0;font-size:11px;font-weight:700;padding:6px 16px;border-radius:20px;margin-bottom:14px;letter-spacing:.5px;text-transform:uppercase;}
.sec-chip.light{background:rgba(255,255,255,.15);color:rgba(255,255,255,.9);}
.sec-title{font-size:40px;font-weight:900;color:var(--gray900);line-height:1.15;margin-bottom:14px;}
.sec-title span{background:linear-gradient(135deg,var(--blue),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.sec-title.white{color:#fff;}
.sec-desc{font-size:16px;color:var(--gray600);max-width:580px;margin:0 auto;line-height:1.75;}
.sec-desc.light{color:rgba(255,255,255,.75);}
.fitur-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
.fitur-card{background:#fff;border-radius:20px;padding:28px 22px;box-shadow:0 2px 12px rgba(0,0,0,.05);border:1px solid var(--gray100);transition:all .3s;position:relative;overflow:hidden;}
.fitur-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--blue),var(--accent));}
.fitur-card:hover{transform:translateY(-6px);box-shadow:0 20px 50px rgba(21,101,192,.12);border-color:#DBEAFE;}
.fc-icon{width:52px;height:52px;background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;color:var(--blue);margin-bottom:16px;}
.fitur-card h3{font-size:15px;font-weight:700;margin-bottom:8px;color:var(--gray900);}
.fitur-card p{font-size:13px;color:var(--gray600);line-height:1.65;}
.fc-arr{position:absolute;bottom:18px;right:20px;width:28px;height:28px;background:linear-gradient(135deg,var(--blue),var(--accent));border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;opacity:0;transition:opacity .2s;}
.fitur-card:hover .fc-arr{opacity:1;}
.fitur-card.clickable{cursor:pointer;}
.steps-section{background:var(--gray50);}
.steps{display:flex;align-items:center;justify-content:center;gap:0;flex-wrap:wrap;}
.step{text-align:center;flex:1;max-width:220px;padding:0 16px;}
.step-num{font-size:54px;font-weight:900;color:#DBEAFE;line-height:1;margin-bottom:8px;}
.step-icon{width:64px;height:64px;background:linear-gradient(135deg,var(--blue),var(--accent));border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:26px;color:#fff;margin:0 auto 14px;}
.step h3{font-size:17px;font-weight:700;margin-bottom:8px;}
.step p{font-size:13.5px;color:var(--gray600);line-height:1.65;}
.step-line{width:80px;height:2px;background:linear-gradient(90deg,var(--blue),var(--accent));border-radius:2px;}
.tentang-section{background:linear-gradient(135deg,var(--blue-dark),var(--blue));position:relative;padding:80px 0;}
.tentang-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:36px;}
.tentang-card{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:18px;padding:28px 22px;transition:all .3s;}
.tentang-card:hover{background:rgba(255,255,255,.15);transform:translateY(-4px);}
.tc-icon{width:48px;height:48px;background:rgba(255,255,255,.15);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#fff;margin-bottom:14px;}
.tentang-card h3{font-size:15px;font-weight:700;color:#fff;margin-bottom:8px;}
.tentang-card p{font-size:13px;color:rgba(255,255,255,.7);line-height:1.65;}
.ps-row{background:rgba(0,0,0,.18);border-radius:16px;padding:22px 28px;}
.ps-label{font-size:11px;color:rgba(255,255,255,.5);margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.ps-items{display:flex;gap:32px;flex-wrap:wrap;}
.ps-item strong{display:block;font-size:30px;font-weight:900;color:#fff;line-height:1;}
.ps-item span{font-size:12px;color:rgba(255,255,255,.6);}
.ps-item small{font-size:10px;color:rgba(255,255,255,.35);}
.dl-section{background:var(--gray50);}
.dl-box{background:#fff;border-radius:24px;padding:52px;display:grid;grid-template-columns:1fr auto;gap:48px;align-items:center;box-shadow:0 8px 40px rgba(21,101,192,.08);border:1px solid #DBEAFE;}
.dl-box .sec-title{text-align:left;margin-bottom:14px;}
.dl-box p{font-size:16px;color:var(--gray600);margin-bottom:20px;}
.dl-stats{display:flex;align-items:center;gap:14px;background:#EFF6FF;border-radius:12px;padding:14px 18px;margin-bottom:24px;flex-wrap:wrap;}
.dl-stats i{font-size:20px;color:var(--blue);}
.dl-stats div strong{display:block;font-size:14px;color:var(--gray900);}
.dl-stats div span{font-size:12px;color:var(--gray600);}
.dl-qr{background:#EFF6FF;border-radius:18px;padding:32px;text-align:center;border:2px dashed #DBEAFE;min-width:180px;}
.dl-qr i{font-size:72px;color:var(--blue);margin-bottom:12px;display:block;}
.dl-qr p{font-weight:700;color:var(--gray900);margin-bottom:4px;}
.dl-qr small{font-size:12px;color:var(--gray600);}
.dl-qr code{display:block;margin-top:10px;font-size:11px;color:var(--blue);background:#fff;padding:6px 10px;border-radius:6px;}
.ulasan-section{background:#fff;}
.rating-row{display:flex;justify-content:center;margin-bottom:36px;}
.rating-box{text-align:center;background:#EFF6FF;border-radius:20px;padding:28px 40px;border:1px solid #DBEAFE;}
.rating-num{font-size:56px;font-weight:900;color:var(--blue);line-height:1;display:block;}
.rating-stars{margin:8px 0;font-size:20px;color:#F59E0B;}
.rating-count{display:block;font-size:13px;color:var(--gray600);margin-bottom:12px;}
.rating-link{display:inline-flex;align-items:center;gap:6px;background:#1565C0;color:#fff;padding:8px 18px;border-radius:9px;font-size:12px;font-weight:700;text-decoration:none;transition:all .2s;}
.rating-link:hover{background:var(--blue-dark);}
.ulasan-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.ulasan-card{background:var(--gray50);border-radius:20px;padding:24px;border:1px solid var(--gray100);transition:all .3s;}
.ulasan-card:hover{transform:translateY(-4px);box-shadow:0 12px 30px rgba(21,101,192,.1);border-color:#DBEAFE;}
.uc-stars{color:#F59E0B;font-size:13px;margin-bottom:10px;}
.uc-text{font-size:14px;color:var(--gray600);line-height:1.7;margin-bottom:16px;font-style:italic;}
.uc-author{display:flex;align-items:center;gap:10px;margin-bottom:10px;}
.uc-av{width:38px;height:38px;background:linear-gradient(135deg,#E3F2FD,#BBDEFB);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--blue);font-size:16px;flex-shrink:0;}
.uc-author strong{font-size:13px;font-weight:700;display:block;}
.uc-author span{font-size:11px;color:var(--gray600);}
.uc-note{font-size:11px;color:#94a3b8;border-top:1px solid var(--gray100);padding-top:10px;margin-top:10px;}
.src-badge{display:inline-flex;align-items:center;gap:6px;background:#EFF6FF;border:1px solid #DBEAFE;color:var(--blue);font-size:12px;padding:6px 14px;border-radius:8px;margin-top:12px;font-weight:500;}
.src-badge a{color:var(--blue);font-weight:700;}
.faq-section{background:var(--gray50);}
.faq-wrap{display:grid;grid-template-columns:380px 1fr;gap:52px;align-items:start;}
.faq-left .sec-title{text-align:left;font-size:34px;}
.faq-left p{font-size:15px;color:var(--gray600);margin:14px 0 20px;line-height:1.7;}
.faq-filters{display:flex;flex-wrap:wrap;gap:8px;margin-top:6px;}
.ff-btn{background:#fff;border:1.5px solid var(--gray200);color:var(--gray600);padding:7px 16px;border-radius:20px;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s;}
.ff-btn.active,.ff-btn:hover{background:var(--blue);color:#fff;border-color:var(--blue);}
.btn-outline-blue{display:inline-flex;align-items:center;gap:8px;border:2px solid var(--blue);color:var(--blue);padding:12px 22px;border-radius:12px;font-weight:700;font-size:14px;text-decoration:none;transition:all .2s;}
.btn-outline-blue:hover{background:var(--blue);color:#fff;}
.faq-item{background:#fff;border-radius:14px;margin-bottom:10px;overflow:hidden;border:1px solid var(--gray100);transition:all .2s;}
.faq-item.open{border-color:#DBEAFE;}
.faq-q{width:100%;text-align:left;background:none;border:none;padding:18px 20px;font-size:14.5px;font-weight:600;color:var(--gray900);cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:12px;font-family:var(--font);}
.fq-kat{font-size:10px;font-weight:700;background:#EFF6FF;color:var(--blue);padding:2px 8px;border-radius:20px;flex-shrink:0;text-transform:uppercase;letter-spacing:.3px;}
.fq-icon{flex-shrink:0;transition:transform .3s;color:var(--blue);}
.faq-item.open .fq-icon{transform:rotate(45deg);}
.faq-a{max-height:0;overflow:hidden;transition:max-height .4s ease;}
.faq-item.open .faq-a{max-height:400px;}
.faq-a p{padding:0 20px 18px;font-size:14px;color:var(--gray600);line-height:1.75;}
.kontak-section{background:#fff;}
.kontak-wrap{display:grid;grid-template-columns:1fr 1.3fr;gap:52px;align-items:start;}
.kontak-info .sec-title{text-align:left;font-size:34px;}
.kontak-info>p{font-size:15px;color:var(--gray600);margin:14px 0 24px;line-height:1.7;}
.ki-list{display:flex;flex-direction:column;gap:14px;margin-bottom:28px;}
.ki-item{display:flex;align-items:flex-start;gap:14px;}
.ki-icon{width:42px;height:42px;background:#EFF6FF;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:16px;color:var(--blue);flex-shrink:0;}
.ki-item strong{display:block;font-size:13px;font-weight:700;margin-bottom:2px;}
.ki-item span{font-size:13px;color:var(--gray600);}
.socials{display:flex;gap:10px;}
.soc{width:40px;height:40px;background:var(--gray100);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--gray600);text-decoration:none;font-size:16px;transition:all .2s;}
.soc:hover{background:var(--blue);color:#fff;}
.kontak-form-wrap{background:var(--gray50);border-radius:24px;padding:36px;border:1px solid var(--gray200);}
.form-success{background:#F0FDF4;border:1px solid #BBF7D0;border-radius:12px;padding:16px 18px;margin-bottom:20px;display:flex;align-items:flex-start;gap:12px;font-size:14px;color:#15803D;}
.form-success strong{display:block;font-weight:700;margin-bottom:2px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.form-group{margin-bottom:16px;}
.form-group label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:7px;}
.form-group input,.form-group textarea{width:100%;padding:12px 15px;border:1.5px solid var(--gray200);border-radius:12px;font-size:14px;font-family:var(--font);outline:none;background:#fff;transition:border .2s;}
.form-group input:focus,.form-group textarea:focus{border-color:var(--blue);}
.btn-submit{display:flex;align-items:center;gap:8px;background:linear-gradient(135deg,var(--blue),var(--blue-light));color:#fff;padding:14px 28px;border-radius:12px;font-size:15px;font-weight:700;border:none;cursor:pointer;transition:all .2s;font-family:var(--font);}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(21,101,192,.4);}
.footer{background:var(--blue-dark);}
.footer-inner{padding:60px 0 30px;}
.footer-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:40px;}
.footer-logo{display:flex;align-items:center;gap:10px;margin-bottom:14px;}
.fl-icon{width:40px;height:40px;background:rgba(255,255,255,.12);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:900;}
.footer-brand p{font-size:13.5px;color:rgba(255,255,255,.6);line-height:1.7;margin-bottom:18px;}
.footer-dl-btns{display:flex;gap:8px;flex-wrap:wrap;}
.fdl{display:flex;align-items:center;gap:7px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);color:rgba(255,255,255,.85);padding:8px 14px;border-radius:9px;font-size:12px;font-weight:600;text-decoration:none;transition:all .2s;}
.fdl:hover{background:rgba(255,255,255,.2);}
.footer-col h4{font-size:13px;font-weight:700;color:rgba(255,255,255,.85);margin-bottom:14px;letter-spacing:.3px;}
.footer-col ul{list-style:none;}
.footer-col ul li{margin-bottom:8px;}
.footer-col ul a{color:rgba(255,255,255,.55);text-decoration:none;font-size:13px;transition:color .2s;}
.footer-col ul a:hover{color:#fff;}
.footer-socials{display:flex;flex-direction:column;gap:8px;margin-bottom:16px;}
.footer-socials a{display:flex;align-items:center;gap:8px;color:rgba(255,255,255,.55);text-decoration:none;font-size:13px;transition:color .2s;}
.footer-socials a:hover{color:#fff;}
.emergency{display:inline-flex;align-items:center;gap:8px;background:#E53935;color:#fff;padding:9px 16px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;}
.emergency:hover{background:#C62828;}
.footer-bottom{border-top:1px solid rgba(255,255,255,.08);padding:20px 0;text-align:center;}
.footer-bottom p{font-size:12px;color:rgba(255,255,255,.35);line-height:1.8;}
.footer-bottom i{color:#E53935;}
.back-top{position:fixed;bottom:24px;right:24px;width:44px;height:44px;background:var(--blue);color:#fff;border:none;border-radius:12px;cursor:pointer;font-size:16px;box-shadow:0 4px 16px rgba(21,101,192,.4);opacity:0;pointer-events:none;transition:all .3s;z-index:500;}
.back-top.show{opacity:1;pointer-events:all;}
[data-aos]{opacity:0;transform:translateY(28px);transition:all .7s ease;}
[data-aos].aos-animate{opacity:1;transform:translateY(0);}
[data-aos="left"]{transform:translateX(36px);}
[data-aos="left"].aos-animate{transform:translateX(0);}
[data-aos="right"]{transform:translateX(-36px);}
[data-aos="right"].aos-animate{transform:translateX(0);}
@media(max-width:1024px){
  .fitur-grid,.tentang-grid{grid-template-columns:repeat(2,1fr);}
  .hero-inner,.dl-box{grid-template-columns:1fr;}
  .hero-visual{display:none;}
  .faq-wrap,.kontak-wrap{grid-template-columns:1fr;}
  .footer-grid{grid-template-columns:1fr 1fr;}
}
@media(max-width:768px){
  .nav-links{display:none;}
  .nav-links.open{display:flex;flex-direction:column;position:fixed;top:68px;left:0;right:0;background:var(--blue-dark);padding:16px;gap:4px;z-index:998;}
  .nav-burger{display:flex;}
  .hero-inner{padding:80px 20px 60px;}
  .ht-app{font-size:56px;}
  .sec-title{font-size:30px;}
  .fitur-grid,.tentang-grid,.ulasan-grid{grid-template-columns:1fr;}
  .steps{flex-direction:column;gap:24px;}
  .step-line{width:2px;height:40px;}
  .form-row{grid-template-columns:1fr;}
  .footer-grid{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="#" class="nav-brand">
      <div class="brand-logo">A</div>
      <div><div class="brand-name">{{ $settings['site_name'] ?? 'ADOL' }}</div><div class="brand-sub">Akses Awal</div></div>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="#fitur">Fitur</a></li>
      <li><a href="#tentang">Tentang Kami</a></li>
      <li><a href="#ulasan">Ulasan</a></li>
      <li><a href="#faq">FAQ</a></li>
      <li><a href="#kontak">Kontak</a></li>
    </ul>
    <div class="nav-actions">
      @php $psLink = $settings['playstore_url'] ?? 'https://play.google.com/store/apps/details?id=id.go.bengkulukota.adol'; @endphp
      <a href="{{ $psLink }}" class="btn-dl" target="_blank" rel="noopener"><i class="fab fa-google-play"></i> Unduh Gratis</a>
      <a href="{{ route('admin.login') }}" class="btn-admin" title="Admin"><i class="fas fa-lock"></i></a>
      <button class="nav-burger" id="navBurger" onclick="toggleNav()"><span></span><span></span><span></span></button>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero{{ ($heroBackground || $settings['hero_background']) ? ' has-bg' : '' }}" id="home"
  @if($heroBackground) style="background-image:url('{{ $heroBackground }}')"
  @elseif($settings['hero_background']) style="background-image:url('{{ $settings['hero_background'] }}')"
  @endif>
  @if($settings['hero_background']) style="background-image:url('{{ $settings['hero_background'] }}')" @endif>
  <div class="hero-bg"><div class="hero-pattern"></div><div class="hero-glow g1"></div><div class="hero-glow g2"></div></div>
  <div class="hero-inner">
    <div data-aos="up">
      <div class="hero-eyebrow"><span class="dot"></span>Super App Resmi Kota Bengkulu</div>
      <h1 class="hero-title">
        <span class="ht-tag">Akses Awal</span>
        <span class="ht-app">{{ $settings['site_name'] ?? 'ADOL' }}</span>
        <span class="ht-sub">Semua Layanan Kota<br>Dalam Satu Genggaman</span>
      </h1>
      <p class="hero-lead"><strong>ADOL</strong> menghadirkan <strong>50+ layanan publik</strong> Kota Bengkulu langsung di HP Anda. Gratis, cepat, dan terpercaya untuk seluruh warga.</p>
      <div class="hero-pills">
        <div class="pill"><i class="fas fa-download"></i><strong>{{ $psMap->get('total_installs')?->metric_value ?? '250Rb+' }}</strong><small>Unduhan</small></div>
        <div class="sep"></div>
        <div class="pill"><i class="fas fa-star"></i><strong>{{ $psMap->get('rating')?->metric_value ?? '4.8' }}</strong><small>Rating</small></div>
        <div class="sep"></div>
        <div class="pill"><i class="fas fa-th"></i><strong>50+</strong><small>Layanan</small></div>
      </div>
      <div class="store-btns">
        <a href="{{ $psLink }}" class="store-btn" target="_blank" rel="noopener">
          <i class="fab fa-google-play"></i>
          <div><span>Unduh di</span><strong>Google Play</strong></div>
        </a>
        <a href="{{ $settings['appstore_url'] ?? '#' }}" class="store-btn" target="_blank" rel="noopener">
          <i class="fab fa-apple"></i>
          <div><span>Unduh di</span><strong>App Store</strong></div>
        </a>
      </div>
      <p class="hero-legal"><i class="fas fa-shield-halved"></i> Aplikasi resmi Pemerintah Kota Bengkulu</p>
    </div>
    <div class="hero-visual" data-aos="left">
      <div class="phone-wrap">
        <div class="phone-outer"><div class="phone-screen">
          <div class="mock-sb"><span>14:43</span><div><i class="fas fa-wifi"></i> <i class="fas fa-battery-three-quarters"></i></div></div>
          <div class="mock-hd"><div class="mock-badge"><i class="fas fa-cloud"></i> 32° Baik</div><div class="mock-logo">ADOL</div></div>
          <div class="mock-hero-bar">BENGKULU <span>BAHAGIA</span></div>
          <div class="mock-search"><i class="fas fa-search"></i><span>Cari layanan...</span></div>
          <div class="mock-grid">
            @foreach([['fas fa-building-columns','MPP'],['fas fa-coins','PAJAK'],['fas fa-basket-shopping','BAPOK'],['fas fa-hand-holding-heart','BANTUAN'],['fas fa-graduation-cap','PPDB'],['fas fa-video','CCTV'],['fas fa-bullhorn','WBS'],['fas fa-th','SEMUA']] as $g)
            <div class="mock-item"><div class="mock-ic"><i class="{{ $g[0] }}"></i></div><span>{{ $g[1] }}</span></div>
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
        <div class="phone-ring"></div>
        <div class="fc fc1"><i class="fas fa-star"></i><div><b>{{ $psMap->get('rating')?->metric_value ?? '4.8' }}</b><small>Play Store</small></div></div>
        <div class="fc fc2"><i class="fas fa-download"></i><div><b>{{ $psMap->get('total_installs')?->metric_value ?? '250Rb+' }}</b><small>Unduhan</small></div></div>
        <div class="fc fc3"><i class="fas fa-shield-halved"></i><div><b>Resmi</b><small>Pemkot Bengkulu</small></div></div>
      </div>
    </div>
  </div>
  <div class="hero-wave"><svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0,50 C360,90 1080,10 1440,50 L1440,80 L0,80 Z" fill="#EFF6FF"/></svg></div>
</section>

<!-- INSTANSI BAR -->
@if($instansi->count() > 0)
<div class="logobar">
  <div class="container">
    <p class="lb-label">Terintegrasi dengan instansi resmi Kota Bengkulu</p>
    <div class="lb-list">
      @foreach($instansi as $inst)
      <a href="{{ $inst->url }}" class="lb-item" target="_blank" rel="noopener"><i class="{{ $inst->icon }}"></i> {{ $inst->nama }}</a>
      @endforeach
    </div>
  </div>
</div>
@endif

<!-- FITUR -->
<section class="section" id="fitur">
  <div class="container">
    <div class="sec-head" data-aos="up">
      <div class="sec-chip"><i class="fas fa-sparkles"></i> Fitur Unggulan</div>
      <h2 class="sec-title">Semua Kebutuhan Kota<br><span>Dalam Satu Aplikasi</span></h2>
      <p class="sec-desc">Dari pelayanan administratif hingga pengaduan masyarakat — ADOL hadir untuk mempermudah kehidupan warga Bengkulu setiap hari.</p>
    </div>
    <div class="fitur-grid">
      @foreach($fitur as $i => $f)
      <div class="fitur-card{{ $f->url_instansi ? ' clickable' : '' }}" data-aos="up" data-aos-delay="{{ $i * 50 }}"
        @if($f->url_instansi) onclick="window.open('{{ $f->url_instansi }}','_blank')" @endif>
        <div class="fc-icon" style="background:{{ $f->warna }}1a;color:{{ $f->warna }};"><i class="{{ $f->icon }}"></i></div>
        <h3>{{ $f->nama }}</h3>
        <p>{{ $f->deskripsi }}</p>
        @if($f->url_instansi)<div class="fc-arr"><i class="fas fa-arrow-right"></i></div>@endif
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- CARA KERJA -->
<section class="section steps-section">
  <div class="container">
    <div class="sec-head" data-aos="up">
      <div class="sec-chip"><i class="fas fa-route"></i> Cara Pakai</div>
      <h2 class="sec-title">Mulai dalam<br><span>3 Langkah Mudah</span></h2>
    </div>
    <div class="steps">
      <div class="step" data-aos="up"><div class="step-num">01</div><div class="step-icon"><i class="fas fa-download"></i></div><h3>Unduh Gratis</h3><p>Download ADOL gratis di Google Play atau App Store.</p></div>
      <div class="step-line"></div>
      <div class="step" data-aos="up" data-aos-delay="100"><div class="step-num">02</div><div class="step-icon"><i class="fas fa-id-card"></i></div><h3>Daftar NIK</h3><p>Daftarkan diri menggunakan NIK KTP. Cepat dan aman.</p></div>
      <div class="step-line"></div>
      <div class="step" data-aos="up" data-aos-delay="200"><div class="step-num">03</div><div class="step-icon"><i class="fas fa-rocket"></i></div><h3>Nikmati Layanan</h3><p>Akses 50+ layanan kota kapan saja, di mana saja!</p></div>
    </div>
  </div>
</section>

<!-- TENTANG -->
<section class="tentang-section" id="tentang">
  <div class="container">
    <div class="sec-head" data-aos="up">
      <div class="sec-chip light"><i class="fas fa-info-circle"></i> Tentang Kami</div>
      <h2 class="sec-title white">Mengenal <span>ADOL</span><br>Lebih Dekat</h2>
      <p class="sec-desc light">{{ $settings['tentang_desc'] ?? 'ADOL adalah Super App resmi Pemerintah Kota Bengkulu.' }}</p>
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
    <div class="ps-row" data-aos="up">
      <div class="ps-label"><i class="fab fa-google-play"></i> Data resmi bersumber dari Google Play Console & Google Play Store Publik</div>
      <div class="ps-items">
        @foreach($psMap as $ps)
        <div class="ps-item">
          <strong>{{ $ps->metric_value }}</strong>
          <span>{{ $ps->metric_label }}</span>
          <small>{{ mb_substr($ps->sumber ?? '', 0, 50) }}...</small>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<!-- DOWNLOAD -->
<section class="section dl-section" id="download">
  <div class="container">
    <div class="dl-box" data-aos="up">
      <div>
        <div class="sec-chip"><i class="fas fa-download"></i> Unduh Sekarang</div>
        <h2 class="sec-title">Bergabung dengan<br><span>{{ $psMap->get('total_installs')?->metric_value ?? '250.000+' }} Warga</span></h2>
        <p>Jadilah bagian dari revolusi layanan publik digital Kota Bengkulu!</p>
        <div class="dl-stats">
          <i class="fab fa-google-play"></i>
          <div><strong>{{ $psMap->get('total_installs')?->metric_value ?? '250.000+' }} unduhan</strong><span>Sumber: Google Play Console — Diskominfo Kota Bengkulu</span></div>
          <div style="width:1px;height:30px;background:var(--gray200);"></div>
          <div><strong>Rating {{ $psMap->get('rating')?->metric_value ?? '4.8' }} ★</strong><span>dari {{ $psMap->get('total_reviews')?->metric_value ?? '12.000+' }} ulasan</span></div>
        </div>
        <div class="store-btns">
          <a href="{{ $psLink }}" class="store-btn" style="background:var(--blue);border-color:var(--blue);" target="_blank">
            <i class="fab fa-google-play"></i><div><span>Unduh di</span><strong>Google Play</strong></div>
          </a>
          <a href="{{ $settings['appstore_url'] ?? '#' }}" class="store-btn" style="background:#111;border-color:#111;" target="_blank">
            <i class="fab fa-apple"></i><div><span>Unduh di</span><strong>App Store</strong></div>
          </a>
        </div>
      </div>
      <div class="dl-qr">
        <i class="fas fa-qrcode"></i>
        <p>Scan QR Code</p>
        <small>Arahkan kamera ke QR untuk langsung ke Play Store</small>
        <code>id.go.bengkulukota.adol</code>
      </div>
    </div>
  </div>
</section>

<!-- ULASAN -->
<section class="section ulasan-section" id="ulasan">
  <div class="container">
    <div class="sec-head" data-aos="up">
      <div class="sec-chip"><i class="fas fa-star"></i> Ulasan Warga</div>
      <h2 class="sec-title">Kata Mereka tentang <span>ADOL</span></h2>
      <div class="src-badge"><i class="fab fa-google-play"></i> Dikurasi dari <a href="{{ $psLink }}" target="_blank">halaman publik Google Play Store</a> — nama dianonimkan</div>
    </div>
    <div class="rating-row">
      <div class="rating-box">
        <span class="rating-num">{{ $psMap->get('rating')?->metric_value ?? '4.8' }}</span>
        <div class="rating-stars">@for($i=1;$i<=5;$i++)<i class="{{ $i<=4?'fas':'far' }} fa-star"></i>@endfor</div>
        <span class="rating-count">{{ $psMap->get('total_reviews')?->metric_value ?? '12.000+' }} ulasan</span>
        <a href="{{ $psLink }}" target="_blank" class="rating-link"><i class="fab fa-google-play"></i> Lihat di Play Store</a>
      </div>
    </div>
    <div class="ulasan-grid">
      @foreach($ulasan as $i => $u)
      <div class="ulasan-card" data-aos="up" data-aos-delay="{{ $i * 60 }}">
        <div class="uc-stars">@for($r=0;$r<$u->rating;$r++)<i class="fas fa-star"></i>@endfor</div>
        <p class="uc-text">"{{ $u->ulasan }}"</p>
        <div class="uc-author">
          <div class="uc-av"><i class="fab fa-android"></i></div>
          <div>
            <strong>{{ $u->reviewer_alias ?? 'Pengguna Android' }}</strong>
            <span><i class="fab fa-google-play" style="color:#34A853;font-size:10px"></i> Play Store · {{ $u->tanggal_ulasan ? \Carbon\Carbon::parse($u->tanggal_ulasan)->translatedFormat('M Y') : '' }}</span>
          </div>
        </div>
        <div class="uc-note"><i class="fas fa-info-circle"></i> {{ $u->sumber_note }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section faq-section" id="faq">
  <div class="container">
    <div class="faq-wrap">
      <div class="faq-left" data-aos="right">
        <div class="sec-chip"><i class="fas fa-circle-question"></i> FAQ</div>
        <h2 class="sec-title">Pertanyaan<br>yang Sering<br><span>Ditanyakan</span></h2>
        <p>Tidak menemukan jawaban? Hubungi tim kami langsung.</p>
        <div class="faq-filters">
          <button class="ff-btn active" onclick="filterFaq('semua',this)">Semua</button>
          @foreach($faqKats as $kat)
          <button class="ff-btn" onclick="filterFaq('{{ $kat }}',this)">{{ $kat }}</button>
          @endforeach
        </div>
        <a href="#kontak" class="btn-outline-blue" style="margin-top:22px;">Hubungi Kami <i class="fas fa-arrow-right"></i></a>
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
        <div class="sec-chip"><i class="fas fa-envelope"></i> Kontak</div>
        <h2 class="sec-title">Hubungi<br><span>Tim Kami</span></h2>
        <p>Ada pertanyaan atau saran? Kami siap membantu Anda.</p>
        <div class="ki-list">
          <div class="ki-item"><div class="ki-icon"><i class="fas fa-location-dot"></i></div><div><strong>Alamat</strong><span>{{ $settings['alamat'] ?? '' }}</span></div></div>
          <div class="ki-item"><div class="ki-icon"><i class="fas fa-envelope"></i></div><div><strong>Email</strong><span>{{ $settings['email_kontak'] ?? '' }}</span></div></div>
          <div class="ki-item"><div class="ki-icon"><i class="fas fa-phone"></i></div><div><strong>Telepon</strong><span>{{ $settings['telepon'] ?? '' }}</span></div></div>
        </div>
        <div class="socials">
          <a href="{{ $settings['instagram'] ?? '#' }}" class="soc" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="{{ $settings['facebook'] ?? '#' }}" class="soc" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="{{ $settings['twitter'] ?? '#' }}" class="soc" target="_blank"><i class="fab fa-twitter"></i></a>
          <a href="{{ $settings['youtube'] ?? '#' }}" class="soc" target="_blank"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
      <div class="kontak-form-wrap" data-aos="left">
        @if(session('kontak_success'))
        <div class="form-success"><i class="fas fa-circle-check" style="font-size:20px;flex-shrink:0;"></i><div><strong>Pesan Terkirim!</strong><p>Tim kami akan menghubungi Anda dalam 1x24 jam.</p></div></div>
        @endif
        <form method="POST" action="{{ route('kontak.submit') }}">
          @csrf
          <div class="form-row">
            <div class="form-group"><label>Nama Lengkap *</label><input type="text" name="kontak_nama" placeholder="Nama Anda" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="kontak_email" placeholder="email@domain.com"></div>
          </div>
          <div class="form-group"><label>Subjek</label><input type="text" name="kontak_subjek" placeholder="Tentang apa?"></div>
          <div class="form-group"><label>Pesan *</label><textarea name="kontak_pesan" rows="5" placeholder="Tulis pesan Anda..." required></textarea></div>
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
          <div class="footer-logo">
            <div class="fl-icon">A</div>
            <div><div style="color:#fff;font-weight:800;font-size:16px;">{{ $settings['site_name'] ?? 'ADOL' }}</div><div style="color:rgba(255,255,255,.45);font-size:11px;">Akses Awal</div></div>
          </div>
          <p>Super App resmi Pemerintah Kota Bengkulu. Layanan publik yang cepat, mudah, dan transparan.</p>
          <div class="footer-dl-btns">
            <a href="{{ $psLink }}" class="fdl" target="_blank"><i class="fab fa-google-play"></i> Google Play</a>
            <a href="{{ $settings['appstore_url'] ?? '#' }}" class="fdl" target="_blank"><i class="fab fa-apple"></i> App Store</a>
          </div>
        </div>
        <div class="footer-col">
          <h4>Layanan</h4>
          <ul>@foreach($fitur->take(6) as $f)<li><a href="{{ $f->url_instansi ?? '#fitur' }}" {{ $f->url_instansi ? 'target="_blank"' : '' }}>{{ $f->nama }}</a></li>@endforeach</ul>
        </div>
        <div class="footer-col">
          <h4>Informasi</h4>
          <ul>
            <li><a href="#tentang">Tentang Kami</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="#kontak">Kontak</a></li>
            <li><a href="#download">Unduh Aplikasi</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Sosial Media</h4>
          <div class="footer-socials">
            <a href="{{ $settings['instagram'] ?? '#' }}" target="_blank"><i class="fab fa-instagram"></i> Instagram</a>
            <a href="{{ $settings['facebook'] ?? '#' }}" target="_blank"><i class="fab fa-facebook-f"></i> Facebook</a>
            <a href="{{ $settings['youtube'] ?? '#' }}" target="_blank"><i class="fab fa-youtube"></i> YouTube</a>
          </div>
          <a href="tel:112" class="emergency"><i class="fas fa-phone"></i> 112 — Darurat</a>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <p>© {{ date('Y') }} {{ $settings['site_fullname'] ?? 'ADOL — Super App Kota Bengkulu' }} · Diskominfo Kota Bengkulu</p>
      <p>Melayani dengan <i class="fas fa-heart"></i> untuk seluruh Warga Bengkulu</p>
    </div>
  </div>
</footer>

<button class="back-top" id="backTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fas fa-chevron-up"></i></button>

<script>
window.addEventListener('scroll',()=>{
  document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
  document.getElementById('backTop').classList.toggle('show', window.scrollY > 300);
});
function toggleNav(){ document.getElementById('navLinks').classList.toggle('open'); }
function toggleFaq(btn){ btn.closest('.faq-item').classList.toggle('open'); }
function filterFaq(kat,btn){
  document.querySelectorAll('.ff-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.faq-item').forEach(item=>{
    item.style.display=(kat==='semua'||item.dataset.kat===kat)?'block':'none';
  });
}
const obs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('aos-animate'); } });
},{threshold:.12});
document.querySelectorAll('[data-aos]').forEach(el=>{
  el.style.transitionDelay=(el.dataset.aosDelay||0)+'ms';
  obs.observe(el);
});
</script>
</body>
</html>