<?php
session_start();
require_once 'includes/db.php';

header('Content-Type: application/json');

function clean($data) {
    return htmlspecialchars(trim($data));
}

try {
    $pdo = getDB();

    $userId = $_SESSION['user_id'] ?? null;

    $fullName = clean($_POST['fullName'] ?? '');
    $cnic = clean($_POST['cnic'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $child_id = !empty($_POST['child_id']) ? intval($_POST['child_id']) : null;
    $vaccine = clean($_POST['vaccine'] ?? '');
    $centre = clean($_POST['centre'] ?? '');
    $date = clean($_POST['date'] ?? '');
    $slot = clean($_POST['slot'] ?? '');
    $notes = clean($_POST['notes'] ?? '');
    $bookingId = clean($_POST['booking_id'] ?? 'FORTIS-' . strtoupper(uniqid()));

    // IMPORTANT: keep raw DB date format
    $appointmentDate = date('Y-m-d', strtotime($date));

    // get user id from email ONLY if session not available
    if (!$userId && $email) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user) $userId = $user['id'];
    }

    $stmt = $pdo->prepare("
        INSERT INTO appointments (
            user_id, child_id, booking_id, full_name, cnic, email, phone,
            vaccine, centre, appointment_date, time_slot, notes,
            booking_date, status, approval_status, admin_approved
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'pending', 'pending', 0)
    ");

    $stmt->execute([
        $userId,
        $child_id,
        $bookingId,
        $fullName,
        $cnic,
        $email,
        $phone,
        $vaccine,
        $centre,
        $appointmentDate,
        $slot,
        $notes
    ]);

    echo json_encode([
        'success' => true,
        'booking_id' => $bookingId
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>  