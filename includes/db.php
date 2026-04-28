<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);



$host = "localhost";
$user = "root";
$pass = "test"; // my UniServer password
$dbname = "greenfield"; // my Database name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
