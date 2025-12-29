<?php
// api/linked_accounts.php - Get linked OAuth accounts
require_once '../config.php';

requireLogin();

$email = $_SESSION['user']['email'];

try {
    $pdo = getDBConnection(DB_NAME_USERS);

    // Get user ID
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        sendJsonResponse([]);
    }

    $userId = $user['id'];

    // Get linked providers
    $stmt = $pdo->prepare("SELECT provider FROM auth_providers WHERE user_id = ?");
    $stmt->execute([$userId]);
    $providers = $stmt->fetchAll(PDO::FETCH_COLUMN);

    sendJsonResponse($providers);

} catch (Exception $e) {
    error_log("Linked accounts error: " . $e->getMessage());
    sendJsonResponse([]);
}
?>