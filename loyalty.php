<?php
session_start();
require "includes/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Get loyalty points
$query = $conn->prepare("SELECT points FROM loyalty WHERE user_id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$points = ($result->num_rows > 0) ? $result->fetch_assoc()["points"] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loyalty Points</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="page-loyalty" data-page="loyalty">

    <!-- Accessibility Toggle Button -->
    <button class="accessibility-toggle" onclick="toggleAccessibilityMenu()">♿ Accessibility</button>

    <!-- Accessibility Menu -->
    <div class="accessibility-menu" id="accessibilityMenu">
        <button onclick="increaseFont()">A+</button>
        <button onclick="decreaseFont()">A-</button>
        <button onclick="toggleContrast()">High Contrast</button>
        <button onclick="toggleDyslexia()">Dyslexia Font</button>
        <button onclick="resetAccessibility()">Reset</button>
    </div>

    <!-- Top delivery banner -->
    <div class="top-banner">DELIVERY NOW AVAILABLE!</div>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">
            <img src="assets/images/greenfield-logo.png" alt="GreenField Local Hub logo">
        </div>

        <nav class="main-nav">
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="producers.php">Producers</a></li>
                <li><a href="about.php">About Us</a></li>
            </ul>
        </nav>

        <div class="nav-actions">
            <?php
            $cart_count = isset($_SESSION["cart"])
                ? array_sum(array_column($_SESSION["cart"], 'quantity'))
                : 0;
            ?>
            <a href="cart.php" class="nav-icon cart">🛒 <span class="cart-count"><?= $cart_count ?></span></a>

            <form action="search.php" method="GET" class="nav-search">
                <input type="text" name="q" placeholder="Search products..." class="search-input">
                <button type="submit" class="search-btn">🔍</button>
            </form>

            <a href="account.php" class="nav-icon profile">👤</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <!-- Content of the Page -->
    <section class="orders-container">
        <h1>Your Loyalty Points</h1>

        <div class="order-box">
            <h2>Current Balance</h2>
            <p>You currently have:</p>

            <h1 class="points-display"><?= $points ?> Points</h1>

            <p>Earn points by placing orders. Redeem them at checkout to reduce your total.</p>
        </div>
    </section>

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

<script src="js/accessibility.js"></script>
</body>
</html>
