<?php
ob_start();
session_start();
if(!isset($_SESSION['admin'])||!in_array($_SESSION['role'],['admin','kitchen'])){header("Location: login.php");exit;}
include("../config/db.php");
ob_clean();
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kitchen — Recursive Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="admin_style.css">
</head>
<body>
<div class="overlay-bg" id="ovl" onclick="closeSidebar()"></div>
<div class="mob-bar"><button class="ham" onclick="openSidebar()"><i class="fas fa-bars"></i></button><span class="pg-title">Kitchen</span><div class="live-indicator" style="margin-left:auto;font-size:11px;padding:5px 10px"><span class="pulse-dot"></span>Live</div></div>

<div class="premium-layout">
  <div class="premium-sidebar" id="sidebar">
    <div class="brand">
      <div class="brand-icon"><img src="logo.png" style="width:36px;height:36px;border-radius:8px;object-fit:cover;"></div>
      <div><div class="brand-text">Recursive Admin</div><div class="brand-sub">Restaurant Panel</div></div>
    </div>
    <div class="nav-label">Main</div>
    <nav>
      <?php if($role==='admin'): ?>
      <a href="dashboard.php"><i class="fas fa-chart-pie"></i> Dashboard</a>
      <?php endif; ?>
      <a href="kitchen.php" class="active"><i class="fas fa-fire-burner"></i> Kitchen</a>
      <?php if($role==='admin'): ?>
      <a href="bills_history.php"><i class="fas fa-file-invoice-dollar"></i> Bills</a>
      <?php endif; ?>
      <a href="qr.php"><i class="fas fa-qrcode"></i> QR Codes</a>
      <div class="nav-label">System</div>
      <a href="logout.php"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </nav>
    <div class="sidebar-bottom">
      <div class="role-pill">
        <div class="rname"><?= $role==='admin'?'👑 Owner':'👨‍🍳 Kitchen' ?></div>
        <div class="rsub"><?= $role==='admin'?'Full Access':'Kitchen Access' ?></div>
      </div>
      <div class="live-indicator"><span class="pulse-dot"></span> Auto-refresh 5s</div>
    </div>
  </div>

  <div class="premium-main">
    <div class="premium-top">
      <div><h4>👨‍🍳 Kitchen — Live Orders</h4><p>Orders update automatically every 5 seconds</p></div>
      <button onclick="refreshAll()" style="padding:9px 16px;background:var(--primary);border:none;border-radius:10px;color:#fff;font-family:'Nunito',sans-serif;font-weight:700;font-size:13px;cursor:pointer"><i class="fas fa-rotate-right"></i> Refresh Now</button>
    </div>

    <!-- Assistance -->
    <div class="assist-panel">
      <h5><i class="fas fa-bell" style="color:var(--danger)"></i> Assistance Requests <span id="assistCount" style="font-size:11px;color:var(--text-muted);font-weight:600"></span></h5>
      <div id="assistContainer"><div class="no-assist">✅ No pending requests</div></div>
    </div>

    <!-- Orders -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
      <h5 style="font-size:16px;font-weight:800;color:#fff"><i class="fas fa-boxes-stacked" style="color:var(--primary)"></i> Live Orders <span id="orderCount" style="font-size:12px;color:var(--text-muted);font-weight:600"></span></h5>
    </div>
    <div class="orders-grid" id="ordersContainer">
      <div style="color:var(--text-muted);font-size:13px;font-weight:600">Loading orders...</div>
    </div>
  </div>
</div>

<script>
const assistSound = new Audio("sounds/assist.mp3");
const orderSound  = new Audio("sounds/order.mp3");
let spokenAssist = new Set(JSON.parse(localStorage.getItem("mkAssist")||"[]"));
let spokenOrders = new Set(JSON.parse(localStorage.getItem("mkOrders")||"[]"));
let spokenReady  = new Set(JSON.parse(localStorage.getItem("mkReady") ||"[]"));

function safeSpeak(text,female=false){
  if(!('speechSynthesis' in window)) return;
  if(speechSynthesis.speaking){setTimeout(()=>safeSpeak(text,female),800);return;}
  const voices=speechSynthesis.getVoices();
  let v=female
    ?voices.find(v=>v.lang.startsWith("en")&&/zira|susan|samantha/i.test(v.name))
    :voices.find(v=>v.lang.startsWith("en")&&/google/i.test(v.name));
  if(!v) v=voices.find(v=>v.lang.startsWith("en"))||voices[0];
  const u=new SpeechSynthesisUtterance(text);
  if(v){u.voice=v;u.lang=v.lang;}
  u.rate=0.9;u.pitch=female?1.1:0.9;u.volume=1;
  speechSynthesis.speak(u);
}

function refreshOrders(){
  fetch("orders_partial.php")
    .then(r=>r.text())
    .then(html=>{
      document.getElementById("ordersContainer").innerHTML = html || '<div style="color:var(--text-muted);font-size:13px;font-weight:600">No orders yet</div>';
      const ids=[...html.matchAll(/Order\s*#(\d+)/g)].map(m=>m[1]);
      document.getElementById("orderCount").textContent = ids.length ? ids.length+" orders" : "";
      ids.forEach(id=>{
        if(!spokenOrders.has(id)){
          orderSound.play().catch(()=>{});
          safeSpeak(`New order received. Order ${id}`,true);
          spokenOrders.add(id);
          localStorage.setItem("mkOrders",JSON.stringify([...spokenOrders]));
        }
        const sm=html.match(new RegExp(`Order\\s*#${id}[\\s\\S]*?(Pending|Preparing|Completed)`));
        if(sm&&sm[1]==="Completed"&&!spokenReady.has(id)){
          safeSpeak(`Order ${id} is ready to serve`,true);
          spokenReady.add(id);
          localStorage.setItem("mkReady",JSON.stringify([...spokenReady]));
        }
      });
    }).catch(()=>{});
}

function refreshAssistance(){
  fetch("get_assist.php")
    .then(r=>r.text())
    .then(html=>{
      const cont=document.getElementById("assistContainer");
      if(!html.trim()){
        cont.innerHTML='<div class="no-assist">✅ No pending requests</div>';
        document.getElementById("assistCount").textContent="";
        return;
      }
      cont.innerHTML=html;
      const ids=[...html.matchAll(/name="id"\s+value="(\d+)"/g)].map(m=>m[1]);
      document.getElementById("assistCount").textContent=ids.length+" pending";
      ids.forEach(id=>{
        if(!spokenAssist.has(id)){
          const tm=html.match(new RegExp(`Table\\s+(\\d+)[\\s\\S]*?name="id" value="${id}"`));
          const tno=tm&&tm[1]?tm[1]:"unknown";
          assistSound.play().catch(()=>{});
          safeSpeak(`Attention! Table ${tno} needs assistance.`,false);
          spokenAssist.add(id);
          localStorage.setItem("mkAssist",JSON.stringify([...spokenAssist]));
        }
      });
    }).catch(()=>{});
}

function refreshAll(){refreshOrders();refreshAssistance();}
setInterval(refreshAll,5000);
refreshAll();

document.body.addEventListener("click",function un(){assistSound.play().catch(()=>{});document.body.removeEventListener("click",un);},{once:true});
function openSidebar(){document.getElementById('sidebar').classList.add('open');document.getElementById('ovl').classList.add('show');}
function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('ovl').classList.remove('show');}
</script>
</body>
</html>
