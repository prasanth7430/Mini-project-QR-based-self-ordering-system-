<?php
ob_start();
session_start();
include("../config/db.php");
ob_clean();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $table_no = intval($_POST['table_no'] ?? 0);
    if (!$table_no) {
        echo json_encode(['success'=>false,'message'=>'Missing table_no']);
        exit;
    }

    $request_type = trim($_POST['request_type'] ?? 'General');
    $allowed = ['Waiter', 'Water', 'Bill', 'Cutlery', 'General'];
    if (!in_array($request_type, $allowed)) $request_type = 'General';

    // Auto-add request_type column if it doesn't exist
    $col = $conn->query("SHOW COLUMNS FROM assistance_requests LIKE 'request_type'");
    if ($col && $col->num_rows === 0) {
        $conn->query("ALTER TABLE assistance_requests ADD COLUMN request_type VARCHAR(50) DEFAULT 'General' AFTER table_no");
    }

    $stmt = $conn->prepare(
        "INSERT INTO assistance_requests (table_no, request_type, request_time, status) VALUES (?, ?, NOW(), 'Pending')"
    );
    $stmt->bind_param("is", $table_no, $request_type);

    if ($stmt->execute()) {
        echo json_encode(['success'=>true, 'id'=>$stmt->insert_id]);
    } else {
        echo json_encode(['success'=>false, 'message'=>$conn->error]);
    }
    exit;
}

echo json_encode(['success'=>false,'message'=>'Use POST']);
