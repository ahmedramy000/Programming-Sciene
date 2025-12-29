<?php
// index.php - Main application with PHP authentication
session_start();
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user']);
$user = $_SESSION['user'] ?? null;

// If not logged in and not accessing auth page, redirect to auth
if (!$isLoggedIn && !isset($_GET['auth'])) {
    header('Location: auth.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: auth.php');
    exit;
}

// Get products data
$products = [];
try {
    $pdo = getDBConnection(DB_NAME_MAIN);
    $stmt = $pdo->query("SELECT * FROM products ORDER BY rating DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $products = [];
}

// Get works data
$works = [];
try {
    $pdo = getDBConnection(DB_NAME_MAIN);
    $stmt = $pdo->query("SELECT * FROM works");
    $works = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $works = [];
}

// Get jobs data
$jobs = [];
try {
    $pdo = getDBConnection(DB_NAME_MAIN);
    $stmt = $pdo->query("SELECT * FROM jobs");
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $jobs = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programming Science</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .auth-required {
            display: none;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body class="<?php echo $isLoggedIn ? '' : 'auth-required'; ?>">
    <header class="site-header">
        <div class="brand">
            <img src="logo.svg" alt="Programming Science" class="site-logo" style="width:40px;height:40px;border-radius:8px">
            <h1>Programming Science</h1>
        </div>

        <div id="controls" class="controls">
            <select id="langSelect">
                <option value="en">English</option>
                <option value="ar">العربية</option>
                <option value="fr">Français</option>
            </select>
            <button id="chatBtn">AI Assistant</button>
            <input id="search" type="search" placeholder="Search apps, categories, developers...">
            <button id="cartBtn" class="cart-btn">Cart (<span id="cartCount">0</span>)</button>

            <?php if ($isLoggedIn): ?>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($user['username'] ?? $user['email'] ?? 'User'); ?></span>
                    <button onclick="window.location.href='?logout=1'" class="logout-btn">Logout</button>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <main class="layout">
        <aside class="sidebar">
            <h3>Collections</h3>
            <ul id="collectionList" class="categories">
                <li data-col="all" class="active">All</li>
                <li data-col="apps">Apps</li>
                <li data-col="games">Games</li>
                <li data-col="works">My Works</li>
                <li data-col="jobs">My Jobs</li>
            </ul>

            <h3>Categories</h3>
            <ul id="categoryList" class="categories">
                <li data-cat="all" class="active">All</li>
            </ul>

            <h3>Sort</h3>
            <select id="sortSelect">
                <option value="featured">Featured</option>
                <option value="rating">Top Rated</option>
                <option value="price-asc">Price: Low→High</option>
                <option value="price-desc">Price: High→Low</option>
            </select>
        </aside>

        <section class="content">
            <div id="productsGrid" class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card"
                         data-name="<?php echo htmlspecialchars($product['name']); ?>"
                         data-dev="<?php echo htmlspecialchars($product['dev']); ?>"
                         data-price="<?php echo htmlspecialchars($product['price']); ?>"
                         data-rating="<?php echo htmlspecialchars($product['rating']); ?>"
                         data-category="<?php echo htmlspecialchars($product['category']); ?>"
                         data-collection="<?php echo htmlspecialchars($product['collection']); ?>">
                        <div class="product-icon"><?php echo htmlspecialchars($product['icon']); ?></div>
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="dev"><?php echo htmlspecialchars($product['dev']); ?></p>
                        <div class="rating">⭐ <?php echo htmlspecialchars($product['rating']); ?></div>
                        <div class="price"><?php echo $product['price'] == 0 ? 'Free' : '$' . htmlspecialchars($product['price']); ?></div>
                        <button class="download-btn" onclick="addToCart('<?php echo htmlspecialchars($product['name']); ?>')">Add to Cart</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="worksSection" class="works-section" style="display: none;">
                <h2>My Works</h2>
                <?php foreach ($works as $work): ?>
                    <div class="work-item">
                        <h3><?php echo htmlspecialchars($work['title']); ?></h3>
                        <p><?php echo htmlspecialchars($work['description']); ?></p>
                        <a href="<?php echo htmlspecialchars($work['link']); ?>" target="_blank">View Project</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="jobsSection" class="jobs-section" style="display: none;">
                <h2>My Jobs</h2>
                <?php foreach ($jobs as $job): ?>
                    <div class="job-item">
                        <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                        <p><?php echo htmlspecialchars($job['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <!-- Product Modal -->
    <div id="productModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Chat Modal -->
    <div id="chatModal" class="modal" style="display: none;">
        <div class="modal-content chat-modal">
            <span class="close" onclick="closeChatModal()">&times;</span>
            <h3>AI Assistant</h3>
            <div id="chatMessages"></div>
            <input type="text" id="chatInput" placeholder="Ask me anything...">
            <button onclick="sendMessage()">Send</button>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Override the auth functions to use PHP redirects
        function openLoginModal() {
            window.location.href = 'auth.php';
        }

        function openSignupModal() {
            window.location.href = 'auth.php';
        }

        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('ps-cart') || '[]');

        function updateCartCount() {
            document.getElementById('cartCount').textContent = cart.length;
        }

        function addToCart(productName) {
            if (!cart.includes(productName)) {
                cart.push(productName);
                localStorage.setItem('ps-cart', JSON.stringify(cart));
                updateCartCount();
            }
        }

        updateCartCount();
    </script>
</body>
</html>