<?php
ob_start();
session_start();
include("../config/db.php");
ob_clean();
header('Content-Type: application/json');

$order_id = intval($_GET['order_id'] ?? 0);

if (!$order_id) {
    echo json_encode(['success'=>false,'message'=>'No order ID']);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo json_encode(['success'=>false,'message'=>'Order not found']);
    exit;
}

echo json_encode([
    'success'     => true,
    'order_id'    => $order['id'],
    'table_no'    => $order['table_no'],
    'items'       => $order['items'],
    'total_price' => $order['total_price'],
    'status'      => $order['status'],
    'created_at'  => $order['created_at'] ?? '',
]);
