<?php
ob_start();
session_start();
include("../config/db.php");
ob_clean();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Invalid request']);
    exit;
}

$table_no   = intval($_POST['table_no'] ?? 0);
$combo_name = trim($_POST['combo_name'] ?? '');
$price      = floatval($_POST['price'] ?? 0);

if (!$table_no || !$combo_name || !$price) {
    echo json_encode(['success'=>false,'message'=>'Missing fields']);
    exit;
}

$items_str = 'Fast Combo: ' . $combo_name;

// Check if special_instructions column exists
$cols = $conn->query("SHOW COLUMNS FROM orders LIKE 'special_instructions'");
if ($cols && $cols->num_rows > 0) {
    $stmt = $conn->prepare(
        "INSERT INTO orders (table_no, items, total_price, special_instructions, status, created_at)
         VALUES (?, ?, ?, 'Fast Combo', 'Pending', NOW())"
    );
    $stmt->bind_param("isd", $table_no, $items_str, $price);
} else {
    $stmt = $conn->prepare(
        "INSERT INTO orders (table_no, items, total_price, status, created_at)
         VALUES (?, ?, ?, 'Pending', NOW())"
    );
    $stmt->bind_param("isd", $table_no, $items_str, $price);
}

if ($stmt->execute()) {
    echo json_encode(['success'=>true,'order_id'=>$stmt->insert_id]);
} else {
    echo json_encode(['success'=>false,'message'=>$conn->error]);
}
