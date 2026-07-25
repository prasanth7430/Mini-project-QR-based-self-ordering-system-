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

$table_no    = intval($_POST['table_no'] ?? 0);
$items       = trim($_POST['items'] ?? '');
$total_price = floatval($_POST['total_price'] ?? 0);
$instructions= trim($_POST['instructions'] ?? '');

if (!$table_no || !$items || !$total_price) {
    echo json_encode(['success'=>false,'message'=>'Missing required fields']);
    exit;
}

// Check if special_instructions column exists
$cols = $conn->query("SHOW COLUMNS FROM orders LIKE 'special_instructions'");
if ($cols && $cols->num_rows > 0) {
    $stmt = $conn->prepare(
        "INSERT INTO orders (table_no, items, total_price, special_instructions, status, created_at)
         VALUES (?, ?, ?, ?, 'Pending', NOW())"
    );
    $stmt->bind_param("isds", $table_no, $items, $total_price, $instructions);
} else {
    $stmt = $conn->prepare(
        "INSERT INTO orders (table_no, items, total_price, status, created_at)
         VALUES (?, ?, ?, 'Pending', NOW())"
    );
    $stmt->bind_param("isd", $table_no, $items, $total_price);
}

if ($stmt->execute()) {
    echo json_encode(['success'=>true, 'order_id'=>$stmt->insert_id]);
} else {
    echo json_encode(['success'=>false, 'message'=>'DB error: '.$conn->error]);
}
