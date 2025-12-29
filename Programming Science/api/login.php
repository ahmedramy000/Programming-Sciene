<?php
// api/login.php - User login endpoint
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$identifier = sanitizeInput($data['identifier'] ?? ''); // Can be username, email, or phone
$password = $data['password'] ?? '';

if (empty($identifier) || empty($password)) {
    sendJsonResponse(['success' => false, 'message' => 'Identifier and password are required'], 400);
}

try {
    $pdo = getDBConnection(DB_NAME_USERS);

    // Check if account is locked
    $stmt = $pdo->prepare("
        SELECT id, password_hash, failed_login_attempts, locked_until, is_active
        FROM users WHERE username = ? OR email = ? OR phone_number = ?
    ");
    $stmt->execute([$identifier, $identifier, $identifier]);
    $user = $stmt->fetch();

    if (!$user) {
        sendJsonResponse(['success' => false, 'message' => 'Invalid credentials'], 401);
    }

    $userId = $user['id'];
    $passwordHash = $user['password_hash'];
    $failedAttempts = $user['failed_login_attempts'];
    $lockedUntil = $user['locked_until'];
    $isActive = $user['is_active'];

    // Check if account is active
    if (!$isActive) {
        sendJsonResponse(['success' => false, 'message' => 'Account is deactivated'], 403);
    }

    // Check if account is locked
    if ($lockedUntil && strtotime($lockedUntil) > time()) {
        sendJsonResponse(['success' => false, 'message' => 'Account is temporarily locked'], 423);
    }

    // Verify password
    if (!password_verify($password, $passwordHash)) {
        // Increment failed attempts
        $newAttempts = $failedAttempts + 1;
        $newLockedUntil = null;

        if ($newAttempts >= MAX_LOGIN_ATTEMPTS) {
            $newLockedUntil = date('Y-m-d H:i:s', time() + (ACCOUNT_LOCK_TIME * 60));
        }

        $stmt = $pdo->prepare("
            UPDATE users SET failed_login_attempts = ?, locked_until = ?, updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$newAttempts, $newLockedUntil, $userId]);

        if ($newLockedUntil) {
            sendJsonResponse(['success' => false, 'message' => 'Account locked due to too many failed attempts'], 423);
        } else {
            sendJsonResponse(['success' => false, 'message' => 'Invalid credentials'], 401);
        }
    }

    // Successful login - reset failed attempts and update last login
    $stmt = $pdo->prepare("
        UPDATE users SET failed_login_attempts = 0, locked_until = NULL,
        last_login = NOW(), updated_at = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$userId]);

    // Get user data
    $stmt = $pdo->prepare("SELECT username, email, phone_number FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $userData = $stmt->fetch();

    $_SESSION['user'] = [
        'username' => $userData['username'],
        'email' => $userData['email'],
        'phone_number' => $userData['phone_number']
    ];

    error_log("User {$identifier} logged in successfully");
    sendJsonResponse([
        'success' => true,
        'user' => [
            'username' => $userData['username'],
            'email' => $userData['email'],
            'phone_number' => $userData['phone_number']
        ]
    ]);

} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    sendJsonResponse(['success' => false, 'message' => 'Login failed'], 500);
}
?>