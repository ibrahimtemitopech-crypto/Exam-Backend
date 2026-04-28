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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
                <li><a href="shop.php" class="active-link">Shop</a></li>
                <li><a href="producers.php">Producers</a></li>
                <li><a href="about.php">About Us</a></li>
            </ul>
        </nav>




        <div class="nav-actions">

            <!-- CART ICON -->
            <a href="cart.php" class="nav-icon cart">
                🛒
                <?php
                $cart_count = isset($_SESSION["cart"])
                    ? array_sum(array_column($_SESSION["cart"], 'quantity'))
                    : 0;
                ?>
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
  <section class="shop-hero-banner">
    <img src="assets/images/shop_image.png" alt="Greenfield Product catalogue">
    <div class="shop-hero-overlay">
        <h1>GREENFIELD PRODUCT CATALOGUE</h1>
        <p>Browse our fresh, locally sourced produce, carefully selected from trusted farmers and delivered with care.</p>
    </div>
  </section>

  <!-- Category filter  -->
    <section class="shop-controls">
        <div class="category-filters">
            <button class="filter-pill active" data-filter="all">All</button>
            <button class="filter-pill" data-filter="fruit">Fruit</button>
            <button class="filter-pill" data-filter="vegetables">Vegetables</button>
            <button class="filter-pill" data-filter="dairy">Dairy</button>
            <button class="filter-pill" data-filter="poultry">Poultry</button>
            <button class="filter-pill" data-filter="meat">Meat</button>
            <button class="filter-pill" data-filter="bakery">Bakery</button>
            <button class="filter-pill" data-filter="drinks">Drinks</button>
        </div>

        <div class="sort-wrapper">
            <label for="sort-select">Sort by:</label>
            <select id="sort-select">
                <option value="available">Available</option>
                <option value="low-stock-first">Low Stock First</option>
                <option value="out-of-stock-last">Out of Stock Last</option>
                <option value="price-asc">Price: Low → High</option>
                <option value="price-desc">Price: High → Low</option>
                <option value="name-asc">Name: A → Z</option>
                <option value="name-desc">Name: Z → A</option>
                <option value="newest">Newest First</option>
            </select>
        </div>
    </section>

    <!-- Product grid -->
    <section class="product-grid">

        <!--Product cards to show each products to the users-->
        <article class="product-card"
                 data-category="bakery"
                 data-availability="available"
                 data-price="3.50"
                 data-name="Fresh Bread"
                 data-newest="20250301"
                 data-producer="hilltop-bakery">
            <img src="assets/images/Product Images/bread_image.webp" alt="Fresh Bread">
            <div class="product-info">
                <span class="product-category-label">Bakery</span>
                <h3>Fresh Coconut Bread</h3>
                <p class="product-price">£3.50</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="bread-001">
                    <input type="hidden" name="name" value="Fresh Coconut Bread">
                    <input type="hidden" name="price" value="3.50">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="fruit" data-producer="oakwood-orchard" data-availability="available" data-price="3.20" data-name="Organic Honeycrisp Apples" data-newest="20250310">
            <img src="assets/images/Product Images/fruits_1.avif" alt="Organic Honeycrisp Apples">
            <div class="product-info">
                <span class="product-category-label">Fruit</span>
                <h3>Organic Honeycrisp Apples</h3>
                <p class="product-price">£3.20</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="appl-001">
                    <input type="hidden" name="name" value="Organic Honeycrisp Apples">
                    <input type="hidden" name="price" value="3.20">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card"
                 data-category="dairy"
                 data-availability="available"
                 data-price="1.80"
                 data-name="Oiginal kefir"
                 data-producer="riverside-dairy"
                 data-newest="20250305">
            <img src="assets/images/Product Images/fermented-kefir.webp" alt="Original Kefir">
            <div class="product-info">
                <span class="product-category-label">Dairy</span>
                <h3>Original Kefir</h3>
                <p class="product-price">£1.80</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="kefir-001">
                    <input type="hidden" name="name" value="Original Kefir">
                    <input type="hidden" name="price" value="1.80">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="vegetables" data-producer="green-meadow-honey"data-availability="available" data-price="1.60" data-name="Heritage Carrots" data-newest="20250309">
            <img src="assets/images/Product Images/vegetable_1.webp" alt="Heritage Carrots">
            <div class="product-info">
                <span class="product-category-label">Vegetables</span>
                <h3>Heritage Carrots</h3>
                <p class="product-price">£1.60</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="carrots-001">
                    <input type="hidden" name="name" value="Heritage Carrots">
                    <input type="hidden" name="price" value="1.60">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="vegetables" data-producer="green-meadow-honey" data-availability="low-stock" data-price="2.10" data-name="Organic Spinach Leaves" data-newest="20250306">
            <img src="assets/images/Product Images/vegetable_2.webp" alt="Organic Spinach Leaves">
            <div class="product-info">
                <span class="product-category-label">Vegetables</span>
                <h3>Organic Spinach Leaves</h3>
                <p class="product-price">£2.10</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="spinach-001">
                    <input type="hidden" name="name" value="Organic Spinach Leaves">
                    <input type="hidden" name="price" value="2.10">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge low-stock">Low Stock</span>
            </div>
        </article>

        <article class="product-card"
                 data-category="fruit"
                 data-producer="oakwood-orchard"
                 data-availability="low-stock"
                 data-price="2.10"
                 data-name="Dried Mango"
                 data-newest="20250220">
            <img src="assets/images/Product Images/fruit_6.webp" alt="Dried Mango">
            <div class="product-info">
                <span class="product-category-label">Fruit</span>
                <h3> Dried Mango</h3>
                <p class="product-price">£2.10</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="mango-001">
                    <input type="hidden" name="name" value="Dried Mango">
                    <input type="hidden" name="price" value="2.10">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge low-stock">Low Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="dairy" data-producer="riverside-dairy" data-availability="available" data-price="2.40" data-name="Pasture‑Raised Whole Milk" data-newest="20250310">
            <img src="assets/images/Product Images/dairy_1.webp" alt="Pasture-Raised Whole Milk">
            <div class="product-info">
                <span class="product-category-label">Dairy</span>
                <h3>Pasture‑Raised Whole Milk</h3>
                <p class="product-price">£2.40</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="whikem-001">
                    <input type="hidden" name="name" value="Pasture‑Raised Whole Milk">
                    <input type="hidden" name="price" value="2.40">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="dairy" data-producer="riverside-dairy" data-availability="low-stock" data-price="3.10" data-name="Creamy Greek Yogurt" data-newest="20250304">
            <img src="assets/images/Product Images/dairy_2.jpg" alt="Creamy Greek Yogurt">
            <div class="product-info">
                <span class="product-category-label">Dairy</span>
                <h3>Creamy Greek Yogurt</h3>
                <p class="product-price">£3.10</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="yoghurt-001">
                    <input type="hidden" name="name" value="Creamy Greek Yogurt">
                    <input type="hidden" name="price" value="3.10">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge low-stock">Low Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="poultry" data-producer="sunnybrook-farms" data-availability="available" data-price="5.80" data-name="Free‑Range Chicken Breast" data-newest="20250309">
            <img src="assets/images/Product Images/poultry_1.jpg" alt="Free-Range Chicken Breast">
            <div class="product-info">
                <span class="product-category-label">Poultry</span>
                <h3>Free‑Range Chicken Breast</h3>
                <p class="product-price">£5.80</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="brest-001">
                    <input type="hidden" name="name" value="Free‑Range Chicken Breast">
                    <input type="hidden" name="price" value="5.80">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="poultry" data-producer="sunnybrook-farms" data-availability="low-stock" data-price="4.90" data-name="Farm‑Fresh Chicken Wings" data-newest="20250305">
            <img src="assets/images/Product Images/poultry_2.png" alt="Farm-Fresh Chicken Wings">
            <div class="product-info">
                <span class="product-category-label">Poultry</span>
                <h3>Farm‑Fresh Chicken Wings</h3>
                <p class="product-price">£4.90</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="wings-001">
                    <input type="hidden" name="name" value="Farm‑Fresh Chicken Wings">
                    <input type="hidden" name="price" value="4.90">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge low-stock">Low Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="meat" data-producer="sunnybrook-farms" data-availability="available" data-price="9.80" data-name="Grass‑Fed Ribeye Steak" data-newest="20250310">
            <img src="assets/images/Product Images/meat_1.jpg" alt="Grass-Fed Ribeye Steak">
            <div class="product-info">
                <span class="product-category-label">Meat</span>
                <h3>Grass‑Fed Ribeye Steak</h3>
                <p class="product-price">£9.80</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="ribye-001">
                    <input type="hidden" name="name" value="Grass‑Fed Ribeye Steak">
                    <input type="hidden" name="price" value="9.80">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="meat" data-producer="sunnybrook-farms" data-availability="low-stock" data-price="7.40" data-name="Organic Beef Mince" data-newest="20250306">
            <img src="assets/images/Product Images/meat_2.png" alt="Organic Beef Mince">
            <div class="product-info">
                <span class="product-category-label">Meat</span>
                <h3>Organic Beef Mince</h3>
                <p class="product-price">£7.40</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="mine-001">
                    <input type="hidden" name="name" value="Organic Beef Mince">
                    <input type="hidden" name="price" value="7.40">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge low-stock">Low Stock</span>
            </div>
        </article>

        <article class="product-card"
                 data-category="meat"
                 data-producer="sunnybrook-farms"
                 data-availability="available"
                 data-price="8.99"
                 data-name="Beef Knuckles"
                 data-newest="20250115">
            <img src="assets/images/Product Images/beef_knuckles.webp" alt="Beef Knuckles">
            <div class="product-info">
                <span class="product-category-label">Meat</span>
                <h3>Beef Knuckles</h3>
                <p class="product-price">£8.99</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="knuckles-001">
                    <input type="hidden" name="name" value="Beef Knuckles">
                    <input type="hidden" name="price" value="8.99">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="vegetables" data-producer="green-meadow-honey" data-availability="available" data-price="1.90" data-name="Baby New Potatoes" data-newest="20250307">
            <img src="assets/images/Product Images/vegetable_5.jpg" alt="Baby New Potatoes">
            <div class="product-info">
                <span class="product-category-label">Vegetables</span>
                <h3>Baby New Potatoes</h3>
                <p class="product-price">£1.90</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="potatoes-001">
                    <input type="hidden" name="name" value="Baby New Potatoes">
                    <input type="hidden" name="price" value="1.90">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="bakery" data-availability="available" data-producer="hilltop-bakery" data-price="3.60" data-name="Sourdough Artisan Loaf" data-newest="20250309">
            <img src="assets/images/Product Images/bakery_1.avif" alt="Sourdough Artisan Loaf">
            <div class="product-info">
                <span class="product-category-label">Bakery</span>
                <h3>Sourdough Artisan Loaf</h3>
                <p class="product-price">£3.60</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="lof-001">
                    <input type="hidden" name="name" value="Sourdough Artisan Loaf">
                    <input type="hidden" name="price" value="3.60">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="bakery" data-producer="hilltop-bakery" data-availability="low-stock" data-price="2.80" data-name="Fresh Butter Croissants" data-newest="20250305">
            <img src="assets/images/Product Images/bakery_2.jpg" alt="Fresh Butter Croissants">
            <div class="product-info">
                <span class="product-category-label">Bakery</span>
                <h3>Fresh Butter Croissants</h3>
                <p class="product-price">£2.80</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="crossant-001">
                    <input type="hidden" name="name" value="Fresh Butter Croissants">
                    <input type="hidden" name="price" value="2.80">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge low-stock">Low Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="vegetables" data-producer="green-meadow-honey" data-availability="available" data-price="1.30" data-name="Fresh Garden Lettuce" data-newest="20250303">
            <img src="assets/images/Product Images/vegetable_3.webp" alt="Fresh Garden Lettuce">
            <div class="product-info">
                <span class="product-category-label">Vegetables</span>
                <h3>Fresh Garden Lettuce</h3>
                <p class="product-price">£1.30</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="lettuce-001">
                    <input type="hidden" name="name" value="Fresh Garden Lettuce">
                    <input type="hidden" name="price" value="1.30">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="vegetables" data-producer="green-meadow-honey" data-availability="out-of-stock" data-price="2.50" data-name="Heirloom Tomatoes" data-newest="20250225">
            <img src="assets/images/Product Images/vegetable_4.jpg" alt="Heirloom Tomatoes">
            <div class="product-info">
                <span class="product-category-label">Vegetables</span>
                <h3>Heirloom Tomatoes</h3>
                <p class="product-price">£2.50</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="toma-001">
                    <input type="hidden" name="name" value="Heirloom Tomatoes">
                    <input type="hidden" name="price" value="2.50">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge out-of-stock">Out of Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="drinks" data-producer="riverside-dairy" data-availability="available" data-price="2.60" data-name="Cold‑Pressed Apple Juice" data-newest="20250310">
            <img src="assets/images/Product Images/drinks_1.webp" alt="Cold-Pressed Apple Juice">
            <div class="product-info">
                <span class="product-category-label">Drinks</span>
                <h3>Cold‑Pressed Apple Juice</h3>
                <p class="product-price">£2.60</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="juice-001">
                    <input type="hidden" name="name" value="Cold‑Pressed Apple Juice">
                    <input type="hidden" name="price" value="2.60">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="drinks" data-producer="riverside-dairy" data-availability="low-stock" data-price="3.10" data-name="Fresh Farm Lemonade" data-newest="20250306">
            <img src="assets/images/Product Images/drinks_2.jpg" alt="Fresh Farm Lemonade">
            <div class="product-info">
                <span class="product-category-label">Drinks</span>
                <h3>Fresh Farm Lemonade</h3>
                <p class="product-price">£3.10</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="farm-001">
                    <input type="hidden" name="name" value="Fresh Farm Lemonade">
                    <input type="hidden" name="price" value="3.10">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge low-stock">Low Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="fruit" data-producer="oakwood-orchard" data-availability="available" data-price="1.95" data-name="Citrus Valley Oranges" data-newest="20250308">
            <img src="assets/images/Product Images/fruit_5.avif" alt="Citrus Valley Oranges">
            <div class="product-info">
                <span class="product-category-label">Fruit</span>
                <h3>Citrus Valley Oranges</h3>
                <p class="product-price">£1.95</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="oranges-001">
                    <input type="hidden" name="name" value="Citrus Valley Oranges">
                    <input type="hidden" name="price" value="1.95">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>


        <article class="product-card"
                 data-category="vegetables"
                 data-producer="green-meadow-honey"
                 data-availability="available"
                 data-price="1.20"
                 data-name="Mint"
                 data-newest="20250308">
            <img src="assets/images/Product Images/mint_image.avif" alt="Mint">
            <div class="product-info">
                <span class="product-category-label">Vegetables</span>
                <h3>Fresh Mint</h3>
                <p class="product-price">£1.20</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="mintw-001">
                    <input type="hidden" name="name" value="Fresh Mint">
                    <input type="hidden" name="price" value="1.20">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="fruit" data-producer="oakwood-orchard" data-availability="low-stock" data-price="2.80" data-name="Farm‑Fresh Strawberries" data-newest="20250305">
            <img src="assets/images/Product Images/fruit_2.webp" alt="Farm-Fresh Strawberries">
            <div class="product-info">
                <span class="product-category-label">Fruit</span>
                <h3>Farm‑Fresh Strawberries</h3>
                <p class="product-price">£2.80</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="straw-001">
                    <input type="hidden" name="name" value="Farm‑Fresh Strawberries">
                    <input type="hidden" name="price" value="3.50">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge low-stock">Low Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="fruit" data-producer="oakwood-orchard" data-availability="available" data-price="2.40" data-name="Sweet Ripe Pears" data-newest="20250302">
            <img src="assets/images/Product Images/fruit_3.avif" alt="Sweet Ripe Pears">
            <div class="product-info">
                <span class="product-category-label">Fruit</span>
                <h3>Sweet Ripe Pears</h3>
                <p class="product-price">£2.40</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="pears-001">
                    <input type="hidden" name="name" value="Sweet Ripe Pears">
                    <input type="hidden" name="price" value="2.40">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="fruit" data-producer="oakwood-orchard" data-availability="out-of-stock" data-price="3.90" data-name="Wild Blueberries" data-newest="20250228">
            <img src="assets/images/Product Images/fruit_4.webp" alt="Wild Blueberries">
            <div class="product-info">
                <span class="product-category-label">Fruit</span>
                <h3>Wild Blueberries</h3>
                <p class="product-price">£3.90</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="blueberries-001">
                    <input type="hidden" name="name" value="Wild Blueberries">
                    <input type="hidden" name="price" value="3.90">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge out-of-stock">Out of Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="poultry" data-producer="sunnybrook-farms" data-availability="available" data-price="5.20" data-name="Pasture‑Raised Chicken Drumsticks" data-newest="20250307">
            <img src="assets/images/Product Images/poultry_5.webp" alt="Pasture-Raised Chicken Drumsticks">
            <div class="product-info">
                <span class="product-category-label">Poultry</span>
                <h3>Pasture‑Raised Chicken Drumsticks</h3>
                <p class="product-price">£5.20</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="drum-001">
                    <input type="hidden" name="name" value="Pasture‑Raised Chicken Drumsticks">
                    <input type="hidden" name="price" value="5.20">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="bakery" data-producer="hilltop-bakery" data-availability="available" data-price="2.20" data-name="Wholegrain Farmhouse Rolls" data-newest="20250303">
            <img src="assets/images/Product Images/bakery_3.png" alt="Wholegrain Farmhouse Rolls">
            <div class="product-info">
                <span class="product-category-label">Bakery</span>
                <h3>Wholegrain Farmhouse Rolls</h3>
                <p class="product-price">£2.20</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="rolls-001">
                    <input type="hidden" name="name" value="Wholegrain Farmhouse Rolls">
                    <input type="hidden" name="price" value="2.20">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="bakery" data-producer="hilltop-bakery" data-availability="out-of-stock" data-price="3.40" data-name="Rustic Seeded Loaf" data-newest="20250222">
            <img src="assets/images/Product Images/bakery_4.webp" alt="Rustic Seeded Loaf">
            <div class="product-info">
                <span class="product-category-label">Bakery</span>
                <h3>Rustic Seeded Loaf</h3>
                <p class="product-price">£3.40</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="loaf-001">
                    <input type="hidden" name="name" value="Rustic Seeded Loaf">
                    <input type="hidden" name="price" value="3.40">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge out-of-stock">Out of Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="bakery" data-availability="available" data-producer="hilltop-bakery" data-price="2.95" data-name="Country Oat Biscuits" data-newest="20250308">
            <img src="assets/images/Product Images/bakery_5.png" alt="Country Oat Biscuits">
            <div class="product-info">
                <span class="product-category-label">Bakery</span>
                <h3>Country Oat Biscuits</h3>
                <p class="product-price">£2.95</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="buscuits-001">
                    <input type="hidden" name="name" value="Country Oat Biscuits">
                    <input type="hidden" name="price" value="2.95">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="drinks" data-producer="riverside-dairy" data-availability="available" data-price="1.80" data-name="Organic Whole Milk Drink" data-newest="20250304">
            <img src="assets/images/Product Images/drinks_3.jpeg" alt="Organic Whole Milk Drink">
            <div class="product-info">
                <span class="product-category-label">Drinks</span>
                <h3>Organic Whole Milk Drink</h3>
                <p class="product-price">£1.80</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="milks-001">
                    <input type="hidden" name="name" value="Organic Whole Milk Drink">
                    <input type="hidden" name="price" value="1.80">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="drinks" data-producer="riverside-dairy" data-availability="out-of-stock" data-price="2.95" data-name="Wild Berry Infusion" data-newest="20250226">
            <img src="assets/images/Product Images/drinks_4.webp" alt="Wild Berry Infusion">
            <div class="product-info">
                <span class="product-category-label">Drinks</span>
                <h3>Wild Berry Infusion</h3>
                <p class="product-price">£2.95</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="berry-001">
                    <input type="hidden" name="name" value="Wild Berry Infusion">
                    <input type="hidden" name="price" value="2.95">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge out-of-stock">Out of Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="drinks" data-producer="riverside-dairy" data-availability="available" data-price="2.20" data-name="Fresh Orange Press" data-newest="20250307">
            <img src="assets/images/Product Images/drinks_5.jpg" alt="Fresh Orange Press">
            <div class="product-info">
                <span class="product-category-label">Drinks</span>
                <h3>Fresh Orange Press</h3>
                <p class="product-price">£2.20</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="press-001">
                    <input type="hidden" name="name" value="Fresh Orange Press">
                    <input type="hidden" name="price" value="2.20">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="dairy" data-producer="riverside-dairy" data-availability="available" data-price="4.20" data-name="Artisan Cheddar Block" data-newest="20250301">
            <img src="assets/images/Product Images/dairy_3.jpg" alt="Artisan Cheddar Block">
            <div class="product-info">
                <span class="product-category-label">Dairy</span>
                <h3>Artisan Cheddar Block</h3>
                <p class="product-price">£4.20</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="block-001">
                    <input type="hidden" name="name" value="Artisan Cheddar Block">
                    <input type="hidden" name="price" value="4.20">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="meat" data-producer="sunnybrook-farms" data-availability="available" data-price="8.20" data-name="Farmhouse Pork Chops" data-newest="20250303">
            <img src="assets/images/Product Images/meat_3.jpg" alt="Farmhouse Pork Chops">
            <div class="product-info">
                <span class="product-category-label">Meat</span>
                <h3>Farmhouse Pork Chops</h3>
                <p class="product-price">£8.20</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="pork-001">
                    <input type="hidden" name="name" value="Farmhouse Pork Chops">
                    <input type="hidden" name="price" value="8.20">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="meat" data-producer="sunnybrook-farms" data-availability="out-of-stock" data-price="10.50" data-name="Heritage Lamb Cutlets" data-newest="20250224">
            <img src="assets/images/Product Images/meat_4.webp" alt="Heritage Lamb Cutlets">
            <div class="product-info">
                <span class="product-category-label">Meat</span>
                <h3>Heritage Lamb Cutlets</h3>
                <p class="product-price">£10.50</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="lamb-501">
                    <input type="hidden" name="name" value="Heritage Lamb Cutlets">
                    <input type="hidden" name="price" value="10.50">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge out-of-stock">Out of Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="meat" data-producer="sunnybrook-farms" data-availability="available" data-price="6.90" data-name="Smoked Farmhouse Sausages" data-newest="20250308">
            <img src="assets/images/Product Images/meat_5.jpeg" alt="Smoked Farmhouse Sausages">
            <div class="product-info">
                <span class="product-category-label">Meat</span>
                <h3>Smoked Farmhouse Sausages</h3>
                <p class="product-price">£6.90</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="sausages-001">
                    <input type="hidden" name="name" value="Smoked Farmhouse Sausages">
                    <input type="hidden" name="price" value="6.90">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="dairy" data-producer="riverside-dairy" data-availability="out-of-stock" data-price="2.90" data-name="Farmhouse Butter" data-newest="20250227">
            <img src="assets/images/Product Images/dairy_4.webp" alt="Farmhouse Unsalted Butter">
            <div class="product-info">
                <span class="product-category-label">Dairy</span>
                <h3>Farmhouse Unsalted Butter</h3>
                <p class="product-price">£2.90</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="buter-001">
                    <input type="hidden" name="name" value="Farmhouse Unsalted Butter">
                    <input type="hidden" name="price" value="2.90">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge out-of-stock">Out of Stock</span>
            </div>
        </article>

        <article class="product-card" data-category="dairy" data-producer="riverside-dairy" data-availability="available" data-price="3.60" data-name="Organic Double Cream" data-newest="20250306">
            <img src="assets/images/Product Images/dairy_5.jpg" alt="Organic Double Cream">
            <div class="product-info">
                <span class="product-category-label">Dairy</span>
                <h3>Organic Double Cream</h3>
                <p class="product-price">£3.60</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="cream-001">
                    <input type="hidden" name="name" value="Organic Double Cream">
                    <input type="hidden" name="price" value="3.60">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="poultry" data-producer="sunnybrook-farms" data-availability="available" data-price="6.40" data-name="Organic Turkey Mince" data-newest="20250303">
            <img src="assets/images/Product Images/poultry_3.jpg" alt="Organic Turkey Mince">
            <div class="product-info">
                <span class="product-category-label">Poultry</span>
                <h3>Organic Turkey Mince</h3>
                <p class="product-price">£6.40</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="turkey-001">
                    <input type="hidden" name="name" value="Organic Turkey Mince">
                    <input type="hidden" name="price" value="6.40">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge available">Available</span>
            </div>
        </article>

        <article class="product-card" data-category="poultry" data-producer="sunnybrook-farms" data-availability="out-of-stock" data-price="7.10" data-name="Heritage Chicken Thighs" data-newest="20250226">
            <img src="assets/images/Product Images/poultry_4.jpg" alt="Heritage Chicken Thighs">
            <div class="product-info">
                <span class="product-category-label">Poultry</span>
                <h3>Heritage Chicken Thighs</h3>
                <p class="product-price">£7.10</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="id" value="chicken-001">
                    <input type="hidden" name="name" value="Heritage Chicken Thighs">
                    <input type="hidden" name="price" value="7.10">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>

                <span class="availability-badge out-of-stock">Out of Stock</span>
            </div>
        </article>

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

<script src="js/shop.js"></script>
<script src="js/accessibility.js"></script>

</body>