<?php
// api/check_session.php - Check if user is logged in
require_once '../config.php';

if (isset($_SESSION['user'])) {
    sendJsonResponse([
        'logged_in' => true,
        'user' => $_SESSION['user']
    ]);
} else {
    sendJsonResponse(['logged_in' => false]);
}
?>