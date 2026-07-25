<?php
$host = "sql103.infinityfree.com";
$user = "if0_41451210";
$pass = "p1r2a3s4anth";
$db   = "if0_41451210_restaurant_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Removed: echo "DB Connected"; — this was breaking all JSON responses
