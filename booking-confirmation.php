<?php
require_once 'includes/db.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$user_id = $_SESSION['user_id'] ?? null;
$user_email = $_SESSION['user_email'] ?? '';

// Get all bookings for this user from database
$bookings = [];
if ($isLoggedIn) {
    try {
        $pdo = getDB();
        // Get all bookings for this user (by user_id or email)
        $stmt = $pdo->prepare("
            SELECT * FROM appointments 
            WHERE user_id = ? OR email = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$user_id, $user_email]);
        $bookings = $stmt->fetchAll();
    } catch (PDOException $e) {
        // Handle error silently
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Confirmation — FortisVax</title>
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
   HEADER CSS - All styles used in the header
   ============================================================ */

/* Header Container - Floating Glass Effect */
header {
  position: fixed;
  top: 15px;
  left: 50%;
  transform: translateX(-50%);
  animation: slideDown 0.8s ease-out;
  width: calc(100% - 40px);
  max-width: 1280px;
  z-index: 1000;
  background: rgba(20,20,20,0.55);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 50px;
  box-shadow: 0 10px 30px rgba(0, 120, 255, 0.18), 0 0 50px rgba(0, 120, 255, 0.12);
}

/* Scrolled State - More opaque */
header.scrolled {
  background: rgba(15,15,15,0.75);
  box-shadow: 0 15px 35px rgba(0, 120, 255, 0.25), 0 0 70px rgba(0, 120, 255, 0.18);
  border: 1px solid rgba(0,120,255,0.15);
}

/* Slide Down Animation */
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

/* Navigation Bar */
.nav {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 24px;
  max-width: 1280px;
  margin: 0 auto;
}

/* ============================================================
   LOGO STYLES
   ============================================================ */
.logo {
  display: flex;
  align-items: center;
  gap: 12px;
  font-family: 'Fraunces', serif;
  font-weight: 700;
  font-size: 1.5rem;
}

.logo-image img {
  width: 60px;
  height: 60px;
  object-fit: contain;
  filter: brightness(1.1);
}

/* Logo shrinks on scroll */
header.scrolled .logo-image img {
  width: 50px;
  height: 50px;
}

.logo span.tag {
  font-family: monospace;
  font-size: 0.65rem;
  font-weight: 500;
  color: var(--accent);
  letter-spacing: 0.18em;
  text-transform: uppercase;
  display: block;
  margin-top: 2px;
}

.logo-text {
  display: flex;
  flex-direction: column;
  line-height: 1.1;
}

.logo-text .main-text {
  font-size: 1.5rem;
  color: white;
}

header.scrolled .logo-text .main-text {
  font-size: 1.4rem;
}

/* ============================================================
   NAV LINKS STYLES
   ============================================================ */
.nav-links {
  display: flex;
  align-items: center;
  gap: 36px;
  list-style: none;
}

.nav-links a {
  font-size: 0.95rem;
  font-weight: 500;
  color: white;
  position: relative;
  padding: 6px 0;
  transition: color 0.2s ease;
}

/* Underline animation on hover */
.nav-links a::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -2px;
  width: 0%;
  height: 2px;
  background: var(--accent);
  transition: width 0.25s ease;
}

.nav-links a:hover {
  color: var(--accent);
}

.nav-links a:hover::after {
  width: 100%;
}

.nav-links a.active {
  color: var(--accent);
}

.nav-links a.active::after {
  width: 100%;
}

/* ============================================================
   LOGIN/LOGOUT BUTTONS
   ============================================================ */
.nav-cta {
  padding: 10px 22px;
  border-radius: 999px;
  font-size: 0.9rem;
  font-weight: 600;
  background: rgba(255,255,255,0.18);
  color: white;
  border: 1px solid rgba(255,255,255,0.35);
  transition: all 0.2s ease;
}

.nav-cta:hover {
  background: var(--accent);
  border-color: var(--accent);
  color: white;
  transform: translateY(-2px);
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
    color: var(--accent) !important;
  }
  
  .menu-toggle {
    display: flex;
  }
}
  main { padding-top: 80px; }
 
  /* ================= CONFIRMATION HERO ================= */
  .confirmation-hero { 
    background: var(--teal-deep); 
    border-radius: 28px; 
    padding: 48px; 
    margin: 0 0 48px; 
    text-align: center; 
    position: relative;
    overflow: hidden;
    transition: box-shadow 0.3s;
  }
  .confirmation-hero:hover { box-shadow: 0 20px 35px -15px rgba(35,79,76,0.4); }
  .confirmation-hero::before{content:"";position:absolute;width:340px;height:340px;border-radius:50%;border:1px dashed rgba(250,246,238,0.18);top:-120px;right:-100px;}
  .confirmation-hero::after{content:"";position:absolute;width:220px;height:220px;border-radius:50%;border:1px dashed rgba(250,246,238,0.12);bottom:-90px;right:60px;}
  .confirmation-hero h1 { font-family: 'Fraunces', serif; font-size: 2.5rem; color: var(--cream); margin-bottom: 12px; position: relative; z-index: 1; }
  .confirmation-hero p { color: #C9D6D3; font-size: 1.1rem; position: relative; z-index: 1; }
  .check-icon { 
    width: 80px; height: 80px; background: var(--coral); border-radius: 50%; 
    display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; 
    transition: transform 0.2s ease, box-shadow 0.2s;
    position: relative; z-index: 1;
  }
  .check-icon:hover { transform: scale(1.05); box-shadow: 0 8px 20px rgba(232,118,60,0.4); }
  .check-icon svg { width: 45px; height: 45px; stroke: white; stroke-width: 2; }
  
  /* ================= BOOKINGS LIST ================= */
  .bookings-container {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-top: 16px;
  }
  
  .booking-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 20px 24px;
    transition: all 0.25s ease;
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: center;
  }
  .booking-card:hover {
    background: var(--bg-card-hover);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  }
  .booking-card .booking-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px;
  }
  .booking-card .booking-info .label {
    font-size: 0.65rem;
    text-transform: uppercase;
    color: var(--text-muted);
    letter-spacing: 0.06em;
  }
  .booking-card .booking-info .value {
    font-weight: 600;
    color: var(--text-primary);
    font-size: 0.9rem;
  }
  .booking-card .status-badge {
    padding: 6px 16px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 500;
    background: rgba(76,175,80,0.15);
    color: #4CAF50;
    white-space: nowrap;
  }
  .booking-card .status-badge.pending {
    background: rgba(245,166,35,0.15);
    color: #F5A623;
  }
  
  .no-bookings {
    text-align: center;
    padding: 40px;
    color: var(--text-muted);
  }
  .no-bookings .icon { font-size: 4rem; margin-bottom: 16px; }
  .no-bookings h2 { font-family: 'Fraunces', serif; font-size: 1.5rem; margin-bottom: 8px; color: var(--text-primary); }
  .no-bookings a { color: var(--coral); font-weight: 600; }
  
  @media (max-width: 768px) {
    .booking-card {
      grid-template-columns: 1fr;
      gap: 16px;
    }
    .booking-card .booking-info {
      grid-template-columns: 1fr 1fr;
    }
  }
  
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
</style>
</head>
<body>
 
<?php include 'header.php'; ?>
 
<main>
  <div class="wrap" style="padding-top: 30px;">
    <div class="confirmation-hero">
      <div class="check-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
      </div>
      <h1>My Bookings</h1>
      <p>View all your vaccination appointments in one place</p>
    </div>

    <div class="details-card" id="bookingDetails">
      <h2>All Appointments</h2>
      
<?php if (!empty($bookings)): ?>
  <div class="bookings-container">
    <?php foreach ($bookings as $booking): ?>
      <div class="booking-card">
        <div class="booking-info">
          <div>
            <div class="label">Booking ID</div>
            <div class="value"><?php echo htmlspecialchars($booking['booking_id']); ?></div>
          </div>
          <div>
            <div class="label">Vaccine</div>
            <div class="value"><?php echo htmlspecialchars($booking['vaccine']); ?></div>
          </div>
          <div>
            <div class="label">Centre</div>
            <div class="value"><?php echo htmlspecialchars($booking['centre']); ?></div>
          </div>
          <div>
            <div class="label">Date</div>
            <div class="value"><?php echo htmlspecialchars($booking['appointment_date']); ?></div>
          </div>
          <div>
            <div class="label">Time</div>
            <div class="value"><?php echo htmlspecialchars($booking['time_slot']); ?></div>
          </div>
          <div>
            <div class="label">Status</div>
            <span class="status-badge <?php echo $booking['approval_status'] ?? 'pending'; ?>">
              <?php echo ucfirst($booking['approval_status'] ?? 'pending'); ?>
            </span>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="no-bookings">
    <div class="icon">📭</div>
    <h2>No bookings yet</h2>
    <p>You haven't booked any vaccination appointments yet.</p>
    <br>
    <a href="schedule-vaccine.php" class="btn-primary" style="display:inline-block; background:#E8763C; color:white; padding:12px 32px; border-radius:999px; text-decoration:none;">Book Your First Vaccine</a>
  </div>
<?php endif; ?>
      
      <div class="action-buttons" style="display:flex; gap:16px; justify-content:center; margin-top:32px; flex-wrap:wrap;">
        <a href="schedule-vaccine.php" class="btn-outline" style="padding:12px 28px; border-radius:999px; font-weight:600; border:1px solid var(--coral); color:var(--coral); background:transparent; text-decoration:none;">Book Another Appointment</a>
        <button onclick="window.print()" class="btn-primary" style="padding:12px 28px; border-radius:999px; font-weight:600; background:var(--coral); color:white; border:none; cursor:pointer;">Print All</button>
      </div>
    </div>
  </div>
</main>
 
<!-- ================= FOOTER ================= -->
<footer style="margin-top: 20px">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="index.php" class="logo">
          <div class="logo-image"><img src="done.png" alt="FortisVax Logo"></div>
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
 
</body>
</html>