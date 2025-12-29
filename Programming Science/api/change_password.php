<?php
// api/change_password.php - Change password endpoint
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

requireLogin();

$data = json_decode(file_get_contents('php://input'), true);
$currentPassword = $data['current_password'] ?? '';
$newPassword = $data['new_password'] ?? '';

if (empty($currentPassword) || empty($newPassword)) {
    sendJsonResponse(['success' => false, 'message' => 'Both passwords are required'], 400);
}

if (strlen($newPassword) < PASSWORD_MIN_LENGTH) {
    sendJsonResponse(['success' => false, 'message' => 'New password must be at least ' . PASSWORD_MIN_LENGTH . ' characters'], 400);
}

$email = $_SESSION['user']['email'];

try {
    $pdo = getDBConnection(DB_NAME_USERS);

    // Get current password hash
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        sendJsonResponse(['success' => false, 'message' => 'User not found'], 404);
    }

    // Verify current password
    if (!password_verify($currentPassword, $user['password_hash'])) {
        sendJsonResponse(['success' => false, 'message' => 'Current password is incorrect'], 400);
    }

    // Hash new password and update
    $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        UPDATE users SET password_hash = ?, updated_at = NOW()
        WHERE email = ?
    ");
    $stmt->execute([$newPasswordHash, $email]);

    error_log("Password changed for user: {$email}");
    sendJsonResponse([
        'success' => true,
        'message' => 'Password changed successfully'
    ]);

} catch (Exception $e) {
    error_log("Change password error: " . $e->getMessage());
    sendJsonResponse(['success' => false, 'message' => 'Failed to change password'], 500);
}
?>