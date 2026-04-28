<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenField Local Hub - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body data-page = "home">
    <!-- Accessibility Toggle Button -->
    <button class="accessibility-toggle" onclick="toggleAccessibilityMenu()">
        ♿ Accessibility
    </button>

    <!-- Accessibility Menu (hide it until its clicjed) -->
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
                <li><a href="index.php" class="active-link">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="producers.php">Producers</a></li>
                <li><a href="about.php">About Us</a></li>
            </ul>
        </nav>

       <div class="nav-actions">

            <!-- CART ICON WITH COUNTER -->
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

    <main>
        <section class="hero-banner">
            <img src="assets/images/home-image.jpg" alt="Fresh local produce">
            <div class="hero-overlay">
                <h1>GREENFIELD LOCAL HUB</h1>
                <p>Fresh local produce from trusted producers, delivered simply.</p>
                <a href="shop.php" class="hero-btn">Shop Now</a>
            </div>
        </section>

        <section class="testimonial-section">
            <h2>WHAT THEY SAID</h2>
            <p>Here are reviews of some of our popular customers...</p>

            <div class="testimonial-cards">
                <div class="testimonial-card">
                    <img src="assets/images/ronaldo_image.png" alt="Customer review screenshot 1">
                </div>
                <div class="testimonial-card">
                    <img src="assets/images/lebron_image.png" alt="Customer review screenshot 2">
                </div>
                <div class="testimonial-card">
                    <img src="assets/images/lewis_image.png" alt="Customer review screenshot 3">
                </div>
            </div>
        </section>

        <section class="shop-section">
            <h2>SHOP NOW</h2>

            <div class="product-cards">

                <div class="product-card">
                    <img src="assets/images/product images/bakery_4.webp" alt="Fresh Bread">
                    <p>Fresh Bread</p>
                    <span>£3.50</span>
                    <button class="add-to-cart-btn">Add to Cart</button>
                    <div class="product-availability available">Available</div>
                </div>

                <div class="product-card">
                    <img src="assets/images/product images/egg_image.jpg" alt="Free Range Eggs">
                    <p>Free Range Eggs</p>
                    <span>£2.40</span>
                    <button class="add-to-cart-btn">Add to Cart</button>
                    <div class="product-availability low-stock">Low Stock</div>
                </div>

                <div class="product-card">
                    <img src="assets/images/product images/beef_image.jpg" alt="Fresh Beef Steak">
                    <p>Fresh Beef Steak</p>
                    <span>£8.99</span>
                    <button class="add-to-cart-btn">Add to Cart</button>
                    <div class="product-availability available">Available</div>
                </div>

                <div class="product-card">
                    <img src="assets/images/lamb_image.webp" alt="Local Lamb Meat">
                    <p>Local Lamb Meat</p>
                    <span>£7.50</span>
                    <button class="add-to-cart-btn">Add to Cart</button>
                    <div class="product-availability out-of-stock">Out of Stock</div>
                </div>

            </div>
        </section>


        <section class="gallery-section">
            <div class="gallery-grid">
                <img src="assets/images/agricultural_image_2.jpg" alt="Hean Chicken Bird">
                <img src="assets/images/agriculture_image_1.jpg" alt="Plant growing in soil">
                <img src="assets/images/agriculture_image_3.jpg" alt="Cows in field">
                <img src="assets/images/agriculture_image_4.jpg" alt="Fresh vegetables">
                <img src="assets/images/agriculture_image_5.jpg" alt="Farmer holding vegetables">
            </div>
        </section>
    </main>
<!--Frequently asked Questions-->
<section class="faq-section" id="faq">
  <h2>Some Popular Questions</h2>
  <p class="faq-subtitle">Some of our most-asked questions...</p>

  <div class="faq-item">
    <button class="faq-question" aria-expanded="false" aria-controls="faq1">
      <span class="faq-title">How much does delivery cost</span>
      <span class="faq-arrow" aria-hidden="true">▾</span>
    </button>
    <div id="faq1" class="faq-answer" role="region" aria-labelledby="faq1-label">
      <p>Delivery costs vary depending on your location and order size. Exact fees are shown at checkout.</p>
    </div>
  </div>

  <div class="faq-item">
    <button class="faq-question" aria-expanded="false" aria-controls="faq2">
      <span class="faq-title">Is your product organic?</span>
      <span class="faq-arrow" aria-hidden="true">▾</span>
    </button>
    <div id="faq2" class="faq-answer" role="region" aria-labelledby="faq2-label">
      <p>Many of our producers follow organic and sustainable practices. Each product page lists certification and farming details where available.</p>
    </div>
  </div>

  <div class="faq-item">
    <button class="faq-question" aria-expanded="false" aria-controls="faq3">
      <span class="faq-title">What is the minimum order value</span>
      <span class="faq-arrow" aria-hidden="true">▾</span>
    </button>
    <div id="faq3" class="faq-answer" role="region" aria-labelledby="faq3-label">
      <p>There is no strict minimum order value. Delivery fees may be lower for larger orders and promotions may apply.</p>
    </div>
  </div>

  <div class="faq-item">
    <button class="faq-question" aria-expanded="false" aria-controls="faq4">
      <span class="faq-title">What if an item is missing or incorrect</span>
      <span class="faq-arrow" aria-hidden="true">▾</span>
    </button>
    <div id="faq4" class="faq-answer" role="region" aria-labelledby="faq4-label">
      <p>If an item is missing or incorrect, contact support within 24 hours and we will arrange a replacement or refund.</p>
    </div>
  </div>
</section>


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


<script src = "js/script.js"></script>

</body>
</html>