<?php
// Start session and include database
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About — FortisVax</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --cream:#FAF6EE;
    --ink:#1C2B33;
    --teal:#2F6F6B;
    --teal-deep:#234F4C;
    --coral:#E8763C;
    --sage:#A9C2A4;
    --line:#DCD4C4;
    --paper:#FFFFFF;
    
    /* Dark Theme Override */
    --bg-primary:#0a0a0a;
    --bg-secondary:#111111;
    --bg-card:#1a1a1a;
    --bg-card-hover:#222222;
    --text-primary:#e8e8e8;
    --text-secondary:#b0b0b0;
    --text-muted:#888888;
    --border-color:#2a2a2a;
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
   MOBILE HAMBURGER MENU
   ============================================================ */
.menu-toggle {
  display: none;
  flex-direction: column;
  gap: 5px;
  background: none;
  border: none;
  cursor: pointer;
  padding: 8px;
  margin-left: 16px;
}

.menu-toggle span {
  width: 24px;
  height: 2px;
  border-radius: 2px;
  background: white;
  transition: all 0.25s ease;
}

/* ============================================================
   RESPONSIVE - TABLET & MOBILE
   ============================================================ */
@media (max-width: 768px) {
  .nav {
    padding: 12px 20px;
  }
  
  .logo-image img {
    width: 35px;
    height: 35px;
  }
  
  .logo-text .main-text {
    font-size: 1.2rem;
  }
  
  .nav-links {
    position: fixed;
    top: 70px;
    left: 0;
    right: 0;
    background: rgba(0,0,0,0.95);
    backdrop-filter: blur(16px);
    flex-direction: column;
    align-items: center;
    padding: 32px 24px;
    gap: 24px;
    transform: translateY(-120%);
    opacity: 0;
    pointer-events: none;
    transition: all 0.3s ease;
  }
  
  .nav-links.open {
    transform: translateY(0);
    opacity: 1;
    pointer-events: auto;
  }
  
  .nav-links a {
    color: white !important;
    font-size: 1.1rem;
  }
  
  .nav-links a.active {
    color: var(--coral) !important;
  }
  
  .menu-toggle {
    display: flex;
  }
}
  main { padding-top: 80px; }
 
  /* ================= SHARED ================= */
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
 
  .btn-primary{
    background:var(--coral);
    color:white;
    padding:15px 32px;
    border-radius:999px;
    font-weight:600;
    font-size:0.98rem;
    transition:transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow:0 10px 24px -10px rgba(232,118,60,0.55);
    display:inline-block;
  }
 
  .btn-primary:hover{transform:translateY(-2px);box-shadow:0 14px 28px -10px rgba(232,118,60,0.6);}
 
  .btn-ghost{
    color:var(--coral);
    font-weight:600;
    font-size:0.98rem;
    display:flex;
    align-items:center;
    gap:8px;
    padding:15px 4px;
    transition:gap 0.2s ease;
  }
 
  .btn-ghost:hover{gap:13px;}
 
  section{padding:96px 0;}
 
  .section-head{
    max-width:620px;
    margin-bottom:60px;
  }
 
  .section-head .eyebrow{margin-bottom:14px;}
 
  .section-head h2{
    font-family:'Fraunces',serif;
    font-weight:600;
    font-size:clamp(2rem,3.6vw,2.9rem);
    line-height:1.18;
    letter-spacing:-0.01em;
    margin-bottom:16px;
    color:var(--text-primary);
  }
 
  .section-head p{
    color:var(--text-secondary);
    font-size:1.02rem;
  }
 
  .section-head.centered{margin:0 auto 60px;text-align:center;}
  .section-head.centered .eyebrow{justify-content:center;}
  .section-head.centered .eyebrow::before{display:none;}
 
  /* ================= HERO SECTION ================= */
  .hero-split{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:56px;
    align-items:center;
    padding:64px 0 48px;
    border-bottom:1px solid var(--border-color);
  }

  .hero-split > :first-child { order: 1; }
  .hero-split > :last-child { order: 2; }
 
  .hero-image{
    position:relative;
    border-radius:32px;
    overflow:hidden;
    box-shadow:0 25px 45px -20px rgba(0,0,0,0.6);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
 
  .hero-image:hover {
    transform: scale(1.01);
    box-shadow:0 30px 55px -22px rgba(0,0,0,0.7);
  }
 
  .hero-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    aspect-ratio:4/3;
    transition: transform 0.5s ease;
  }
 
  .hero-image:hover img {
    transform: scale(1.02);
  }
 
  .hero-content{
    display:flex;
    flex-direction:column;
    gap:24px;
  }
 
  .hero-content .eyebrow {
    margin-bottom: 0;
  }
 
  .hero-content h1{
    font-family:'Fraunces',serif;
    font-weight:600;
    font-size:clamp(2.4rem,4.5vw,3.8rem);
    line-height:1.1;
    letter-spacing:-0.015em;
    margin-bottom:8px;
    color:var(--text-primary);
  }
 
  .hero-content h1 em{
    font-style:italic;
    font-weight:300;
    color:var(--coral);
  }
 
  .hero-content .lead{
    font-size:1.08rem;
    color:var(--text-secondary);
    max-width:520px;
    line-height:1.5;
    margin-bottom:12px;
  }
 
  .hero-stats{
    display:flex;
    gap:32px;
    margin-top:20px;
    flex-wrap:wrap;
  }
 
  .hero-stat{
    border-left:2px solid var(--coral);
    padding-left:16px;
    transition: transform 0.2s ease;
  }
 
  .hero-stat:hover {
    transform: translateX(4px);
  }
 
  .hero-stat-number{
    font-family:'Fraunces',serif;
    font-size:1.9rem;
    font-weight:700;
    color:var(--text-primary);
    line-height:1;
    margin-bottom:6px;
  }
 
  .hero-stat-label{
    font-size:0.8rem;
    text-transform:uppercase;
    letter-spacing:0.08em;
    color:var(--text-muted);
    font-weight:500;
  }
 
  /* ================= STORY ================= */
  .story-grid{
    display:grid;
    grid-template-columns:1.1fr 0.9fr;
    gap:64px;
    align-items:center;
  }
 
  .story-copy .eyebrow{margin-bottom:18px;}
 
  .story-copy h2{
    font-family:'Fraunces',serif;
    font-weight:600;
    font-size:clamp(1.9rem,3.2vw,2.6rem);
    line-height:1.2;
    letter-spacing:-0.01em;
    margin-bottom:20px;
    color:var(--text-primary);
  }
 
  .story-copy p{
    color:var(--text-secondary);
    font-size:1rem;
    margin-bottom:18px;
    max-width:480px;
  }
 
  .story-copy p:last-child{margin-bottom:0;}
 
  /* ---- story visual: annotated record card ---- */
  .story-visual{
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:420px;
  }
 
  .story-card{
    width:100%;
    max-width:380px;
    background:var(--bg-card);
    border:1px solid var(--border-color);
    border-radius:18px;
    padding:32px 30px;
    box-shadow:0 30px 60px -28px rgba(0,0,0,0.5);
    position:relative;
    z-index:2;
    transition: transform 0.25s ease, box-shadow 0.3s ease;
  }
 
  .story-card:hover {
    transform: translateY(-5px);
    box-shadow:0 35px 60px -25px rgba(0,0,0,0.6);
  }
 
  .story-card .card-top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    border-bottom:1px dashed var(--border-color);
    padding-bottom:18px;
    margin-bottom:20px;
  }
 
  .story-card .card-title{
    font-family:'Fraunces',serif;
    font-weight:600;
    font-size:1.1rem;
    color:var(--text-primary);
  }
 
  .story-card .card-sub{
    font-family:'JetBrains Mono',monospace;
    font-size:0.68rem;
    color:var(--text-muted);
    letter-spacing:0.06em;
    margin-top:4px;
    text-transform:uppercase;
  }
 
  .story-card .seal{
    width:54px;
    height:54px;
    border-radius:50%;
    border:2px solid var(--coral);
    display:flex;
    align-items:center;
    justify-content:center;
    transform:rotate(-12deg);
    flex-shrink:0;
    transition: transform 0.2s ease;
  }
 
  .story-card .seal:hover {
    transform: rotate(-6deg) scale(1.02);
  }
 
  .story-card .seal-inner{
    font-family:'JetBrains Mono',monospace;
    font-size:0.58rem;
    font-weight:700;
    letter-spacing:0.08em;
    color:var(--coral);
    text-align:center;
    line-height:1.2;
    text-transform:uppercase;
  }
 
  .story-stat-row{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    padding:14px 0;
    border-bottom:1px solid var(--border-color);
    transition: background 0.2s ease, padding-left 0.2s;
    border-radius: 6px;
  }
 
  .story-stat-row:hover {
    background: rgba(255,255,255,0.04);
    padding-left: 8px;
  }
 
  .story-stat-row:last-child{border-bottom:none;padding-bottom:0;}
 
  .story-stat-row .label{
    font-size:0.88rem;
    color:var(--text-muted);
  }
 
  .story-stat-row .value{
    font-family:'Fraunces',serif;
    font-size:1.5rem;
    font-weight:600;
    color:var(--text-primary);
  }
 
  .story-tag{
    position:absolute;
    background:var(--bg-card);
    color:var(--text-primary);
    font-family:'JetBrains Mono',monospace;
    font-size:0.7rem;
    padding:10px 16px;
    border-radius:12px;
    box-shadow:0 14px 30px -12px rgba(0,0,0,0.6);
    z-index:3;
    display:flex;
    align-items:center;
    gap:8px;
    border:1px solid var(--border-color);
    transition: transform 0.2s ease, background 0.2s;
  }
 
  .story-tag:hover {
    transform: translateY(-3px);
    background: var(--coral);
    color: white;
    border-color: var(--coral);
  }
 
  .story-tag.t1{top:18px;right:-8px;}
  .story-tag.t2{bottom:34px;left:-14px;}
 
  .story-tag .dot{
    width:8px;height:8px;border-radius:50%;background:var(--coral);
    animation:pulse 1.8s infinite ease-in-out;
  }
 
  @keyframes pulse{
    0%,100%{opacity:1;transform:scale(1);}
    50%{opacity:0.4;transform:scale(0.8);}
  }
 
  .story-ring{
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    border:1px dashed var(--border-color);
    z-index:1;
  }
 
  /* ================= VALUES ================= */
  .values{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:1px;
    background:var(--border-color);
    border:1px solid var(--border-color);
    border-radius:20px;
    overflow:hidden;
  }
 
  .value-card{
    background:var(--bg-card);
    padding:36px 28px;
    transition: all 0.25s ease;
  }
 
  .value-card:hover {
    background:var(--bg-card-hover);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px -12px rgba(0,0,0,0.3);
    position: relative;
    z-index: 1;
  }
 
  .value-card .vicon{
    width:46px;
    height:46px;
    border-radius:12px;
    background:rgba(255,255,255,0.06);
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:22px;
    transition: background 0.2s, transform 0.2s;
  }
 
  .value-card:hover .vicon {
    background: var(--coral);
  }
 
  .value-card:hover .vicon svg {
    stroke: white;
  }
 
  .value-card .vicon svg{width:22px;height:22px;stroke:var(--text-secondary); transition: stroke 0.2s;}
 
  .value-card h3{
    font-family:'Fraunces',serif;
    font-size:1.1rem;
    font-weight:600;
    margin-bottom:8px;
    color:var(--text-primary);
  }
 
  .value-card p{
    font-size:0.9rem;
    color:var(--text-secondary);
  }
 
  /* ================= TIMELINE ================= */
  .timeline{
    position:relative;
    max-width:760px;
  }
 
  .timeline::before{
    content:"";
    position:absolute;
    left:11px;
    top:10px;
    bottom:10px;
    width:1px;
    background:var(--border-color);
  }
 
  .timeline-item{
    position:relative;
    padding-left:48px;
    padding-bottom:48px;
    transition: transform 0.2s ease;
  }
 
  .timeline-item:hover {
    transform: translateX(5px);
  }
 
  .timeline-item:last-child{padding-bottom:0;}
 
  .timeline-item::before{
    content:"";
    position:absolute;
    left:3px;
    top:6px;
    width:18px;
    height:18px;
    border-radius:50%;
    background:var(--bg-primary);
    border:2px solid var(--coral);
    z-index:1;
    transition: transform 0.2s, background 0.2s;
  }
 
  .timeline-item:hover::before {
    transform: scale(1.2);
    background: var(--coral);
  }
 
  .timeline-year{
    font-family:'JetBrains Mono',monospace;
    font-size:0.78rem;
    letter-spacing:0.12em;
    color:var(--coral);
    font-weight:600;
    margin-bottom:6px;
    display:block;
  }
 
  .timeline-item h3{
    font-family:'Fraunces',serif;
    font-size:1.2rem;
    font-weight:600;
    margin-bottom:8px;
    transition: color 0.2s;
    color:var(--text-primary);
  }
 
  .timeline-item:hover h3 {
    color: var(--coral);
  }
 
  .timeline-item p{
    font-size:0.95rem;
    color:var(--text-secondary);
    max-width:560px;
  }
 
  /* ================= STATS BAND - GREEN (Original Teal Color) ================= */
  .stats-band{
    background:var(--teal-deep);
    border-radius:28px;
    padding:64px 56px;
    position:relative;
    overflow:hidden;
    transition: box-shadow 0.3s;
  }
 
  .stats-band:hover {
    box-shadow: 0 20px 35px -15px rgba(35,79,76,0.4);
  }
 
  .stats-band::before{
    content:"";
    position:absolute;
    width:340px;
    height:340px;
    border-radius:50%;
    border:1px dashed rgba(250,246,238,0.14);
    top:-140px;
    left:-100px;
  }
 
  .stats-band-head{
    position:relative;
    z-index:1;
    max-width:520px;
    margin-bottom:48px;
  }
 
  .stats-band-head .eyebrow{color:var(--coral);}
 
  .stats-band-head h2{
    font-family:'Fraunces',serif;
    color:var(--cream);
    font-size:clamp(1.8rem,3.2vw,2.5rem);
    font-weight:600;
    line-height:1.25;
    margin-bottom:12px;
  }
 
  .stats-band-head p{color:#C9D6D3;font-size:0.98rem;}
 
  .stats-row{
    position:relative;
    z-index:1;
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:32px;
  }
 
  .stats-row .stat{
    border-left:1px solid rgba(250,246,238,0.16);
    padding-left:24px;
    transition: transform 0.2s ease;
  }
 
  .stats-row .stat:hover {
    transform: translateY(-3px);
  }
 
  .stats-row .stat-num{
    font-family:'Fraunces',serif;
    font-size:2.4rem;
    font-weight:600;
    color:var(--cream);
    line-height:1;
    margin-bottom:8px;
  }
 
  .stats-row .stat-label{
    font-size:0.85rem;
    color:#9FB5B1;
  }
 
  /* ================= CTA - GREEN (Original Teal Color) ================= */
  .cta-band{
    background:var(--teal-deep);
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
    color:var(--cream);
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
  section{
    padding-top: 0px;
  }
 
  .cta-band .btn-primary{position:relative;z-index:1; background: var(--coral);}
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
  @media (max-width:920px){
    .hero-split{
      grid-template-columns:1fr;
      gap:40px;
      text-align:center;
    }
    .hero-split > :first-child { order: 1; }
    .hero-split > :last-child { order: 2; }
    .hero-content{text-align:center; align-items:center;}
    .hero-content .lead{margin-left:auto; margin-right:auto;}
    .hero-stats{justify-content:center;}
    .story-grid{grid-template-columns:1fr;}
    .story-visual{min-height:380px;order:-1;}
    .values{grid-template-columns:1fr 1fr;}
    .stats-row{grid-template-columns:1fr 1fr;gap:32px 24px;}
    .footer-grid{grid-template-columns:1fr 1fr;}
    .footer-brand{grid-column:1/-1;}
  }
 
  @media (max-width:768px){
    .nav { padding: 12px 20px; }
    .logo-image img { width: 35px; height: 35px; }
    .logo-text .main-text { font-size: 1.2rem; }
    .nav-links {
      position: fixed; top: 70px; left: 0; right: 0;
      background: rgba(0,0,0,0.95); backdrop-filter: blur(16px);
      flex-direction: column; align-items: center; padding: 32px 24px; gap: 24px;
      transform: translateY(-120%); opacity: 0; pointer-events: none;
      transition: all 0.3s ease;
    }
    .nav-links.open { transform: translateY(0); opacity: 1; pointer-events: auto; }
    .nav-links a { color: white !important; font-size: 1.1rem; }
    .nav-links a.active { color: var(--coral) !important; }
    .menu-toggle { display: flex; }
    .hero-split{padding:32px 0;}
    .values{grid-template-columns:1fr;}
    .stats-row{grid-template-columns:1fr 1fr;}
    .stats-band{padding:44px 28px;}
    .footer-grid{grid-template-columns:1fr;gap:36px;}
    section{padding:30px 0;}
    .cta-band{padding:44px 28px;}
    .values .value-card:last-child { margin-bottom: 0; }
    main { padding-top: 70px; }
  }
 
  @media (prefers-reduced-motion:reduce){
    *{animation:none !important;transition:none !important;}
  }
 
  :focus-visible{outline:2px solid var(--coral);outline-offset:3px;}
</style>
</head>
<body>
 
<?php include 'header.php'; ?>
 
<main>
  <!-- ================= HERO SECTION: CONTENT (LEFT) + IMAGE (RIGHT) ================= -->
  <section class="hero-section">
    <div class="wrap">
      <div class="hero-split">
        <!-- Content block: appears on the left side -->
        <div class="hero-content">
          <div class="eyebrow">About FortisVax</div>
          <h1>A record that follows the <em>patient</em>, not the paperwork.</h1>
          <p class="lead">FortisVax started as a simple question from a busy clinic front desk: why does every patient have to remember their own vaccination history? We built a system so the record remembers it for them.</p>
          <div class="hero-stats">
            <div class="hero-stat">
              <div class="hero-stat-number">38+</div>
              <div class="hero-stat-label">Clinics onboard</div>
            </div>
            <div class="hero-stat">
              <div class="hero-stat-number">12.4k</div>
              <div class="hero-stat-label">Doses recorded</div>
            </div>
            <div class="hero-stat">
              <div class="hero-stat-number">98.6%</div>
              <div class="hero-stat-label">On-time boosters</div>
            </div>
          </div>
        </div>
        <!-- Image block: appears on the right side -->
        <div class="hero-image">
          <img src="https://media.gettyimages.com/id/1345604444/photo/vaccinated-child-showing-shoulder-after-shot.jpg?s=612x612&w=0&k=20&c=PNWZvf2Sg6Jml0GKeVi_xzh9tg5OWDKBbIIpGXICgxE=" alt="Medical team reviewing digital vaccination records" style="width:100%; height:auto; display:block;">
        </div>
      </div>
    </div>
  </section>
 
  <!-- ================= STORY SECTION ================= -->
  <section id="story">
    <div class="wrap">
      <div class="story-grid">
        <div class="story-copy">
          <div class="eyebrow">Why we exist</div>
          <h2>Built from a clinic front desk, not a boardroom.</h2>
          <p>FortisVax began with a small immunisation clinic that was tracking second doses on a wall calendar and a stack of handwritten cards. Patients missed boosters, staff chased paper trails, and certificates took days to issue.</p>
          <p>We rebuilt that process as software: one record per patient, updated the moment a dose is given, with reminders and certificates generated automatically. What started as a fix for one clinic now runs the same way for every centre on the platform.</p>
          <p>The goal hasn't changed — fewer missed doses, less paperwork, and a record patients can actually find when they need it.</p>
        </div>
        <div class="story-visual">
          <div class="story-ring"></div>
          <div class="story-card">
            <div class="card-top"><div><div class="card-title">FortisVax, in numbers</div><div class="card-sub">Platform overview · 2026</div></div><div class="seal"><div class="seal-inner">Since<br>2022</div></div></div>
            <div class="story-stat-row"><span class="label">Partner clinics</span><span class="value">38</span></div>
            <div class="story-stat-row"><span class="label">Doses on record</span><span class="value">12,400+</span></div>
            <div class="story-stat-row"><span class="label">On-time second doses</span><span class="value">98.6%</span></div>
          </div>
          <div class="story-tag t1"><span class="dot"></span> Live record sync</div>
        </div>
      </div>
    </div>
  </section>
 
  <!-- ================= VALUES SECTION ================= -->
  <section id="values">
    <div class="wrap"><div class="section-head"><div class="eyebrow">What guides the build</div><h2>Four things we don't compromise on.</h2><p>Every feature we ship gets checked against these before it reaches a clinic or a patient.</p></div>
      <div class="values"><div class="value-card"><div class="vicon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg></div><h3>Privacy first</h3><p>Patient records are encrypted and only visible to the patient and their administering clinic — never sold, never shared.</p></div>
        <div class="value-card"><div class="vicon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div><h3>Accuracy by design</h3><p>Dose dates, batch numbers and intervals are validated automatically, so a missed field can't become a missed booster.</p></div>
        <div class="value-card"><div class="vicon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div><h3>Always available</h3><p>Booking, records and certificates are online around the clock — no waiting for office hours to check a status.</p></div>
        <div class="value-card"><div class="vicon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><h3>Clinic-first support</h3><p>Onboarding and day-to-day help are included for every clinic — no tiered plans or hidden fees.</p></div>
      </div>
    </div>
  </section>
 
  <!-- ================= TIMELINE SECTION ================= -->
  <section id="journey"><div class="wrap"><div class="section-head"><div class="eyebrow">Our journey</div><h2>From one clinic to a connected network.</h2><p>A short history of how FortisVax grew — and where it's headed next.</p></div>
    <div class="timeline"><div class="timeline-item"><span class="timeline-year">2022</span><h3>A paper problem, digitised</h3><p>FortisVax launched as an internal tool for a single clinic, replacing wall-calendar dose tracking with a shared digital record.</p></div>
    <div class="timeline-item"><span class="timeline-year">2023</span><h3>Reminders &amp; online booking</h3><p>Automated SMS and email reminders went live, alongside a public booking page so patients could pick their own slots.</p></div>
    <div class="timeline-item"><span class="timeline-year">2024–2025</span><h3>Network expansion</h3><p>More clinics joined the platform, sharing a common record format and a live view of vaccine stock across centres.</p></div>
    <div class="timeline-item"><span class="timeline-year">2026</span><h3>Digital certificates</h3><p>Verified, downloadable immunisation certificates now generate automatically the moment a dose course is complete.</p></div>
    </div></div>
  </section>
 
  <!-- ================= STATS BAND ================= -->
  <section id="impact"><div class="wrap"><div class="stats-band"><div class="stats-band-head"><div class="eyebrow">The platform today</div><h2>A small team, a growing network, and one record per patient.</h2><p>Numbers we keep an eye on every week — because behind each one is a dose that was given on time.</p></div>
    <div class="stats-row"><div class="stat"><div class="stat-num">38</div><div class="stat-label">partner clinics</div></div><div class="stat"><div class="stat-num">12,400+</div><div class="stat-label">doses recorded</div></div><div class="stat"><div class="stat-num">98.6%</div><div class="stat-label">on-time second doses</div></div><div class="stat"><div class="stat-num">24/7</div><div class="stat-label">booking &amp; support</div></div></div></div></div>
  </section>
 
  <!-- ================= CTA ================= -->
  <section id="cta"><div class="wrap"><div class="cta-band"><div><h2>Want FortisVax at your clinic?</h2><p>Get in touch and we'll walk you through onboarding — most clinics are live within a week.</p></div><a href="contact.php" class="btn-primary">Contact us</a></div></div></section>
 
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

 
</body>
</html>