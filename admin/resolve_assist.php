<?php
ob_start();
session_start();
include("../config/db.php");
ob_clean();

if (!isset($_SESSION['admin'])) {
    header("Location: kitchen.php");
    exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id) {
    $conn->query("UPDATE assistance_requests SET status='Done' WHERE id=" . $id);
}

header("Location: kitchen.php");
exit;
