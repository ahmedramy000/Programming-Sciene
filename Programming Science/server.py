from flask import Flask, request, jsonify, send_from_directory, redirect, url_for, session
import sqlite3
import os
from werkzeug.security import generate_password_hash, check_password_hash
from flask_dance.contrib.google import make_google_blueprint, google
from flask_dance.contrib.facebook import make_facebook_blueprint, facebook
import logging
from datetime import datetime, timedelta

app = Flask(__name__, static_folder='.')
app.secret_key = os.environ.get('SECRET_KEY', 'demo-secret-key-change-in-production')  # Secure secret key

# Database configuration
DATABASE_USERS = 'users_secure.db'
DATABASE_MAIN = 'database.db'

# Configure logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# OAuth setup (requires client IDs)
google_bp = make_google_blueprint(client_id='your-google-client-id', client_secret='your-google-client-secret', redirect_to='google_login')
app.register_blueprint(google_bp, url_prefix='/login')

facebook_bp = make_facebook_blueprint(client_id='your-facebook-app-id', client_secret='your-facebook-app-secret', redirect_to='facebook_login')
app.register_blueprint(facebook_bp, url_prefix='/login')

# Database setup (unchanged)

# Secure database connection with error handling
def get_db_connection(db_name):
    try:
        conn = sqlite3.connect(db_name)
        conn.row_factory = sqlite3.Row
        return conn
    except sqlite3.Error as e:
        logger.error(f"Database connection error: {e}")
        raise

# Initialize secure users database
def init_users_db():
    conn = get_db_connection(DATABASE_USERS)
    c = conn.cursor()

    # Create users table with enhanced security
    c.execute('''CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL,
        profile_photo TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP,
        is_active BOOLEAN DEFAULT 1,
        failed_login_attempts INTEGER DEFAULT 0,
        locked_until TIMESTAMP,
        email_verified BOOLEAN DEFAULT 0,
        role TEXT DEFAULT 'user'
    )''')

    # Create auth_providers table for OAuth
    c.execute('''CREATE TABLE IF NOT EXISTS auth_providers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        provider TEXT NOT NULL,
        provider_id TEXT UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
    )''')

    # Create password reset tokens table
    c.execute('''CREATE TABLE IF NOT EXISTS password_reset_tokens (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        token TEXT UNIQUE NOT NULL,
        expires_at TIMESTAMP NOT NULL,
        used BOOLEAN DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
    )''')

    # Create indexes for better performance and security
    c.execute('CREATE INDEX IF NOT EXISTS idx_users_email ON users(email)')
    c.execute('CREATE INDEX IF NOT EXISTS idx_users_username ON users(username)')
    c.execute('CREATE INDEX IF NOT EXISTS idx_auth_providers_user_id ON auth_providers(user_id)')
    c.execute('CREATE INDEX IF NOT EXISTS idx_password_reset_tokens_token ON password_reset_tokens(token)')

    conn.commit()
    conn.close()
    logger.info("Users database initialized successfully")

# Initialize main database (products, etc.)
def init_main_db():
    conn = get_db_connection(DATABASE_MAIN)
    c = conn.cursor()

    # Products table
    c.execute('''CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY,
        name TEXT,
        dev TEXT,
        price REAL,
        rating REAL,
        category TEXT,
        collection TEXT,
        icon TEXT,
        desc TEXT
    )''')

    # Works table
    c.execute('''CREATE TABLE IF NOT EXISTS works (
        id TEXT PRIMARY KEY,
        title TEXT,
        desc TEXT,
        link TEXT
    )''')

    # Jobs table
    c.execute('''CREATE TABLE IF NOT EXISTS jobs (
        id TEXT PRIMARY KEY,
        title TEXT,
        desc TEXT
    )''')

    # Insert sample data if empty
    c.execute('SELECT COUNT(*) FROM products')
    if c.fetchone()[0] == 0:
        products = [
            (1, 'Focus Timer', 'Breeze Labs', 0.00, 4.8, 'Productivity', 'apps', '⏱️', 'Simple pomodoro timer with stats and themes'),
            (2, 'SketchPad', 'Ink Studio', 4.99, 4.6, 'Creativity', 'apps', '🎨', 'A minimal drawing app with layers and export'),
            (3, 'Pocket Recipes', 'YumApps', 1.99, 4.7, 'Food', 'apps', '🍲', 'Save, categorize and share recipes'),
            (4, 'RunTrack', 'Stride', 2.99, 4.5, 'Health', 'apps', '🏃‍♂️', 'Track runs, pace and routes with maps'),
            (5, 'Chatly', 'Comms Inc', 0.00, 4.3, 'Social', 'apps', '💬', 'Lightweight messaging with stickers'),
            (6, 'ExpenseEye', 'Ledger Co', 3.49, 4.9, 'Finance', 'apps', '💳', 'Track spending, budgets and insights'),
            (7, 'Space Blaster', 'Galaxy Games', 1.99, 4.4, 'Arcade', 'games', '🚀', 'Fast-paced space shooter'),
            (8, 'Puzzle Quest', 'BrainFun', 0.99, 4.5, 'Puzzle', 'games', '🧩', 'Challenging puzzle adventures')
        ]
        c.executemany('INSERT INTO products VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', products)

    c.execute('SELECT COUNT(*) FROM works')
    if c.fetchone()[0] == 0:
        works = [
            ('w1', 'Portfolio Website', 'Built a responsive portfolio using HTML/CSS/JS', '#'),
            ('w2', 'Task Manager App', 'A simple task manager with localStorage sync and offline support', '#')
        ]
        c.executemany('INSERT INTO works VALUES (?, ?, ?, ?)', works)

    c.execute('SELECT COUNT(*) FROM jobs')
    if c.fetchone()[0] == 0:
        jobs = [
            ('j1', 'Frontend Developer — ACME Corp', 'Worked on UI components, performance and accessibility (2022-2024)'),
            ('j2', 'Software Engineer — TechSoft', 'Backend and integration work, REST APIs and data pipelines (2019-2022)'),
            ('j3', 'Junior Developer — StartupXYZ', 'Built mobile apps and web services from scratch (2017-2019)')
        ]
        c.executemany('INSERT INTO jobs VALUES (?, ?, ?)', jobs)

    conn.commit()
    conn.close()

# Initialize all databases
init_databases()

# Initialize all databases
def init_databases():
    init_users_db()
    init_main_db()

@app.route('/')
def index():
    return send_from_directory('.', 'index.htm')

@app.route('/uploads/<path:filename>')
def uploaded_file(filename):
    return send_from_directory('uploads', filename)

@app.route('/api/login', methods=['POST'])
def login():
    try:
        data = request.json
        username = data.get('username', '').strip()
        password = data.get('password', '')

        if not username or not password:
            return jsonify({'success': False, 'message': 'Username and password are required'}), 400

        conn = get_db_connection(DATABASE_USERS)
        c = conn.cursor()

        # Check if account is locked
        c.execute('''
            SELECT id, password_hash, failed_login_attempts, locked_until, is_active
            FROM users WHERE username = ? OR email = ?
        ''', (username, username))

        user = c.fetchone()
        if not user:
            conn.close()
            return jsonify({'success': False, 'message': 'Invalid credentials'}), 401

        user_id, password_hash, failed_attempts, locked_until, is_active = user

        # Check if account is active
        if not is_active:
            conn.close()
            return jsonify({'success': False, 'message': 'Account is deactivated'}), 403

        # Check if account is locked
        if locked_until and datetime.now() < datetime.fromisoformat(locked_until):
            conn.close()
            return jsonify({'success': False, 'message': 'Account is temporarily locked'}), 423

        # Verify password
        if not check_password_hash(password_hash, password):
            # Increment failed attempts
            new_attempts = failed_attempts + 1
            locked_until = None

            if new_attempts >= 5:  # Lock account after 5 failed attempts
                locked_until = (datetime.now().replace(microsecond=0) + timedelta(minutes=15)).isoformat()

            c.execute('''
                UPDATE users SET failed_login_attempts = ?, locked_until = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ''', (new_attempts, locked_until, user_id))

            conn.commit()
            conn.close()

            if locked_until:
                return jsonify({'success': False, 'message': 'Account locked due to too many failed attempts'}), 423
            else:
                return jsonify({'success': False, 'message': 'Invalid credentials'}), 401

        # Successful login - reset failed attempts and update last login
        c.execute('''
            UPDATE users SET failed_login_attempts = 0, locked_until = NULL,
            last_login = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ''', (user_id,))

        # Get user data
        c.execute('SELECT username, email FROM users WHERE id = ?', (user_id,))
        user_data = c.fetchone()

        conn.commit()
        conn.close()

        session['user'] = {'username': user_data[0], 'email': user_data[1]}
        logger.info(f"User {user_data[0]} logged in successfully")
        return jsonify({'success': True, 'user': {'username': user_data[0], 'email': user_data[1]}})

    except Exception as e:
        logger.error(f"Login error: {e}")
        return jsonify({'success': False, 'message': 'Login failed'}), 500

@app.route('/api/signup', methods=['POST'])
def signup():
    try:
        data = request.json
        username = data.get('username', '').strip()
        email = data.get('email', '').strip().lower()
        password = data.get('password', '')

        # Validation
        if not username or not email or not password:
            return jsonify({'success': False, 'message': 'All fields are required'}), 400

        if len(username) < 3:
            return jsonify({'success': False, 'message': 'Username must be at least 3 characters'}), 400

        if len(password) < 6:
            return jsonify({'success': False, 'message': 'Password must be at least 6 characters'}), 400

        if '@' not in email or '.' not in email:
            return jsonify({'success': False, 'message': 'Invalid email format'}), 400

        # Hash password
        password_hash = generate_password_hash(password)

        conn = get_db_connection(DATABASE_USERS)
        c = conn.cursor()

        try:
            c.execute('''
                INSERT INTO users (username, email, password_hash, created_at, updated_at)
                VALUES (?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
            ''', (username, email, password_hash))

            user_id = c.lastrowid
            conn.commit()

            session['user'] = {'username': username, 'email': email}
            logger.info(f"New user registered: {username} ({email})")
            return jsonify({'success': True, 'user': {'username': username, 'email': email}})

        except sqlite3.IntegrityError as e:
            if 'username' in str(e):
                return jsonify({'success': False, 'message': 'Username already exists'}), 409
            elif 'email' in str(e):
                return jsonify({'success': False, 'message': 'Email already registered'}), 409
            else:
                return jsonify({'success': False, 'message': 'Registration failed'}), 500

    except Exception as e:
        logger.error(f"Signup error: {e}")
        return jsonify({'success': False, 'message': 'Registration failed'}), 500

    finally:
        if 'conn' in locals():
            conn.close()

@app.route('/api/products')
def get_products():
    conn = sqlite3.connect('database.db')
    c = conn.cursor()
    c.execute('SELECT * FROM products')
    products = [{'id': row[0], 'name': row[1], 'dev': row[2], 'price': row[3], 'rating': row[4], 'category': row[5], 'collection': row[6], 'icon': row[7], 'desc': row[8]} for row in c.fetchall()]
    conn.close()
    return jsonify(products)

@app.route('/api/works')
def get_works():
    conn = sqlite3.connect('database.db')
    c = conn.cursor()
    c.execute('SELECT * FROM works')
    works = [{'id': row[0], 'title': row[1], 'desc': row[2], 'link': row[3]} for row in c.fetchall()]
    conn.close()
    return jsonify(works)

@app.route('/google_login')
def google_login():
    if not google.authorized:
        return redirect(url_for('google.login'))
    resp = google.get('/oauth2/v2/userinfo')
    user_info = resp.json()
    provider_id = user_info['id']
    email = user_info['email']
    username = user_info['email'].split('@')[0]
    conn = sqlite3.connect('database.db')
    c = conn.cursor()
    # Check if provider already linked
    c.execute('SELECT user_id FROM auth_providers WHERE provider = ? AND provider_id = ?', ('google', provider_id))
    existing = c.fetchone()
    if existing:
        user_id = existing[0]
    else:
        # Check if user with email exists
        c.execute('SELECT id FROM users WHERE email = ?', (email,))
        user = c.fetchone()
        if user:
            user_id = user[0]
        else:
            # Create new user
            c.execute('INSERT INTO users (username, email) VALUES (?, ?)', (username, email))
            user_id = c.lastrowid
        # Link provider
        c.execute('INSERT INTO auth_providers (user_id, provider, provider_id) VALUES (?, ?, ?)', (user_id, 'google', provider_id))
    conn.commit()
    c.execute('SELECT username, email FROM users WHERE id = ?', (user_id,))
    user_data = c.fetchone()
    conn.close()
    session['user'] = {'username': user_data[0], 'email': user_data[1]}
    return redirect('/')

@app.route('/facebook_login')
def facebook_login():
    if not facebook.authorized:
        return redirect(url_for('facebook.login'))
    resp = facebook.get('/me?fields=id,name,email')
    user_info = resp.json()
    provider_id = user_info['id']
    email = user_info.get('email', f"{provider_id}@facebook.com")
    username = user_info.get('name', provider_id)
    conn = sqlite3.connect('database.db')
    c = conn.cursor()
    # Similar logic
    c.execute('SELECT user_id FROM auth_providers WHERE provider = ? AND provider_id = ?', ('facebook', provider_id))
    existing = c.fetchone()
    if existing:
        user_id = existing[0]
    else:
        c.execute('SELECT id FROM users WHERE email = ?', (email,))
        user = c.fetchone()
        if user:
            user_id = user[0]
        else:
            c.execute('INSERT INTO users (username, email) VALUES (?, ?)', (username, email))
            user_id = c.lastrowid
        c.execute('INSERT INTO auth_providers (user_id, provider, provider_id) VALUES (?, ?, ?)', (user_id, 'facebook', provider_id))
    conn.commit()
    c.execute('SELECT username, email FROM users WHERE id = ?', (user_id,))
    user_data = c.fetchone()
    conn.close()
    session['user'] = {'username': user_data[0], 'email': user_data[1]}
    return redirect('/')

@app.route('/api/change_password', methods=['POST'])
def change_password():
    try:
        if 'user' not in session:
            return jsonify({'success': False, 'message': 'Not logged in'}), 401

        data = request.json
        current_password = data.get('current_password', '')
        new_password = data.get('new_password', '')

        if not current_password or not new_password:
            return jsonify({'success': False, 'message': 'Both passwords are required'}), 400

        if len(new_password) < 6:
            return jsonify({'success': False, 'message': 'New password must be at least 6 characters'}), 400

        email = session['user']['email']

        conn = get_db_connection(DATABASE_USERS)
        c = conn.cursor()

        # Get current password hash
        c.execute('SELECT password_hash FROM users WHERE email = ?', (email,))
        user = c.fetchone()

        if not user:
            conn.close()
            return jsonify({'success': False, 'message': 'User not found'}), 404

        # Verify current password
        if not check_password_hash(user[0], current_password):
            conn.close()
            return jsonify({'success': False, 'message': 'Current password is incorrect'}), 400

        # Hash new password and update
        new_password_hash = generate_password_hash(new_password)
        c.execute('''
            UPDATE users SET password_hash = ?, updated_at = CURRENT_TIMESTAMP
            WHERE email = ?
        ''', (new_password_hash, email))

        conn.commit()
        conn.close()

        logger.info(f"Password changed for user: {email}")
        return jsonify({'success': True, 'message': 'Password changed successfully'})

    except Exception as e:
        logger.error(f"Change password error: {e}")
        return jsonify({'success': False, 'message': 'Failed to change password'}), 500

@app.route('/api/forgot_password', methods=['POST'])
def forgot_password():
    data = request.json
    email = data.get('email')
    # In a real app, send email with reset token
    # For demo, just return success
    return jsonify({'success': True, 'message': 'Password reset email sent (demo)'})

@app.route('/api/upload_profile_photo', methods=['POST'])
def upload_profile_photo():
    if 'user' not in session:
        return jsonify({'success': False, 'message': 'Not logged in'}), 401
    if 'photo' not in request.files:
        return jsonify({'success': False, 'message': 'No file uploaded'})
    file = request.files['photo']
    if file.filename == '':
        return jsonify({'success': False, 'message': 'No file selected'})
    # Save file
    filename = f"{session['user']['email']}_profile.jpg"
    filepath = os.path.join('uploads', filename)
    os.makedirs('uploads', exist_ok=True)
    file.save(filepath)
    # Update database
    conn = sqlite3.connect('database.db')
    c = conn.cursor()
    c.execute('UPDATE users SET profile_photo = ? WHERE email = ?', (filename, session['user']['email']))
    conn.commit()
    conn.close()
    return jsonify({'success': True, 'photo_url': f'/uploads/{filename}'})

@app.route('/api/logout', methods=['POST'])
def logout():
    session.pop('user', None)
    return jsonify({'success': True})

if __name__ == '__main__':
    app.run(debug=True)