<?php
// init_db.php - Database initialization script
require_once 'config.php';

// Initialize users database
function initUsersDatabase() {
    $pdo = getDBConnection(DB_NAME_USERS);

    // Create users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE,
        email VARCHAR(100) UNIQUE,
        phone_number VARCHAR(20) UNIQUE,
        password_hash VARCHAR(255),
        profile_photo VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL,
        is_active BOOLEAN DEFAULT TRUE,
        failed_login_attempts INT DEFAULT 0,
        locked_until TIMESTAMP NULL,
        email_verified BOOLEAN DEFAULT FALSE,
        phone_verified BOOLEAN DEFAULT FALSE,
        role ENUM('user', 'admin') DEFAULT 'user'
    )");

    // Create auth_providers table for OAuth
    $pdo->exec("CREATE TABLE IF NOT EXISTS auth_providers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        provider VARCHAR(50) NOT NULL,
        provider_id VARCHAR(255) UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Create password reset tokens table
    $pdo->exec("CREATE TABLE IF NOT EXISTS password_reset_tokens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token VARCHAR(255) UNIQUE NOT NULL,
        expires_at TIMESTAMP NOT NULL,
        used BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Create indexes
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_users_email ON users(email)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_users_username ON users(username)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_users_phone ON users(phone_number)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_auth_providers_user_id ON auth_providers(user_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_password_reset_tokens_token ON password_reset_tokens(token)");

    // Migration: Add phone_number column if it doesn't exist
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS phone_number VARCHAR(20) UNIQUE");
        $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS phone_verified BOOLEAN DEFAULT FALSE");
        $pdo->exec("ALTER TABLE users MODIFY COLUMN username VARCHAR(50) UNIQUE");
        $pdo->exec("ALTER TABLE users MODIFY COLUMN email VARCHAR(100) UNIQUE");
        $pdo->exec("ALTER TABLE users MODIFY COLUMN password_hash VARCHAR(255)");
    } catch (Exception $e) {
        // Column might already exist, continue
    }

    echo "Users database initialized successfully.\n";
}

// Initialize main database
function initMainDatabase() {
    $pdo = getDBConnection(DB_NAME_MAIN);

    // Products table
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT PRIMARY KEY,
        name VARCHAR(100),
        dev VARCHAR(100),
        price DECIMAL(10,2),
        rating DECIMAL(3,1),
        category VARCHAR(50),
        collection VARCHAR(20),
        icon VARCHAR(50),
        description TEXT
    )");

    // Works table
    $pdo->exec("CREATE TABLE IF NOT EXISTS works (
        id VARCHAR(10) PRIMARY KEY,
        title VARCHAR(200),
        description TEXT,
        link VARCHAR(500)
    )");

    // Jobs table
    $pdo->exec("CREATE TABLE IF NOT EXISTS jobs (
        id VARCHAR(10) PRIMARY KEY,
        title VARCHAR(200),
        description TEXT
    )");

    // Insert sample data if tables are empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() == 0) {
        $products = [
            [1, 'Focus Timer', 'Breeze Labs', 0.00, 4.8, 'Productivity', 'apps', '⏱️', 'Simple pomodoro timer with stats and themes'],
            [2, 'SketchPad', 'Ink Studio', 4.99, 4.6, 'Creativity', 'apps', '🎨', 'A minimal drawing app with layers and export'],
            [3, 'Pocket Recipes', 'YumApps', 1.99, 4.7, 'Food', 'apps', '🍲', 'Save, categorize and share recipes'],
            [4, 'RunTrack', 'Stride', 2.99, 4.5, 'Health', 'apps', '🏃‍♂️', 'Track runs, pace and routes with maps'],
            [5, 'Chatly', 'Comms Inc', 0.00, 4.3, 'Social', 'apps', '💬', 'Lightweight messaging with stickers'],
            [6, 'ExpenseEye', 'Ledger Co', 3.49, 4.9, 'Finance', 'apps', '💳', 'Track spending, budgets and insights'],
            [7, 'Space Blaster', 'Galaxy Games', 1.99, 4.4, 'Arcade', 'games', '🚀', 'Fast-paced space shooter'],
            [8, 'Puzzle Quest', 'BrainFun', 0.99, 4.5, 'Puzzle', 'games', '🧩', 'Challenging puzzle adventures']
        ];

        $stmt = $pdo->prepare("INSERT INTO products (id, name, dev, price, rating, category, collection, icon, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($products as $product) {
            $stmt->execute($product);
        }
    }

    $stmt = $pdo->query("SELECT COUNT(*) FROM works");
    if ($stmt->fetchColumn() == 0) {
        $works = [
            ['w1', 'Portfolio Website', 'Built a responsive portfolio using HTML/CSS/JS', '#'],
            ['w2', 'Task Manager App', 'A simple task manager with localStorage sync and offline support', '#']
        ];

        $stmt = $pdo->prepare("INSERT INTO works (id, title, description, link) VALUES (?, ?, ?, ?)");
        foreach ($works as $work) {
            $stmt->execute($work);
        }
    }

    $stmt = $pdo->query("SELECT COUNT(*) FROM jobs");
    if ($stmt->fetchColumn() == 0) {
        $jobs = [
            ['j1', 'Frontend Developer — ACME Corp', 'Worked on UI components, performance and accessibility (2022-2024)'],
            ['j2', 'Software Engineer — TechSoft', 'Backend and integration work, REST APIs and data pipelines (2019-2022)'],
            ['j3', 'Junior Developer — StartupXYZ', 'Built mobile apps and web services from scratch (2017-2019)']
        ];

        $stmt = $pdo->prepare("INSERT INTO jobs (id, title, description) VALUES (?, ?, ?)");
        foreach ($jobs as $job) {
            $stmt->execute($job);
        }
    }

    echo "Main database initialized successfully.\n";
}

// Create databases if they don't exist
function createDatabases() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME_USERS);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME_MAIN);

        echo "Databases created successfully.\n";
    } catch(PDOException $e) {
        die("Database creation error: " . $e->getMessage() . "\n");
    }
}

// Run initialization
createDatabases();
initUsersDatabase();
initMainDatabase();

echo "All databases initialized successfully!\n";
?>