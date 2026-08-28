<?php
require_once 'includes/db.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
$user_role = $_SESSION['user_role'] ?? 'user';

$message = '';
$message_type = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = sanitizeInput($_POST['full_name'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    
    if (empty($full_name)) {
        $message = 'Full name is required.';
        $message_type = 'error';
    } else {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?");
            $stmt->execute([$full_name, $phone, $address, $user_id]);
            
            // Update session
            $_SESSION['user_name'] = $full_name;
            
            $message = 'Profile updated successfully!';
            $message_type = 'success';
        } catch (PDOException $e) {
            $message = 'Database error: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = 'All password fields are required.';
        $message_type = 'error';
    } elseif ($new_password !== $confirm_password) {
        $message = 'New passwords do not match.';
        $message_type = 'error';
    } elseif (strlen($new_password) < 8) {
        $message = 'Password must be at least 8 characters.';
        $message_type = 'error';
    } elseif (!preg_match('/[A-Z]/', $new_password) || !preg_match('/[0-9]/', $new_password)) {
        $message = 'Password must include at least one uppercase letter and one number.';
        $message_type = 'error';
    } else {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
            if (!password_verify($current_password, $user['password_hash'])) {
                $message = 'Current password is incorrect.';
                $message_type = 'error';
            } else {
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $stmt->execute([$new_hash, $user_id]);
                
                $message = 'Password changed successfully!';
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = 'Database error: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// Get user data
try {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    // Get user's children
    $stmt = $pdo->prepare("SELECT * FROM children WHERE parent_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $children = $stmt->fetchAll();
    
    // Get appointment stats
    $stmt = $pdo->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed FROM appointments WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $stats = $stmt->fetch();
    
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile — FortisVax</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    font-family: 'Inter', -apple-system, sans-serif;
    background: #0a0a0a;
    color: #e8e8e8;
  }
  main { padding-top: 100px; min-height: 100vh; }
  .wrap { max-width: 1180px; margin: 0 auto; padding: 0 32px; }
  
  .profile-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
  }
  
  .profile-card {
    background: #1a1a1a;
    border: 1px solid #2a2a2a;
    border-radius: 24px;
    padding: 32px;
    transition: all 0.25s ease;
  }
  .profile-card:hover {
    border-color: #3a3a3a;
  }
  .profile-card h2 {
    font-family: 'Fraunces', serif;
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 8px;
  }
  .profile-card .sub {
    color: #888888;
    font-size: 0.9rem;
    margin-bottom: 24px;
  }
  
  .profile-header {
    display: flex;
    align-items: center;
    gap: 24px;
    background: #1a1a1a;
    border: 1px solid #2a2a2a;
    border-radius: 24px;
    padding: 32px 40px;
    margin-bottom: 32px;
  }
  .profile-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: #E8763C;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: 700;
    color: white;
    flex-shrink: 0;
  }
  .profile-info h1 {
    font-family: 'Fraunces', serif;
    font-size: 1.8rem;
    font-weight: 600;
  }
  .profile-info p {
    color: #b0b0b0;
  }
  .profile-info .role-badge {
    display: inline-block;
    padding: 4px 16px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 500;
    background: rgba(232,118,60,0.15);
    color: #E8763C;
    margin-top: 4px;
  }
  
  .field { margin-bottom: 16px; }
  .field label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    color: #b0b0b0;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
  }
  .field input, .field select, .field textarea {
    width: 100%;
    padding: 12px 16px;
    background: #0a0a0a;
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    color: #e8e8e8;
    font-family: 'Inter', sans-serif;
    font-size: 0.95rem;
    transition: all 0.2s ease;
  }
  .field input:focus, .field select:focus, .field textarea:focus {
    outline: none;
    border-color: #E8763C;
    box-shadow: 0 0 0 3px rgba(232,118,60,0.15);
  }
  .field textarea { resize: vertical; min-height: 80px; }
  .field .readonly-input {
    background: #111111;
    color: #888888;
    cursor: not-allowed;
  }
  
  .btn-primary {
    padding: 12px 32px;
    background: #E8763C;
    color: white;
    border: none;
    border-radius: 999px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: 'Inter', sans-serif;
    width: 100%;
  }
  .btn-primary:hover { background: #d45c2a; transform: translateY(-2px); }
  .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }
  
  .btn-secondary {
    padding: 10px 28px;
    background: transparent;
    color: #b0b0b0;
    border: 1px solid #2a2a2a;
    border-radius: 999px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: 'Inter', sans-serif;
    width: 100%;
  }
  .btn-secondary:hover { border-color: #E8763C; color: #E8763C; }
  
  .alert {
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 0.9rem;
    margin-bottom: 16px;
  }
  .alert.success {
    background: rgba(76,175,80,0.15);
    border: 1px solid #4CAF50;
    color: #4CAF50;
  }
  .alert.error {
    background: rgba(232,118,60,0.15);
    border: 1px solid #E8763C;
    color: #f0a080;
  }
  
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 32px;
  }
  .stat-card {
    background: #1a1a1a;
    border: 1px solid #2a2a2a;
    border-radius: 16px;
    padding: 20px;
    text-align: center;
    transition: all 0.25s ease;
  }
  .stat-card:hover { background: #222222; transform: translateY(-2px); }
  .stat-card .value {
    font-family: 'Fraunces', serif;
    font-size: 2rem;
    font-weight: 700;
    color: #E8763C;
  }
  .stat-card .label {
    font-size: 0.8rem;
    color: #888888;
    margin-top: 4px;
  }
  
  .child-list {
    margin-top: 16px;
  }
  .child-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid rgba(255,255,255,0.04);
  }
  .child-item:last-child { border-bottom: none; }
  .child-item .name { font-weight: 600; }
  .child-item .detail { font-size: 0.85rem; color: #888888; }
  
  .divider {
    height: 1px;
    background: #2a2a2a;
    margin: 24px 0;
  }
  
  @media (max-width: 1024px) {
    .profile-grid { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: repeat(3, 1fr); }
  }
  @media (max-width: 768px) {
    main { padding-top: 80px; }
    .profile-header { flex-direction: column; text-align: center; padding: 24px; }
    .stats-grid { grid-template-columns: 1fr; }
    .profile-card { padding: 24px; }
    .wrap { padding: 0 16px; }
  }
</style>
</head>
<body>

<?php include 'header.php'; ?>

<main style="margin-top: 35px;">
  <div class="wrap">
    
    <!-- Profile Header -->
    <div class="profile-header">
      <div class="profile-avatar"><?php echo strtoupper(substr($user_name, 0, 1)); ?></div>
      <div class="profile-info">
        <h1><?php echo htmlspecialchars($user_name); ?></h1>
        <p><?php echo htmlspecialchars($user_email); ?></p>
        <span class="role-badge">
          <?php 
            if ($user_role === 'admin') echo 'Administrator';
            elseif ($user_role === 'hospital') echo 'Hospital / Clinic';
            else echo 'Patient / Parent';
          ?>
        </span>
      </div>
    </div>
    
    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="value"><?php echo count($children); ?></div>
        <div class="label">Children Registered</div>
      </div>
      <div class="stat-card">
        <div class="value"><?php echo $stats['total'] ?? 0; ?></div>
        <div class="label">Total Bookings</div>
      </div>
      <div class="stat-card">
        <div class="value"><?php echo $stats['confirmed'] ?? 0; ?></div>
        <div class="label">Confirmed Appointments</div>
      </div>
    </div>
    
    <!-- Profile Grid -->
    <div class="profile-grid">
      
      <!-- Profile Update Card -->
      <div class="profile-card">
        <h2>Edit Profile</h2>
        <p class="sub">Update your personal information</p>
        
        <?php if ($message && isset($_POST['update_profile'])): ?>
          <div class="alert <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="profile.php">
          <input type="hidden" name="update_profile" value="1">
          
          <div class="field">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
          </div>
          <div class="field">
            <label for="email">Email Address</label>
            <input type="email" id="email" class="readonly-input" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" readonly disabled>
          </div>
          <div class="field">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
          </div>
          <div class="field">
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="2"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
          </div>
          
          <button type="submit" class="btn-primary">Update Profile</button>
        </form>
      </div>
      
      <!-- Change Password & Children Card -->
      <div class="profile-card">
        <h2>Change Password</h2>
        <p class="sub">Update your account password</p>
        
        <?php if ($message && isset($_POST['change_password'])): ?>
          <div class="alert <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="profile.php">
          <input type="hidden" name="change_password" value="1">
          
          <div class="field">
            <label for="current_password">Current Password</label>
            <input type="password" id="current_password" name="current_password" placeholder="Enter current password" required>
          </div>
          <div class="field">
            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" placeholder="At least 8 characters" required minlength="8">
          </div>
          <div class="field">
            <label for="confirm_password">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" required>
          </div>
          
          <button type="submit" class="btn-primary">Change Password</button>
        </form>
        
        <div class="divider"></div>
        
        <!-- Children Section -->
        <h2>My Children</h2>
        <p class="sub">Children registered under your account</p>
        
        <div class="child-list">
          <?php if (!empty($children)): ?>
            <?php foreach ($children as $child): ?>
              <div class="child-item">
                <div>
                  <div class="name"><?php echo htmlspecialchars($child['child_name']); ?></div>
                  <div class="detail"><?php echo date('d M Y', strtotime($child['child_dob'])); ?> • <?php echo $child['child_gender']; ?></div>
                </div>
                <span style="color: #888888; font-size: 0.8rem;">
                  <?php echo $child['blood_group'] ?? 'No blood group'; ?>
                </span>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p style="color: #888888; text-align: center; padding: 16px 0;">
              No children registered yet.
              <br>
              <a href="add-child.php" style="color: #E8763C; text-decoration: none;">Add your first child →</a>
            </p>
          <?php endif; ?>
        </div>
        
        <?php if (empty($children)): ?>
          <a href="add-child.php" class="btn-secondary" style="text-align: center; display: block; text-decoration: none;">+ Add Child</a>
        <?php else: ?>
          <a href="add-child.php" class="btn-secondary" style="text-align: center; display: block; text-decoration: none;">+ Add Another Child</a>
        <?php endif; ?>
        
        <div style="margin-top: 12px;">
          <a href="booking-confirmation.php" class="btn-secondary" style="text-align: center; display: block; text-decoration: none;">📋 View All Bookings</a>
        </div>
      </div>
      
    </div>
  </div>
</main><br><br>

</body>
</html>