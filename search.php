<?php
session_start();
require_once "db.php"; // your database connection

// Get search term
$query = isset($_GET["q"]) ? trim($_GET["q"]) : "";

// Prepare results
$results = [];

if ($query !== "") {
    $stmt = $conn->prepare("
        SELECT id, name, price, image, availability, producer 
        FROM products 
        WHERE name LIKE ? OR producer LIKE ? OR category LIKE ?
    ");
    $searchTerm = "%$query%";
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - GreenField Local Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body data-page="search">

<!-- Top Banner -->
<div class="top-banner">DELIVERY NOW AVAILABLE!</div>

<!-- Accessibility Button -->
<button class="accessibility-toggle" onclick="toggleAccessibilityMenu()">♿ Accessibility</button>

<!-- Accessibility Menu -->
<div class="accessibility-menu" id="accessibilityMenu">
    <button onclick="increaseFont()">A+</button>
    <button onclick="decreaseFont()">A-</button>
    <button onclick="toggleContrast()">High Contrast</button>
    <button onclick="toggleDyslexia()">Dyslexia Font</button>
    <button onclick="resetAccessibility()">Reset</button>
</div>

<!-- NAVBAR -->
<header class="navbar">
    <div class="logo">
        <a href="index.php"><img src="assets/images/greenfield-logo.png" alt="GreenField Local Hub logo"></a>
    </div>

    <nav class="main-nav">
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="producers.php">Producers</a></li>
            <li><a href="about.php">About Us</a></li>
        </ul>
    </nav>

    <!-- NAV ACTIONS -->
    <div class="nav-actions">
        <?php
        $cart_count = isset($_SESSION["cart"])
            ? array_sum(array_column($_SESSION["cart"], 'quantity'))
            : 0;
        ?>
        <a href="cart.php" class="nav-icon cart">
            🛒 <span class="cart-count"><?= $cart_count ?></span>
        </a>

        <?php if (isset($_SESSION["user_id"])): ?>

            <form action="search.php" method="GET" class="nav-search">
                <input type="text" name="q" placeholder="Search products..." class="search-input" value="<?= htmlspecialchars($query) ?>">
                <button type="submit" class="search-btn">🔍</button>
            </form>

            <a href="account.php" class="nav-icon profile">👤</a>
            <a href="logout.php" class="logout-btn">Logout</a>

        <?php else: ?>

            <a href="login.php" class="login-btn modern-login">Login / Register</a>

        <?php endif; ?>
    </div>
</header>

<!-- MAIN CONTENT -->
<main class="shop-section">
    <h2>Search Results for "<?= htmlspecialchars($query) ?>"</h2>

    <div class="product-cards">

        <?php if ($query === ""): ?>
            <p style="text-align:center; width:100%;">Type something into the search bar.</p>

        <?php elseif ($results->num_rows === 0): ?>
            <p style="text-align:center; width:100%;">No products found.</p>

        <?php else: ?>
            <?php while ($row = $results->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="assets/images/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
                    <p><?= $row['name'] ?></p>
                    <span>£<?= number_format($row['price'], 2) ?></span>

                    <button class="add-to-cart-btn" data-id="<?= $row['id'] ?>">Add to Cart</button>

                    <div class="product-availability 
                        <?= $row['availability'] === 'Available' ? 'available' : '' ?>
                        <?= $row['availability'] === 'Low Stock' ? 'low-stock' : '' ?>
                        <?= $row['availability'] === 'Out of Stock' ? 'out-of-stock' : '' ?>">
                        <?= $row['availability'] ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>

    </div>
</main>

<!-- FOOTER -->
   <!--Footer Section-->    
<footer class="footer">
    <div class="footer-container">

        <!-- About Section -->
        <div class="footer-section">
            <h3>GreenField Local Hub</h3>
            <p>Connecting local farmers with the community through fresh, sustainable produce.</p>
        </div>

        <!-- Quick Links -->
        <div class="footer-section">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="producers.php">Producers</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="login.php">Login / Register</a></li>

                <li><a href="https://www.termsfeed.com/blog/sample-terms-and-conditions-template/" target="_blank">Terms & Conditions</a></li>
                <li><a href="https://www.termsfeed.com/blog/sample-privacy-policy-template/" target="_blank">Privacy Policy</a></li>
            </ul>

        </div>

        <!-- Visit Us + Directions -->
        <div class="footer-section">
            <h4>Visit Us</h4>
            <p>GreenField Local Hub<br>Liverpool, UK</p>

            <a 
                href="https://www.google.com/maps/dir/?api=1&destination=Greenfield+Local+Hub+Liverpool" 
                target="_blank" 
                class="directions-btn">
                Get Directions
            </a>
        </div>

        <!-- Follow Us -->
        <div class="footer-section">
            <h4>Follow Us</h4>
            <div class="social-icons">
                <!--Tiktok-->
                <a href="#" aria-label="Tiktok">
                    <img src="Assets/Images/tiktok_image.png" alt = "Tiktok">
                </a>

                <!--Instagram-->
                <a href="#" aria-label="Instagram">
                    <img src="Assets/Images/instagram_image.png" alt = "Instagram">
                </a>

                <!--Twitter (X)-->
                <a href="#" aria-label="X">
                    <img src = "Assets/Images/twitter_image.png" alt = "X">
                </a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 GreenField Local Hub. All rights reserved.</p>
    </div>
</footer>

<script src="js/script.js"></script>
<script src="js/accessibility.js"></script>
</body>
</html>
