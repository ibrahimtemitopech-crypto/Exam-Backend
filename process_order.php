<?php
session_start();
require "includes/db.php"; // Database connection

header("Content-Type: application/json");

// Ensure user is logged in
if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION["user_id"];

// Retrieve POST data from checkout.js
$points_used = isset($_POST["points_used"]) ? (int)$_POST["points_used"] : 0;
$delivery_cost = isset($_POST["delivery_cost"]) ? (float)$_POST["delivery_cost"] : 0;
$contact_email = $_POST["email"] ?? "";
$checkout_type = $_POST["type"] ?? "delivery";

// Calculate cart subtotal
$subtotal = 0;
if (!isset($_SESSION["cart"]) || empty($_SESSION["cart"])) {
    echo json_encode(["status" => "error", "message" => "Cart is empty"]);
    exit;
}

foreach ($_SESSION["cart"] as $item) {
    $subtotal += $item["price"] * $item["quantity"];
}

// Retrieve user's current loyalty points
$loyalty_query = $conn->prepare("SELECT points FROM loyalty WHERE user_id = ?");
$loyalty_query->bind_param("i", $user_id);
$loyalty_query->execute();
$loyalty_result = $loyalty_query->get_result();
$loyalty = $loyalty_result->fetch_assoc();
$current_points = $loyalty ? $loyalty["points"] : 0;

// Prevents the  user from using more points than they have
$points_used = min($points_used, $current_points);

// Converts points to discount (1 point = £0.10)
$discount = $points_used * 0.10;

// Calculates final total
$final_total = max(0, $subtotal + $delivery_cost - $discount);

// -------------------------------
// 1. Inserts order into  the database
// -------------------------------
$order_query = $conn->prepare("
    INSERT INTO orders (user_id, email, type, subtotal, delivery_cost, discount, total, date)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
");
$order_query->bind_param(
    "issdddd",
    $user_id,
    $contact_email,
    $checkout_type,
    $subtotal,
    $delivery_cost,
    $discount,
    $final_total
);

if (!$order_query->execute()) {
    echo json_encode(["status" => "error", "message" => "Order failed to save"]);
    exit;
}

$order_id = $conn->insert_id; // Newly created order ID

//
// 2. Insert each cart item
//
$item_query = $conn->prepare("
    INSERT INTO order_items (order_id, product_id, product_name, quantity, price, producer_id)
    VALUES (?, ?, ?, ?, ?, ?)
");

foreach ($_SESSION["cart"] as $item) {
    $item_query->bind_param(
        "iisidi",
        $order_id,
        $item["id"],
        $item["name"],
        $item["quantity"],
        $item["price"],
        $item["producer_id"]
    );
    $item_query->execute();
}

//Updates loyalty points//

// Deducts used points
$deduct = $conn->prepare("UPDATE loyalty SET points = points - ? WHERE user_id = ?");
$deduct->bind_param("ii", $points_used, $user_id);
$deduct->execute();

// Earn new points (1 point for every £10 spent)
$points_earned = floor($final_total / 10);

$add = $conn->prepare("UPDATE loyalty SET points = points + ? WHERE user_id = ?");
$add->bind_param("ii", $points_earned, $user_id);
$add->execute();

//Clears the cart//
unset($_SESSION["cart"]);

//Returns a success response//
echo json_encode([
    "status" => "success",
    "order_id" => $order_id,
    "final_total" => $final_total,
    "points_used" => $points_used,
    "points_earned" => $points_earned
]);
exit;
?>
