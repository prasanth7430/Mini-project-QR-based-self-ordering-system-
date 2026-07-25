<?php
ob_start();
session_start();
if(!isset($_SESSION['admin'])){header("Location: login.php");exit;}
include("../config/db.php");
ob_clean();
$id=intval($_GET['id']??0);
$stmt=$conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$order=$stmt->get_result()->fetch_assoc();
if(!$order) die("Order not found");
$sub=(float)$order['total_price'];
$gst=round($sub*0.05,2);
$total=$sub+$gst;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bill #<?= $order['id'] ?> — Recursive Restaurant</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Nunito',sans-serif;background:#f0f0f0;padding:20px;display:flex;flex-direction:column;align-items:center;min-height:100vh}
.bill{background:#fff;width:100%;max-width:360px;border-radius:16px;overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,0.12)}
.bill-header{background:linear-gradient(135deg,#FF6000,#FF8C42);padding:28px 24px;text-align:center}
.bill-header .logo{font-size:40px;margin-bottom:4px}
.bill-header h1{font-size:20px;font-weight:900;color:#fff}
.bill-header p{font-size:12px;color:rgba(255,255,255,0.8);margin-top:2px}
.bill-body{padding:20px 24px}
.info-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px dashed #f0f0f0;font-size:13px}
.info-row:last-child{border-bottom:none}
.info-row .label{color:#888;font-weight:600}
.info-row .val{font-weight:800;color:#1a1a2e}
.divider{height:1px;background:repeating-linear-gradient(90deg,#ddd 0,#ddd 6px,transparent 6px,transparent 12px);margin:16px 0}
.total-row{display:flex;justify-content:space-between;align-items:center;padding:12px 0;font-size:16px;font-weight:900}
.total-row .t-label{color:#1a1a2e}
.total-row .t-val{color:#FF6000;font-size:20px}
.thankyou{text-align:center;padding:16px;font-size:12px;color:#888;font-weight:600}
.print-actions{margin-top:16px;display:flex;gap:10px;max-width:360px;width:100%}
.print-actions button{flex:1;padding:13px;border:none;border-radius:12px;font-family:'Nunito',sans-serif;font-size:14px;font-weight:800;cursor:pointer;transition:transform 0.2s}
.btn-print{background:linear-gradient(135deg,#FF6000,#FF8C42);color:#fff;box-shadow:0 4px 16px rgba(255,96,0,0.3)}
.btn-close{background:#f0f0f0;color:#555}
.btn-print:hover,.btn-close:hover{transform:translateY(-2px)}
@media print{.print-actions{display:none}.bill{box-shadow:none}}
</style>
</head>
<body>
<div class="bill" id="billArea">
  <div class="bill-header">
    <div class="logo"><img src="logo.png" style="width:60px;height:60px;object-fit:cover;border-radius:10px;"></div>
    <h1>Recursive Restaurant</h1>
    <p>Thank you for dining with us!</p>
  </div>
  <div class="bill-body">
    <div class="info-row"><span class="label">Order ID</span><span class="val">#<?= $order['id'] ?></span></div>
    <div class="info-row"><span class="label">Table</span><span class="val">Table <?= $order['table_no'] ?></span></div>
    <div class="info-row"><span class="label">Date</span><span class="val"><?= date('d M Y, h:i A', strtotime($order['created_at']??'now')) ?></span></div>
    <div class="info-row"><span class="label">Items</span><span class="val" style="text-align:right;max-width:180px"><?= htmlspecialchars($order['items']) ?></span></div>
    <div class="divider"></div>
    <div class="info-row"><span class="label">Subtotal</span><span class="val">₹<?= number_format($sub,2) ?></span></div>
    <div class="info-row"><span class="label">GST (5%)</span><span class="val">₹<?= number_format($gst,2) ?></span></div>
    <div class="divider"></div>
    <div class="total-row"><span class="t-label">Total Amount</span><span class="t-val">₹<?= number_format($total,2) ?></span></div>
  </div>
  <div class="thankyou">Visit Again! 😊 | Recursive Restaurant</div>
</div>
<div class="print-actions">
  <button class="btn-print" onclick="window.print()"><i>🖨</i> Print / Save PDF</button>
  <button class="btn-close" onclick="window.close()">✕ Close</button>
</div>
</body>
</html>
