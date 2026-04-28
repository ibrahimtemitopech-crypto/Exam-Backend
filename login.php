<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "includes/db.php";

$errors = [];


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // 1. Email empty
    if (empty($email)) {
        $errors[] = "Please enter your email.";
    }

    // 2. Password empty
    if (empty($password)) {
        $errors[] = "Please enter your password.";
    }

    if (empty($errors)) {

        // Check if email exists
        $query = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
        $query->bind_param("s", $email);
        $query->execute();
        $query->store_result();

        if ($query->num_rows === 1) {

            $query->bind_result($id, $username, $hashed, $role);
            $query->fetch();

            // Verify password
            if (password_verify($password, $hashed)) {

                // Start session
                $_SESSION["user_id"] = $id;
                $_SESSION["username"] = $username;
                $_SESSION["role"] = $role;

                // Redirect based on role
                if ($role === "admin") {
                    header("Location: admin-dashboard.php");
                } elseif ($role === "producer") {
                    header("Location: producer-dashboard.php");
                } else {
                    header("Location: account.php");
                }
                exit();

            } else {
                $errors[] = "Incorrect password.";
            }

        } else {
            $errors[] = "No account found with that email.";
        }
    }
}
?>

<!-- Your HTML form goes here -->



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenField Local Hub - Login</title>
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
                <li><a href="about.php">About Us</a></li>
            </ul>
        </nav>

        <div class="login-area">
            <a href="login.php" class="login-btn active-link">Login/Register</a>
        </div>
    </header>

    <!-- LOGIN FORM -->
    <main class="auth-container">

        <div class="auth-header-box">
            <h1>Login</h1>
        </div>

        <form class="auth-form" method="POST" action="">

            <label>Email Address</label>
            <input type="email" name="email" required placeholder="Enter your email address">

            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" required placeholder="Enter your password">
            </div>

            <div class="auth-options">
                <label class="remember-line">
                    <input type="checkbox"> Remember me
                </label>

                <button type="button" class="forgot-btn" onclick="window.location.href='reset.php'">
                    Forgot password?
                </button>
            </div>

            <button class="auth-btn" type="submit" name="login">LOGIN</button>

            <p class="switch-auth">
                Don’t have an account?
                <a href="register.php">Click here to register</a>
            </p>

        </form>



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

    <script src="js/authentication.js"></script>
    <script src="js/accessibility.js"></script>

</body>
</html>
