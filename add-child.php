<?php
require_once 'includes/db.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $child_name = sanitizeInput($_POST['child_name'] ?? '');
    $child_dob = sanitizeInput($_POST['child_dob'] ?? '');
    $child_gender = sanitizeInput($_POST['child_gender'] ?? '');
    $blood_group = sanitizeInput($_POST['blood_group'] ?? '');
    $allergies = sanitizeInput($_POST['allergies'] ?? '');
    $medical_notes = sanitizeInput($_POST['medical_notes'] ?? '');
    
    if (empty($child_name) || empty($child_dob) || empty($child_gender)) {
        $error = 'Please fill all required fields.';
    } else {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("
                INSERT INTO children (parent_id, child_name, child_dob, child_gender, blood_group, allergies, medical_notes)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_SESSION['user_id'],
                $child_name,
                $child_dob,
                $child_gender,
                $blood_group,
                $allergies,
                $medical_notes
            ]);
            $success = 'Child added successfully!';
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
<title>Add Child — FortisVax</title>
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
  .wrap { max-width: 600px; margin: 0 auto; padding: 0 20px; }
  
  .form-container {
    background: #1a1a1a;
    border: 1px solid #2a2a2a;
    border-radius: 24px;
    padding: 40px;
  }
  .form-container h1 {
    font-family: 'Fraunces', serif;
    font-size: 1.8rem;
    margin-bottom: 8px;
  }
  .form-container p { color: #b0b0b0; margin-bottom: 24px; }
  
  .field { margin-bottom: 16px; }
  .field label {
    display: block;
    font-size: 0.8rem;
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
  .field select option { background: #1a1a1a; }
  .field textarea { resize: vertical; min-height: 80px; }
  
  .btn-primary {
    padding: 12px 32px;
    background: #E8763C;
    color: white;
    border: none;
    border-radius: 999px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: 'Inter', sans-serif;
    width: 100%;
  }
  .btn-primary:hover { background: #d45c2a; transform: translateY(-2px); }
  
  .alert {
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 0.9rem;
    margin-bottom: 16px;
  }
  .alert.error {
    background: rgba(232,118,60,0.15);
    border: 1px solid #E8763C;
    color: #f0a080;
  }
  .alert.success {
    background: rgba(76,175,80,0.15);
    border: 1px solid #4CAF50;
    color: #4CAF50;
  }
  
  .back-link {
    display: block;
    text-align: center;
    color: #888888;
    margin-top: 16px;
  }
  .back-link a { color: #b0b0b0; }
  .back-link a:hover { color: #E8763C; }
  
  @media (max-width: 768px) {
    main { padding-top: 80px; }
    .form-container { padding: 24px; }
  }
</style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
  <div class="wrap">
    <div class="form-container">
      <h1>👶 Add Child</h1>
      <p>Register your child for vaccination tracking</p>
      
      <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>
      
      <form method="POST" action="add-child.php">
        <div class="field">
          <label for="child_name">Child's Full Name *</label>
          <input type="text" id="child_name" name="child_name" required>
        </div>
        <div class="field">
          <label for="child_dob">Date of Birth *</label>
          <input type="date" id="child_dob" name="child_dob" required>
        </div>
        <div class="field">
          <label for="child_gender">Gender *</label>
          <select id="child_gender" name="child_gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="field">
          <label for="blood_group">Blood Group</label>
          <select id="blood_group" name="blood_group">
            <option value="">Select Blood Group</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
          </select>
        </div>
        <div class="field">
          <label for="allergies">Allergies</label>
          <input type="text" id="allergies" name="allergies" placeholder="Any known allergies">
        </div>
        <div class="field">
          <label for="medical_notes">Medical Notes</label>
          <textarea id="medical_notes" name="medical_notes" placeholder="Any medical conditions or notes"></textarea>
        </div>
        <button type="submit" class="btn-primary">Add Child</button>
      </form>
      
      <div class="back-link">
        <a href="schedule-vaccine.php">&larr; Back to Schedule Vaccine</a>
      </div>
    </div>
  </div>
</main>

</body>
</html>