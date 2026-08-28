<?php
// Start session and include database
session_start();
require_once 'includes/db.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? '';
$userRole = $_SESSION['user_role'] ?? 'user';
$isAdmin = ($userRole === 'admin');
$isHospital = ($userRole === 'hospital');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FortisVax — Vaccination Management System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --bg-primary: #0a0a0a;
    --bg-secondary: #111111;
    --bg-card: #1a1a1a;
    --text-primary: #e8e8e8;
    --text-secondary: #b0b0b0;
    --text-muted: #888888;
    --border-color: #2a2a2a;
    --accent: #E8763C;
    --accent-hover: #d45c2a;
    --teal: #234F4C;
  }
 
  *{margin:0;padding:0;box-sizing:border-box;}
 
  html{scroll-behavior:smooth;}
 
  body{
    font-family:'Inter',sans-serif;
    background:var(--bg-primary);
    color:var(--text-primary);
    line-height:1.6;
    -webkit-font-smoothing:antialiased;
  }
 
  a{color:inherit;text-decoration:none;}
 
  img{max-width:100%;display:block;}
 
  .wrap{
    max-width:1180px;
    margin:0 auto;
    padding:0 32px;
  }
 
  /* ============================================================
   HEADER - FULLY TRANSPARENT BEFORE SCROLL (Shows hero behind)
   ============================================================ */
  header{
    position: fixed;
    top: 15px;
    left: 50%;
    width: calc(100% - 40px);
    max-width: 1280px;
    z-index: 1000;
    background: transparent !important;
    transform: translateX(-50%);
    animation: slideDown 0.8s ease-out;
    transition: all 0.4s ease-in-out;
    border-radius: 50px;
    padding: 0;
  }

  /* Scrolled state - Dark glass background */
  header.scrolled {
    background: rgba(10, 10, 10, 0.75) !important;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
  }

  @keyframes slideDown {
    from {
      opacity: 0;
      transform: translateX(-50%) translateY(-40px);
    }
    to {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }
  }

  .nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 24px;
    max-width: 1280px;
    margin: 0 auto;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-family: 'Fraunces', serif;
    font-weight: 700;
    font-size: 1.5rem;
  }
  .logo-image img { width: 60px; height: 60px; object-fit: contain; filter: brightness(1.1); }
  header.scrolled .logo-image img { width: 50px; height: 50px; }
  .logo span.tag {
    font-family: monospace; font-size: 0.65rem; font-weight: 500;
    color: var(--accent); letter-spacing: 0.18em; text-transform: uppercase;
    display: block; margin-top: 2px;
  }
  .logo-text { display: flex; flex-direction: column; line-height: 1.1; }
  .logo-text .main-text { font-size: 1.5rem; color: white; }
  header.scrolled .logo-text .main-text { font-size: 1.4rem; }

  .nav-links {
    display: flex;
    align-items: center;
    gap: 36px;
    list-style: none;
  }
  .nav-links a {
    font-size: 0.95rem; font-weight: 500; color: white;
    position: relative; padding: 6px 0; transition: color 0.2s ease;
  }
  .nav-links a::after {
    content: ""; position: absolute; left: 0; bottom: -2px;
    width: 0%; height: 2px; background: var(--accent);
    transition: width 0.25s ease;
  }
  .nav-links a:hover { color: var(--accent); }
  .nav-links a:hover::after { width: 100%; }
  .nav-links a.active { color: var(--accent); }
  .nav-links a.active::after { width: 100%; }

  .nav-cta {
    padding: 10px 22px; border-radius: 999px; font-size: 0.9rem;
    font-weight: 600; background: rgba(255,255,255,0.18);
    color: white; border: 1px solid rgba(255,255,255,0.35);
    transition: all 0.2s ease;
  }
  .nav-cta:hover { background: var(--accent); border-color: var(--accent); color: white; transform: translateY(-2px); }

  .menu-toggle {
    display: none; flex-direction: column; gap: 5px; background: none; border: none; cursor: pointer; padding: 8px; margin-left: 16px;
  }
  .menu-toggle span { width: 24px; height: 2px; border-radius: 2px; background: white; transition: all 0.25s ease; }

  main { padding-top: 0px; }

  /* Account Dropdown */
  .account-dropdown { position: relative; display: inline-block; }
  .account-btn {
    display: flex; align-items: center; gap: 10px;
    padding: 6px 16px 6px 8px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 999px;
    color: white;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: 'Inter', sans-serif;
    font-size: 0.9rem;
  }
  .account-btn:hover { background: rgba(255,255,255,0.15); border-color: var(--accent); }
  .account-btn .user-avatar {
    width: 34px; height: 34px; border-radius: 50%;
    background: var(--accent); color: white;
    display: flex; align-items: center; justify-content: center;
    font-weight: 600; font-size: 0.9rem;
  }
  .account-btn .user-name { font-weight: 500; font-size: 0.9rem; max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .account-btn .dropdown-arrow { width: 16px; height: 16px; transition: transform 0.2s ease; stroke: white; }
  .account-dropdown.open .dropdown-arrow { transform: rotate(180deg); }

  .dropdown-menu {
    position: absolute; top: calc(100% + 8px); right: 0;
    min-width: 220px; background: var(--bg-card);
    border: 1px solid var(--border-color); border-radius: 16px;
    padding: 8px 0; box-shadow: 0 20px 40px rgba(0,0,0,0.6);
    opacity: 0; transform: translateY(-8px) scale(0.98);
    pointer-events: none; transition: all 0.2s ease; z-index: 200;
  }
  .account-dropdown.open .dropdown-menu {
    opacity: 1; transform: translateY(0) scale(1); pointer-events: auto;
  }
  .dropdown-item {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 20px; color: var(--text-secondary);
    text-decoration: none; transition: all 0.15s ease;
    font-size: 0.9rem; cursor: pointer;
  }
  .dropdown-item:hover { background: var(--bg-secondary); color: var(--text-primary); }
  .dropdown-item .icon { font-size: 1.1rem; width: 24px; text-align: center; }
  .dropdown-divider { height: 1px; background: var(--border-color); margin: 6px 16px; }
  .dropdown-item.logout { color: var(--accent); }
  .dropdown-item.logout:hover { background: rgba(232,118,60,0.1); }

  @media (max-width: 1024px) { .nav-links { gap: 28px; } }
  @media (max-width: 920px) { .nav-links { gap: 20px; } }
  @media (max-width: 768px) {
    .nav { padding: 12px 20px; }
    .logo-image img { width: 35px; height: 35px; }
    .logo-text .main-text { font-size: 1.2rem; }
    .nav-links {
      position: fixed; top: 70px; left: 0; right: 0;
      background: rgba(0,0,0,0.95); backdrop-filter: blur(16px);
      flex-direction: column; align-items: center;
      padding: 32px 24px; gap: 24px;
      transform: translateY(-120%); opacity: 0; pointer-events: none;
      transition: all 0.3s ease;
    }
    .nav-links.open { transform: translateY(0); opacity: 1; pointer-events: auto; }
    .nav-links a { color: white !important; font-size: 1.1rem; }
    .nav-links a.active { color: var(--accent) !important; }
    .account-btn .user-name { display: none; }
    .menu-toggle { display: flex; }
  }
  /* ============================================================
   HERO SECTION
   ============================================================ */
  .hero{
    position: relative;
    background: linear-gradient(rgba(35, 79, 76, 0.5), rgba(28, 43, 51, 0.6)), url('https://media.gettyimages.com/id/941762276/photo/doctors-walking-in-clinic.jpg?s=612x612&w=0&k=20&c=OwsH-lT88akwiPOYm1kTVs6c7mXHBUDgUbnQuCssyyg=');
    background-size: cover;
    background-position: center 35%;
    background-repeat: no-repeat;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
  }
 
  .hero-content-centered{
    max-width: 880px;
    margin: 0 auto;
    text-align: center;
    padding: 120px 32px 80px;
  }
 
  .eyebrow-centered {
    font-family:'JetBrains Mono',monospace;
    font-size:0.85rem;
    letter-spacing:0.22em;
    text-transform:uppercase;
    color:var(--coral);
    font-weight:600;
    margin-bottom:24px;
    display:flex;
    align-items:center;
    justify-content: center;
    gap:12px;
  }
 
  .eyebrow-centered::before,
  .eyebrow-centered::after {
    content:"";
    width:32px;
    height:2px;
    background:var(--coral);
  }
 
  .hero-content-centered h1{
    font-family:'Fraunces',serif;
    font-weight:700;
    font-size:clamp(2.8rem,5.5vw,4.8rem);
    line-height:1.1;
    letter-spacing:-0.02em;
    color:white;
    margin-bottom:28px;
    text-shadow: 0 4px 15px rgba(0,0,0,0.3);
  }
 
  .hero-content-centered h1 em{
    font-style:italic;
    font-weight:400;
    color:var(--coral);
  }
 
  .hero-content-centered .lead{
    font-size:1.2rem;
    color:rgba(255,255,245,0.92);
    max-width: 620px;
    margin:0 auto 40px;
    text-shadow: 0 1px 4px rgba(0,0,0,0.25);
    font-weight:400;
    line-height:1.5;
  }
 
  .hero-actions-centered{
    display:flex;
    gap:20px;
    align-items:center;
    justify-content:center;
    flex-wrap:wrap;
    margin-bottom:56px;
  }
 
  .btn-primary{
    background:var(--coral);
    color:white;
    padding:14px 36px;
    border-radius:999px;
    font-weight:600;
    font-size:1rem;
    transition: all 0.2s ease;
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    display: inline-block;
    border: none;
    cursor: pointer;
  }
 
  .btn-primary:hover{
    transform:translateY(-3px);
    background:#d45c2a;
    box-shadow: 0 12px 28px rgba(0,0,0,0.3);
  }
 
  .btn-ghost{
    color:white;
    font-weight:600;
    font-size:1rem;
    display:flex;
    align-items:center;
    gap:8px;
    transition: all 0.2s ease;
    background: rgba(0,0,0,0.25);
    backdrop-filter: blur(8px);
    border-radius: 999px;
    padding: 13px 28px;
    border: 1px solid rgba(255,255,245,0.4);
  }
 
  .btn-ghost:hover{
    gap:12px;
    background: rgba(0,0,0,0.4);
    border-color: var(--coral);
    color: white;
  }
 
  .hero-trust-centered{
    display:flex;
    gap:48px;
    flex-wrap:wrap;
    justify-content: center;
    padding-top:32px;
    border-top:1px solid rgba(255,255,245,0.25);
    max-width: 540px;
    margin: 0 auto;
  }
 
  .hero-trust-centered .stat-num{
    font-family:'Fraunces',serif;
    font-size:2rem;
    font-weight:700;
    color:white;
    line-height:1;
    text-shadow: 0 2px 8px rgba(0,0,0,0.3);
  }
 
  .hero-trust-centered .stat-label{
    font-size:0.8rem;
    color:rgba(255,255,235,0.85);
    margin-top:6px;
    letter-spacing:0.5px;
  }
 
  /* ================= STRIP - GREEN (Original Teal Color) ================= */
  .strip{
    background:var(--teal);
    color:white;
    padding:14px 0;
    overflow:hidden;
  }
 
  .strip-inner{
    display:flex;
    gap:60px;
    font-family:'JetBrains Mono',monospace;
    font-size:0.78rem;
    letter-spacing:0.12em;
    text-transform:uppercase;
    white-space:nowrap;
    animation:scroll-left 32s linear infinite;
  }
 
  @keyframes scroll-left{
    from{transform:translateX(0);}
    to{transform:translateX(-50%);}
  }
 
  .strip-inner span{opacity:0.85;}
  .strip-inner span::after{content:"•";margin-left:60px;color:var(--coral);}
 
  /* ================= SECTIONS ================= */
  section{padding:96px 0;}
 
  .section-head{
    max-width:620px;
    margin-bottom:60px;
  }
 
  .eyebrow{
    font-family:'JetBrains Mono',monospace;
    font-size:0.78rem;
    letter-spacing:0.22em;
    text-transform:uppercase;
    color:var(--coral);
    font-weight:500;
    margin-bottom:18px;
    display:flex;
    align-items:center;
    gap:12px;
  }
 
  .eyebrow::before{
    content:"";
    width:28px;
    height:1px;
    background:var(--coral);
  }
 
  .section-head h2{
    font-family:'Fraunces',serif;
    font-weight:600;
    font-size:clamp(2rem,3.6vw,2.9rem);
    line-height:1.2;
    letter-spacing:-0.01em;
    margin-bottom:16px;
    color:var(--text-primary);
  }
 
  .section-head p{
    color:var(--text-secondary);
    font-size:1.02rem;
  }
 
  /* ---- features ---- */
  .features{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:1px;
    background:var(--border-color);
    border:1px solid var(--border-color);
    border-radius:20px;
    overflow:hidden;
  }
 
  .feature{
    background:var(--bg-card);
    padding:38px 32px;
    transition: all 0.25s ease;
  }
 
  .feature:hover{
    background:var(--bg-card-hover);
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -16px rgba(0,0,0,0.2);
    position: relative;
    z-index: 2;
  }
 
  .feature .ficon{
    width:46px;
    height:46px;
    border-radius:12px;
    background:rgba(255,255,255,0.06);
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:24px;
    transition: background 0.2s;
  }
 
  .feature:hover .ficon {
    background: var(--coral);
  }
 
  .feature:hover .ficon svg {
    stroke: white;
  }
 
  .feature .ficon svg{width:22px;height:22px;stroke:var(--text-secondary); transition: stroke 0.2s;}
 
  .feature h3{
    font-family:'Fraunces',serif;
    font-size:1.2rem;
    font-weight:600;
    margin-bottom:10px;
    color:var(--text-primary);
  }
 
  .feature p{
    font-size:0.93rem;
    color:var(--text-secondary);
    line-height:1.5;
  }
 
  /* ---- how it works ---- */
  .steps{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:36px;
  }
 
  .step{
    position:relative;
    padding-top:54px;
    transition: transform 0.25s ease;
  }
 
  .step:hover {
    transform: translateY(-6px);
  }
 
  .step .step-num{
    font-family:'Fraunces',serif;
    font-size:3.2rem;
    font-weight:300;
    color:var(--text-muted);
    line-height:1;
    position:absolute;
    top:-12px;
    left:0;
    transition: color 0.2s;
  }
 
  .step:hover .step-num {
    color: var(--coral);
  }
 
  .step h3{
    font-family:'Fraunces',serif;
    font-size:1.25rem;
    font-weight:600;
    margin-bottom:10px;
    border-top:1px solid var(--border-color);
    padding-top:22px;
    transition: color 0.2s;
    color:var(--text-primary);
  }
 
  .step:hover h3 {
    color: var(--coral);
  }
 
  .step p{
    font-size:0.94rem;
    color:var(--text-secondary);
  }
 
  /* ---- CTA band - GREEN (Original Teal Color) ---- */
  .cta-band{
    background:var(--teal);
    border-radius:28px;
    padding:64px 56px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:40px;
    flex-wrap:wrap;
    position:relative;
    overflow:hidden;
    transition: box-shadow 0.3s;
  }
 
  .cta-band:hover {
    box-shadow: 0 20px 35px -15px rgba(35,79,76,0.4);
  }
 
  .cta-band::before{
    content:"";
    position:absolute;
    width:340px;
    height:340px;
    border-radius:50%;
    border:1px dashed rgba(250,246,238,0.18);
    top:-120px;
    right:-100px;
  }
 
  .cta-band::after{
    content:"";
    position:absolute;
    width:220px;
    height:220px;
    border-radius:50%;
    border:1px dashed rgba(250,246,238,0.12);
    bottom:-90px;
    right:60px;
  }
 
  .cta-band h2{
    font-family:'Fraunces',serif;
    color:white;
    font-size:clamp(1.8rem,3.4vw,2.6rem);
    font-weight:600;
    max-width:480px;
    line-height:1.2;
    position:relative;
    z-index:1;
  }
 
  .cta-band p{
    color:#C9D6D3;
    margin-top:12px;
    max-width:420px;
    position:relative;
    z-index:1;
  }
 
  .cta-band .btn-primary{
    position:relative;
    z-index:1;
    background: var(--coral);
    color: white;
  }
  .cta-band .btn-primary:hover { background: #d45c2a; transform: translateY(-2px);}
 
  /* ================= FOOTER ================= */
  footer{
    background:var(--bg-secondary);
    color:var(--text-secondary);
    padding-top:72px;
    border-top:1px solid var(--border-color);
  }
 
  .footer-grid{
    display:grid;
    grid-template-columns:1.6fr 1fr 1fr 1.2fr;
    gap:48px;
    padding-bottom:56px;
    border-bottom:1px solid var(--border-color);
  }
 
  .footer-brand .logo .logo-text{color:var(--text-primary);}
  .footer-brand .logo-image img { width: 55px; height: 55px; filter: brightness(1.1); }
  .footer-brand .logo:hover { opacity: 0.85; }
  .footer-brand p{
    margin-top:18px;
    font-size:0.92rem;
    color:var(--text-muted);
    max-width:280px;
    line-height:1.5;
  }
 
  .footer-col h4{
    font-family:'JetBrains Mono',monospace;
    font-size:0.72rem;
    letter-spacing:0.16em;
    text-transform:uppercase;
    color:var(--text-secondary);
    margin-bottom:18px;
    position: relative;
    display: inline-block;
  }
 
  .footer-col h4::after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 28px;
    height: 1.5px;
    background: var(--coral);
    transition: width 0.25s ease;
  }
 
  .footer-col:hover h4::after {
    width: 48px;
  }
 
  .footer-col ul{list-style:none;}
 
  .footer-col ul li{margin-bottom:12px;}
 
  .footer-col ul li a{
    font-size:0.92rem;
    color:var(--text-secondary);
    transition: all 0.2s ease;
    display: inline-block;
    position: relative;
  }
 
  .footer-col ul li a:hover{
    color:var(--coral);
    transform: translateX(4px);
  }
 
  .footer-col .contact-item{
    font-size:0.92rem;
    margin-bottom:16px;
    color:var(--text-secondary);
    transition: transform 0.2s, color 0.2s;
    line-height: 1.3;
  }
 
  .footer-col .contact-item:hover {
    color: var(--text-primary);
    transform: translateX(3px);
  }
 
  .footer-col .contact-item span{
    display:block;
    font-family:'JetBrains Mono',monospace;
    font-size:0.7rem;
    color:var(--text-muted);
    letter-spacing:0.1em;
    text-transform:uppercase;
    margin-bottom:4px;
    transition: color 0.2s;
  }
 
  .footer-col .contact-item:hover span {
    color: var(--text-secondary);
  }
 
  .footer-bottom{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:26px 0 32px;
    font-size:0.82rem;
    color:var(--text-muted);
    flex-wrap:wrap;
    gap:12px;
  }
 
  .footer-bottom .socials{display:flex;gap:14px;}
 
  .footer-bottom .socials a{
    width:34px;height:34px;
    border:1px solid rgba(255,255,255,0.06);
    border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    transition: all 0.25s ease;
  }
 
  .footer-bottom .socials a:hover{
    border-color:var(--coral);
    background:rgba(232,118,60,0.15);
    transform: translateY(-2px);
  }
 
  .footer-bottom .socials svg{
    width:15px;height:15px;
    stroke:var(--text-muted);
    transition: stroke 0.2s;
  }
 
  .footer-bottom .socials a:hover svg {
    stroke: var(--coral);
  }
  /* ================= RESPONSIVE ================= */
  @media (max-width: 1024px) {
    .nav-links {
      gap: 28px;
    }
  }
 
  @media (max-width: 920px){
    .hero-content-centered{padding: 100px 24px 60px;}
    .features{grid-template-columns:1fr;}
    .steps{grid-template-columns:1fr;gap:48px;}
    .footer-grid{grid-template-columns:1fr 1fr;}
    .footer-brand{grid-column:1/-1;}
  }
 
  @media (max-width: 768px){
    .nav {
      padding: 14px 20px;
    }
    
    .logo-image img {
      width: 35px;
      height: 35px;
    }
    
    .logo-text .main-text {
      font-size: 1.2rem;
    }
    
    .nav-links{
      position:fixed;
      top: 70px;
      left: 0;
      right: 0;
      background: rgba(0, 0, 0, 0.95);
      backdrop-filter: blur(16px);
      flex-direction: column;
      align-items: center;
      padding: 32px 24px;
      gap: 24px;
      border-bottom: 1px solid var(--border-color);
      transform: translateY(-120%);
      opacity: 0;
      pointer-events: none;
      transition: all 0.3s ease;
    }
    .nav-links.open{
      transform: translateY(0);
      opacity: 1;
      pointer-events: auto;
    }
    .nav-links a {
      color: var(--text-primary) !important;
      text-shadow: none !important;
      font-size: 1.1rem;
    }
    .nav-links a.active {
      color: var(--coral) !important;
    }
    .nav-buttons {
      display: none;
    }
    .nav-links .nav-cta-mobile{
      display: inline-block;
      background: var(--coral);
      color: white !important;
      padding: 12px 28px;
      border-radius: 999px;
      font-weight: 600;
      margin-top: 8px;
      border: none;
    }
    .menu-toggle{display:flex;}
    
    .hero-content-centered{padding: 90px 20px 50px;}
    .hero-actions-centered{flex-direction: column; gap: 16px;}
    .hero-content-centered .lead{font-size: 1rem;}
    .hero-trust-centered{gap: 24px;}
    .hero-trust-centered .stat-num{font-size: 1.6rem;}
    .footer-grid{grid-template-columns:1fr;gap:36px;}
    section{padding:64px 0;}
    .cta-band{padding:44px 28px; text-align: center; justify-content: center;}
  }
 
  @media (prefers-reduced-motion:reduce){
    *{animation:none !important;transition:none !important;}
  }
 
  :focus-visible{outline:2px solid var(--coral);outline-offset:3px;}
</style>
</head>
<body>
 
<header id="mainHeader">
  <nav class="nav">
    <a href="index.php" class="logo">
      <div class="logo-image"><img src="done.png" alt="FortisVax Logo"></div>
      <span class="logo-text">
        <span class="main-text">FortisVax</span>
        <span class="tag">Vaccination Management</span>
      </span>
    </a>

    <ul class="nav-links" id="navLinks">
      <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
      <li><a href="schedule-vaccine.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'schedule-vaccine.php' ? 'active' : ''; ?>">Schedule Vaccine</a></li>
      <li><a href="about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About</a></li>
      <li><a href="faq.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'faq.php' ? 'active' : ''; ?>">FAQ</a></li>
      <li><a href="contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
      <li><a href="booking-confirmation.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'booking-confirmation.php' ? 'active' : ''; ?>">Booking Confirmation</a></li>
    </ul>

    <div class="nav-cta" style="display:flex; gap:12px; background:transparent; border:none;">
      <?php if ($isLoggedIn): ?>
        <div class="account-dropdown" id="accountDropdown">
          <button class="account-btn" onclick="toggleDropdown()">
            <span class="user-avatar"><?php echo strtoupper(substr($userName, 0, 1)); ?></span>
            <span class="user-name"><?php echo htmlspecialchars($userName); ?></span>
            <svg class="dropdown-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="dropdown-menu" id="dropdownMenu">
            <div class="dropdown-item" style="cursor:default; background:transparent;">
              <div style="display:flex; flex-direction:column; line-height:1.3;">
                <strong style="color:var(--text-primary);"><?php echo htmlspecialchars($userName); ?></strong>
                <span style="font-size:0.75rem; color:var(--text-muted);"><?php echo htmlspecialchars($userEmail); ?></span>
              </div>
            </div>
            <div class="dropdown-divider"></div>

<a href="profile.php" class="dropdown-item">
    <span class="icon"><i class="fas fa-user"></i></span>
    My Profile
</a>

<a href="booking-confirmation.php" class="dropdown-item">
    <span class="icon"><i class="fas fa-calendar-check"></i></span>
    My Bookings
</a>

<?php if ($isAdmin): ?>
    <div class="dropdown-divider"></div>
    <a href="admin/dashboard.php" class="dropdown-item">
        <span class="icon"><i class="fas fa-user-shield"></i></span>
        Admin Panel
    </a>
<?php endif; ?>

<?php if ($isHospital): ?>
    <div class="dropdown-divider"></div>
    <a href="hospital/dashboard.php" class="dropdown-item">
        <span class="icon"><i class="fas fa-hospital"></i></span>
        Hospital Dashboard
    </a>
<?php endif; ?>

<div class="dropdown-divider"></div>

<a href="logout.php" class="dropdown-item logout">
    <span class="icon"><i class="fas fa-right-from-bracket"></i></span>
    Logout
</a>
      <?php else: ?>
        <a href="login.php" style="padding:10px 22px; background:rgba(255,255,255,0.18); border-radius:999px; color:white; text-decoration:none;">Login</a>
        <a href="signup.php" style="padding:10px 22px; background:#E8763C; border-radius:999px; color:white; text-decoration:none;">Signup</a>
      <?php endif; ?>
    </div>

    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </nav>
</header>
 
<main>
  <!-- ================= HERO SECTION ================= -->
  <section class="hero">
    <div class="hero-content-centered">
      <div class="eyebrow-centered">Dose by dose, on record</div>
      <h1>Every shot, <em>tracked</em>.<br>Every visit, <em>on time</em>.</h1>
      <p class="lead">FortisVax keeps vaccination schedules, certificates and reminders in one place — for clinics that need fewer missed doses and patients who'd rather not keep a paper trail.</p>
 
      <div class="hero-actions-centered">
        <a href="schedule-vaccine.php" class="btn-primary">Schedule a vaccine</a>
        <a href="about.php" class="btn-ghost">How FortisVax works →</a>
      </div>
 
      <div class="hero-trust-centered">
        <div>
          <div class="stat-num">12,400+</div>
          <div class="stat-label">doses recorded</div>
        </div>
        <div>
          <div class="stat-num">98.6%</div>
          <div class="stat-label">on-time second doses</div>
        </div>
        <div>
          <div class="stat-num">24/7</div>
          <div class="stat-label">slot availability</div>
        </div>
      </div>
    </div>
  </section>
 
  <!-- ================= MARQUEE STRIP ================= -->
  <div class="strip">
    <div class="strip-inner">
      <span>Online slot booking</span>
      <span>Digital immunisation card</span>
      <span>Automated reminders</span>
      <span>Verified certificates</span>
      <span>Stock &amp; dose tracking</span>
      <span>Online slot booking</span>
      <span>Digital immunisation card</span>
      <span>Automated reminders</span>
      <span>Verified certificates</span>
      <span>Stock &amp; dose tracking</span>
    </div>
  </div>
 
  <!-- ================= FEATURES ================= -->
  <section id="features">
    <div class="wrap">
      <div class="section-head">
        <div class="eyebrow">What FortisVax handles</div>
        <h2>One record for every dose, from booking to certificate.</h2>
        <p>Built for clinics and health centres that need a single, reliable view of who's due, who's done, and what's left in stock.</p>
      </div>
 
      <div class="features">
        <div class="feature"><div class="ficon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></div><h3>Slot booking</h3><p>Patients pick a centre, date and time — no phone calls, no waiting lists, just an open slot grid updated in real time.</p></div>
        <div class="feature"><div class="ficon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 2v6m0 0a4 4 0 0 1 4 4v2H8v-2a4 4 0 0 1 4-4Z"/><path d="M5 14h14l-1 7H6l-1-7Z"/></svg></div><h3>Dose tracking</h3><p>Every dose, batch number and administering centre is logged against the patient's record automatically.</p></div>
        <div class="feature"><div class="ficon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div><h3>Reminders</h3><p>Email and SMS nudges go out automatically as the next dose date approaches — no manual follow-up required.</p></div>
        <div class="feature"><div class="ficon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 15l2 2 4-4"/></svg></div><h3>Digital certificates</h3><p>Generate a verified, downloadable immunisation certificate the moment a course of doses is complete.</p></div>
        <div class="feature"><div class="ficon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="M3.27 6.96 12 12l8.73-5.04M12 22.08V12"/></svg></div><h3>Inventory view</h3><p>Live stock counts by vaccine type and centre, so a fully-booked day never runs short on doses.</p></div>
        <div class="feature"><div class="ficon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><h3>Staff dashboard</h3><p>Front-desk and clinical staff see the day's appointments, walk-ins and overdue patients in one queue.</p></div>
      </div>
    </div>
  </section>
 
  <!-- ================= HOW IT WORKS ================= -->
  <section id="how-it-works">
    <div class="wrap">
      <div class="section-head"><div class="eyebrow">From booking to certificate</div><h2>Three steps, one record that follows the patient.</h2><p>The same flow whether it's a first dose, a booster, or a routine top-up — nothing gets re-typed and nothing gets lost.</p></div>
      <div class="steps"><div class="step"><div class="step-num">01</div><h3>Book a slot</h3><p>Choose a vaccine, a nearby centre and an open time. Confirmation arrives instantly by email.</p></div><div class="step"><div class="step-num">02</div><h3>Get vaccinated</h3><p>Staff check the patient in, administer the dose, and log the batch number against the visit.</p></div><div class="step"><div class="step-num">03</div><h3>Record updates</h3><p>The patient's card updates automatically, the next dose is scheduled, and a reminder is queued.</p></div></div>
    </div>
  </section>
 
  <!-- ================= CTA ================= -->
  <section id="cta">
    <div class="wrap"><div class="cta-band"><div><h2>Ready for your next dose?</h2><p>Pick a centre and a time that works — your record will be waiting when you arrive.</p></div><a href="schedule-vaccine.php" class="btn-primary">Schedule Vaccine</a></div></div>
  </section>
</main>
 
<footer>
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="index.php" class="logo">
          <div class="logo-image">
            <img src="done.png" alt="FortisVax Logo">
          </div>
          <span class="logo-text">FortisVax</span>
        </a>
        <p>A vaccination management system for clinics and health centres — booking, dose tracking, reminders and digital certificates in one place.</p>
      </div>
      <div class="footer-col"><h4>Navigate</h4><ul><li><a href="index.php">Home</a></li><li><a href="schedule-vaccine.php">Schedule Vaccine</a></li><li><a href="about.php">About</a></li><li><a href="faq.php">FAQ</a></li><li><a href="contact.php">Contact</a></li></ul></div>
      <div class="footer-col"><h4>Resources</h4><ul><li><a href="hospital-login.php">Hospital Registration</a></li><li><a href="faq.php">Certificates</a></li><li><a href="about.php">For clinics</a></li><li><a href="contact.php">Support</a></li></ul></div>
      <div class="footer-col"><h4>Contact</h4><div class="contact-item"><span>Email</span>support@fortisvax.com</div><div class="contact-item"><span>Phone</span>+92 21 0000 0000</div><div class="contact-item"><span>Hours</span>Mon – Sat, 9am – 6pm</div></div>
    </div>
    <div class="footer-bottom"><div>© 2026 FortisVax. All rights reserved.</div><div class="socials"><a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a><a href="#" aria-label="Twitter / X"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M4 4l16 16M20 4 4 20"/></svg></a><a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/><path d="M10 9v12M10 13a4 4 0 0 1 8 0v8"/></svg></a></div></div>
  </div>
</footer>
 
<script>
const menuToggle = document.getElementById('menuToggle');
  const navLinks = document.getElementById('navLinks');
  const header = document.getElementById('mainHeader');

  menuToggle.addEventListener('click', () => {
    const isOpen = navLinks.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', isOpen);
  });

  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('open');
      menuToggle.setAttribute('aria-expanded', 'false');
    });
  });

  window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 50);
  });

  function toggleDropdown() {
    const dropdown = document.getElementById('accountDropdown');
    if (dropdown) dropdown.classList.toggle('open');
  }

  document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('accountDropdown');
    if (dropdown && !dropdown.contains(e.target)) {
      dropdown.classList.remove('open');
    }
  });
</script>
 
</body>
</html>