// Records the user's session//
<?php
session_start();
require "includes/db.php";

if (!isset($_GET["id"])) {
    die("Invalid order.");
}

$order_id = (int)$_GET["id"];

// Retrieved  the order details
$query = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$query->bind_param("i", $order_id);
$query->execute();
$order = $query->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Successful</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<section class="success-container">
    <h1>Thank You!</h1>
    <p>Your order has been placed successfully.</p>

    <div class="order-box">
        <h2>Order #<?= $order_id ?></h2>

        <p><strong>Total Paid:</strong> £<?= number_format($order["total"], 2) ?></p>
        <p><strong>Discount Applied:</strong> £<?= number_format($order["discount"], 2) ?></p>
        <p><strong>Delivery Type:</strong> <?= ucfirst($order["type"]) ?></p>
        <p><strong>Date:</strong> <?= $order["date"] ?></p>
    </div>

    <a href="shop.php" class="btn">Continue Shopping</a>
</section>

</body>
</html>
