<?php
// api/upload_profile_photo.php - Upload profile photo
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

requireLogin();

if (!isset($_FILES['photo'])) {
    sendJsonResponse(['success' => false, 'message' => 'No file uploaded'], 400);
}

$file = $_FILES['photo'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    sendJsonResponse(['success' => false, 'message' => 'File upload error'], 400);
}

if ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
    sendJsonResponse(['success' => false, 'message' => 'File too large (max 5MB)'], 400);
}

// Check file type
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($file['type'], $allowedTypes)) {
    sendJsonResponse(['success' => false, 'message' => 'Invalid file type'], 400);
}

$email = $_SESSION['user']['email'];
$filename = $email . '_profile_' . time() . '.jpg';
$filepath = '../uploads/' . $filename;

// Create uploads directory if it doesn't exist
if (!is_dir('../uploads')) {
    mkdir('../uploads', 0755, true);
}

// Move uploaded file
if (!move_uploaded_file($file['tmp_name'], $filepath)) {
    sendJsonResponse(['success' => false, 'message' => 'Failed to save file'], 500);
}

try {
    $pdo = getDBConnection(DB_NAME_USERS);
    $stmt = $pdo->prepare("UPDATE users SET profile_photo = ? WHERE email = ?");
    $stmt->execute([$filename, $email]);

    sendJsonResponse([
        'success' => true,
        'photo_url' => '/uploads/' . $filename
    ]);

} catch (Exception $e) {
    error_log("Upload profile photo error: " . $e->getMessage());
    // Remove uploaded file if database update fails
    unlink($filepath);
    sendJsonResponse(['success' => false, 'message' => 'Failed to update profile'], 500);
}
?>