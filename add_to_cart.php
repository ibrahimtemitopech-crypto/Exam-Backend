<?php
session_start();

// Make sure required data exists
if (!isset($_POST["id"]) || !isset($_POST["name"]) || !isset($_POST["price"])) {
    die("Product data missing.");
}

$id = $_POST["id"];
$name = $_POST["name"];
$price = floatval($_POST["price"]);

// Create cart if it doesn't exist
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// If product already in cart → increase quantity
if (isset($_SESSION["cart"][$id])) {
    $_SESSION["cart"][$id]["quantity"] += 1;
} else {
    // Add new product
    $_SESSION["cart"][$id] = [
        "name" => $name,
        "price" => $price,
        "quantity" => 1
    ];
}

// Redirect to cart page
header("Location: cart.php");
exit;
?>
