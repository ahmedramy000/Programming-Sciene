<?php
// api/signup.php - User registration endpoint
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$username = sanitizeInput($data['username'] ?? '');
$email = sanitizeInput($data['email'] ?? '');
$phoneNumber = sanitizeInput($data['phone_number'] ?? '');
$password = $data['password'] ?? '';

// Validation - at least one identifier and password are required
$hasIdentifier = !empty($username) || !empty($email) || !empty($phoneNumber);
if (!$hasIdentifier || empty($password)) {
    sendJsonResponse(['success' => false, 'message' => 'At least one identifier (username, email, or phone) and password are required'], 400);
}

if (!empty($username) && strlen($username) < 3) {
    sendJsonResponse(['success' => false, 'message' => 'Username must be at least 3 characters'], 400);
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendJsonResponse(['success' => false, 'message' => 'Invalid email format'], 400);
}

if (!empty($phoneNumber) && !preg_match('/^\+?[1-9]\d{1,14}$/', $phoneNumber)) {
    sendJsonResponse(['success' => false, 'message' => 'Invalid phone number format'], 400);
}

if (strlen($password) < PASSWORD_MIN_LENGTH) {
    sendJsonResponse(['success' => false, 'message' => 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters'], 400);
}

// Hash password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {
    $pdo = getDBConnection(DB_NAME_USERS);

    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, phone_number, password_hash, created_at, updated_at)
        VALUES (?, ?, ?, ?, NOW(), NOW())
    ");

    $stmt->execute([$username ?: null, $email ?: null, $phoneNumber ?: null, $passwordHash]);
    $userId = $pdo->lastInsertId();

    $_SESSION['user'] = [
        'username' => $username,
        'email' => $email,
        'phone_number' => $phoneNumber
    ];

    error_log("New user registered: {$username} ({$email}) - Phone: {$phoneNumber}");
    sendJsonResponse([
        'success' => true,
        'user' => [
            'username' => $username,
            'email' => $email,
            'phone_number' => $phoneNumber
        ]
    ]);

} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // Integrity constraint violation
        if (strpos($e->getMessage(), 'username') !== false) {
            sendJsonResponse(['success' => false, 'message' => 'Username already exists'], 409);
        } elseif (strpos($e->getMessage(), 'email') !== false) {
            sendJsonResponse(['success' => false, 'message' => 'Email already registered'], 409);
        } elseif (strpos($e->getMessage(), 'phone_number') !== false) {
            sendJsonResponse(['success' => false, 'message' => 'Phone number already registered'], 409);
        } else {
            sendJsonResponse(['success' => false, 'message' => 'Registration failed'], 500);
        }
    } else {
        error_log("Signup error: " . $e->getMessage());
        sendJsonResponse(['success' => false, 'message' => 'Registration failed'], 500);
    }
}
?>