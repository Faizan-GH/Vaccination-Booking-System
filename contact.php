<?php
// Start session and include database
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact — FortisVax</title>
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
 
  .wrap{max-width:1180px;margin:0 auto;padding:0 32px;}
 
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
 
  /* ================= PAGE HEADER ================= */
  .eyebrow{
    font-family:'JetBrains Mono',monospace;font-size:0.78rem;letter-spacing:0.22em;
    text-transform:uppercase;color:var(--coral);font-weight:500;margin-bottom:18px;
    display:flex;align-items:center;gap:12px;
  }
  .eyebrow::before{content:"";width:28px;height:1px;background:var(--coral);}
 
  /* Hero CTA band - GREEN (Original Teal Color) */
  .hero-band {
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
    margin-top: 0;
    margin-bottom: 0;
  }
  .hero-band:hover { box-shadow: 0 20px 35px -15px rgba(35,79,76,0.4); }
  .hero-band::before{content:"";position:absolute;width:340px;height:340px;border-radius:50%;border:1px dashed rgba(250,246,238,0.18);top:-120px;right:-100px;}
  .hero-band::after{content:"";position:absolute;width:220px;height:220px;border-radius:50%;border:1px dashed rgba(250,246,238,0.12);bottom:-90px;right:60px;}
  .hero-band .hero-content { position:relative; z-index:1; max-width: 600px; }
  .hero-band h1{
    font-family:'Fraunces',serif;
    color:var(--cream);
    font-size:clamp(1.8rem,3.4vw,2.6rem);
    font-weight:600;
    line-height:1.2;
    margin-bottom:16px;
  }
  .hero-band h1 em{font-style:italic;font-weight:300;color:var(--sage);}
  .hero-band p{color:#C9D6D3; font-size:1rem; max-width:500px;}
  .hero-band .btn-primary{position:relative;z-index:1; background: var(--coral);}
  .hero-band .btn-primary:hover { background: #d45c2a; transform: translateY(-2px);}
 
  /* ================= CONTACT SECTION ================= */
  #contact{padding:80px 0 100px;}
 
  .contact-grid{
    display:grid;
    grid-template-columns:1fr 1.2fr;
    gap:48px;
    align-items:start;
  }
 
  /* Info column */
  .contact-info{display:flex;flex-direction:column;gap:24px;}
 
  .info-card{
    background:var(--bg-card);
    border:1px solid var(--border-color);
    border-radius:20px;
    padding:28px;
    transition: all 0.25s ease;
  }
  .info-card:hover{
    transform:translateY(-4px);
    box-shadow:0 16px 28px -16px rgba(0,0,0,0.3);
    border-color: var(--coral);
  }
 
  .info-card .ic-row{display:flex;gap:16px;align-items:flex-start;}
 
  .ic-icon{
    width:48px;height:48px;border-radius:16px;
    background:rgba(255,255,255,0.06);
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;
    transition: background 0.2s, transform 0.2s;
  }
  .info-card:hover .ic-icon { background: var(--coral); }
  .info-card:hover .ic-icon svg { stroke: white; }
  .ic-icon svg{width:22px;height:22px;stroke:var(--text-secondary); transition: stroke 0.2s;}
 
  .info-card h4{
    font-family:'JetBrains Mono',monospace;font-size:0.7rem;letter-spacing:0.16em;
    text-transform:uppercase;color:var(--coral);margin-bottom:8px;
  }
  .info-card p, .info-card a{font-size:1rem;color:var(--text-primary); font-weight:500;}
  .info-card a:hover{color:var(--coral); text-decoration: underline;}
  .info-card .sub{font-size:0.85rem;color:var(--text-muted);margin-top:6px;}
 
  .map-card{
    border:1px solid var(--border-color);
    border-radius:20px;
    overflow:hidden;
    height:220px;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .map-card:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -12px rgba(0,0,0,0.2); }
  .map-card iframe{width:100%;height:100%;border:0;display:block;}
 
  /* Form column */
  .form-card{
    background:var(--bg-card);
    border:1px solid var(--border-color);
    border-radius:24px;
    padding:44px 40px;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .form-card:hover { box-shadow: 0 20px 30px -18px rgba(0,0,0,0.3); }
 
  .form-card h2{
    font-family:'Fraunces',serif;font-weight:600;font-size:1.8rem;
    margin-bottom:8px;color:var(--text-primary);
  }
  .form-card .form-sub{color:var(--text-secondary);font-size:0.95rem;margin-bottom:32px;}
 
  .form-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
 
  .field{display:flex;flex-direction:column;gap:8px;margin-bottom:20px;}
  .field label{
    font-family:'JetBrains Mono',monospace;font-size:0.7rem;letter-spacing:0.14em;
    text-transform:uppercase;color:var(--text-secondary);font-weight:600;
  }
  .field input, .field select, .field textarea{
    font-family:'Inter',sans-serif;
    font-size:0.96rem;
    padding:14px 18px;
    border:1px solid var(--border-color);
    border-radius:14px;
    background:var(--bg-primary);
    color:var(--text-primary);
    transition: all 0.2s ease;
  }
  .field textarea{resize:vertical;min-height:130px;}
  .field input:focus, .field select:focus, .field textarea:focus{
    outline:none;
    border-color:var(--teal);
    box-shadow:0 0 0 3px rgba(47,111,107,0.2);
    background: var(--bg-secondary);
  }
  .field input:hover, .field select:hover, .field textarea:hover {
    border-color: var(--coral);
  }
  .field input::placeholder, .field textarea::placeholder{color:var(--text-muted);}
 
  .form-foot{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:12px;}
  .form-note{font-size:0.85rem;color:var(--text-muted);}
 
  .btn-primary{
    background:var(--coral);color:white;padding:14px 34px;border-radius:999px;
    font-weight:600;font-size:0.98rem;border:none;cursor:pointer;
    transition:transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow:0 8px 20px -10px rgba(232,118,60,0.5);
  }
  .btn-primary:hover{transform:translateY(-2px);box-shadow:0 14px 28px -10px rgba(232,118,60,0.6); background: #d45c2a;}
 
  .form-success{
    display:none;
    margin-top:24px;
    padding:14px 20px;
    border-radius:16px;
    background:rgba(169,194,164,0.15);
    border:1px solid var(--teal-deep);
    color:var(--text-primary);
    font-size:0.92rem;
    font-weight:500;
  }
  .form-success.show{display:block;}
 
  /* ---- CTA band (secondary) - GREEN (Original Teal Color) ---- */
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
 
  .cta-band:hover { box-shadow: 0 20px 35px -15px rgba(35,79,76,0.4); }
 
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
 
  /* ================= FAQ STRIP - GREEN (Original Teal Color) ================= */
  #quick-faq{padding:0 0 100px;}
  .quick-faq-band{
    background:var(--teal-deep);
    border-radius:24px;
    padding:48px;
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    gap:32px;
    color:var(--cream);
    transition: box-shadow 0.2s;
  }
  .quick-faq-band:hover { box-shadow: 0 16px 28px -12px rgba(35,79,76,0.3); }
  .quick-faq-band .qf-head{grid-column:1/-1;}
  .quick-faq-band .qf-head h2{font-family:'Fraunces',serif;font-weight:600;font-size:1.8rem;margin-bottom:6px;}
  .quick-faq-band .qf-head p{color:#C9D6D3;max-width:480px;}
  .qf-item {
    transition: transform 0.2s;
  }
  .qf-item:hover { transform: translateY(-3px); }
  .qf-item h4{font-family:'JetBrains Mono',monospace;font-size:0.68rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--sage);margin-bottom:10px; transition: color 0.2s;}
  .qf-item:hover h4 { color: var(--coral); }
  .qf-item p{font-size:0.92rem;color:#C9D6D3; line-height: 1.5;}
 
  /* ================= FOOTER ================= */
  footer{background:var(--bg-secondary);color:var(--text-secondary);padding-top:72px;border-top:1px solid var(--border-color);}
  .footer-grid{display:grid;grid-template-columns:1.6fr 1fr 1fr 1.2fr;gap:48px;padding-bottom:56px;border-bottom:1px solid var(--border-color);}
  .footer-brand .logo .logo-text{color:var(--text-primary);}
  .footer-brand .logo-image img { width: 55px; height: 55px; filter: brightness(1.1); }
  .footer-brand .logo:hover{opacity:0.85;}
  .footer-brand p{margin-top:18px;font-size:0.92rem;color:var(--text-muted);max-width:280px;line-height:1.5;}
  .footer-col h4{font-family:'JetBrains Mono',monospace;font-size:0.72rem;letter-spacing:0.16em;text-transform:uppercase;color:var(--text-secondary);margin-bottom:18px;position:relative;display:inline-block;}
  .footer-col h4::after{content:'';position:absolute;bottom:-6px;left:0;width:28px;height:1.5px;background:var(--coral);transition:width 0.25s ease;}
  .footer-col:hover h4::after{width:48px;}
  .footer-col ul{list-style:none;}
  .footer-col ul li{margin-bottom:12px;}
  .footer-col ul li a{font-size:0.92rem;color:var(--text-secondary);transition:all 0.2s ease;display:inline-block;position:relative;}
  .footer-col ul li a:hover{color:var(--coral);transform:translateX(4px);}
  .footer-col ul li a::before{content:"—";opacity:0;margin-right:0;transition:opacity 0.2s, margin-right 0.2s;display:inline-block;width:0;overflow:hidden;}
  .footer-col ul li a:hover::before{opacity:0.7;margin-right:8px;width:auto;color:var(--coral);}
  .footer-col .contact-item{font-size:0.92rem;margin-bottom:16px;color:var(--text-secondary);transition:transform 0.2s, color 0.2s;line-height:1.3;}
  .footer-col .contact-item:hover{color:var(--text-primary);transform:translateX(3px);}
  .footer-col .contact-item span{display:block;font-family:'JetBrains Mono',monospace;font-size:0.7rem;color:var(--text-muted);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:4px;transition:color 0.2s;}
  .footer-col .contact-item:hover span{color:var(--text-secondary);}
  .footer-bottom{display:flex;justify-content:space-between;align-items:center;padding:26px 0 32px;font-size:0.82rem;color:var(--text-muted);flex-wrap:wrap;gap:12px;}
  .footer-bottom .socials{display:flex;gap:14px;}
  .footer-bottom .socials a{width:34px;height:34px;border:1px solid rgba(255,255,255,0.06);border-radius:50%;display:flex;align-items:center;justify-content:center;transition:all 0.25s ease;}
  .footer-bottom .socials a:hover{border-color:var(--coral);background:rgba(232,118,60,0.15);transform:translateY(-2px);}
  .footer-bottom .socials svg{width:15px;height:15px;stroke:var(--text-muted);transition:stroke 0.2s;}
  .footer-bottom .socials a:hover svg{stroke:var(--coral);}
 
  /* ================= RESPONSIVE ================= */
  @media (max-width:920px){
    .contact-grid{grid-template-columns:1fr;}
    .quick-faq-band{grid-template-columns:1fr 1fr;}
    .footer-grid{grid-template-columns:1fr 1fr;}
    .footer-brand{grid-column:1/-1;}
    .hero-band { padding: 44px 32px; }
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
    .hero-band { padding: 36px 28px; flex-direction: column; text-align: center; }
    .hero-band .hero-content { text-align: center; }
    .hero-band .btn-primary { align-self: center; }
    .hero-band h1 { font-size: 1.8rem; }
    .form-card{padding:28px 22px;}
    .form-row{grid-template-columns:1fr;}
    .quick-faq-band{grid-template-columns:1fr;padding:32px 24px;}
    .footer-grid{grid-template-columns:1fr;gap:36px;}
    #contact { padding: 48px 0 64px; }
    .quick-faq-band .qf-head h2 { font-size: 1.5rem; }
    main { padding-top: 70px; }
  }
 
  @media (prefers-reduced-motion:reduce){*{animation:none !important;transition:none !important;}}
 
  :focus-visible{outline:2px solid var(--coral);outline-offset:3px;}
  
</style>
</head>
<body>
 
<?php include 'header.php'; ?>

<main>
 
  <!-- ================= HERO BAND (Fixed Layout) ================= -->
  <div class="wrap" style="padding-top: 30px;">
    <div class="hero-band">
      <div class="hero-content">
        <div class="eyebrow">For Contact</div>
        <h1>We're here to <em>help</em>, every step of the way.</h1>
        <p>Questions about bookings, certificates, or partnering your clinic with FortisVax — our team typically replies within one business day.</p>
      </div>
      <a href="schedule-vaccine.php" class="btn-primary">Schedule Vaccine</a>
    </div>
  </div>
 
  <!-- ================= CONTACT SECTION ================= -->
  <section id="contact">
    <div class="wrap">
      <div class="contact-grid">
 
        <!-- Info column -->
        <div class="contact-info">
          <div class="info-card">
            <div class="ic-row">
              <div class="ic-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="m4 6 8 7 8-7"/></svg>
              </div>
              <div>
                <h4>Email</h4>
                <a href="mailto:support@fortisvax.com">support@fortisvax.com</a>
                <div class="sub">For general enquiries and support</div>
              </div>
            </div>
          </div>
 
          <div class="info-card">
            <div class="ic-row">
              <div class="ic-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.18 4.18 2 2 0 0 1 4.16 2h3a2 2 0 0 1 2 1.72c.13.95.36 1.88.68 2.78a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.32 1.83.55 2.78.68A2 2 0 0 1 22 16.92Z"/></svg>
              </div>
              <div>
                <h4>Phone</h4>
                <a href="tel:+922100000000">+92 21 0000 0000</a>
                <div class="sub">Mon – Sat, 9am – 6pm</div>
              </div>
            </div>
          </div>
 
          <div class="info-card">
            <div class="ic-row">
              <div class="ic-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
              </div>
              <div>
                <h4>Head Office</h4>
                <p>Plot 12, Block 4, Clifton</p>
                <div class="sub">Karachi, Sindh, Pakistan</div>
              </div>
            </div>
          </div>
 
          <div class="map-card">
            <iframe
              src="https://www.google.com/maps?q=Clifton,Karachi,Pakistan&output=embed"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="FortisVax location map">
            </iframe>
          </div>
        </div>
 
        <!-- Form column -->
        <div class="form-card">
          <h2>Send us a message</h2>
          <p class="form-sub">Fill in the form below and a member of our team will get back to you shortly.</p>
 
          <form id="contactForm">
            <div class="form-row">
              <div class="field">
                <label for="fullName">Full name</label>
                <input type="text" id="fullName" name="fullName" placeholder="A. Khan" required>
              </div>
              <div class="field">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>
              </div>
            </div>
 
            <div class="form-row">
              <div class="field">
                <label for="phone">Phone number</label>
                <input type="tel" id="phone" name="phone" placeholder="+92 3xx xxxxxxx">
              </div>
              <div class="field">
                <label for="topic">Subject</label>
                <select id="topic" name="topic" required>
                  <option value="" disabled selected>Choose a topic</option>
                  <option value="booking">Booking & scheduling</option>
                  <option value="certificate">Certificates & records</option>
                  <option value="clinic">Clinic partnership</option>
                  <option value="other">Other</option>
                </select>
              </div>
            </div>
 
            <div class="field">
              <label for="message">Message</label>
              <textarea id="message" name="message" placeholder="How can we help?" required></textarea>
            </div>
 
            <div class="form-foot">
              <button type="submit" class="btn-primary">Send message</button>
              <div class="form-note">We typically respond within 1 business day.</div>
            </div>
 
            <div class="form-success" id="formSuccess">Thanks — your message has been received. We'll be in touch soon.</div>
          </form>
        </div>
 
      </div>
    </div>
  </section>
 
  <!-- ================= QUICK FAQ ================= -->
  <section id="quick-faq">
    <div class="wrap">
      <div class="quick-faq-band">
        <div class="qf-head">
          <h2>Before you reach out</h2>
          <p>A few quick answers that might save you a message — full details are on our FAQ page.</p>
        </div>
        <div class="qf-item">
          <h4>Booking issues</h4>
          <p>Check your confirmation email for your slot reference, or rebook directly from the Schedule Vaccine page.</p>
        </div>
        <div class="qf-item">
          <h4>Lost certificate</h4>
          <p>Log in with your patient ID and download a fresh copy from your immunisation record — no need to email us.</p>
        </div>
        <div class="qf-item">
          <h4>For clinics</h4>
          <p>Interested in onboarding your centre to FortisVax? Mention "Clinic partnership" in the form above.</p>
        </div>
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
          <li><a href="faq.php">Certificates</a></li>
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
  const form = document.getElementById('contactForm');
  const success = document.getElementById('formSuccess');

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    success.classList.add('show');
    form.reset();
    setTimeout(() => {
      success.classList.remove('show');
    }, 5000);
  });
</script>
 
</body>
</html>