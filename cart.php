<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Basket - GreenField Local Hub</title>

    <!-- MAIN + CART CSS -->
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/cart.css">
</head>

<body data-page="cart">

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
            <a href="cart.php" class="nav-icon cart">
                🛒 <span class="cart-count"><?= $cart_count ?></span>
            </a>

            <?php if (isset($_SESSION["user_id"])): ?>
                <form action="search.php" method="GET" class="nav-search">
                    <input type="text" name="q" placeholder="Search products..." class="search-input">
                    <button type="submit" class="search-btn">🔍</button>
                </form>

                <a href="account.php" class="nav-icon profile">👤</a>
                <a href="logout.php" class="logout-btn">Logout</a>

            <?php else: ?>
                <a href="login.php" class="login-btn modern-login">Login / Register</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- CART CONTENT -->
    <section class="cart-container">
        <h1>Your Basket</h1>

        <div class="cart-layout">

            <!-- LEFT SIDE: ITEMS -->
            <div class="cart-items">

                <?php
                $subtotal = 0;

                if (!empty($_SESSION["cart"])) {
                    foreach ($_SESSION["cart"] as $product_id => $item) {
                        $name = $item["name"];
                        $price = $item["price"];
                        $quantity = $item["quantity"];
                        $total = $price * $quantity;
                        $subtotal += $total;
                ?>
                        <div class="cart-item">
                            <div class="item-left">
                                <h3><?= htmlspecialchars($name) ?></h3>
                                <p class="price">£<?= number_format($price, 2) ?></p>
                            </div>

                            <div class="item-right">
                                <input type="number" value="<?= $quantity ?>" min="1">
                                <a href="remove_from_cart.php?id=<?= $product_id ?>" class="remove-link">Remove</a>
                            </div>
                        </div>
                <?php
                    }
                } else {
                    echo "<p>Your basket is empty.</p>";
                }
                ?>

                <div class="cart-subtotal">
                    <span>Subtotal</span>
                    <span>£<?= number_format($subtotal, 2) ?></span>
                </div>

                <div class="continue-btn-container">
                    <a href="shop.php" class="continue-btn">← Continue Shopping</a>
                </div>

            </div>

            <!-- RIGHT SIDE: OPTIONS -->
            <div class="cart-options">

                <h2>Options</h2>

                <label>Order Notes</label>
                <textarea placeholder="Add delivery instructions..."></textarea>

                <label class="checkbox-row">
                    <input type="checkbox">
                    <span>I accept the terms and conditions and confirm I am over 18 if ordering alcohol.</span>
                </label>

                <h2>Delivery and Collection</h2>

                <div class="delivery-options">
                    <label class="radio-row">
                        <input type="radio" name="deliveryMethod" id="delivery" checked>
                        <span>Local Delivery</span>
                    </label>

                    <label class="radio-row">
                        <input type="radio" name="deliveryMethod" id="collection">
                        <span>Store Pickup</span>
                    </label>

                    <p class="delivery-note">Minimum order value for delivery is £20.00.</p>
                </div>

                <a id="checkoutBtn" class="checkout-btn">Check Out</a>

            </div>

        </div>
    </section>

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
    <script>
        const checkoutBtn = document.getElementById("checkoutBtn");
        const delivery = document.getElementById("delivery");
        const collection = document.getElementById("collection");

        function updateCheckoutLink() {
            checkoutBtn.href = collection.checked
                ? "checkout.php?type=collection"
                : "checkout.php?type=delivery";
        }

        delivery.addEventListener("change", updateCheckoutLink);
        collection.addEventListener("change", updateCheckoutLink);

        updateCheckoutLink();
    </script>
<script src="js/accessibility.js"></script>
</body>
</html>
