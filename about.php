<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenField Local Hub - Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body data-page="shop">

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

    <!-- Navigation bar (same as home page) -->
    <header class="navbar">
        <div class="logo">
            <img src="assets/images/greenfield-logo.png" alt="GreenField Local Hub logo">
        </div>

        <nav class="main-nav">
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php" >Shop</a></li>
                <li><a href="producers.php">Producers</a></li>
                <li><a href="about.php"class="active-link">About Us</a></li>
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
<main class="about-page">

    <div class="about-title-box">
        <h1>About Us</h1>
    </div>

    <!-- SECTION 1 -->
    <section class="about-section">
        <div class="about-text">
            <h2>Seasonal, Local and From the Farm</h2>
            <p>
                At Greenfield Local Hub we support a range of seasonal farmers from our Greenfield Farm,
                supplementing with local suppliers within 20 miles. With our greenhouse and open fields,
                we grow a wide variety of fresh fruit and vegetables throughout the year, ensuring quality
                produce for our community.
            </p>
        </div>
        <div class="about-image">
            <img src="assets/images/about_1.jpg" alt="Farm produce and orchards">
        </div>
    </section>

    <!-- SECTION 2 -->
    <section class="about-section reverse">
        <div class="about-text">
            <h2>Our Cattle and Sheep</h2>
            <p>
                Our livestock includes Hereford, Shorthorn Angus, Wagyu cattle, and Suffolk and Dorset sheep.
                Raised on our 1000‑acre pasture system, our animals grow naturally on grass and haylage,
                following traditional farming methods that prioritise welfare and sustainability.
            </p>
        </div>
        <div class="about-image">
            <img src="assets/images/about_2.png" alt="Cattle and sheep on pasture">
        </div>
    </section>

    <!-- SECTION 3 -->
    <section class="about-section">
        <div class="about-text">
            <h2>Our Orchards</h2>
            <p>
                Our estate is home to three orchards growing apples, pears and plums. We hand‑harvest all fruit
                to preserve quality and maintain gentle, traditional methods. Some apples are used for our cider
                and juice, while the rest supply local markets.
            </p>
        </div>
        <div class="about-image">
            <img src="assets/images/about_3.avif" alt="Greenfield orchards">
        </div>
    </section>

    <!-- SECTION 4 -->
    <section class="about-section reverse">
        <div class="about-text">
            <h2>Greenhouse & Seasonal Growing</h2>
            <p>
                Our north‑side greenhouse allows us to grow tomatoes, herbs, peppers and leafy greens even
                outside peak seasons. This controlled environment helps us extend availability and reduce
                reliance on imported produce, keeping everything as local as possible.
            </p>
        </div>
        <div class="about-image">
            <img src="assets/images/about_4.jpeg" alt="Greenhouse crops">
        </div>
    </section>

    <!-- SECTION 5 -->
    <section class="about-section">
        <div class="about-text">
            <h2>Traditional Methods, Modern Standards</h2>
            <p>
                While we embrace modern sustainability practices, many of our farming techniques remain rooted
                in tradition. From hand‑harvesting to rotational grazing, we combine old knowledge with new
                environmental standards to protect our land for future generations.
            </p>
        </div>
        <div class="about-image">
            <img src="assets/images/about_5.jpg" alt="Traditional farming methods">
        </div>
    </section>

    <!-- SECTION 6 -->
    <section class="about-section reverse">
        <div class="about-text">
            <h2>Supporting Local Producers</h2>
            <p>
                Beyond our own farm, we work with trusted local producers who share our values. Every supplier
                is carefully selected for quality, sustainability and ethical practices. This network strengthens
                our community and keeps local food systems thriving.
            </p>
        </div>
        <div class="about-image">
            <img src="assets/images/about_6.jpg" alt="Local producers">
        </div>
    </section>

    <!-- SECTION 7 -->
    <section class="about-section">
        <div class="about-text">
            <h2>Our Commitment to the Community</h2>
            <p>
                Greenfield Local Hub is more than a marketplace — it’s a community effort. We host seasonal
                events, educational visits and open days to help people learn about farming, sustainability
                and the journey from field to table.
            </p>
        </div>
        <div class="about-image">
            <img src="assets/images/about_7.jpg" alt="Community events at the farm">
        </div>
    </section>

    <!-- CONTACT US section -->
    <section class="contact-us-section">

        <div class="contact-header-box">
            <h1>Contact Us</h1>
            <p>Have a question, suggestion, or need support? We’re here to help.</p>
        </div>

        <div class="contact-content">

            <div class="contact-details">
                <h2>Get in Touch</h2>
                <p>You can reach us through any of the following methods:</p>

                <ul>
                    <li><strong>Email:</strong> greenfieldlocal.hub@gmail.com</li>
                    <li><strong>Phone:</strong> 09757 123456</li>
                    <li><strong>Address:</strong> Liverpool Fruit and Veg Market, Ashley Avenue, Ashley AS12 3EY</li>
                </ul>

                <h3>Follow Us</h3>
                <ul>
                    <li>TikTok: Greenfield.local</li>
                    <li>Instagram: Greenfieldlocal</li>
                    <li>Facebook: Greenfieldlocal</li>
                </ul>
            </div>

            <div class="contact-form-box">
                <h2>Send Us a Message</h2>

                <form class="contact-form">
                    <label>Name</label>
                    <input type="text" placeholder="Your name" required>

                    <label>Email</label>
                    <input type="email" placeholder="Your email" required>

                    <label>Message</label>
                    <textarea rows="6" placeholder="Write your message..." required></textarea>

                    <button type="submit" class="contact-btn">Send Message</button>
                </form>
            </div>

        </div>

    </section>


 
</main>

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
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="producers.php">Producers</a></li>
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

    <script src="js/aboutus.js"></script>
    <script src="js/accessibility.js"></script>

</body>
</html>