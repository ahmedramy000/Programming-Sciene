<?php
// api/works.php - Get works/portfolio
require_once '../config.php';

try {
    $pdo = getDBConnection(DB_NAME_MAIN);
    $stmt = $pdo->query("SELECT * FROM works ORDER BY id");
    $works = $stmt->fetchAll();

    sendJsonResponse($works);

} catch (Exception $e) {
    error_log("Works error: " . $e->getMessage());
    sendJsonResponse(['error' => 'Failed to load works'], 500);
}
?>