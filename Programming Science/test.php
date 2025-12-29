<?php
// test.php - Simple test script to verify PHP setup
echo "<h1>PHP Setup Test</h1>";

// Test PHP version
echo "<h2>PHP Version</h2>";
echo "PHP Version: " . phpversion() . "<br>";

// Test required extensions
echo "<h2>Required Extensions</h2>";
$required = ['pdo', 'pdo_mysql', 'json', 'session', 'fileinfo'];
foreach ($required as $ext) {
    $status = extension_loaded($ext) ? '<span style="color:green">✓ Loaded</span>' : '<span style="color:red">✗ Missing</span>';
    echo "Extension '$ext': $status<br>";
}

// Test database connection
echo "<h2>Database Connection</h2>";
require_once 'config.php';

try {
    $pdo = getDBConnection(DB_NAME_USERS);
    echo '<span style="color:green">✓ Users database connection successful</span><br>';

    $pdo = getDBConnection(DB_NAME_MAIN);
    echo '<span style="color:green">✓ Main database connection successful</span><br>';
} catch (Exception $e) {
    echo '<span style="color:red">✗ Database connection failed: ' . $e->getMessage() . '</span><br>';
}

// Test file permissions
echo "<h2>File Permissions</h2>";
$files = ['uploads/', 'api/', 'config.php'];
foreach ($files as $file) {
    $writable = is_writable($file) ? '<span style="color:green">✓ Writable</span>' : '<span style="color:red">✗ Not writable</span>';
    echo "File '$file': $writable<br>";
}

// Test session
echo "<h2>Session Test</h2>";
session_start();
$_SESSION['test'] = 'working';
if ($_SESSION['test'] === 'working') {
    echo '<span style="color:green">✓ Sessions working</span><br>';
    unset($_SESSION['test']);
} else {
    echo '<span style="color:red">✗ Sessions not working</span><br>';
}

echo "<h2>Next Steps</h2>";
echo "1. If any extensions are missing, install them<br>";
echo "2. If database connection fails, check MySQL credentials in config.php<br>";
echo "3. Run php init_db.php to create database tables<br>";
echo "4. Run php setup.php to test API endpoints<br>";
echo "5. Start server: php -S localhost:8000 index.php<br>";
?>