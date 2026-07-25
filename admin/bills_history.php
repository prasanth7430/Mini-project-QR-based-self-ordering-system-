<?php
ob_start();
session_start();
if(!isset($_SESSION['admin'])||$_SESSION['role']!=='admin'){header("Location: login.php");exit;}
include("../config/db.php");
ob_clean();
$result=$conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Bills — Recursive Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="admin_style.css">
</head>
<body>
<div class="overlay-bg" id="ovl" onclick="closeSidebar()"></div>
<div class="mob-bar"><button class="ham" onclick="openSidebar()"><i class="fas fa-bars"></i></button><span class="pg-title">Bills</span></div>
<div class="premium-layout">
  <div class="premium-sidebar" id="sidebar">
    <div class="brand"><div class="brand-icon"><img src="logo.png" style="width:36px;height:36px;border-radius:8px;object-fit:cover;"></div><div><div class="brand-text">Recursive Admin</div><div class="brand-sub">Restaurant Panel</div></div></div>
    <div class="nav-label">Main</div>
    <nav>
      <a href="dashboard.php"><i class="fas fa-chart-pie"></i> Dashboard</a>
      <a href="kitchen.php"><i class="fas fa-fire-burner"></i> Kitchen</a>
      <a href="bills_history.php" class="active"><i class="fas fa-file-invoice-dollar"></i> Bills</a>
      <a href="qr.php"><i class="fas fa-qrcode"></i> QR Codes</a>
      <div class="nav-label">System</div>
      <a href="logout.php"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </nav>
    <div class="sidebar-bottom"><div class="role-pill"><div class="rname">👑 Owner</div><div class="rsub">Full Access</div></div></div>
  </div>
  <div class="premium-main">
    <div class="premium-top">
      <div><h4>🧾 Bill History</h4><p>All orders and receipts</p></div>
      <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search order, table..." id="srch" oninput="filterBills()">
      </div>
    </div>
    <div class="bills-wrap">
      <table class="bills-table" id="billsTable">
        <thead><tr><th>Order ID</th><th>Table</th><th>Items</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php while($row=$result->fetch_assoc()):
          $s=strtolower($row['status']);
          $colors=['pending'=>'#F59E0B','preparing'=>'#3B82F6','completed'=>'#10B981'];
          $c=$colors[$s]??'#6B7280';
        ?>
        <tr data-search="<?= strtolower($row['id'].' '.$row['table_no'].' '.$row['status'].' '.$row['total_price']) ?>">
          <td style="font-weight:900;color:var(--primary)">#<?= $row['id'] ?></td>
          <td>Table <?= $row['table_no'] ?></td>
          <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:rgba(255,255,255,0.6)"><?= htmlspecialchars($row['items']) ?></td>
          <td style="font-weight:900">₹<?= number_format($row['total_price'],2) ?></td>
          <td><span style="background:<?= $c ?>22;color:<?= $c ?>;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:800;text-transform:uppercase"><?= $row['status'] ?></span></td>
          <td><a href="bill.php?id=<?= $row['id'] ?>" target="_blank" class="view-link"><i class="fas fa-print"></i> Print</a></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script>
function filterBills(){
  const q=document.getElementById('srch').value.toLowerCase();
  document.querySelectorAll('#billsTable tbody tr').forEach(r=>{
    r.style.display=!q||r.dataset.search.includes(q)?'':'none';
  });
}
function openSidebar(){document.getElementById('sidebar').classList.add('open');document.getElementById('ovl').classList.add('show');}
function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('ovl').classList.remove('show');}
</script>
</body>
</html>
