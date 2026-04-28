<?php
session_start();

// Checks if an ID was provided in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // If the item exists in the cart, it remove it
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
}

// Redirects back to the cart page
header("Location: cart.php");
exit();
