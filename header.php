<?php
// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? '';
$userRole = $_SESSION['user_role'] ?? 'user';
$isAdmin = ($userRole === 'admin');

// ============================================================
// HOSPITAL STATUS CHECK - WITH DATABASE VERIFICATION
// ============================================================

$isHospitalApproved = false;
$isHospitalPending = false;
$isHospitalRejected = false;
$hospitalName = '';

// FIRST: Check if user role is hospital AND hospital_status is approved
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'hospital') {
    if (isset($_SESSION['hospital_status']) && $_SESSION['hospital_status'] === 'approved') {
        $isHospitalApproved = true;
        $hospitalName = $_SESSION['hospital_name'] ?? 'Hospital';
    }
}

// SECOND: Check pending request from session
if (!$isHospitalApproved && isset($_SESSION['hospital_request_status']) && $_SESSION['hospital_request_status'] === 'pending') {
    $isHospitalPending = true;
    $hospitalName = $_SESSION['hospital_request_name'] ?? 'Hospital';
}

// THIRD: Check rejected from session
if (!$isHospitalApproved && isset($_SESSION['hospital_request_status']) && $_SESSION['hospital_request_status'] === 'rejected') {
    $isHospitalRejected = true;
    $hospitalName = $_SESSION['hospital_request_name'] ?? 'Hospital';
}

// ============================================================
// CRITICAL FIX: Check database if session might be out of sync
// ============================================================
if (!$isHospitalApproved && !$isHospitalPending && !$isHospitalRejected && isset($_SESSION['user_email'])) {
    try {
        $pdo = getDB();
        
        // Check if user is approved hospital in database
        $stmt = $pdo->prepare("
            SELECT u.*, h.id as hospital_id, h.name as hospital_name 
            FROM users u 
            LEFT JOIN hospitals h ON u.email = h.email 
            WHERE u.email = ? AND u.role = 'hospital' AND h.is_active = 1
        ");
        $stmt->execute([$_SESSION['user_email']]);
        $dbCheck = $stmt->fetch();
        
        if ($dbCheck) {
            // Hospital is approved in database but session not updated
            $isHospitalApproved = true;
            $hospitalName = $dbCheck['hospital_name'] ?? 'Hospital';
            
            // Fix session
            $_SESSION['user_role'] = 'hospital';
            $_SESSION['hospital_id'] = $dbCheck['hospital_id'];
            $_SESSION['hospital_name'] = $dbCheck['hospital_name'];
            $_SESSION['hospital_status'] = 'approved';
            
            // Clear pending session data
            unset($_SESSION['hospital_request_status']);
            unset($_SESSION['hospital_request_name']);
            unset($_SESSION['hospital_request_email']);
            unset($_SESSION['hospital_rejection_reason']);
            
            error_log("✅ Session FIXED for: " . $_SESSION['user_email'] . " - Status: approved (from database)");
        } else {
            // Check if pending in database
            $stmt = $pdo->prepare("
                SELECT * FROM hospital_requests 
                WHERE email = ? AND status = 'pending'
            ");
            $stmt->execute([$_SESSION['user_email']]);
            $dbPending = $stmt->fetch();
            
            if ($dbPending) {
                $isHospitalPending = true;
                $hospitalName = $dbPending['hospital_name'] ?? 'Hospital';
                $_SESSION['hospital_request_status'] = 'pending';
                $_SESSION['hospital_request_name'] = $dbPending['hospital_name'];
                $_SESSION['hospital_request_email'] = $dbPending['email'];
                error_log("⏳ Pending found in database for: " . $_SESSION['user_email']);
            } else {
                // Check if rejected in database
                $stmt = $pdo->prepare("
                    SELECT * FROM hospital_requests 
                    WHERE email = ? AND status = 'rejected'
                ");
                $stmt->execute([$_SESSION['user_email']]);
                $dbRejected = $stmt->fetch();
                
                if ($dbRejected) {
                    $isHospitalRejected = true;
                    $hospitalName = $dbRejected['hospital_name'] ?? 'Hospital';
                    $_SESSION['hospital_request_status'] = 'rejected';
                    $_SESSION['hospital_request_name'] = $dbRejected['hospital_name'];
                    $_SESSION['hospital_request_email'] = $dbRejected['email'];
                    $_SESSION['hospital_rejection_reason'] = $dbRejected['rejection_reason'] ?? 'No reason provided.';
                    error_log("❌ Rejected found in database for: " . $_SESSION['user_email']);
                }
            }
        }
    } catch (PDOException $e) {
        error_log("Database error in header: " . $e->getMessage());
    }
}

// If approved, clear any pending session data
if ($isHospitalApproved) {
    unset($_SESSION['hospital_request_status']);
    unset($_SESSION['hospital_request_name']);
    unset($_SESSION['hospital_request_email']);
    unset($_SESSION['hospital_rejection_reason']);
}

// FOR DEBUGGING - Show on page (remove after testing)
// Uncomment to see what's happening
/*
echo "<!-- DEBUG: Role=" . ($_SESSION['user_role'] ?? 'none') . 
     ", Hospital Status=" . ($_SESSION['hospital_status'] ?? 'none') . 
     ", Request Status=" . ($_SESSION['hospital_request_status'] ?? 'none') . 
     ", isApproved=" . ($isHospitalApproved ? 'YES' : 'NO') . 
     ", isPending=" . ($isHospitalPending ? 'YES' : 'NO') . 
     ", isRejected=" . ($isHospitalRejected ? 'YES' : 'NO') . 
     " -->";
*/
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
    --accent-hover: #d45c2a;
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

  /* ================= HEADER ================= */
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
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 50px;
    box-shadow: 0 10px 30px rgba(0, 120, 255, 0.18), 0 0 50px rgba(0, 120, 255, 0.12);
  }
  header.scrolled {
    background: rgba(15,15,15,0.75);
    box-shadow: 0 15px 35px rgba(0, 120, 255, 0.25), 0 0 70px rgba(0, 120, 255, 0.18);
    border: 1px solid rgba(0,120,255,0.15);
  }
  @keyframes slideDown {
    from { opacity: 0; transform: translateX(-50%) translateY(-40px); }
    to { opacity: 1; transform: translateX(-50%) translateY(0); }
  }

  .nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 7px 15px;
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

  main { padding-top: 80px; }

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
    min-width: 260px; background: var(--bg-card);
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
  
  /* Hospital Status Item in Dropdown */
  .dropdown-item.hospital-status {
    background: rgba(35,79,76,0.08);
    border-left: 3px solid var(--accent);
    margin: 4px 12px;
    border-radius: 10px;
    padding: 10px 16px;
    cursor: default;
  }
  .dropdown-item.hospital-status:hover { background: rgba(35,79,76,0.15); }
  .dropdown-item.hospital-status .status-label { 
    font-size: 0.7rem; 
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }
  .dropdown-item.hospital-status .status-value {
    font-weight: 600;
    font-size: 0.9rem;
  }
  .dropdown-item.hospital-status .status-value.pending { color: #F5A623; }
  .dropdown-item.hospital-status .status-value.approved { color: #4CAF50; }
  .dropdown-item.hospital-status .status-value.rejected { color: #E8763C; }
  .dropdown-item.hospital-status .status-sub {
    font-size: 0.7rem;
    color: var(--text-muted);
    margin-top: 2px;
  }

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
    .dropdown-menu { min-width: 220px; right: -10px; }
  }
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
            <!-- User Info -->
            <div class="dropdown-item" style="cursor:default; background:transparent;">
              <div style="display:flex; flex-direction:column; line-height:1.3;">
                <strong style="color:var(--text-primary);"><?php echo htmlspecialchars($userName); ?></strong>
                <span style="font-size:0.75rem; color:var(--text-muted);"><?php echo htmlspecialchars($userEmail); ?></span>
                <?php if ($isHospitalApproved): ?>
                  <span style="font-size:0.65rem; color:#4CAF50; margin-top:2px;"><i class="fas fa-check-circle"></i> Hospital Verified</span>
                <?php endif; ?>
              </div>
            </div>
            <div class="dropdown-divider"></div>

            <!-- My Profile -->
            <a href="profile.php" class="dropdown-item">
              <span class="icon"><i class="fas fa-user"></i></span>
              My Profile
            </a>

            <!-- My Bookings -->
            <a href="booking-confirmation.php" class="dropdown-item">
              <span class="icon"><i class="fas fa-calendar-check"></i></span>
              My Bookings
            </a>

            <!-- ============================================================
                 HOSPITAL DASHBOARD LINK (Like Admin Panel)
                 Shows when hospital is APPROVED
            ============================================================ -->
            <?php if ($isHospitalApproved): ?>
              <div class="dropdown-divider"></div>
              <a href="hospital/dashboard.php" class="dropdown-item" style="color: ;">
                <span class="icon"><i class="fas fa-hospital"></i></span>
                Hospital Dashboard
              </a>
            <?php endif; ?>

            <!-- ============================================================
                 HOSPITAL STATUS (Pending/Rejected) - Shows under My Bookings
            ============================================================ -->
            <?php if ($isHospitalPending || $isHospitalRejected): ?>
              <div class="dropdown-divider"></div>
              
              <?php if ($isHospitalPending): ?>
                <!-- PENDING STATUS -->
                <div class="dropdown-item hospital-status" style="border-left-color: #F5A623;">
                  <div style="display:flex; align-items:center; gap:12px; width:100%;">
                    <span style="font-size:1.2rem;"><i class="fas fa-clock" style="color:#F5A623;"></i></span>
                    <div style="flex:1;">
                      <div class="status-label">Hospital Registration</div>
                      <div class="status-value pending"><i class="fas fa-hourglass-half"></i> Pending Approval</div>
                      <div class="status-sub">Waiting for admin approval</div>
                    </div>
                  </div>
                </div>
                
              <?php elseif ($isHospitalRejected): ?>
                <!-- REJECTED STATUS -->
                <div class="dropdown-item hospital-status" style="border-left-color: #E8763C;">
                  <div style="display:flex; align-items:center; gap:12px; width:100%;">
                    <span style="font-size:1.2rem;"><i class="fas fa-times-circle" style="color:#E8763C;"></i></span>
                    <div style="flex:1;">
                      <div class="status-label">Hospital Registration</div>
                      <div class="status-value rejected"><i class="fas fa-ban"></i> Rejected</div>
                      <div class="status-sub"><?php echo htmlspecialchars($_SESSION['hospital_rejection_reason'] ?? 'Contact support for details'); ?></div>
                    </div>
                  </div>
                </div>
                <!-- Re-Register Link -->
                <a href="hospital-register.php" class="dropdown-item" style="color: var(--accent);">
                  <span class="icon"><i class="fas fa-redo"></i></span>
                  Re-Register Hospital
                </a>
              <?php endif; ?>
              
            <?php endif; ?>

            <!-- ============================================================
                 ADMIN PANEL LINK (Only for Admin)
            ============================================================ -->
            <?php if ($isAdmin): ?>
              <div class="dropdown-divider"></div>
              <a href="admin/dashboard.php" class="dropdown-item" style="color: var(--text-secondary);">
                <span class="icon"><i class="fas fa-user-shield"></i></span>
                Admin Panel
              </a>
            <?php endif; ?>

            <!-- Logout -->
            <div class="dropdown-divider"></div>
            <a href="logout.php" class="dropdown-item logout">
              <span class="icon"><i class="fas fa-right-from-bracket"></i></span>
              Logout
            </a>
          </div>
        </div>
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