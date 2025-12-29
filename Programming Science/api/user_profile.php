<?php
// api/user_profile.php - Get user profile data
require_once '../config.php';

requireLogin();

$email = $_SESSION['user']['email'];

try {
    $pdo = getDBConnection(DB_NAME_USERS);
    $stmt = $pdo->prepare("SELECT profile_photo FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $user['profile_photo']) {
        sendJsonResponse(['photo_url' => '/uploads/' . $user['profile_photo']]);
    } else {
        sendJsonResponse([]);
    }

} catch (Exception $e) {
    error_log("User profile error: " . $e->getMessage());
    sendJsonResponse(['error' => 'Failed to load profile'], 500);
}
?>