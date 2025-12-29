# Programming Science - PHP Version

A secure web store and portfolio with PHP backend, MySQL database, and advanced user management.

## Features
- Product grid with categories, sorting and collections (Apps / Games)
- Search with live filtering
- Product detail modal with download and cart actions
- Portfolio sections: My Works and My Jobs
- **PHP-only authentication**: Sign up and login with username, email, or phone number
- **Advanced security**: Password hashing, account lockout, failed login tracking
- OAuth with Google/Facebook (multiple accounts per user)
- **Profile management**: change password, forgot password, upload profile photo, delete account
- Cart persists in `localStorage`
- Multi-language support (English, Arabic, French) with device language detection
- AI Assistant chatbot for user help

## Authentication Methods
Users can sign up and log in using any of the following methods:
- **Username + Password**
- **Email + Password**
- **Phone Number + Password**
- **Google OAuth**
- **Facebook OAuth**

## PHP Setup Requirements
- PHP 7.4+ with PDO MySQL extension
- MySQL 5.7+ or MariaDB 10.0+
- Web server (Apache/Nginx) or PHP built-in server

## Database Setup
### Option 1: Automatic Setup (Recommended)
1. Update `config.php` with your database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

2. Run the database initialization:
   ```
   php init_db.php
   ```

### Option 2: Manual Setup
1. Create MySQL databases:
   ```sql
   CREATE DATABASE users_secure;
   CREATE DATABASE database;
   ```

2. Import the SQL file:
   ```bash
   mysql -u your_username -p < databases.sql
   ```

3. Update `config.php` with your database credentials.

## Testing Your Setup
1. **Environment Check**: Visit `test.php` in your browser to verify PHP/MySQL setup
2. **API Testing**: Run `php setup.php` to test all API endpoints
3. **Manual Testing**:
   - Sign up a new account
   - Login with the account
   - Try account deletion (requires password confirmation)
   - Test password change functionality

## Quick Start Commands
```bash
# Install dependencies (if using package manager)
# Ubuntu/Debian:
sudo apt update && sudo apt install php php-mysql mysql-server

# macOS with Homebrew:
brew install php mysql

# Windows: Download from php.net and mysql.com

# Start MySQL service
sudo systemctl start mysql  # Linux
brew services start mysql   # macOS

# Setup database
php init_db.php

# Test setup
php setup.php

# Start server
php -S localhost:8000 index.php

# Open in browser
# http://localhost:8000
```

## API Endpoints
- `POST /api/signup.php` - User registration
- `POST /api/login.php` - User login
- `POST /api/logout.php` - User logout
- `GET /api/check_session.php` - Check login status
- `POST /api/change_password.php` - Change password
- `POST /api/forgot_password.php` - Password reset
- `POST /api/upload_profile_photo.php` - Upload profile photo
- `POST /api/delete_account.php` - Delete user account
- `GET /api/user_profile.php` - Get profile data
- `GET /api/linked_accounts.php` - Get OAuth accounts
- `GET /api/products.php` - Get products
- `GET /api/works.php` - Get portfolio works

## Security Features
- **Password Hashing**: Uses PHP's password_hash() with bcrypt
- **Account Lockout**: Locks accounts after 5 failed login attempts for 15 minutes
- **Session Management**: Secure PHP sessions
- **Input Validation**: Sanitizes all user inputs
- **SQL Injection Protection**: Uses prepared statements
- **CSRF Protection**: Session-based authentication
- **Rate Limiting**: Built-in failed attempt tracking

## Troubleshooting

### Login/Signup Failures
1. **Database not initialized**: Run `php init_db.php` to create tables
2. **Database connection failed**: Check MySQL credentials in `config.php`
3. **PHP PDO extension missing**: Install `php-mysql` package
4. **Session issues**: Ensure PHP can write session files

### Common Errors
- **"Database connection failed"**: Check MySQL server is running and credentials are correct
- **"Table doesn't exist"**: Run `php init_db.php` to create database tables
- **"Access denied"**: Check file permissions for `uploads/` directory
- **"Session not working"**: Ensure PHP can write to session save path

### Testing Setup
Run `php setup.php` to test your installation and API endpoints.

### File Permissions
Ensure the web server can write to:
- `uploads/` directory (for profile photos)
- PHP session directory

```bash
chmod 755 uploads/
```

## Development
- All API responses are in JSON format
- Error messages are logged to PHP error log
- Database queries use prepared statements for security
- Passwords are hashed with bcrypt algorithm
