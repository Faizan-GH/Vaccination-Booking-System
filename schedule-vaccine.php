`<?php
session_start();
require_once 'includes/db.php';

// Get all active hospitals and vaccines for the booking form
try {
    $pdo = getDB();
    $hospitals = $pdo->query("SELECT * FROM hospitals WHERE is_active = 1 ORDER BY name ASC")->fetchAll();
    $vaccines = $pdo->query("SELECT * FROM vaccines WHERE is_available = 1 ORDER BY name ASC")->fetchAll();
    
    // Get user's children if logged in
    $user_children = [];
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM children WHERE parent_id = ? ORDER BY child_name ASC");
        $stmt->execute([$_SESSION['user_id']]);
        $user_children = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $hospitals = [];
    $vaccines = [];
    $user_children = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Schedule Vaccine — FortisVax</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --bg-primary: #0a0a0a;
    --bg-secondary: #111111;
    --bg-card: #1a1a1a;
    --text-primary: #e8e8e8;
    --text-secondary: #b0b0b0;
    --text-muted: #888888;
    --border-color: #2a2a2a;
    --accent: #E8763C;
    --teal: #234F4C;
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    font-family: 'Inter', -apple-system, sans-serif;
    background: var(--bg-primary);
    color: var(--text-primary);
  }
  a { color: inherit; text-decoration: none; }
  img { max-width: 100%; display: block; }
  .wrap { max-width: 1180px; margin: 0 auto; padding: 0 32px; }
  
  .menu-toggle { display: none; flex-direction: column; gap: 5px; background: none; border: none; cursor: pointer; padding: 8px; margin-left: 16px; }
  .menu-toggle span { width: 24px; height: 2px; border-radius: 2px; background: white; transition: all 0.25s ease; }
  
  main { padding-top: 80px; }
  
  /* Hero Band */
  .hero-band {
    background: var(--teal);
    border-radius: 28px; padding: 56px 48px;
    position: relative; overflow: hidden; margin-bottom: 32px;
  }
  .hero-band .hero-content { position: relative; z-index: 1; max-width: 600px; }
  .hero-band h1 {
    font-family: 'Fraunces', serif; color: white;
    font-size: clamp(2rem, 4vw, 3.2rem); font-weight: 600;
    line-height: 1.2; margin-bottom: 16px;
  }
  .hero-band h1 em { font-style: italic; font-weight: 300; color: #A9C2A4; }
  .hero-band p { font-size: 1rem; color: #C9D6D3; max-width: 520px; }
  
  .eyebrow {
    font-family: monospace; font-size: 0.78rem; letter-spacing: 0.22em;
    text-transform: uppercase; color: var(--accent); font-weight: 500;
    margin-bottom: 18px; display: flex; align-items: center; gap: 12px;
  }
  .eyebrow::before { content: ""; width: 28px; height: 1px; background: var(--accent); }
  
  .booking-grid {
    display: grid; grid-template-columns: 1.3fr 0.9fr; gap: 48px; align-items: start;
  }
  
  .form-card {
    background: var(--bg-card); border: 1px solid var(--border-color);
    border-radius: 24px; padding: 44px;
  }
  .form-card h2 { font-family: 'Fraunces', serif; font-size: 1.6rem; margin-bottom: 8px; }
  .form-card .form-sub { color: var(--text-secondary); font-size: 0.94rem; margin-bottom: 32px; }
  
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .field { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
  .field label {
    font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase;
    color: var(--text-secondary); font-weight: 600;
  }
  .field input, .field select, .field textarea {
    font-size: 0.96rem; padding: 14px 18px;
    border: 1px solid var(--border-color); border-radius: 14px;
    background: var(--bg-primary); color: var(--text-primary);
    font-family: 'Inter', sans-serif;
  }
  .field input:focus, .field select:focus, .field textarea:focus {
    outline: none; border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(232,118,60,0.15);
  }
  .field textarea { resize: vertical; min-height: 90px; }
  
  /* Child selection cards */
  .child-choices {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-bottom: 12px;
  }
  .child-choice {
    border: 1px solid var(--border-color);
    border-radius: 14px;
    padding: 18px 16px;
    cursor: pointer;
    background: var(--bg-primary);
    transition: all 0.2s ease;
    text-align: center;
  }
  .child-choice input { position: absolute; opacity: 0; }
  .child-choice .child-name { font-weight: 700; font-size: 0.98rem; color: var(--text-primary); }
  .child-choice .child-dob { font-size: 0.8rem; color: var(--text-muted); }
  .child-choice:hover { border-color: var(--accent); transform: translateY(-2px); }
  .child-choice:has(input:checked) { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(232,118,60,0.15); }
  
  .vax-choices { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 12px; }
  .vax-choice {
    border: 1px solid var(--border-color); border-radius: 14px;
    padding: 18px 16px; cursor: pointer; background: var(--bg-primary);
    transition: all 0.2s ease;
  }
  .vax-choice input { position: absolute; opacity: 0; }
  .vax-choice .vc-name { font-weight: 700; font-size: 0.98rem; color: var(--text-primary); }
  .vax-choice .vc-meta { font-size: 0.8rem; color: var(--text-muted); }
  .vax-choice:hover { border-color: var(--accent); transform: translateY(-2px); }
  .vax-choice:has(input:checked) { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(232,118,60,0.15); }
  
  .slot-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
  .slot {
    border: 1px solid var(--border-color); border-radius: 12px;
    padding: 12px 8px; text-align: center; font-size: 0.86rem; font-weight: 500;
    cursor: pointer; background: var(--bg-primary); color: var(--text-secondary);
    transition: all 0.2s ease;
  }
  .slot input { position: absolute; opacity: 0; }
  .slot:hover { border-color: var(--accent); transform: translateY(-1px); }
  .slot:has(input:checked) { background: var(--teal); border-color: var(--teal); color: white; }
  .slot.full { opacity: 0.4; cursor: not-allowed; text-decoration: line-through; }
  .slot.full input { cursor: not-allowed; pointer-events: none; }
  
  .btn-primary {
    background: var(--accent); color: white; padding: 15px 34px;
    border-radius: 999px; font-weight: 600; font-size: 0.98rem;
    border: none; cursor: pointer; transition: all 0.2s ease;
  }
  .btn-primary:hover { background: #d45c2a; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(232,118,60,0.3); }
  
  .summary-card {
    background: var(--teal); color: white; border-radius: 24px;
    padding: 36px; position: sticky; top: 104px;
  }
  .summary-card h3 { font-family: 'Fraunces', serif; font-size: 1.3rem; margin-bottom: 24px; }
  .summary-row {
    display: flex; justify-content: space-between; padding: 14px 0;
    border-bottom: 1px solid rgba(255,255,255,0.12); font-size: 0.92rem;
  }
  .summary-row span:first-child { color: #A8C0BC; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.12em; }
  .summary-divider { height: 1px; background: rgba(255,255,255,0.12); margin: 20px 0; }
  .summary-note { font-size: 0.85rem; color: #C9D6D3; line-height: 1.5; }
  
  .form-success {
    display: none; margin-top: 24px; padding: 14px 20px; border-radius: 16px;
    background: rgba(169,194,164,0.2); border: 1px solid var(--teal);
    color: var(--text-primary);
  }
  .form-success.show { display: block; animation: fadeSlide 0.3s ease-out; }
  @keyframes fadeSlide { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }
  
  .btn-add-child {
    display: inline-block;
    padding: 8px 16px;
    background: transparent;
    color: var(--accent);
    border: 1px solid var(--accent);
    border-radius: 999px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: 'Inter', sans-serif;
    margin-top: 8px;
  }
  .btn-add-child:hover { background: var(--accent); color: white; }
  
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
  @media (max-width: 920px) {
    .booking-grid { grid-template-columns: 1fr; }
    .summary-card { position: static; margin-top: 32px; }
    .slot-grid { grid-template-columns: repeat(3, 1fr); }
    .child-choices { grid-template-columns: 1fr; }
    .vax-choices { grid-template-columns: 1fr; }
  }
  @media (max-width: 768px) {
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
    .menu-toggle { display: flex; }
    .hero-band { padding: 32px 24px; }
    .form-card { padding: 28px 22px; }
    .form-row { grid-template-columns: 1fr; }
    .slot-grid { grid-template-columns: repeat(2, 1fr); }
    .footer-grid { grid-template-columns: 1fr; gap: 36px; }
    main { padding-top: 70px; }
  }
</style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
  <div class="wrap" style="padding-top: 30px;">
    <div class="hero-band">
      <div class="hero-content">
        <div class="eyebrow">Schedule vaccine</div>
        <h1>Book your <em>slot</em> in under a minute.</h1>
        <p>Pick a vaccine, a nearby centre, and a time that works. You'll get an instant confirmation by email, and your record updates automatically.</p>
      </div>
    </div>
  </div>

  <section id="booking">
    <div class="wrap">
      <div class="booking-grid">
        <div class="form-card">
          <h2>Book a vaccination slot</h2>
          <p class="form-sub">All fields are required. You can reschedule or cancel from your confirmation email.</p>

          <form id="bookingForm">
            <div class="form-row">
              <div class="field">
                <label for="fullName">Full name</label>
                <input type="text" id="fullName" name="fullName" placeholder="A. Khan" required>
              </div>
              <div class="field">
                <label for="cnic">CNIC / Patient ID</label>
                <input type="text" id="cnic" name="cnic" placeholder="42101-1234567-1" required>
              </div>
            </div>

            <div class="form-row">
              <div class="field">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>
              </div>
              <div class="field">
                <label for="phone">Phone number</label>
                <input type="tel" id="phone" name="phone" placeholder="+92 3xx xxxxxxx" required>
              </div>
            </div>

            <!-- Child Selection -->
            <div class="field">
              <label>Select Child (Optional)</label>
            </div>
            <div class="child-choices" id="childChoices">
              <?php if (!empty($user_children)): ?>
                <?php foreach ($user_children as $child): ?>
                <label class="child-choice">
                  <input type="radio" name="child_id" value="<?php echo $child['id']; ?>">
                  <div class="child-name"><?php echo htmlspecialchars($child['child_name']); ?></div>
                  <div class="child-dob"><?php echo date('d M Y', strtotime($child['child_dob'])); ?> • <?php echo $child['child_gender']; ?></div>
                </label>
                <?php endforeach; ?>
              <?php else: ?>
                <div style="grid-column: span 2; text-align:center; color:var(--text-muted); padding:20px;">
                  <p>No children added yet.</p>
                  <a href="add-child.php" class="btn-add-child">+ Add Child</a>
                </div>
              <?php endif; ?>
            </div>

            <div class="field">
              <label>Vaccine</label>
            </div>
            <div class="vax-choices" id="vaxChoices">
              <?php if (!empty($vaccines)): ?>
                <?php foreach ($vaccines as $v): ?>
                <label class="vax-choice">
                  <input type="radio" name="vaccine" value="<?php echo htmlspecialchars($v['name']); ?>" required>
                  <div class="vc-name"><?php echo htmlspecialchars($v['name']); ?></div>
                  <div class="vc-meta"><?php echo $v['doses_required']; ?> dose(s) • PKR <?php echo number_format($v['price'], 0); ?></div>
                </label>
                <?php endforeach; ?>
              <?php else: ?>
                <p style="color:var(--text-muted);">No vaccines available. Please check back later.</p>
              <?php endif; ?>
            </div>

            <div class="form-row" style="margin-top:18px;">
              <div class="field">
                <label for="centre">Centre</label>
                <select id="centre" name="centre" required>
                  <option value="" disabled selected>Choose a centre</option>
                  <?php if (!empty($hospitals)): ?>
                    <?php foreach ($hospitals as $h): ?>
                    <option value="<?php echo htmlspecialchars($h['name'] . ' — ' . $h['city']); ?>">
                      <?php echo htmlspecialchars($h['name'] . ' — ' . $h['city']); ?>
                    </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>
              <div class="field">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>
              </div>
            </div>

            <div class="slot-section">
              <div class="field">
                <label>Available time slots</label>
              </div>
              <div class="slot-grid" id="slotGrid">
                <label class="slot"><input type="radio" name="slot" value="9:00 AM" required>9:00 AM</label>
                <label class="slot"><input type="radio" name="slot" value="9:30 AM">9:30 AM</label>
                <label class="slot full"><input type="radio" name="slot" value="10:00 AM" disabled>10:00 AM</label>
                <label class="slot"><input type="radio" name="slot" value="10:30 AM">10:30 AM</label>
                <label class="slot"><input type="radio" name="slot" value="11:00 AM">11:00 AM</label>
                <label class="slot"><input type="radio" name="slot" value="11:30 AM">11:30 AM</label>
                <label class="slot full"><input type="radio" name="slot" value="2:00 PM" disabled>2:00 PM</label>
                <label class="slot"><input type="radio" name="slot" value="2:30 PM">2:30 PM</label>
                <label class="slot"><input type="radio" name="slot" value="3:00 PM">3:00 PM</label>
                <label class="slot"><input type="radio" name="slot" value="3:30 PM">3:30 PM</label>
                <label class="slot"><input type="radio" name="slot" value="4:00 PM">4:00 PM</label>
                <label class="slot"><input type="radio" name="slot" value="4:30 PM">4:30 PM</label>
              </div>
            </div>

            <div class="field">
              <label for="notes">Notes (optional)</label>
              <textarea id="notes" name="notes" placeholder="Allergies, previous reactions, or anything else we should know"></textarea>
            </div>

            <div class="form-foot" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-top:12px;">
              <button type="submit" class="btn-primary">Confirm booking</button>
              <div class="form-note" style="font-size:0.85rem; color:var(--text-muted);">A confirmation will be emailed instantly.</div>
            </div>

            <div class="form-success" id="formSuccess">✓ Booking confirmed! Redirecting to confirmation page...</div>
          </form>
        </div>

        <div class="summary-card">
          <h3>Booking summary</h3>
          <div class="summary-row"><span>Child</span><span id="sumChild">—</span></div>
          <div class="summary-row"><span>Vaccine</span><span id="sumVaccine">—</span></div>
          <div class="summary-row"><span>Centre</span><span id="sumCentre">—</span></div>
          <div class="summary-row"><span>Date</span><span id="sumDate">—</span></div>
          <div class="summary-row"><span>Time</span><span id="sumSlot">—</span></div>
          <div class="summary-divider"></div>
          <p class="summary-note"><strong>Good to know:</strong> Please arrive 10 minutes early with a valid ID.</p>
        </div>
      </div>
    </div>
  </section>
</main>

<footer style="margin-top: 20px;">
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
document.addEventListener("DOMContentLoaded", function () {

  // =========================
  // DOM ELEMENTS
  // =========================
  const form = document.getElementById('bookingForm');
  if (!form) return;

  const dateInput = document.getElementById('date');
  const sumChild = document.getElementById('sumChild');
  const sumVaccine = document.getElementById('sumVaccine');
  const sumCentre = document.getElementById('sumCentre');
  const sumDate = document.getElementById('sumDate');
  const sumSlot = document.getElementById('sumSlot');

  // =========================
  // MIN DATE (TODAY)
  // =========================
  if (dateInput) {
    dateInput.min = new Date().toISOString().split('T')[0];
  }

  // =========================
  // LIVE SUMMARY UPDATE
  // =========================
  form.addEventListener('change', () => {

    const child = form.querySelector('input[name="child_id"]:checked');
    const vaccine = form.querySelector('input[name="vaccine"]:checked');
    const centre = document.getElementById('centre')?.value;
    const date = dateInput?.value;
    const slot = form.querySelector('input[name="slot"]:checked');

    // Child name
    if (child) {
      const label = child.closest('.child-choice');
      const nameEl = label ? label.querySelector('.child-name') : null;
      sumChild.textContent = nameEl ? nameEl.textContent : child.value;
    } else {
      sumChild.textContent = '—';
    }

    sumVaccine.textContent = vaccine ? vaccine.value : '—';
    sumCentre.textContent = centre || '—';

    sumDate.textContent = date
      ? new Date(date).toLocaleDateString('en-GB', {
          day: 'numeric',
          month: 'short',
          year: 'numeric'
        })
      : '—';

    sumSlot.textContent = slot ? slot.value : '—';
  });

  // =========================
  // FORM SUBMIT (SAVE BOOKING)
  // =========================
  form.addEventListener('submit', function (e) {
    e.preventDefault();

    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const fullName = document.getElementById('fullName').value;
    const cnic = document.getElementById('cnic').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const child = form.querySelector('input[name="child_id"]:checked');
    const vaccine = form.querySelector('input[name="vaccine"]:checked');
    const centre = document.getElementById('centre').value;
    const date = document.getElementById('date').value;
    const slot = form.querySelector('input[name="slot"]:checked');
    const notes = document.getElementById('notes').value;

    // Booking ID
    const bookingId = 'FORTIS-' + Math.random().toString(36).substr(2, 8).toUpperCase();

    // FormData
    const formData = new FormData();
    formData.append('fullName', fullName);
    formData.append('cnic', cnic);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('child_id', child ? child.value : '');
    formData.append('vaccine', vaccine ? vaccine.value : '');
    formData.append('centre', centre);
    formData.append('date', date);
    formData.append('slot', slot ? slot.value : '');
    formData.append('notes', notes);
    formData.append('booking_id', bookingId);

    // Show success message
    const success = document.getElementById('formSuccess');
    if (success) success.classList.add('show');

    // Send to server
    fetch('save-booking.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        window.location.href = 'booking-confirmation.php';
      } else {
        alert(data.message || 'Booking failed');
      }
    })
    .catch(err => {
      console.error(err);
      setTimeout(() => {
        window.location.href = 'booking-confirmation.php';
      }, 1500);
    });

  });

});
</script>

</body>
</html>