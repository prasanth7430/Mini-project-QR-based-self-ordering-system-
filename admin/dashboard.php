<?php
ob_start();
session_start();
if(!isset($_SESSION['admin'])||$_SESSION['role']!=='admin'){header("Location: login.php");exit;}
include("../config/db.php");
ob_clean();
$totalOrders  = $conn->query("SELECT COUNT(*) as t FROM orders")->fetch_assoc()['t']??0;
$totalRevenue = $conn->query("SELECT SUM(total_price) as r FROM orders")->fetch_assoc()['r']??0;
$todayOrders  = $conn->query("SELECT COUNT(*) as t FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['t']??0;
$todayRevenue = $conn->query("SELECT SUM(total_price) as r FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['r']??0;
$pendingCount = $conn->query("SELECT COUNT(*) as t FROM orders WHERE status='Pending'")->fetch_assoc()['t']??0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard — Recursive Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="admin_style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="overlay-bg" id="ovl" onclick="closeSidebar()"></div>
<!-- Mobile bar -->
<div class="mob-bar"><button class="ham" onclick="openSidebar()"><i class="fas fa-bars"></i></button><span class="pg-title">Dashboard</span></div>

<div class="premium-layout">
  <div class="premium-sidebar" id="sidebar">
    <div class="brand">
      <div class="brand-icon"><img src="logo.png" style="width:36px;height:36px;border-radius:8px;object-fit:cover;"></div>
      <div><div class="brand-text">Recursive Admin</div><div class="brand-sub">Restaurant Panel</div></div>
    </div>
    <div class="nav-label">Main</div>
    <nav>
      <a href="dashboard.php" class="active"><i class="fas fa-chart-pie"></i> Dashboard</a>
      <a href="kitchen.php"><i class="fas fa-fire-burner"></i> Kitchen</a>
      <a href="bills_history.php"><i class="fas fa-file-invoice-dollar"></i> Bills</a>
      <a href="qr.php"><i class="fas fa-qrcode"></i> QR Codes</a>
      <div class="nav-label">System</div>
      <a href="logout.php"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </nav>
    <div class="sidebar-bottom">
      <div class="role-pill"><div class="rname">👑 Owner</div><div class="rsub">Full Access</div></div>
    </div>
  </div>

  <div class="premium-main">
    <div class="premium-top">
      <div>
        <h4>📊 Owner Dashboard</h4>
        <p><?= date('l, d F Y') ?></p>
      </div>
      <div style="display:flex;gap:10px;align-items:center">
        <select class="filter-sel" id="rangeSelect" onchange="loadAnalytics()">
          <option value="today">Today</option>
          <option value="yesterday">Yesterday</option>
          <option value="7days">Last 7 Days</option>
        </select>
        <button onclick="loadAnalytics()" style="padding:9px 16px;background:var(--primary);border:none;border-radius:10px;color:#fff;font-family:'Nunito',sans-serif;font-weight:700;font-size:13px;cursor:pointer"><i class="fas fa-rotate-right"></i> Refresh</button>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-box">
        <div class="stat-icon" style="background:rgba(255,96,0,0.15)">📦</div>
        <div><h4>Total Orders</h4><p><?= $totalOrders ?></p></div>
      </div>
      <div class="stat-box">
        <div class="stat-icon" style="background:rgba(16,185,129,0.15)">💰</div>
        <div><h4>Total Revenue</h4><p>₹<?= number_format($totalRevenue) ?></p></div>
      </div>
      <div class="stat-box">
        <div class="stat-icon" style="background:rgba(59,130,246,0.15)">🗓️</div>
        <div><h4>Today Orders</h4><p><?= $todayOrders ?></p></div>
      </div>
      <div class="stat-box">
        <div class="stat-icon" style="background:rgba(245,158,11,0.15)">⏳</div>
        <div><h4>Pending</h4><p><?= $pendingCount ?></p></div>
      </div>
    </div>

    <!-- Charts -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
      <div class="glass-card"><h5><i class="fas fa-chart-bar" style="color:var(--primary)"></i> Peak Hours</h5><canvas id="peakChart" height="200"></canvas></div>
      <div class="glass-card"><h5><i class="fas fa-chart-pie" style="color:var(--primary)"></i> Top Items</h5><canvas id="topChart" height="200"></canvas></div>
    </div>

    <!-- Today Revenue -->
    <div class="glass-card">
      <h5><i class="fas fa-indian-rupee-sign" style="color:var(--primary)"></i> Today's Revenue: ₹<?= number_format($todayRevenue) ?></h5>
      <div style="display:flex;gap:16px;margin-top:12px;flex-wrap:wrap">
        <div style="flex:1;min-width:120px;background:var(--dark3);padding:16px;border-radius:12px;text-align:center">
          <div style="font-size:11px;color:var(--text-muted);font-weight:700;margin-bottom:4px">TODAY ORDERS</div>
          <div style="font-size:28px;font-weight:900;color:var(--primary)"><?= $todayOrders ?></div>
        </div>
        <div style="flex:1;min-width:120px;background:var(--dark3);padding:16px;border-radius:12px;text-align:center">
          <div style="font-size:11px;color:var(--text-muted);font-weight:700;margin-bottom:4px">PENDING</div>
          <div style="font-size:28px;font-weight:900;color:var(--warning)"><?= $pendingCount ?></div>
        </div>
        <div style="flex:1;min-width:120px;background:var(--dark3);padding:16px;border-radius:12px;text-align:center">
          <div style="font-size:11px;color:var(--text-muted);font-weight:700;margin-bottom:4px">AVG ORDER</div>
          <div style="font-size:28px;font-weight:900;color:var(--success)">₹<?= $todayOrders>0?number_format($todayRevenue/$todayOrders):0 ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let peakChart, topChart;
function loadAnalytics(){
  const r = document.getElementById('rangeSelect').value;
  fetch('owner_analytics.php?range='+r)
    .then(res=>res.json())
    .then(d=>{
      if(peakChart) peakChart.destroy();
      if(topChart) topChart.destroy();
      Chart.defaults.color = 'rgba(255,255,255,0.5)';
      Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';
      peakChart = new Chart(document.getElementById('peakChart'),{
        type:'bar',
        data:{labels:d.hours,datasets:[{label:'Orders',data:d.counts,backgroundColor:'rgba(255,96,0,0.7)',borderRadius:8,borderSkipped:false}]},
        options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'rgba(255,255,255,0.05)'}},x:{grid:{display:false}}}}
      });
      topChart = new Chart(document.getElementById('topChart'),{
        type:'doughnut',
        data:{labels:d.top_items_labels,datasets:[{data:d.top_items_values,backgroundColor:['#FF6000','#FF8C42','#FFC107','#10B981','#3B82F6'],borderWidth:0}]},
        options:{responsive:true,cutout:'65%',plugins:{legend:{position:'bottom',labels:{font:{family:'Nunito',weight:'700'},color:'rgba(255,255,255,0.6)',padding:12}}}}
      });
    }).catch(()=>{});
}
loadAnalytics();
function openSidebar(){document.getElementById('sidebar').classList.add('open');document.getElementById('ovl').classList.add('show');}
function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('ovl').classList.remove('show');}
</script>
</body>
</html>
