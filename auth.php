<?php
// auth.php - Standalone authentication page with PHP forms
session_start();
require_once 'config.php';

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['signup'])) {
        // Handle signup
        $username = sanitizeInput($_POST['username'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $phoneNumber = sanitizeInput($_POST['phone_number'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        $hasIdentifier = !empty($username) || !empty($email) || !empty($phoneNumber);
        if (!$hasIdentifier || empty($password)) {
            $message = 'At least one identifier (username, email, or phone) and password are required';
            $messageType = 'error';
        } elseif (!empty($username) && strlen($username) < 3) {
            $message = 'Username must be at least 3 characters';
            $messageType = 'error';
        } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Invalid email format';
            $messageType = 'error';
        } elseif (!empty($phoneNumber) && !preg_match('/^\+?[1-9]\d{1,14}$/', $phoneNumber)) {
            $message = 'Invalid phone number format';
            $messageType = 'error';
        } elseif (strlen($password) < PASSWORD_MIN_LENGTH) {
            $message = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters';
            $messageType = 'error';
        } else {
            // Attempt signup
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            try {
                $pdo = getDBConnection(DB_NAME_USERS);
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, phone_number, password_hash, created_at, updated_at)
                    VALUES (?, ?, ?, ?, NOW(), NOW())
                ");
                $stmt->execute([$username ?: null, $email ?: null, $phoneNumber ?: null, $passwordHash]);

                $message = 'Account created successfully! You can now log in.';
                $messageType = 'success';
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    if (strpos($e->getMessage(), 'username') !== false) {
                        $message = 'Username already exists';
                    } elseif (strpos($e->getMessage(), 'email') !== false) {
                        $message = 'Email already registered';
                    } elseif (strpos($e->getMessage(), 'phone_number') !== false) {
                        $message = 'Phone number already registered';
                    } else {
                        $message = 'Registration failed';
                    }
                } else {
                    $message = 'Registration failed';
                }
                $messageType = 'error';
            }
        }
    } elseif (isset($_POST['login'])) {
        // Handle login
        $identifier = sanitizeInput($_POST['identifier'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($identifier) || empty($password)) {
            $message = 'Identifier and password are required';
            $messageType = 'error';
        } else {
            try {
                $pdo = getDBConnection(DB_NAME_USERS);

                // Check user
                $stmt = $pdo->prepare("
                    SELECT id, password_hash, failed_login_attempts, locked_until, is_active,
                           username, email, phone_number
                    FROM users WHERE username = ? OR email = ? OR phone_number = ?
                ");
                $stmt->execute([$identifier, $identifier, $identifier]);
                $user = $stmt->fetch();

                if (!$user) {
                    $message = 'Invalid credentials';
                    $messageType = 'error';
                } elseif (!$user['is_active']) {
                    $message = 'Account is deactivated';
                    $messageType = 'error';
                } elseif ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
                    $message = 'Account is temporarily locked';
                    $messageType = 'error';
                } elseif (!password_verify($password, $user['password_hash'])) {
                    // Failed login - increment attempts
                    $newAttempts = $user['failed_login_attempts'] + 1;
                    $newLockedUntil = null;

                    if ($newAttempts >= MAX_LOGIN_ATTEMPTS) {
                        $newLockedUntil = date('Y-m-d H:i:s', time() + (ACCOUNT_LOCK_TIME * 60));
                    }

                    $stmt = $pdo->prepare("
                        UPDATE users SET failed_login_attempts = ?, locked_until = ?, updated_at = NOW()
                        WHERE id = ?
                    ");
                    $stmt->execute([$newAttempts, $newLockedUntil, $user['id']]);

                    $message = 'Invalid credentials';
                    $messageType = 'error';
                } else {
                    // Successful login
                    $stmt = $pdo->prepare("
                        UPDATE users SET failed_login_attempts = 0, locked_until = NULL,
                        last_login = NOW(), updated_at = NOW() WHERE id = ?
                    ");
                    $stmt->execute([$user['id']]);

                    $_SESSION['user'] = [
                        'username' => $user['username'],
                        'email' => $user['email'],
                        'phone_number' => $user['phone_number']
                    ];

                    header('Location: index.php');
                    exit;
                }
            } catch (Exception $e) {
                $message = 'Login failed';
                $messageType = 'error';
            }
        }
    }
}

// Check if user is already logged in
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentication - Programming Science</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .auth-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .auth-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .auth-tab {
            flex: 1;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            background: #f5f5f5;
            border: none;
            border-bottom: 2px solid transparent;
        }
        .auth-tab.active {
            background: white;
            border-bottom-color: #007bff;
            font-weight: bold;
        }
        .auth-form {
            display: none;
        }
        .auth-form.active {
            display: block;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .oauth-btn {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
            cursor: pointer;
            font-size: 14px;
        }
        .oauth-btn:hover {
            background: #f8f9fa;
        }
        .submit-btn {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .submit-btn:hover {
            background: #0056b3;
        }
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .login-tabs, .signup-tabs {
            display: flex;
            margin-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        .tab-btn {
            flex: 1;
            padding: 8px;
            text-align: center;
            cursor: pointer;
            background: #f5f5f5;
            border: none;
            border-bottom: 2px solid transparent;
        }
        .tab-btn.active {
            background: white;
            border-bottom-color: #007bff;
            font-weight: bold;
        }
        .divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #ddd;
        }
        .divider span {
            background: white;
            padding: 0 10px;
            position: relative;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h1 style="text-align: center; margin-bottom: 30px;">Programming Science</h1>

        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="auth-tabs">
            <button class="auth-tab active" onclick="showTab('login')">Login</button>
            <button class="auth-tab" onclick="showTab('signup')">Sign Up</button>
        </div>

        <!-- Login Form -->
        <form class="auth-form active" id="loginForm" method="POST">
            <div class="login-tabs">
                <button type="button" class="tab-btn active" onclick="setLoginType('username')">Username</button>
                <button type="button" class="tab-btn" onclick="setLoginType('email')">Email</button>
                <button type="button" class="tab-btn" onclick="setLoginType('phone')">Phone</button>
            </div>

            <div class="form-group">
                <label for="loginIdentifier">Identifier</label>
                <input type="text" id="loginIdentifier" name="identifier" placeholder="Username" required>
            </div>

            <div class="form-group">
                <label for="loginPassword">Password</label>
                <input type="password" id="loginPassword" name="password" required>
            </div>

            <button type="submit" name="login" class="submit-btn">Login</button>

            <div class="divider">
                <span>or</span>
            </div>

            <button type="button" class="oauth-btn" onclick="window.location.href='/login/google'">
                Login with Google
            </button>
            <button type="button" class="oauth-btn" onclick="window.location.href='/login/facebook'">
                Login with Facebook
            </button>
        </form>

        <!-- Signup Form -->
        <form class="auth-form" id="signupForm" method="POST">
            <div class="signup-tabs">
                <button type="button" class="tab-btn active" onclick="setSignupType('username')">Username</button>
                <button type="button" class="tab-btn" onclick="setSignupType('email')">Email</button>
                <button type="button" class="tab-btn" onclick="setSignupType('phone')">Phone</button>
            </div>

            <div class="form-group">
                <label for="signupIdentifier">Identifier</label>
                <input type="text" id="signupIdentifier" name="username" placeholder="Username" required>
            </div>

            <div class="form-group">
                <label for="signupPassword">Password</label>
                <input type="password" id="signupPassword" name="password" required>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="not_robot" required> I'm not a robot
                </label>
            </div>

            <button type="submit" name="signup" class="submit-btn">Sign Up</button>

            <div class="divider">
                <span>or</span>
            </div>

            <button type="button" class="oauth-btn" onclick="window.location.href='/login/google'">
                Sign up with Google
            </button>
            <button type="button" class="oauth-btn" onclick="window.location.href='/login/facebook'">
                Sign up with Facebook
            </button>
        </form>
    </div>

    <script>
        let currentLoginType = 'username';
        let currentSignupType = 'username';

        function showTab(tab) {
            document.querySelectorAll('.auth-form').forEach(form => form.classList.remove('active'));
            document.querySelectorAll('.auth-tab').forEach(btn => btn.classList.remove('active'));

            document.getElementById(tab + 'Form').classList.add('active');
            event.target.classList.add('active');
        }

        function setLoginType(type) {
            currentLoginType = type;
            const input = document.getElementById('loginIdentifier');
            const tabs = document.querySelectorAll('.login-tabs .tab-btn');

            tabs.forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');

            switch(type) {
                case 'username':
                    input.placeholder = 'Username';
                    input.name = 'identifier';
                    break;
                case 'email':
                    input.placeholder = 'Email';
                    input.name = 'identifier';
                    input.type = 'email';
                    break;
                case 'phone':
                    input.placeholder = 'Phone Number';
                    input.name = 'identifier';
                    input.type = 'tel';
                    break;
            }
        }

        function setSignupType(type) {
            currentSignupType = type;
            const input = document.getElementById('signupIdentifier');
            const tabs = document.querySelectorAll('.signup-tabs .tab-btn');

            tabs.forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');

            switch(type) {
                case 'username':
                    input.placeholder = 'Username';
                    input.name = 'username';
                    input.type = 'text';
                    break;
                case 'email':
                    input.placeholder = 'Email';
                    input.name = 'email';
                    input.type = 'email';
                    break;
                case 'phone':
                    input.placeholder = 'Phone Number';
                    input.name = 'phone_number';
                    input.type = 'tel';
                    break;
            }
        }

        // Set default active tabs
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.login-tabs .tab-btn').click();
            document.querySelector('.signup-tabs .tab-btn').click();
        });
    </script>
</body>
</html>