-- databases.sql - Manual database creation script
-- Run this in MySQL command line or phpMyAdmin

-- Create databases
CREATE DATABASE IF NOT EXISTS users_secure CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS `database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use users_secure database
USE users_secure;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create auth_providers table
CREATE TABLE IF NOT EXISTS auth_providers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    provider VARCHAR(50) NOT NULL,
    provider_id VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create password_reset_tokens table
CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) UNIQUE NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
CREATE INDEX IF NOT EXISTS idx_users_username ON users(username);
CREATE INDEX IF NOT EXISTS idx_users_phone ON users(phone_number);
CREATE INDEX IF NOT EXISTS idx_auth_providers_user_id ON auth_providers(user_id);
CREATE INDEX IF NOT EXISTS idx_password_reset_tokens_token ON password_reset_tokens(token);

-- Use main database
USE `database`;

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    dev VARCHAR(100),
    price DECIMAL(10,2),
    rating DECIMAL(3,1),
    category VARCHAR(50),
    collection VARCHAR(20),
    icon VARCHAR(50),
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create works table
CREATE TABLE IF NOT EXISTS works (
    id VARCHAR(10) PRIMARY KEY,
    title VARCHAR(200),
    description TEXT,
    link VARCHAR(500)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Jobs table
CREATE TABLE IF NOT EXISTS jobs (
    id VARCHAR(10) PRIMARY KEY,
    title VARCHAR(200),
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data
INSERT IGNORE INTO products (id, name, dev, price, rating, category, collection, icon, description) VALUES
(1, 'Focus Timer', 'Breeze Labs', 0.00, 4.8, 'Productivity', 'apps', '⏱️', 'Simple pomodoro timer with stats and themes'),
(2, 'SketchPad', 'Ink Studio', 4.99, 4.6, 'Creativity', 'apps', '🎨', 'A minimal drawing app with layers and export'),
(3, 'Pocket Recipes', 'YumApps', 1.99, 4.7, 'Food', 'apps', '🍲', 'Save, categorize and share recipes'),
(4, 'RunTrack', 'Stride', 2.99, 4.5, 'Health', 'apps', '🏃‍♂️', 'Track runs, pace and routes with maps'),
(5, 'Chatly', 'Comms Inc', 0.00, 4.3, 'Social', 'apps', '💬', 'Lightweight messaging with stickers'),
(6, 'ExpenseEye', 'Ledger Co', 3.49, 4.9, 'Finance', 'apps', '💳', 'Track spending, budgets and insights'),
(7, 'Space Blaster', 'Galaxy Games', 1.99, 4.4, 'Arcade', 'games', '🚀', 'Fast-paced space shooter'),
(8, 'Puzzle Quest', 'BrainFun', 0.99, 4.5, 'Puzzle', 'games', '🧩', 'Challenging puzzle adventures');

INSERT IGNORE INTO works (id, title, description, link) VALUES
('w1', 'Portfolio Website', 'Built a responsive portfolio using HTML/CSS/JS', '#'),
('w2', 'Task Manager App', 'A simple task manager with localStorage sync and offline support', '#');

INSERT IGNORE INTO jobs (id, title, description) VALUES
('j1', 'Frontend Developer — ACME Corp', 'Worked on UI components, performance and accessibility (2022-2024)'),
('j2', 'Software Engineer — TechSoft', 'Backend and integration work, REST APIs and data pipelines (2019-2022)'),
('j3', 'Junior Developer — StartupXYZ', 'Built mobile apps and web services from scratch (2017-2019)');

-- Create a test user (password: 'password123')
-- Remove this in production!
INSERT IGNORE INTO users_secure.users (username, email, password_hash, created_at) VALUES
('testuser', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW());