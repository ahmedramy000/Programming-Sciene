<?php
// api/logout.php - User logout endpoint
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

session_destroy();
sendJsonResponse(['success' => true]);
?>