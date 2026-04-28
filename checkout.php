<?php
session_start();
require "includes/db.php"; // Database connection

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Determine checkout type (delivery or collection)
$type = isset($_GET["type"]) ? $_GET["type"] : "delivery";

// Logged‑in user ID
$user_id = $_SESSION["user_id"];

// Retrieve user's loyalty points
$loyalty_query = $conn->prepare("SELECT points FROM loyalty WHERE user_id = ?");
$loyalty_query->bind_param("i", $user_id);
$loyalty_query->execute();
$loyalty_result = $loyalty_query->get_result();
$loyalty = $loyalty_result->fetch_assoc();
$current_points = $loyalty ? $loyalty['points'] : 0;

// Calculate cart subtotal from session
$subtotal = 0;
if (isset($_SESSION["cart"])) {
    foreach ($_SESSION["cart"] as $item) {
        $subtotal += $item["price"] * $item["quantity"];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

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

<!-- Top Banner -->
<div class="top-banner">DELIVERY NOW AVAILABLE!</div>

<!-- Navigation Bar -->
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

        <!-- Cart Icon -->
        <?php
        $cart_count = isset($_SESSION["cart"])
            ? array_sum(array_column($_SESSION["cart"], 'quantity'))
            : 0;
        ?>
        <a href="cart.php" class="nav-icon cart">
            🛒 <span class="cart-count"><?= $cart_count ?></span>
        </a>

        <?php if (isset($_SESSION["user_id"])): ?>

            <!-- Search Bar -->
            <form action="search.php" method="GET" class="nav-search">
                <input type="text" name="q" placeholder="Search products..." class="search-input">
                <button type="submit" class="search-btn">🔍</button>
            </form>

            <!-- Profile -->
            <a href="account.php" class="nav-icon profile">👤</a>

            <!-- Logout -->
            <a href="logout.php" class="logout-btn">Logout</a>

        <?php else: ?>

            <!-- Login/Register -->
            <a href="login.php" class="login-btn modern-login">Login / Register</a>

        <?php endif; ?>

    </div>
</header>

<!-- Checkout Layout -->
<section class="checkout-container">
    <div class="checkout-layout">

        <!-- LEFT SIDE: USER FORM -->
        <div class="checkout-form">

            <!-- Contact Info -->
            <h2>Contact Information</h2>
            <input type="email" placeholder="Email address" id="email">

            <label class="checkbox-row">
                <input type="checkbox" id="subscribe">
                <span>Email me discounts and special offers</span>
            </label>

            <!-- Delivery Section -->
            <div id="deliverySection" style="<?= $type === 'delivery' ? '' : 'display:none;' ?>">
                <h2>Delivery Details</h2>

                <select id="country">
                    <option>United Kingdom</option>
                </select>

                <div class="two-col">
                    <input type="text" placeholder="First name" id="firstName">
                    <input type="text" placeholder="Last name" id="lastName">
                </div>

                <input type="text" placeholder="Address" id="address">
                <input type="text" placeholder="Apartment, suite, etc. (optional)" id="apt">
                <input type="text" placeholder="City" id="city">
                <input type="text" placeholder="Postcode" id="postcode">
                <input type="text" placeholder="Phone number" id="phone">

                <label class="checkbox-row">
                    <input type="checkbox" id="sms">
                    <span>Text me updates</span>
                </label>
            </div>

            <!-- Collection Section -->
            <div id="collectionSection" style="<?= $type === 'collection' ? '' : 'display:none;' ?>">
                <h2>Collection Details</h2>

                <h3>Pickup Location</h3>
                <select id="pickupLocation">
                    <option>GreenField Local Hub Store</option>
                </select>

                <h3>Pickup Time</h3>
                <input type="datetime-local" id="pickupTime">
            </div>

            <!-- Payment Section -->
            <h2>Payment</h2>

            <input type="text" placeholder="Card number" id="cardNumber">

            <div class="two-col">
                <input type="text" placeholder="MM/YY" id="expiry">
                <input type="text" placeholder="Security code" id="cvv">
            </div>

            <input type="text" placeholder="Name on card" id="cardName">

            <label class="checkbox-row">
                <input type="checkbox" id="billingSame" checked>
                <span>Use shipping address as billing address</span>
            </label>

            <button class="pay-btn" id="payNow">Pay Now</button>

        </div>

        <!-- RIGHT SIDE: ORDER SUMMARY -->
        <div class="checkout-summary">

            <h2>Order Summary</h2>

            <!-- JavaScript inserts items the here -->
            <div id="summaryItems"></div>

            <div class="summary-row">
                <span>Subtotal</span>
                <span id="subtotal">£<?= number_format($subtotal, 2) ?></span>
            </div>

            <div class="summary-row">
                <span>Delivery</span>
                <span id="deliveryCost">Enter address</span>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span id="total">£<?= number_format($subtotal, 2) ?></span>
            </div>

            <!-- LOYALTY SYSTEM UI -->
            <div class="summary-row loyalty-row">
                <span>Loyalty Points</span>
                <span><?= $current_points ?> pts</span>
            </div>

            <?php if ($current_points > 0): ?>
            <div class="summary-row">
                <label>Use Points:</label>
                <input type="number" id="pointsUsed" min="0" max="<?= $current_points ?>" value="0">
            </div>
            <?php endif; ?>

            <div class="summary-row">
                <span>Discount</span>
                <span id="discountDisplay">£0.00</span>
            </div>

            <div class="summary-total final-total">
                <span>Final Total</span>
                <span id="finalTotal">£<?= number_format($subtotal, 2) ?></span>
            </div>

        </div>

    </div>
</section>

<!-- Footer section -->
<footer class="footer">
    <div class="footer-container">

        <div class="footer-section">
            <h3>GreenField Local Hub</h3>
            <p>Connecting local farmers with the community through fresh, sustainable produce.</p>
        </div>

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

        <div class="footer-section">
            <h4>Visit Us</h4>
            <p>GreenField Local Hub<br>Liverpool, UK</p>
            <a href="https://www.google.com/maps/dir/?api=1&destination=Greenfield+Local+Hub+Liverpool" target="_blank" class="directions-btn">Get Directions</a>
        </div>

        <div class="footer-section">
            <h4>Follow Us</h4>
            <div class="social-icons">
                <a href="#"><img src="Assets/Images/tiktok_image.png" alt="Tiktok"></a>
                <a href="#"><img src="Assets/Images/instagram_image.png" alt="Instagram"></a>
                <a href="#"><img src="Assets/Images/twitter_image.png" alt="X"></a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 GreenField Local Hub. All rights reserved.</p>
    </div>
</footer>

<!-- Checkout JS -->
<script src="checkout.js"></script>
<script src="js/accessibility.js"></script>

</body>
</html>
