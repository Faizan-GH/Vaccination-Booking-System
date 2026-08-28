<?php
require_once 'includes/db.php';

// If already logged in, redirect based on role
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['user_role'])) {
        if ($_SESSION['user_role'] === 'admin') {
            header('Location: admin/dashboard.php');
        } elseif ($_SESSION['user_role'] === 'hospital') {
            header('Location: hospital/dashboard.php');
        } else {
            header('Location: index.php');
        }
    } else {
        header('Location: index.php');
    }
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        try {
            $pdo = getDB();
            
            // ============================================================
            // STEP 1: Check in users table first
            // ============================================================
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // User found in users table
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                // If hospital, also set hospital details
                if ($user['role'] === 'hospital') {
                    // Check if hospital exists in hospitals table
                    $stmt = $pdo->prepare("SELECT * FROM hospitals WHERE email = ? AND is_active = 1");
                    $stmt->execute([$email]);
                    $hospital = $stmt->fetch();
                    
                    if ($hospital) {
                        $_SESSION['hospital_id'] = $hospital['id'];
                        $_SESSION['hospital_name'] = $hospital['name'];
                        $_SESSION['hospital_status'] = 'approved';
                    } else {
                        // Hospital approved but not in hospitals table? Check requests
                        $stmt = $pdo->prepare("SELECT * FROM hospital_requests WHERE email = ? AND status = 'approved'");
                        $stmt->execute([$email]);
                        $approved = $stmt->fetch();
                        
                        if ($approved) {
                            // Hospital is approved but not moved to hospitals table yet
                            // Move it now
                            $stmt = $pdo->prepare("
                                INSERT INTO hospitals (name, address, city, phone, email, is_active, created_at)
                                VALUES (?, ?, ?, ?, ?, 1, NOW())
                            ");
                            $stmt->execute([
                                $approved['hospital_name'],
                                $approved['address'],
                                $approved['city'],
                                $approved['phone'],
                                $approved['email']
                            ]);
                            
                            $hospitalId = $pdo->lastInsertId();
                            $_SESSION['hospital_id'] = $hospitalId;
                            $_SESSION['hospital_name'] = $approved['hospital_name'];
                            $_SESSION['hospital_status'] = 'approved';
                            
                            // Update user role to hospital
                            $stmt = $pdo->prepare("UPDATE users SET role = 'hospital' WHERE id = ?");
                            $stmt->execute([$user['id']]);
                        }
                    }
                    
                    // Redirect to hospital dashboard
                    header('Location: hospital/dashboard.php');
                    exit;
                } elseif ($user['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                    exit;
                } else {
                    header('Location: index.php');
                    exit;
                }
            }
            
            // ============================================================
            // STEP 2: Check in hospital_requests (pending/rejected)
            // ============================================================
            $stmt = $pdo->prepare("SELECT * FROM hospital_requests WHERE email = ?");
            $stmt->execute([$email]);
            $hospitalRequest = $stmt->fetch();
            
            if ($hospitalRequest && password_verify($password, $hospitalRequest['password_hash'])) {
                if ($hospitalRequest['status'] === 'pending') {
                    // ⏳ PENDING - Set session and show pending dashboard
                    session_regenerate_id(true);
                    $_SESSION['hospital_request_id'] = $hospitalRequest['id'];
                    $_SESSION['hospital_request_email'] = $hospitalRequest['email'];
                    $_SESSION['hospital_request_name'] = $hospitalRequest['hospital_name'];
                    $_SESSION['hospital_request_status'] = 'pending';
                    $_SESSION['user_name'] = $hospitalRequest['contact_person'];
                    $_SESSION['user_email'] = $hospitalRequest['email'];
                    
                    header('Location: hospital/dashboard.php');
                    exit;
                    
                } elseif ($hospitalRequest['status'] === 'rejected') {
                    // ❌ REJECTED - Show rejected screen
                    session_regenerate_id(true);
                    $_SESSION['hospital_request_email'] = $hospitalRequest['email'];
                    $_SESSION['hospital_request_name'] = $hospitalRequest['hospital_name'];
                    $_SESSION['hospital_request_status'] = 'rejected';
                    $_SESSION['hospital_rejection_reason'] = 'Registration rejected by administrator.';
                    $_SESSION['user_name'] = $hospitalRequest['contact_person'];
                    $_SESSION['user_email'] = $hospitalRequest['email'];
                    
                    header('Location: hospital/dashboard.php');
                    exit;
                }
            }
            
            // ============================================================
            // STEP 3: No user found
            // ============================================================
            $error = 'Invalid email or password.';
            
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — FortisVax</title>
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
  .login-container {
    max-width: 440px;
    width: 100%;
    background: #1a1a1a;
    border: 1px solid #2a2a2a;
    border-radius: 24px;
    padding: 48px 40px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.6);
  }
  .login-header { text-align: center; margin-bottom: 32px; }
  .login-header .logo {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
  }
  .login-header .logo img { width: 50px; height: 50px; object-fit: contain; filter: brightness(1.1); }
  .login-header .logo-text { font-size: 1.5rem; font-weight: 700; color: #e8e8e8; }
  .login-header .logo-text span { color: #E8763C; }
  .login-header h1 { font-size: 1.6rem; font-weight: 600; margin-bottom: 6px; }
  .login-header p { color: #b0b0b0; font-size: 0.95rem; }
  
  .field { margin-bottom: 18px; }
  .field label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #b0b0b0;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin-bottom: 6px;
  }
  .field label i { margin-right: 8px; }
  .field input {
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
  .field input:focus {
    outline: none;
    border-color: #E8763C;
    box-shadow: 0 0 0 3px rgba(232,118,60,0.15);
  }
  .field input::placeholder { color: #888888; }
  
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
    margin-top: 8px;
  }
  .btn-submit:hover { background: #d45c2a; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(232,118,60,0.3); }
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
  
  .register-link {
    display: inline-block;
    margin-top: 8px;
    padding: 10px 24px;
    background: rgba(232,118,60,0.1);
    border: 1px solid rgba(232,118,60,0.2);
    border-radius: 999px;
    color: #E8763C;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
  }
  .register-link:hover { background: rgba(232,118,60,0.2); }
  .register-link i { margin-right: 8px; }
</style>
</head>
<body>
<div class="login-container">
  <div class="login-header">
    <div class="logo">
      <img src="done.png" alt="FortisVax">
      <div class="logo-text">Fortis<span>Vax</span></div>
    </div>
    <h1> Welcome Back</h1>
    <p>Login to manage your vaccinations</p>
  </div>
  
  <?php if ($error): ?>
    <div class="alert"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>
  
  <form method="POST" action="login.php">
    <div class="field">
      <label for="email"> Email Address</label>
      <input type="email" id="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($email); ?>" required>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-submit"><i class="fas fa-sign-in-alt"></i> Login</button>
  </form>
  
  <div class="auth-footer">
    Don't have an account? <a href="signup.php">Sign up</a>
  </div>
  <div class="back-home">
    <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
  </div>
</div>
</body>
</html>