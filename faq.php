<?php
// Start session and include database
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FAQ — FortisVax</title>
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
 
  section{padding:96px 0;}
 
  .section-head{
    max-width:620px;
    margin-bottom:48px;
  }
 
  .section-head .eyebrow{margin-bottom:14px;}
 
  .section-head h2{
    font-family:'Fraunces',serif;
    font-weight:600;
    font-size:clamp(1.7rem,3vw,2.3rem);
    line-height:1.2;
    letter-spacing:-0.01em;
    margin-bottom:14px;
    color:var(--text-primary);
  }
 
  .section-head p{
    color:var(--text-secondary);
    font-size:1rem;
  }
 
  /* ================= HERO BAND - GREEN (Original Teal Color) ================= */
  .hero-band {
    background: var(--teal-deep);
    border-radius:28px;
    padding:56px 48px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:40px;
    flex-wrap:wrap;
    position:relative;
    overflow:hidden;
    transition: box-shadow 0.3s;
    margin-top: 0;
    margin-bottom: 48px;
  }
  .hero-band:hover { box-shadow: 0 20px 35px -15px rgba(35,79,76,0.4); }
  .hero-band::before{content:"";position:absolute;width:340px;height:340px;border-radius:50%;border:1px dashed rgba(250,246,238,0.18);top:-120px;right:-100px;}
  .hero-band::after{content:"";position:absolute;width:220px;height:220px;border-radius:50%;border:1px dashed rgba(250,246,238,0.12);bottom:-90px;right:60px;}
  .hero-band .hero-content { position:relative; z-index:1; max-width: 580px; }
  .hero-band h1{
    font-family:'Fraunces',serif;
    color:var(--cream);
    font-size:clamp(2rem,4vw,3.2rem);
    font-weight:600;
    line-height:1.2;
    margin-bottom:16px;
  }
  .hero-band h1 em{font-style:italic;font-weight:300;color:var(--sage);}
  .hero-band .lead{
    font-size:1rem;
    color:#C9D6D3;
    line-height:1.5;
    max-width:520px;
  }
  .hero-band .btn-primary{position:relative;z-index:1; background: var(--coral); white-space: nowrap;}
  .hero-band .btn-primary:hover { background: #d45c2a; transform: translateY(-2px);}
 
  /* jump links with enhanced hover */
  .faq-jump{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-top: 32px;
    margin-bottom: 20px;
  }
 
  .faq-jump a{
    font-family:'JetBrains Mono',monospace;
    font-size:0.74rem;
    letter-spacing:0.08em;
    text-transform:uppercase;
    color:var(--text-primary);
    background:var(--bg-card);
    border:1px solid var(--border-color);
    padding:10px 18px;
    border-radius:999px;
    transition:all 0.2s ease;
  }
 
  .faq-jump a:hover{
    border-color:var(--coral);
    color:var(--coral);
    background:var(--bg-card-hover);
    transform:translateY(-2px);
  }
 
  /* ================= FAQ LAYOUT ================= */
  .faq-section{
    padding:64px 0;
    border-bottom:1px solid var(--border-color);
  }
 
  .faq-section:last-of-type{border-bottom:none;}
 
  .faq-grid{
    display:grid;
    grid-template-columns:300px 1fr;
    gap:64px;
    align-items:start;
  }
 
  .faq-grid .section-head{margin-bottom:0;}
 
  .faq-grid .section-head .num{
    font-family:'Fraunces',serif;
    font-size:2.6rem;
    font-weight:300;
    color:var(--text-muted);
    line-height:1;
    display:block;
    margin-bottom:14px;
    transition: color 0.2s, transform 0.2s;
  }
 
  .faq-section:hover .section-head .num {
    color: var(--coral);
  }
 
  /* accordion with enhanced hover effects - Dark */
  .faq-list{
    display:flex;
    flex-direction:column;
    gap:1px;
    background:var(--border-color);
    border:1px solid var(--border-color);
    border-radius:20px;
    overflow:hidden;
  }
 
  .faq-item{
    background:var(--bg-card);
    transition: background 0.2s;
  }
 
  .faq-item:hover {
    background:var(--bg-card-hover);
  }
 
  .faq-item summary{
    list-style:none;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    padding:22px 28px;
    cursor:pointer;
    font-family:'Fraunces',serif;
    font-weight:600;
    font-size:1.05rem;
    color:var(--text-primary);
    transition:color 0.2s ease, padding-left 0.2s;
  }
 
  .faq-item summary::-webkit-details-marker{display:none;}
 
  .faq-item summary:hover{
    color:var(--coral);
    padding-left: 32px;
  }
 
  .faq-item summary .q-icon{
    flex-shrink:0;
    width:30px;
    height:30px;
    border-radius:50%;
    border:1px solid var(--border-color);
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    transition: all 0.2s ease;
  }
 
  .faq-item summary:hover .q-icon {
    border-color: var(--coral);
    background: rgba(232,118,60,0.12);
  }
 
  .faq-item summary .q-icon::before,
  .faq-item summary .q-icon::after{
    content:"";
    position:absolute;
    background:var(--text-secondary);
    transition:background 0.2s ease, transform 0.3s ease;
  }
 
  .faq-item summary .q-icon::before{width:12px;height:1.5px;}
  .faq-item summary .q-icon::after{width:1.5px;height:12px;}
 
  .faq-item summary:hover .q-icon::before,
  .faq-item summary:hover .q-icon::after {
    background: var(--coral);
  }
 
  .faq-item[open] summary .q-icon{
    border-color:var(--coral);
    background:rgba(232,118,60,0.15);
  }
 
  .faq-item[open] summary .q-icon::before,
  .faq-item[open] summary .q-icon::after{background:var(--coral);}
 
  .faq-item[open] summary .q-icon::after{transform:scaleY(0);}
 
  .faq-item[open] summary{color:var(--coral);}
 
  .faq-answer{
    padding:0 28px 28px;
    max-width:620px;
    font-size:0.95rem;
    color:var(--text-secondary);
    animation: fadeSlide 0.3s ease-out;
  }
 
  @keyframes fadeSlide {
    from { opacity: 0; transform: translateY(-6px); }
    to { opacity: 1; transform: translateY(0); }
  }
 
  .faq-answer p{margin-bottom:12px;}
  .faq-answer p:last-child{margin-bottom:0;}
 
  .faq-answer ul{
    margin:8px 0 0 0;
    padding-left:20px;
    display:flex;
    flex-direction:column;
    gap:6px;
  }
 
  /* ================= CTA - GREEN (Original Teal Color) ================= */
  .cta-band{
    background: var(--teal-deep);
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
    .faq-grid{grid-template-columns:1fr;gap:24px;}
    .footer-grid{grid-template-columns:1fr 1fr;}
    .footer-brand{grid-column:1/-1;}
    .hero-band { padding: 40px 32px; }
    .hero-band .hero-content { max-width: 100%; }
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
    .hero-band { flex-direction: column; align-items: flex-start; padding: 32px 24px; }
    .hero-band .btn-primary { align-self: flex-start; }
    .faq-section{padding:44px 0;}
    .faq-item summary{padding:18px 20px;font-size:0.98rem;gap:14px;}
    .faq-answer{padding:0 20px 20px;}
    .footer-grid{grid-template-columns:1fr;gap:36px;}
    section{padding:64px 0;}
    .cta-band{padding:44px 28px;}
    .faq-jump { margin-top: 24px; }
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
 
  <!-- ================= HERO BAND ================= -->
  <div class="wrap" style="padding-top: 30px;">
    <div class="hero-band">
      <div class="hero-content">
        <div class="eyebrow">Frequently Asked Question</div>
        <h1>Answers, <em>before</em> you have to ask.</h1>
        <p class="lead">Everything patients and clinic staff usually want to know about booking, records, certificates and privacy on FortisVax. Can't find it here? The Contact page will get you to a person.</p>
      </div>
      <a href="contact.php" class="btn-primary">Contact support</a>
    </div>
  
    <div class="faq-jump">
      <a href="#booking">Booking &amp; slots</a>
      <a href="#records">Records &amp; doses</a>
      <a href="#certificates">Certificates</a>
      <a href="#privacy">Privacy &amp; data</a>
      <a href="#account">Account &amp; support</a>
    </div>
  </div>
 
  <!-- ================= BOOKING ================= -->
  <section class="faq-section" id="booking">
    <div class="wrap">
      <div class="faq-grid">
        <div class="section-head">
          <span class="num">01</span>
          <div class="eyebrow">Booking &amp; slots</div>
          <h2>Scheduling a vaccine</h2>
          <p>How slots work, what to expect on the day, and how to make changes.</p>
        </div>
 
        <div class="faq-list">
          <details class="faq-item" open>
            <summary>How do I book a vaccine appointment?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Go to the Schedule Vaccine page, choose the vaccine you need, pick a nearby centre, and select an open date and time from the live slot grid. You'll get a confirmation by email as soon as it's booked — no phone call required.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>Can I reschedule or cancel a booking?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Yes. Open the confirmation email and use the manage booking link to pick a new slot or cancel. Changes made more than 24 hours before the appointment don't affect your dose schedule.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>What should I bring to my appointment?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Bring a form of ID and your booking confirmation (digital or printed). If you've been vaccinated elsewhere before, mention it at check-in so staff can add it to your record.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>What if there are no slots available at my centre?</summary>
            <div class="faq-answer">
              <p>Slot availability updates in real time, so fully booked days often free up as other patients reschedule. You can also check nearby centres from the same booking page — the record stays the same no matter which centre you visit.</p>
            </div>
          </details>
        </div>
      </div>
    </div>
  </section>
 
  <!-- ================= RECORDS ================= -->
  <section class="faq-section" id="records">
    <div class="wrap">
      <div class="faq-grid">
        <div class="section-head">
          <span class="num">02</span>
          <div class="eyebrow">Records &amp; doses</div>
          <h2>Your immunisation record</h2>
          <p>How FortisVax tracks doses, schedules and reminders.</p>
        </div>
 
        <div class="faq-list">
          <details class="faq-item" open>
            <summary>How does FortisVax know when my next dose is due?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Each vaccine has a standard dosing interval. When a dose is logged, FortisVax calculates the next due date automatically and adds it to your record — no manual entry needed.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>Will I be reminded before my next dose is due?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Yes. Reminders are sent by email (and SMS, if you've added a phone number) as the due date approaches. You can adjust reminder preferences from your account settings.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>Can I add doses I received before joining FortisVax?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Yes. Bring details of your previous doses — vaccine name and date is enough — to your first appointment, and staff can add them to your record so your schedule stays accurate.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>What happens if I miss a scheduled dose?</summary>
            <div class="faq-answer">
              <p>Nothing is lost. The dose stays marked as "upcoming" on your record, reminders continue, and you can book a new slot whenever you're ready. There's no need to restart a course unless a clinician advises otherwise.</p>
            </div>
          </details>
        </div>
      </div>
    </div>
  </section>
 
  <!-- ================= CERTIFICATES ================= -->
  <section class="faq-section" id="certificates">
    <div class="wrap">
      <div class="faq-grid">
        <div class="section-head">
          <span class="num">03</span>
          <div class="eyebrow">Certificates</div>
          <h2>Digital certificates</h2>
          <p>Getting, sharing and verifying proof of vaccination.</p>
        </div>
 
        <div class="faq-list">
          <details class="faq-item" open>
            <summary>How do I get my vaccination certificate?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Once a vaccine course is marked complete on your record, a verified certificate is generated automatically. You'll find it under Certificates in your account, ready to download as a PDF.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>Is the certificate accepted as official proof?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Each certificate includes a unique reference number and verification stamp tied to your clinic's record, so it can be checked against the original entry if needed. Acceptance for travel or work purposes depends on the requirements of the organisation requesting it.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>I think there's an error on my certificate — what do I do?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Contact the clinic that administered the dose, or reach out via the Contact page. Certificates are regenerated automatically once the underlying record is corrected.</p>
            </div>
          </details>
        </div>
      </div>
    </div>
  </section>
 
  <!-- ================= PRIVACY ================= -->
  <section class="faq-section" id="privacy">
    <div class="wrap">
      <div class="faq-grid">
        <div class="section-head">
          <span class="num">04</span>
          <div class="eyebrow">Privacy &amp; data</div>
          <h2>How your data is handled</h2>
          <p>What's stored, who can see it, and how it's protected.</p>
        </div>
 
        <div class="faq-list">
          <details class="faq-item" open>
            <summary>Who can see my vaccination record?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Only you and the clinics administering your doses can view your full record. Records are not shared with third parties, employers, or advertisers.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>Is my information encrypted?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Yes. Records are encrypted both in transit and at rest, and access is limited to authenticated patients and authorised clinic staff.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>Can I request a copy or deletion of my data?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Yes. You can request an export of your full record, or ask for your account to be closed and personal data removed, from the Contact page. Some records may be retained where required by health regulations.</p>
            </div>
          </details>
        </div>
      </div>
    </div>
  </section>
 
  <!-- ================= ACCOUNT & SUPPORT ================= -->
  <section class="faq-section" id="account">
    <div class="wrap">
      <div class="faq-grid">
        <div class="section-head">
          <span class="num">05</span>
          <div class="eyebrow">Account &amp; support</div>
          <h2>Account &amp; getting help</h2>
          <p>Logging in, updating details, and reaching the team.</p>
        </div>
 
        <div class="faq-list">
          <details class="faq-item" open>
            <summary>Do I need an account to book a vaccine?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>You can book your first appointment as a guest using your name and contact details. A FortisVax account is created automatically so your record and certificates are saved for future visits.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>How do I update my contact details?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Sign in and go to Account settings to update your email, phone number or address. Reminders and certificates will be sent to your updated details going forward.</p>
            </div>
          </details>
 
          <details class="faq-item">
            <summary>What if I have a question that isn't covered here?<span class="q-icon"></span></summary>
            <div class="faq-answer">
              <p>Visit the Contact page — our support team responds to email enquiries within one business day, and phone support is available during clinic hours.</p>
            </div>
          </details>
        </div>
      </div>
    </div>
  </section>
 
  <!-- ================= CTA ================= -->
  <section id="cta">
    <div class="wrap">
      <div class="cta-band">
        <div>
          <h2>Still have a question?</h2>
          <p>Our support team is happy to help with anything not covered above.</p>
        </div>
        <a href="contact.php" class="btn-primary">Contact us</a>
      </div>
    </div>
  </section>
 
</main>
 
<!-- ================= FOOTER ================= -->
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
 
      <div class="footer-col">
        <h4>Navigate</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="schedule-vaccine.php">Schedule Vaccine</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="faq.php">FAQ</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
 
      <div class="footer-col">
        <h4>Resources</h4>
        <ul>
          <li><a href="hospital-login.php">Hospital Registration</a></li>
          <li><a href="faq.php#certificates">Certificates</a></li>
          <li><a href="about.php">For clinics</a></li>
          <li><a href="contact.php">Support</a></li>
        </ul>
      </div>
 
      <div class="footer-col">
        <h4>Contact</h4>
        <div class="contact-item">
          <span>Email</span>
          support@fortisvax.com
        </div>
        <div class="contact-item">
          <span>Phone</span>
          +92 21 0000 0000
        </div>
        <div class="contact-item">
          <span>Hours</span>
          Mon – Sat, 9am – 6pm
        </div>
      </div>
    </div>
 
    <div class="footer-bottom">
      <div>© 2026 FortisVax. All rights reserved.</div>
      <div class="socials">
        <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
        <a href="#" aria-label="Twitter / X"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l16 16M20 4 4 20"/></svg></a>
        <a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/><path d="M10 9v12M10 13a4 4 0 0 1 8 0v8"/></svg></a>
      </div>
    </div>
  </div>
</footer>
 
<script>
  // Open the relevant accordion item and scroll to it when navigating via hash
  if (window.location.hash) {
    const target = document.querySelector(window.location.hash);
    if (target) {
      target.scrollIntoView({ behavior: 'smooth' });
    }
  }
</script>
 
</body>
</html>