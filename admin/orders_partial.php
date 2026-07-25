<?php
ob_start();
session_start();
if(!isset($_SESSION['admin'])){ob_clean();http_response_code(401);exit;}
include("../config/db.php");
ob_clean();

// Check if special_instructions column exists
$hasInstr = false;
$cols = $conn->query("SHOW COLUMNS FROM orders LIKE 'special_instructions'");
if ($cols && $cols->num_rows > 0) $hasInstr = true;

$result=$conn->query("SELECT * FROM orders ORDER BY id DESC");
while($row=$result->fetch_assoc()){
  $s=strtolower($row['status']);
  $border=['pending'=>'var(--warning)','preparing'=>'var(--info)','completed'=>'var(--success)'];
  $bc=$border[$s]??'var(--border)';

  // Special instructions box
  $instrHtml = '';
  if ($hasInstr && !empty($row['special_instructions'])) {
    $instrHtml = '<p style="margin:6px 0 4px;padding:7px 10px;background:rgba(255,200,0,0.13);border-left:3px solid #f59e0b;border-radius:6px;font-size:12px;color:#f59e0b;">
      📝 <strong>Instructions:</strong> ' . htmlspecialchars($row['special_instructions']) . '
    </p>';
  }

  echo '<div class="order-glass" style="border-left:4px solid '.$bc.'">
  <div class="order-head">
    <span>Order #'.htmlspecialchars($row['id']).'</span>
    <span class="status '.$s.'">'.htmlspecialchars($row['status']).'</span>
  </div>
  <p><strong>Table:</strong> '.htmlspecialchars($row['table_no']).'</p>
  <p><strong>Items:</strong> '.htmlspecialchars($row['items']).'</p>
  '.$instrHtml.'
  <p class="price">₹'.htmlspecialchars($row['total_price']).'</p>
  <form method="POST" action="update.php">
    <input type="hidden" name="id" value="'.htmlspecialchars($row['id']).'">
    <select name="status" onchange="this.form.submit()">
      <option '.($row['status']=="Pending"?'selected':'').'>Pending</option>
      <option '.($row['status']=="Preparing"?'selected':'').'>Preparing</option>
      <option '.($row['status']=="Completed"?'selected':'').'>Completed</option>
    </select>
  </form>
  <a href="bill.php?id='.htmlspecialchars($row['id']).'" target="_blank" class="print-btn">
    <i class="fas fa-print"></i> Print Bill
  </a>
</div>';
}
