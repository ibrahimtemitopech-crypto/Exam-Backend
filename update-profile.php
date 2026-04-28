<?php
session_start();
require "includes/db.php";

// Ensures user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id  = $_SESSION["user_id"];
$username = trim($_POST["username"]);
$email    = trim($_POST["email"]);

// Basic validation
if ($username === "" || $email === "") {
    header("Location: edit-profile.php?error=empty");
    exit;
}

// Updates user details
$query = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
$query->bind_param("ssi", $username, $email, $user_id);
$query->execute();

// Update session values so the account page shows the new name immediately
$_SESSION["username"] = $username;

// Redirect back to account page
header("Location: account.php?updated=1");
exit;
?>
