<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Producers</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body data-page="producers">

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

    <!-- Navigation bar -->
    <header class="navbar">
        <div class="logo">
            <img src="assets/images/greenfield-logo.png" alt="GreenField Local Hub logo">
        </div>

        <nav class="main-nav">
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="producers.php" class="active-link">Producers</a></li>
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

    <!-- PRODUCERS SECTION -->
    <main class="producers-container">
        <section class="producers-intro">
            <h1>Meet Our Producers</h1>
            <p>
                Discover our local farmers, bakers, growers and makers who bring fresh, 
                sustainable and community‑focused produce to Greenfield Local Hub.
            </p>
        </section>


        <!-- HILLTOP BAKERY -->
        <section class="producer-card">
            <img src="assets/images/hilltop_bakery.jpg" alt="Hilltop Bakery">
            <div class="producer-info">
                <h2>Hilltop Bakery</h2>
                <p>Hilltop Bakery is known for its artisan breads, croissants, and traditional farmhouse bakes. 
                Everything is handmade using locally sourced grains and slow-fermentation techniques. Their method involves stone-ground flour, and traditional small‑batch baking
                which gives every loafa rich, authentic flavour.
            Buying locally will facilitate better flavour, support for local grain growers and reduced reliance on industrial baking</p>

                <button class="view-products-btn" data-producer="hilltop-bakery">
                    View Products
                </button>
            </div>
        </section>

        <!-- RIVERSIDE DAIRY -->
        <section class="producer-card">
            <img src="assets/images/riverside-diary.jpg" alt="Riverside Dairy">
            <div class="producer-info">
                <h2>Riverside Dairy</h2>
                <p>Riverside Dairy produces fresh milk, kefir, yogurt, and cream from grass‑fed cows, with drinks cold‑pressed and bottled daily. 
                Their method uses organic, pasture‑raised dairy farming with free‑grazing cows, ensuring freshness and high animal welfare. 
                Buying locally provides fresher dairy, fewer food miles, and support for sustainable grazing and local farmland.
                </p>

                <button class="view-products-btn" data-producer="riverside-dairy">
                    View Products
                </button>
            </div>
        </section>

        <!-- OAKWOOD ORCHARD -->
        <section class="producer-card">
            <img src="assets/images/oakwood-orchard.jpg" alt="Oakwood Orchard">
            <div class="producer-info">
                <h2>Oakwood Orchard</h2>
                <p>Oakwood Orchard grows apples, pears, berries, and citrus fruits using sustainable farming practices. Their method focuses on 
                integrated orchard management with hand‑picked fruit and natural pest control, ensuring high‑quality seasonal produce. 
                Buying locally means fresher fruit, support for heritage orchards, and reduced carbon emissions from long‑distance transport.
                </p>

                <button class="view-products-btn" data-producer="oakwood-orchard">
                    View Products
                </button>
            </div>
        </section>

        <!-- GREEN MEADOW HONEY FARM -->
        <section class="producer-card">
            <img src="assets/images/green_meadow_honey.webp" alt="Green Meadow Honey Farm">
            <div class="producer-info">
                <h2>Green Meadow Honey Farm</h2>
                <p>Green Meadow Honey Farm specialises in vegetables, herbs, and natural honey grown without pesticides. Their method involves 
                traditional beekeeping with chemical‑free hive management and wildflower‑rich foraging zones, producing pure, natural honey. 
                Buying locally helps support pollinator health, preserve biodiversity, and ensure access to unprocessed, high‑quality honey.
                </p>
   
                <button class="view-products-btn" data-producer="green-meadow-honey">
                    View Products
                </button>
            </div>
        </section>

        <!-- SUNNYBROOK FARMS -->
        <section class="producer-card">
            <img src="assets/images/sunnybrook_farms.png" alt="Sunnybrook Farms">
            <div class="producer-info">
                <h2>Sunnybrook Farms</h2>
                <p>Sunnybrook Farms provides high‑quality poultry and meat from free‑range animals raised on open pasture. Their method uses 
                free‑range, open‑pasture animal husbandry with natural feed, promoting ethical and sustainable farming. 
                Buying locally ensures higher welfare standards, fresher meat, and direct support for responsible local farmers.
                </p>
             
                <button class="view-products-btn" data-producer="sunnybrook-farms">
                    View Products
                </button>
            </div>
        </section>

        <!-- BECOME A PRODUCER -->
        <section class="become-producer">
            <h2>Become a Producer</h2>
            <p>
                If you would like to join our platform as a producer, please send an email to 
                <a href="mailto:your-email@example.com">becomeaproducer@greenfield.com</a>.
            </p>
        </section>

    </main>

    <!-- SPLASH SCREEN / MODAL -->
    <div id="producerModal" class="producer-modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2 id="modalProducerName"></h2>
            <div id="modalProducts" class="modal-products-grid"></div>
        </div>
    </div>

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

    <script src="js/producer.js"></script>
    <script src="js/accessibility.js"></script>
</body>
</html>
