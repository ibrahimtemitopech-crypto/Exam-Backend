<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Allow producers AND admins only
if (!isset($_SESSION["role"]) || !in_array($_SESSION["role"], ["producer", "admin"])) {
    header("Location: login.php");
    exit;
}

$username    = $_SESSION["username"];
$producer_id = $_SESSION["user_id"]; // producer_id = user_id

require "includes/db.php"; // DB connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Producer Dashboard - GreenField</title>

    <link rel="stylesheet" href="css/style.css"> <!-- Global CSS -->
</head>

<body class="page-dashboard" data-page="producer-dashboard">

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
    <header class="navbar"> <!-- Top navigation -->
        <div class="logo">
            <img src="assets/images/greenfield-logo.png" alt="GreenField Local Hub logo">
        </div>

        <nav class="main-nav"> <!-- Main links -->
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="producers.php">Producers</a></li>
                <li><a href="about.php">About Us</a></li>
            </ul>
        </nav>

        <div class="nav-actions"> <!-- Cart + profile -->
            <?php
            $cart_count = isset($_SESSION["cart"])
                ? array_sum(array_column($_SESSION["cart"], 'quantity'))
                : 0;
            ?>
            <a href="cart.php" class="nav-icon cart">
                🛒 <span class="cart-count"><?= $cart_count ?></span>
            </a>

            <form action="search.php" method="GET" class="nav-search"> <!-- Search bar -->
                <input type="text" name="q" placeholder="Search products..." class="search-input">
                <button type="submit" class="search-btn">🔍</button>
            </form>

            <a href="account.php" class="nav-icon profile">👤</a> <!-- Profile -->
            <a href="logout.php" class="logout-btn">Logout</a> <!-- Logout -->
        </div>
    </header>

    <!-- DASHBOARD LAYOUT -->
    <div class="dashboard-container"> <!-- Sidebar + content wrapper -->

        <!-- SIDEBAR -->
        <aside class="dashboard-sidebar"> <!-- Left menu -->
            <h2>Dashboard Panel</h2>

            <button class="sidebar-btn" onclick="showSection('products')">Manage Products</button>
            <button class="sidebar-btn" onclick="showSection('stock')">Update Stock</button>
            <button class="sidebar-btn" onclick="showSection('orders')">View Orders</button>
            <button class="sidebar-btn" onclick="showSection('analytics')">Analytics</button>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="dashboard-content"> <!-- Right content area -->

            <!-- SECTION 1: MANAGE PRODUCTS -->
            <section id="products" class="dashboard-section" style="display:block;"> <!-- Default visible -->
                <h2>Your Products</h2>

                <?php
                // Get all products for this producer/admin
                $query = $conn->prepare("SELECT * FROM products WHERE producer_id = ?");
                $query->bind_param("i", $producer_id);
                $query->execute();
                $result = $query->get_result();
                ?>

                <?php if ($result->num_rows > 0): ?>
                    <table class="dashboard-table"> <!-- Products table -->
                        <tr>
                            <th>Name</th>
                            <th>Price (£)</th>
                            <th>Category</th>
                            <th>Edit</th>
                        </tr>

                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row["name"]) ?></td>
                                <td><?= number_format($row["price"], 2) ?></td>
                                <td><?= htmlspecialchars($row["category"]) ?></td>
                                <td><a href="edit_product.php?id=<?= $row["id"] ?>" class="edit-btn">Edit</a></td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <p>You have no products yet.</p>
                <?php endif; ?>
            </section>

            <!-- SECTION 2: UPDATE STOCK -->
            <section id="stock" class="dashboard-section" style="display:none;"> <!-- Stock section -->
                <h2>Update Stock Levels</h2>

                <?php
                // Get all products belonging to this producer/admin
                $query = $conn->prepare("SELECT id, name, stock FROM products WHERE producer_id = ?");
                $query->bind_param("i", $producer_id);
                $query->execute();
                $stock_result = $query->get_result();
                ?>

                <?php if ($stock_result->num_rows > 0): ?>
                    <table class="dashboard-table"> <!-- Stock table -->
                        <tr>
                            <th>Product</th>
                            <th>Current Stock</th>
                            <th>Update</th>
                        </tr>

                        <?php while ($row = $stock_result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row["name"]) ?></td>
                                <td><?= (int)$row["stock"] ?></td>

                                <td>
                                    <form action="update_stock.php" method="POST" class="stock-form">
                                        <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                        <input type="number" name="stock" min="0" value="<?= (int)$row["stock"] ?>">
                                        <button type="submit" class="save-btn">Save</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </table>

                <?php else: ?>
                    <p>You have no products yet. Add products first.</p>
                <?php endif; ?>
            </section>

            <!-- SECTION 3: VIEW ORDERS -->
            <section id="orders" class="dashboard-section" style="display:none;"> <!-- Orders section -->
                <h2>Orders Containing Your Products</h2>

                <?php
                // Get orders that include this producer/admin's products
                $query = $conn->prepare("
                    SELECT 
                        o.id AS order_id,
                        o.order_date,
                        p.name AS product_name,
                        oi.quantity,
                        oi.price
                    FROM orders o
                    JOIN order_items oi ON o.id = oi.order_id
                    JOIN products p ON oi.product_id = p.id
                    WHERE p.producer_id = ?
                    ORDER BY o.order_date DESC
                ");
                $query->bind_param("i", $producer_id);
                $query->execute();
                $orders = $query->get_result();
                ?>

                <?php if ($orders->num_rows > 0): ?>
                    <table class="dashboard-table"> <!-- Orders table -->
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price (£)</th>
                        </tr>

                        <?php while ($row = $orders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $row["order_id"] ?></td>
                                <td><?= $row["order_date"] ?></td>
                                <td><?= htmlspecialchars($row["product_name"]) ?></td>
                                <td><?= (int)$row["quantity"] ?></td>
                                <td><?= number_format($row["price"], 2) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <p>No orders containing your products yet.</p>
                <?php endif; ?>
            </section>

            <!-- SECTION 4: ANALYTICS -->
            <section id="analytics" class="dashboard-section" style="display:none;"> <!-- Analytics section -->
                <h2>Product Performance</h2>
                <p>This chart shows how your products are performing.</p>

                <img src="assets/images/hilltop_chart.jpg" 
                    alt="Hilltop Bakery Chart"
                    class="analytics-chart">
            </section>

        </main>
    </div>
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

    <!-- DASHBOARD JS -->
    <script src="JS/dashboard.js"></script> <!-- Section switching logic -->
    <script src="js/accessibility.js"></script>

</body>
</html>
