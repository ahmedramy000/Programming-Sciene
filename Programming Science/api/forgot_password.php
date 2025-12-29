<?php
// api/forgot_password.php - Forgot password endpoint
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$email = sanitizeInput($data['email'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendJsonResponse(['success' => false, 'message' => 'Valid email is required'], 400);
}

try {
    $pdo = getDBConnection(DB_NAME_USERS);

    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        // Don't reveal if email exists or not for security
        sendJsonResponse([
            'success' => true,
            'message' => 'If the email exists, a password reset link has been sent'
        ]);
    }

    $userId = $user['id'];
    $token = generateSecureToken();
    $expiresAt = date('Y-m-d H:i:s', time() + (24 * 60 * 60)); // 24 hours

    // Save reset token
    $stmt = $pdo->prepare("
        INSERT INTO password_reset_tokens (user_id, token, expires_at)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$userId, $token, $expiresAt]);

    // In a real application, send email here
    // For demo purposes, just log the reset link
    $resetLink = "http://localhost/reset_password.php?token=" . $token;
    error_log("Password reset link for {$email}: {$resetLink}");

    sendJsonResponse([
        'success' => true,
        'message' => 'Password reset email sent (check server logs for demo link)'
    ]);

} catch (Exception $e) {
    error_log("Forgot password error: " . $e->getMessage());
    sendJsonResponse(['success' => false, 'message' => 'Failed to process request'], 500);
}
?>