<?php
// api/delete_account.php - Delete user account
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

requireLogin();

$data = json_decode(file_get_contents('php://input'), true);
$password = $data['password'] ?? '';

if (empty($password)) {
    sendJsonResponse(['success' => false, 'message' => 'Password is required to delete account'], 400);
}

$email = $_SESSION['user']['email'];

try {
    $pdo = getDBConnection(DB_NAME_USERS);

    // Verify password before deleting
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        sendJsonResponse(['success' => false, 'message' => 'User not found'], 404);
    }

    if (!password_verify($password, $user['password_hash'])) {
        sendJsonResponse(['success' => false, 'message' => 'Incorrect password'], 400);
    }

    // Start transaction
    $pdo->beginTransaction();

    // Delete auth providers first (due to foreign key constraint)
    $stmt = $pdo->prepare("DELETE FROM auth_providers WHERE user_id = (SELECT id FROM users WHERE email = ?)");
    $stmt->execute([$email]);

    // Delete password reset tokens
    $stmt = $pdo->prepare("DELETE FROM password_reset_tokens WHERE user_id = (SELECT id FROM users WHERE email = ?)");
    $stmt->execute([$email]);

    // Delete user
    $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $pdo->commit();

    // Clear session
    session_destroy();

    error_log("Account deleted for user: {$email}");
    sendJsonResponse([
        'success' => true,
        'message' => 'Account deleted successfully'
    ]);

} catch (Exception $e) {
    if (isset($pdo)) {
        $pdo->rollBack();
    }
    error_log("Delete account error: " . $e->getMessage());
    sendJsonResponse(['success' => false, 'message' => 'Failed to delete account'], 500);
}
?>