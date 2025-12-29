<?php
// setup.php - Database setup and testing script
require_once 'config.php';

echo "=== Database Setup Script ===\n\n";

// Test database connection
try {
    echo "Testing database connection...\n";
    $pdo = getDBConnection(DB_NAME_USERS);
    echo "✓ Users database connection successful\n";

    $pdo = getDBConnection(DB_NAME_MAIN);
    echo "✓ Main database connection successful\n\n";

} catch (Exception $e) {
    die("✗ Database connection failed: " . $e->getMessage() . "\n");
}

// Initialize databases
echo "Initializing databases...\n";
require_once 'init_db.php';

// Test API endpoints
echo "\nTesting API endpoints...\n";

function testEndpoint($url, $method = 'GET', $data = null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://localhost:8000/$url");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [$httpCode, $response];
}

// Test signup
echo "Testing signup endpoint...\n";
list($code, $response) = testEndpoint('api/signup.php', 'POST', [
    'username' => 'testuser',
    'email' => 'test@example.com',
    'password' => 'password123'
]);

if ($code === 200) {
    $data = json_decode($response, true);
    if ($data['success']) {
        echo "✓ Signup test successful\n";
    } else {
        echo "✗ Signup test failed: " . $data['message'] . "\n";
    }
} else {
    echo "✗ Signup test failed with HTTP $code\n";
}

// Test login
echo "Testing login endpoint...\n";
list($code, $response) = testEndpoint('api/login.php', 'POST', [
    'username' => 'testuser',
    'password' => 'password123'
]);

if ($code === 200) {
    $data = json_decode($response, true);
    if ($data['success']) {
        echo "✓ Login test successful\n";
    } else {
        echo "✗ Login test failed: " . $data['message'] . "\n";
    }
} else {
    echo "✗ Login test failed with HTTP $code\n";
}

echo "\n=== Setup Complete ===\n";
echo "You can now run the PHP server with: php -S localhost:8000 index.php\n";
echo "Or use a web server like Apache/Nginx to serve the files.\n";
?>