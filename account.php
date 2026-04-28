<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION["username"];
$role = $_SESSION["role"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenField Local Hub - My Account </title>
    <link rel="stylesheet" href="./css/style.css?v=1">
</head>

<body class="page-account" data-page="account">

    <!-- Accessibility Toggle Button -->
    <button class="accessibility-toggle" onclick="toggleAccessibilityMenu()">
        ♿ Accessibility
    </button>

    <!-- Accessibility Menu -->
    <div class="accessibility-menu" id="accessibilityMenu">
        <button onclick="increaseFont()">A+</button>
        <button onclick="decreaseFont()">A-</button>
        <button onclick="toggleContrast()">High Contrast</button>
        <button onclick="toggleDyslexia()">Dyslexia Font</button>
        <button onclick="resetAccessibility()">Reset</button>
    </div>

    <!-- Top delivery banner -->
    <div class="top-banner">
        DELIVERY NOW AVAILABLE!
    </div>

    <!-- Navigation bar -->
    <header class="navbar">
        <div class="logo">
            <img src="assets/images/greenfield-logo.png" alt="GreenField Local Hub logo">
        </div>

        <nav class="main-nav">
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php" >Shop</a></li>
                <li><a href="producers.php">Producers</a></li>
                <li><a href="about.php">About Us</a></li>
            </ul>
        </nav>

        <div class="nav-actions">

            <!-- Cart icon with a Counter -->
            <?php
            $cart_count = isset($_SESSION["cart"])
                ? array_sum(array_column($_SESSION["cart"], 'quantity'))
                : 0;
            ?>
            <a href="cart.php" class="nav-icon cart">
                🛒
                <span class="cart-count"><?= $cart_count ?></span>
            </a>

            <?php if (isset($_SESSION["user_id"])): ?>

                <!-- SEARCH BAR -->
                <form action="search.php" method="GET" class="nav-search">
                    <input type="text" name="q" placeholder="Search products..." class="search-input">
                    <button type="submit" class="search-btn">🔍</button>
                </form>

                <!-- PROFILE ICON -->
                <a href="account.php" class="nav-icon profile">👤</a>

                <!-- LOGOUT BUTTON -->
                <a href="logout.php" class="logout-btn">Logout</a>

            <?php else: ?>

                <!-- LOGIN/REGISTER -->
                <a href="login.php" class="login-btn modern-login">Login / Register</a>

            <?php endif; ?>

        </div>

    </header>

<div class="account-wrapper">

    <div class="account-header">
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <p>You are logged in as a <strong><?php echo $role; ?></strong>.</p>
    </div>

    <div class="account-grid">
        
            <?php if ($role === "producer"): ?>
        <a href="producer-dashboard.php" class="account-card">
            <h3>Producer Dashboard</h3>
            <p>Manage stock, update products, and view orders.</p>
        </a>
    <?php endif; ?>


        <a href="orders.php" class="account-card">
            <h3>Your Orders</h3>
            <p>View your past orders and receipts.</p>
        </a>

        <a href="loyalty.php" class="account-card">
            <h3>Loyalty Points</h3>
            <p>Check your points and rewards.</p>
        </a>

        <a href="edit-profile.php" class="account-card">
            <h3>Edit Profile</h3>
            <p>Update your account details.</p>
        </a>

    </div>

</div>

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

</body>
</html>
