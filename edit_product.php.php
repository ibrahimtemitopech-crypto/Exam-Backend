<?php
session_start();
require "includes/db.php";

// User must be logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$producer_id = $_SESSION["user_id"];

// Product ID must be provided
if (!isset($_GET["id"])) {
    header("Location: producer-dashboard.php");
    exit;
}

$product_id = (int)$_GET["id"];

// Fetch product belonging to this producer
$query = $conn->prepare("
    SELECT id, name, price, description, category, stock 
    FROM products 
    WHERE id = ? AND producer_id = ?
");
$query->bind_param("ii", $product_id, $producer_id);
$query->execute();
$result = $query->get_result();

// If no product found → redirect
if ($result->num_rows === 0) {
    header("Location: producer-dashboard.php");
    exit;
}

$product = $result->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name        = $_POST["name"];
    $price       = $_POST["price"];
    $description = $_POST["description"];
    $category    = $_POST["category"];
    $stock       = $_POST["stock"];

    $update = $conn->prepare("
        UPDATE products 
        SET name = ?, price = ?, description = ?, category = ?, stock = ?
        WHERE id = ? AND producer_id = ?
    ");

    $update->bind_param(
        "sdssiii",
        $name,
        $price,
        $description,
        $category,
        $stock,
        $product_id,
        $producer_id
    );

    $update->execute();

    header("Location: producer-dashboard.php?updated=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="edit-product-container">
    <h2>Edit Product</h2>

    <form method="POST" class="edit-product-form">

        <label>Product Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

        <label>Price (£)</label>
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

        <label>Description</label>
        <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>

        <label>Category</label>
        <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" required>

        <label>Stock</label>
        <input type="number" name="stock" value="<?= htmlspecialchars($product['stock']) ?>" required>

        <button type="submit" class="save-btn">Save Changes</button>
        <a href="producer-dashboard.php" class="cancel-btn">Cancel</a>

    </form>
</div>

</body>
</html>
