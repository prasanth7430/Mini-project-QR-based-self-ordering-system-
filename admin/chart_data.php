<?php
ob_start();
// =====================================================
// chart_data.php — admin/chart_data.php
// =====================================================
session_start();
if (!isset($_SESSION['admin'])) {
    http_response_code(401);
    exit;
}
include("../config/db.php");
ob_clean();
header('Content-Type: application/json');

$totalOrders  = $conn->query("SELECT COUNT(*) as t FROM orders")->fetch_assoc()['t'] ?? 0;
$totalRevenue = $conn->query("SELECT SUM(total_price) as r FROM orders")->fetch_assoc()['r'] ?? 0;
$todayOrders  = $conn->query("SELECT COUNT(*) as t FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['t'] ?? 0;
$todayRevenue = $conn->query("SELECT SUM(total_price) as r FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['r'] ?? 0;

echo json_encode([
    'totalOrders'  => (int)$totalOrders,
    'totalRevenue' => (float)$totalRevenue,
    'todayOrders'  => (int)$todayOrders,
    'todayRevenue' => (float)$todayRevenue,
]);