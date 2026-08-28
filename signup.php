<?php
require_once 'includes/db.php';

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$old = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'role' => 'user',
    'hospital_name' => '',
    'hospital_address' => '',
    'hospital_city' => '',
    'hospital_type' => '',
    'hospital_registration' => '',
    'hospital_website' => '',
    'hospital_description' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $terms = isset($_POST['terms']);
    $role = $_POST['role'] ?? 'user';
    
    // Hospital specific fields
    $hospital_name = trim($_POST['hospital_name'] ?? '');
    $hospital_address = trim($_POST['hospital_address'] ?? '');
    $hospital_city = trim($_POST['hospital_city'] ?? '');
    $hospital_type = trim($_POST['hospital_type'] ?? '');
    $hospital_registration = trim($_POST['hospital_registration'] ?? '');
    $hospital_website = trim($_POST['hospital_website'] ?? '');
    $hospital_description = trim($_POST['hospital_description'] ?? '');
    
    $old = [
        'full_name' => $full_name,
        'email' => $email,
        'phone' => $phone,
        'role' => $role,
        'hospital_name' => $hospital_name,
        'hospital_address' => $hospital_address,
        'hospital_city' => $hospital_city,
        'hospital_type' => $hospital_type,
        'hospital_registration' => $hospital_registration,
        'hospital_website' => $hospital_website,
        'hospital_description' => $hospital_description
    ];
    
    // Common validations
    if (strlen($full_name) < 2) $errors[] = 'Please enter your full name (at least 2 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) $errors[] = 'Please enter a valid phone number.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters long.';
    elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must include at least one uppercase letter and one number.';
    }
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (!$terms) $errors[] = 'You must agree to the Terms of Service.';
    
    // Hospital specific validations
    if ($role === 'hospital') {
        if (empty($hospital_name) || strlen($hospital_name) < 3) {
            $errors[] = 'Please enter a valid hospital name (at least 3 characters).';
        }
        if (empty($hospital_address)) {
            $errors[] = 'Please enter the hospital address.';
        }
        if (empty($hospital_city)) {
            $errors[] = 'Please enter the hospital city.';
        }
        if (empty($hospital_type)) {
            $errors[] = 'Please select the hospital type.';
        }
    }
    
    if (empty($errors)) {
        try {
            $pdo = getDB();
            
            // Check if email already exists in users
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = 'An account with this email already exists. Please login.';
            } else {
                // Check if email already in hospital_requests (pending or rejected)
                $stmt = $pdo->prepare("SELECT id, status FROM hospital_requests WHERE email = ?");
                $stmt->execute([$email]);
                $existingReq = $stmt->fetch();
                
                if ($existingReq) {
                    if ($existingReq['status'] === 'pending') {
                        $errors[] = 'A hospital registration with this email is already pending approval. Please wait for admin approval.';
                    } elseif ($existingReq['status'] === 'rejected') {
                        $errors[] = 'Your previous hospital registration was rejected. Please contact support or try with a different email.';
                    }
                } else {
                    // Check if already approved in hospitals
                    $stmt = $pdo->prepare("SELECT id FROM hospitals WHERE email = ?");
                    $stmt->execute([$email]);
                    if ($stmt->fetch()) {
                        $errors[] = 'This hospital is already registered and approved. Please login.';
                    } else {
                        
                        if ($role === 'hospital') {
                            // ============================================================
                            // HOSPITAL REGISTRATION - Save in hospital_requests for admin approval
                            // ============================================================
                            $hash = password_hash($password, PASSWORD_DEFAULT);
                            
                            $stmt = $pdo->prepare("
                                INSERT INTO hospital_requests 
                                (hospital_name, contact_person, email, phone, password_hash, 
                                 address, city, hospital_type, registration_number, website, 
                                 description, status, created_at)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
                            ");
                            $stmt->execute([
                                $hospital_name,
                                $full_name,
                                $email,
                                $phone,
                                $hash,
                                $hospital_address,
                                $hospital_city,
                                $hospital_type,
                                $hospital_registration,
                                $hospital_website,
                                $hospital_description
                            ]);
                            
                            // Set session for pending hospital
                            $_SESSION['hospital_request_id'] = $pdo->lastInsertId();
                            $_SESSION['hospital_request_email'] = $email;
                            $_SESSION['hospital_request_name'] = $hospital_name;
                            $_SESSION['hospital_request_status'] = 'pending';
                            
                            // Redirect to hospital dashboard with pending status
                            header('Location: hospital/dashboard.php?registered=success');
                            exit;
                            
                        } else {
                            // ============================================================
                            // NORMAL USER REGISTRATION - Direct account creation
                            // ============================================================
                            $hash = password_hash($password, PASSWORD_DEFAULT);
                            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)");
                            $stmt->execute([$full_name, $email, $phone, $hash, $role]);
                            $userId = $pdo->lastInsertId();
                            
                            session_regenerate_id(true);
                            $_SESSION['user_id'] = $userId;
                            $_SESSION['user_name'] = $full_name;
                            $_SESSION['user_email'] = $email;
                            $_SESSION['user_role'] = $role;
                            
                            header('Location: index.php?welcome=1');
                            exit;
                        }
                    }
                }
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up — FortisVax</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #0a0a0a;
    color: #e8e8e8;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }
  .signup-container {
    max-width: 560px;
    width: 100%;
    background: #1a1a1a;
    border: 1px solid #2a2a2a;
    border-radius: 24px;
    padding: 48px 40px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.6);
  }
  .signup-header { text-align: center; margin-bottom: 32px; }
  .signup-header .logo {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
  }
  .signup-header .logo img { width: 50px; height: 50px; object-fit: contain; filter: brightness(1.1); }
  .signup-header .logo-text { font-size: 1.5rem; font-weight: 700; color: #e8e8e8; }
  .signup-header .logo-text span { color: #E8763C; }
  .signup-header h1 { 
    font-family: 'Fraunces', serif;
    font-size: 1.8rem; 
    font-weight: 600; 
    margin-bottom: 6px; 
  }
  .signup-header p { color: #b0b0b0; font-size: 0.95rem; }
  .signup-header h1 i { color: #E8763C; margin-right: 10px; }
  
  .field { margin-bottom: 16px; }
  .field label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #b0b0b0;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin-bottom: 6px;
  }
  .field label .required { color: #E8763C; margin-left: 2px; }
  .field label i { margin-right: 6px; color: #888888; width: 16px; }
  .field input, .field select, .field textarea {
    width: 100%;
    padding: 14px 16px;
    background: #0a0a0a;
    border: 1px solid #2a2a2a;
    border-radius: 14px;
    font-size: 1rem;
    color: #e8e8e8;
    font-family: 'Inter', sans-serif;
    transition: all 0.25s ease;
  }
  .field textarea {
    resize: vertical;
    min-height: 80px;
  }
  .field select option { background: #1a1a1a; }
  .field input:focus, .field select:focus, .field textarea:focus { 
    outline: none; 
    border-color: #E8763C; 
    box-shadow: 0 0 0 3px rgba(232,118,60,0.15); 
  }
  .field input::placeholder, .field textarea::placeholder { color: #888888; }
  
  .hospital-fields {
    display: none;
    border-top: 1px solid #2a2a2a;
    padding-top: 20px;
    margin-top: 8px;
  }
  .hospital-fields.show {
    display: block;
    animation: fadeSlide 0.3s ease;
  }
  @keyframes fadeSlide {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .hospital-fields .field-title {
    font-family: 'Fraunces', serif;
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 16px;
    color: #E8763C;
  }
  .hospital-fields .field-title i { margin-right: 10px; }
  
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }
  
  .check-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin: 16px 0 20px;
  }
  .check-row input[type="checkbox"] {
    width: 20px;
    height: 20px;
    accent-color: #E8763C;
    cursor: pointer;
    flex-shrink: 0;
    margin-top: 2px;
  }
  .check-row label { font-size: 0.9rem; color: #b0b0b0; }
  .check-row label a { color: #E8763C; text-decoration: none; }
  .check-row label a:hover { text-decoration: underline; }
  
  .btn-submit {
    width: 100%;
    padding: 15px;
    background: #E8763C;
    color: white;
    border: none;
    border-radius: 999px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s ease;
    font-family: 'Inter', sans-serif;
  }
  .btn-submit:hover { 
    background: #d45c2a; 
    transform: translateY(-2px); 
    box-shadow: 0 8px 25px rgba(232,118,60,0.3); 
  }
  .btn-submit i { margin-right: 8px; }
  
  .alert {
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 0.9rem;
    margin-bottom: 16px;
    background: rgba(232,118,60,0.15);
    border: 1px solid #E8763C;
    color: #f0a080;
  }
  .alert i { margin-right: 8px; }
  
  .auth-footer { text-align: center; color: #888888; font-size: 0.9rem; margin-top: 20px; }
  .auth-footer a { color: #E8763C; font-weight: 600; text-decoration: none; }
  .auth-footer a:hover { color: #d45c2a; }
  .auth-footer i { margin-right: 4px; }
  
  .back-home { display: block; text-align: center; color: #888888; font-size: 0.85rem; margin-top: 16px; }
  .back-home a { color: #b0b0b0; text-decoration: none; }
  .back-home a:hover { color: #E8763C; }
  .back-home i { margin-right: 6px; }
  
  .info-note {
    background: rgba(245,166,35,0.05);
    border: 1px solid rgba(245,166,35,0.15);
    border-radius: 10px;
    padding: 12px 16px;
    margin-bottom: 16px;
    font-size: 0.85rem;
    color: #F5A623;
    display: none;
  }
  .info-note.show { display: block; }
  .info-note i { margin-right: 8px; }
  
  @media (max-width: 600px) {
    .signup-container { padding: 28px 22px; }
    .form-row { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>
<div class="signup-container">
  <div class="signup-header">
    <div class="logo">
      <img src="done.png" alt="FortisVax">
      <div class="logo-text">Fortis<span>Vax</span></div>
    </div>
    <h1>Create Account</h1>
    <p>Join FortisVax for seamless vaccination management</p>
  </div>
  
  <?php if (!empty($errors)): ?>
    <div class="alert">
      <?php foreach ($errors as $err): ?>
        <?php echo htmlspecialchars($err); ?><br>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  
  <!-- Hospital Info Note -->
  <div class="info-note" id="hospitalNote">
    <strong>Hospital Registration:</strong> Your details will be sent to admin for approval. You'll get access once approved.
  </div>
  
  <form method="POST" action="signup.php">
    <!-- ===== COMMON FIELDS ===== -->
    <div class="field">
      <label for="full_name"> Full Name </label>
      <input type="text" id="full_name" name="full_name" placeholder="Ayesha Khan" value="<?php echo htmlspecialchars($old['full_name']); ?>" required>
    </div>
    <div class="field">
      <label for="email">Email Address </label>
      <input type="email" id="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($old['email']); ?>" required>
    </div>
    <div class="field">
      <label for="phone"> Phone Number</label>
      <input type="tel" id="phone" name="phone" placeholder="+92 300 0000000" value="<?php echo htmlspecialchars($old['phone']); ?>" required>
    </div>
    
    <div class="form-row">
      <div class="field">
        <label for="password">Password </label>
        <input type="password" id="password" name="password" placeholder="At least 8 characters" required minlength="8">
      </div>
      <div class="field">
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" required>
      </div>
    </div>
    
    <div class="field">
      <label for="role">Register As</label>
      <select id="role" name="role" onchange="toggleHospitalFields(this.value)">
        <option value="user" <?php echo $old['role'] === 'user' ? 'selected' : ''; ?>>Parent / Patient</option>
        <option value="hospital" <?php echo $old['role'] === 'hospital' ? 'selected' : ''; ?>>Hospital / Clinic</option>
      </select>
    </div>
    
    <!-- ===== HOSPITAL FIELDS ===== -->
    <div class="hospital-fields <?php echo ($old['role'] === 'hospital') ? 'show' : ''; ?>" id="hospitalFields">
      <div class="field-title">
         Hospital Details
      </div>
      
      <div class="field">
        <label for="hospital_name"> Hospital Name</label>
        <input type="text" id="hospital_name" name="hospital_name" placeholder="e.g. City General Hospital" value="<?php echo htmlspecialchars($old['hospital_name']); ?>">
      </div>
      
      <div class="field">
        <label for="hospital_type"> Hospital Type</label>
        <select id="hospital_type" name="hospital_type">
          <option value="">Select Type</option>
          <option value="government" <?php echo $old['hospital_type'] === 'government' ? 'selected' : ''; ?>>Government</option>
          <option value="private" <?php echo $old['hospital_type'] === 'private' ? 'selected' : ''; ?>>Private</option>
          <option value="ngo" <?php echo $old['hospital_type'] === 'ngo' ? 'selected' : ''; ?>>NGO / Non-Profit</option>
          <option value="teaching" <?php echo $old['hospital_type'] === 'teaching' ? 'selected' : ''; ?>>Teaching Hospital</option>
          <option value="community" <?php echo $old['hospital_type'] === 'community' ? 'selected' : ''; ?>>Community Health Centre</option>
          <option value="other" <?php echo $old['hospital_type'] === 'other' ? 'selected' : ''; ?>>Other</option>
        </select>
      </div>
      
      <div class="field">
        <label for="hospital_address">Address </label>
        <textarea id="hospital_address" name="hospital_address" placeholder="Street, Area, City" rows="2"><?php echo htmlspecialchars($old['hospital_address']); ?></textarea>
      </div>
      
      <div class="form-row">
        <div class="field">
          <label for="hospital_city"> City </label>
          <input type="text" id="hospital_city" name="hospital_city" placeholder="e.g. Karachi" value="<?php echo htmlspecialchars($old['hospital_city']); ?>">
        </div>
        <div class="field">
          <label for="hospital_registration">Registration Number</label>
          <input type="text" id="hospital_registration" name="hospital_registration" placeholder="e.g. HOSP-2026-001" value="<?php echo htmlspecialchars($old['hospital_registration']); ?>">
        </div>
      </div>
      
      <div class="form-row">
        <div class="field">
          <label for="hospital_website"> Website</label>
          <input type="url" id="hospital_website" name="hospital_website" placeholder="https://hospital.com" value="<?php echo htmlspecialchars($old['hospital_website']); ?>">
        </div>
        <div class="field">
          <label for="hospital_description">Description</label>
          <textarea id="hospital_description" name="hospital_description" placeholder="Brief description of your hospital" rows="2" style="min-height:60px;"><?php echo htmlspecialchars($old['hospital_description']); ?></textarea>
        </div>
      </div>
    </div>
    
    <div class="check-row">
      <input type="checkbox" id="terms" name="terms" required>
      <label for="terms">I agree to the <a href="#">Terms of Service</a> and <a href="#"> Privacy Policy</a>.</label>
    </div>
    
    <button type="submit" class="btn-submit" id="submitBtn">
      
      <?php echo ($old['role'] === 'hospital') ? 'Submit for Approval' : 'Create Account'; ?>
    </button>
  </form>
  
  <div class="auth-footer">
     Already have an account? <a href="login.php">Log in</a>
  </div>
  <div class="back-home">
    <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
  </div>
</div>

<script>
  function toggleHospitalFields(role) {
    const fields = document.getElementById('hospitalFields');
    const note = document.getElementById('hospitalNote');
    const btn = document.getElementById('submitBtn');
    
    if (role === 'hospital') {
      fields.classList.add('show');
      note.classList.add('show');
      btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit for Admin Approval';
    } else {
      fields.classList.remove('show');
      note.classList.remove('show');
      btn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account';
    }
  }
  
  // On load, check if hospital is selected
  document.addEventListener('DOMContentLoaded', function() {
    const role = document.getElementById('role');
    if (role.value === 'hospital') {
      toggleHospitalFields('hospital');
    }
  });
</script>

</body>
</html>