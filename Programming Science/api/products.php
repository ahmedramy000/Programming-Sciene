<?php
// api/products.php - Get products
require_once '../config.php';

try {
    $pdo = getDBConnection(DB_NAME_MAIN);
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id");
    $products = $stmt->fetchAll();

    sendJsonResponse($products);

} catch (Exception $e) {
    error_log("Products error: " . $e->getMessage());
    sendJsonResponse(['error' => 'Failed to load products'], 500);
}
?>