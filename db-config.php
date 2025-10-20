<?php
$host = "localhost";
$user = "root"; // XAMPP default user
$pass = "";     // default no password
$dbname = "product_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed: " . $conn->connect_error]));
}
?>
