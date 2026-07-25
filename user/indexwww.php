<?php
ob_start();
session_start();

if(isset($_GET['table'])) {
  $_SESSION['table_no'] = intval($_GET['table']);
}
$tableNo = $_SESSION['table_no'] ?? 1;

include("../config/db.php");
ob_clean();

$menuItems = [];
$menuResult = $conn->query("SELECT * FROM menu ORDER BY category, id");
if ($menuResult && $menuResult->num_rows > 0) {
  while($row = $menuResult->fetch_assoc()) {
    $menuItems[] = $row;
  }
}

$hour = (int)date('H');
if($hour < 12) $greet = "Good Morning 👋";
elseif($hour < 17) $greet = "Good Afternoon 👋";
else $greet = "Good Evening 👋";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>Recursive Restaurant - Table <?= $tableNo ?></title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  :root {
    --primary: #FF6000;
    --primary-light: #FF8C42;
    --primary-pale: #FFF0E8;
    --secondary: #FFC107;
    --dark: #1A1A2E;
    --gray: #6B7280;
    --light: #F9FAFB;
    --white: #FFFFFF;
    --success: #10B981;
    --danger: #EF4444;
    --shadow: 0 4px 20px rgba(0,0,0,0.08);
    --radius: 20px;
    --radius-sm: 12px;
    --font: 'Nunito', sans-serif;
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body {
    font-family: var(--font);
    background: #F2F3F7;
    max-width: 430px;
    margin: 0 auto;
    min-height: 100vh;
    overflow-x: hidden;
  }

  .page { display:none; flex-direction:column; min-height:100vh; background:#F2F3F7; }
  .page.active { display:flex; }

  /* ── TOPBAR ── */
  .topbar {
    background: var(--white); padding: 18px 20px 14px;
    display:flex; justify-content:space-between; align-items:center;
    position:sticky; top:0; z-index:50;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
  }
  .topbar-left .greeting { font-size:12px; color:var(--gray); font-weight:600; }
  .topbar-left .name { font-size:18px; font-weight:800; color:var(--dark); }
  .topbar-right { display:flex; gap:10px; align-items:center; }
  .icon-btn {
    width:40px; height:40px; border-radius:12px; border:none;
    cursor:pointer; display:flex; align-items:center; justify-content:center;
    font-size:16px; transition:transform 0.2s; position:relative;
  }
  .icon-btn:active { transform:scale(0.92); }
  .icon-btn.orange { background:var(--primary); color:white; }
  .icon-btn.light { background:var(--light); color:var(--dark); }
  .badge {
    position:absolute; top:-4px; right:-4px;
    background:var(--danger); color:white;
    font-size:10px; font-weight:800;
    width:18px; height:18px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    border:2px solid white;
  }

  /* ── SEARCH ── */
  .search-wrap { padding:14px 20px; background:var(--white); }
  .search-box {
    display:flex; align-items:center; gap:10px;
    background:var(--light); border-radius:var(--radius-sm); padding:10px 16px;
  }
  .search-box i { color:var(--gray); font-size:15px; }
  .search-box input {
    border:none; background:transparent; font-family:var(--font);
    font-size:14px; color:var(--dark); width:100%; outline:none;
  }

  /* ── BANNER SLIDER ── */
  .banner-slider-wrap { margin:16px 20px; position:relative; overflow:hidden; border-radius:var(--radius); }
  .banner-slides { display:flex; transition:transform 0.5s cubic-bezier(.4,0,.2,1); }
  .banner {
    min-width:100%; border-radius:var(--radius); padding:22px 20px;
    position:relative; overflow:hidden; min-height:130px;
    display:flex; flex-direction:column; justify-content:center;
  }
  .banner::before { content:''; position:absolute; right:-20px; top:-20px; width:140px; height:140px; background:rgba(255,255,255,0.12); border-radius:50%; }
  .banner::after { content:''; position:absolute; right:30px; bottom:-30px; width:100px; height:100px; background:rgba(255,255,255,0.08); border-radius:50%; }
  .banner-label { font-size:11px; font-weight:700; color:rgba(255,255,255,0.85); text-transform:uppercase; letter-spacing:1px; margin-bottom:6px; }
  .banner h2 { font-size:22px; font-weight:900; color:white; line-height:1.2; font-family:'Playfair Display',serif; }
  .banner h2 span { color:var(--secondary); }
  .banner-sub { font-size:12px; color:rgba(255,255,255,0.8); margin-top:4px; }
  .banner-img { position:absolute; right:10px; bottom:0; width:110px; height:110px; border-radius:16px; overflow:hidden; box-shadow:0 8px 24px rgba(0,0,0,0.25); }
  .banner-img img { width:100%; height:100%; object-fit:cover; }
  .banner-dots { display:flex; gap:5px; margin-top:14px; }
  .dot { width:7px; height:7px; border-radius:50%; background:rgba(255,255,255,0.4); cursor:pointer; transition:all 0.3s; }
  .dot.active { background:white; width:20px; border-radius:4px; }

  /* ── SECTIONS ── */
  .sec-header { display:flex; justify-content:space-between; align-items:center; padding:20px 20px 10px; }
  .sec-title { font-size:18px; font-weight:800; color:var(--dark); }
  .see-all { font-size:13px; font-weight:700; color:var(--primary); background:none; border:none; cursor:pointer; }

  /* ── CATEGORIES ── */
  .categories-row { display:flex; gap:12px; padding:4px 20px 16px; overflow-x:auto; scrollbar-width:none; }
  .categories-row::-webkit-scrollbar { display:none; }
  .cat-chip { display:flex; flex-direction:column; align-items:center; gap:6px; cursor:pointer; flex-shrink:0; }
  .cat-icon { width:62px; height:62px; border-radius:18px; background:var(--white); display:flex; align-items:center; justify-content:center; font-size:28px; box-shadow:var(--shadow); transition:all 0.25s; overflow:hidden; }
  .cat-icon img { width:100%; height:100%; object-fit:cover; border-radius:18px; }
  .cat-chip.active .cat-icon { box-shadow:0 6px 20px rgba(255,96,0,0.35); transform:translateY(-3px); outline:2.5px solid var(--primary); }
  .cat-name { font-size:11px; font-weight:700; color:var(--gray); }
  .cat-chip.active .cat-name { color:var(--primary); }
  .cat-count { font-size:10px; font-weight:700; color:var(--primary); background:var(--primary-pale); border-radius:20px; padding:1px 7px; margin-top:1px; }

  /* ── POPULAR CARDS ── */
  .popular-scroll { display:flex; gap:14px; padding:4px 20px 20px; overflow-x:auto; scrollbar-width:none; }
  .popular-scroll::-webkit-scrollbar { display:none; }
  .food-card { min-width:165px; background:var(--white); border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow); cursor:pointer; transition:transform 0.25s; flex-shrink:0; }
  .food-card:active { transform:scale(0.96); }
  .food-card-img { height:120px; background:var(--primary-pale); display:flex; align-items:center; justify-content:center; font-size:54px; position:relative; overflow:hidden; }
  .food-card-img img { width:100%; height:100%; object-fit:cover; transition:transform 0.4s; }
  .food-card:hover .food-card-img img { transform:scale(1.07); }
  .food-badge { position:absolute; top:8px; left:8px; background:var(--success); color:white; font-size:9px; font-weight:800; padding:3px 7px; border-radius:6px; text-transform:uppercase; z-index:2; }
  .food-badge.hot { background:var(--danger); }
  .food-badge.chef { background:#8B5CF6; }
  .food-badge.special { background:#F59E0B; }
  .food-badge.premium { background:#1E293B; }
  .food-card-body { padding:10px 12px 12px; }
  .food-name { font-size:13px; font-weight:800; color:var(--dark); margin-bottom:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .food-desc { font-size:11px; color:var(--gray); margin-bottom:8px; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
  .food-bottom { display:flex; justify-content:space-between; align-items:center; }
  .food-price { font-size:15px; font-weight:900; color:var(--primary); }
  .add-btn { width:28px; height:28px; background:var(--primary); border:none; border-radius:8px; color:white; font-size:16px; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:transform 0.2s; }
  .add-btn:active { transform:scale(0.88); }

  /* ── FOOD LIST ── */
  .food-list { padding:0 20px 100px; display:flex; flex-direction:column; gap:12px; }
  .food-list-card { background:var(--white); border-radius:var(--radius-sm); display:flex; gap:12px; padding:12px; box-shadow:var(--shadow); cursor:pointer; transition:transform 0.2s; }
  .food-list-card:active { transform:scale(0.98); }
  .food-list-img { width:82px; height:82px; border-radius:12px; background:var(--primary-pale); display:flex; align-items:center; justify-content:center; font-size:38px; flex-shrink:0; overflow:hidden; }
  .food-list-img img { width:100%; height:100%; object-fit:cover; transition:transform 0.35s; }
  .food-list-card:hover .food-list-img img { transform:scale(1.1); }
  .food-list-info { flex:1; display:flex; flex-direction:column; justify-content:space-between; }
  .food-list-name { font-size:14px; font-weight:800; color:var(--dark); }
  .food-list-desc { font-size:11px; color:var(--gray); line-height:1.4; }
  .food-list-bottom { display:flex; justify-content:space-between; align-items:center; }
  .rating { font-size:11px; color:var(--secondary); font-weight:700; }
  .prep-time { font-size:10px; color:var(--gray); font-weight:600; }
  .qty-ctrl { display:flex; align-items:center; gap:8px; }
  .qty-btn { width:26px; height:26px; border-radius:8px; border:none; cursor:pointer; font-size:14px; font-weight:800; display:flex; align-items:center; justify-content:center; transition:transform 0.15s; }
  .qty-btn:active { transform:scale(0.85); }
  .qty-btn.minus { background:var(--light); color:var(--gray); }
  .qty-btn.plus { background:var(--primary); color:white; }
  .qty-num { font-size:14px; font-weight:800; color:var(--dark); min-width:16px; text-align:center; }

  /* ── CATEGORY SECTION HEADER ── */
  .cat-section-header {
    display:flex; align-items:center; gap:10px;
    padding:18px 20px 10px;
  }
  .cat-section-icon {
    width:36px; height:36px; border-radius:10px;
    overflow:hidden; flex-shrink:0; box-shadow:var(--shadow);
    background:var(--primary-pale); display:flex; align-items:center; justify-content:center;
    font-size:20px;
  }
  .cat-section-icon img { width:100%; height:100%; object-fit:cover; }
  .cat-section-title { font-size:16px; font-weight:900; color:var(--dark); }
  .cat-section-count { font-size:11px; font-weight:700; color:var(--primary); background:var(--primary-pale); padding:2px 10px; border-radius:20px; margin-left:auto; }

  /* ── VEG / NON-VEG ── */
  .veg-dot { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:5px; border:1.5px solid #1a7a1a; background:#22c55e; }
  .nonveg-dot { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:5px; border:1.5px solid #a00; background:#ef4444; }
  .type-label { font-size:10px; font-weight:700; display:flex; align-items:center; margin-bottom:2px; }
  .type-label.veg { color:#166534; }
  .type-label.nonveg { color:#991b1b; }

  /* ── FAST TAG ── */
  .fast-tag { font-size:9px; font-weight:800; color:#F59E0B; background:#FEF3C7; padding:1px 6px; border-radius:5px; margin-left:4px; vertical-align:middle; }

  /* ── CART ── */
  .cart-header-bar { background:var(--white); padding:18px 20px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 12px rgba(0,0,0,0.06); position:sticky; top:0; z-index:50; }
  .back-btn { width:36px; height:36px; border-radius:10px; border:none; background:var(--light); cursor:pointer; font-size:15px; display:flex; align-items:center; justify-content:center; }
  .cart-title { font-size:18px; font-weight:800; color:var(--dark); }
  .cart-count-badge { margin-left:auto; background:var(--primary-pale); color:var(--primary); font-size:12px; font-weight:800; padding:4px 10px; border-radius:20px; }
  .cart-items-list { padding:16px 20px; display:flex; flex-direction:column; gap:12px; }
  .cart-item { background:var(--white); border-radius:var(--radius-sm); display:flex; gap:12px; padding:12px; box-shadow:var(--shadow); align-items:center; }
  .cart-item-img { width:64px; height:64px; border-radius:12px; background:var(--primary-pale); display:flex; align-items:center; justify-content:center; font-size:30px; flex-shrink:0; overflow:hidden; }
  .cart-item-img img { width:100%; height:100%; object-fit:cover; }
  .cart-item-info { flex:1; }
  .cart-item-name { font-size:14px; font-weight:800; color:var(--dark); }
  .cart-item-price { font-size:13px; color:var(--primary); font-weight:700; margin-top:2px; }
  .cart-item-right { display:flex; flex-direction:column; align-items:flex-end; gap:8px; }
  .remove-btn { width:24px; height:24px; border-radius:8px; border:none; background:#FEE2E2; color:var(--danger); cursor:pointer; font-size:12px; display:flex; align-items:center; justify-content:center; }
  .summary-card { margin:0 20px 16px; background:var(--white); border-radius:var(--radius); padding:18px 20px; box-shadow:var(--shadow); }
  .summary-row { display:flex; justify-content:space-between; align-items:center; padding:6px 0; font-size:14px; color:var(--gray); font-weight:600; }
  .summary-row.total { border-top:2px dashed #E5E7EB; margin-top:8px; padding-top:14px; font-size:16px; font-weight:900; color:var(--dark); }
  .summary-row.total span:last-child { color:var(--primary); }
  .instr-wrap { margin:0 20px 20px; }
  .instr-wrap textarea { width:100%; border-radius:var(--radius-sm); border:2px solid #E5E7EB; padding:12px 16px; font-family:var(--font); font-size:13px; resize:none; outline:none; color:var(--dark); transition:border 0.2s; background:var(--white); }
  .instr-wrap textarea:focus { border-color:var(--primary); }
  .place-order-btn {
    margin:0 20px 20px; background:linear-gradient(135deg,var(--primary),var(--primary-light));
    color:white; border:none; width:calc(100% - 40px); padding:16px;
    border-radius:var(--radius-sm); font-family:var(--font); font-size:16px; font-weight:800;
    cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px;
    box-shadow:0 8px 24px rgba(255,96,0,0.35); transition:transform 0.2s;
  }
  .place-order-btn:active { transform:scale(0.97); }
  .place-order-btn:disabled { opacity:0.6; cursor:not-allowed; }

  /* ── PAYMENT PAGE ── */
  .payment-wrap { padding:20px 20px 100px; }
  .payment-total-card {
    background:linear-gradient(135deg,var(--primary),var(--primary-light));
    border-radius:var(--radius); padding:24px 20px; text-align:center; margin-bottom:20px;
    box-shadow:0 8px 24px rgba(255,96,0,0.3);
  }
  .payment-total-label { font-size:13px; color:rgba(255,255,255,0.8); font-weight:600; }
  .payment-total-amt { font-size:40px; font-weight:900; color:white; margin:6px 0; }
  .payment-total-sub { font-size:12px; color:rgba(255,255,255,0.7); }
  .payment-section-title { font-size:13px; font-weight:700; color:var(--gray); text-transform:uppercase; letter-spacing:1px; margin-bottom:12px; }
  .payment-methods { display:flex; flex-direction:column; gap:10px; margin-bottom:22px; }
  .pay-method {
    background:var(--white); border-radius:var(--radius-sm); padding:14px 16px;
    display:flex; align-items:center; gap:14px; cursor:pointer;
    border:2.5px solid transparent; transition:all 0.2s; box-shadow:var(--shadow);
  }
  .pay-method.selected { border-color:var(--primary); background:var(--primary-pale); }
  .pay-method-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; }
  .pay-method-info h4 { font-size:14px; font-weight:800; color:var(--dark); }
  .pay-method-info p { font-size:11px; color:var(--gray); margin-top:1px; }
  .pay-method .radio-dot { margin-left:auto; width:20px; height:20px; border-radius:50%; border:2px solid #D1D5DB; display:flex; align-items:center; justify-content:center; transition:all 0.2s; }
  .pay-method.selected .radio-dot { border-color:var(--primary); background:var(--primary); }
  .pay-method.selected .radio-dot::after { content:''; width:8px; height:8px; border-radius:50%; background:white; display:block; }
  .upi-input-wrap { background:var(--white); border-radius:var(--radius-sm); padding:16px; box-shadow:var(--shadow); margin-bottom:22px; display:none; }
  .upi-input-wrap.show { display:block; }
  .upi-input-wrap label { font-size:12px; font-weight:700; color:var(--gray); display:block; margin-bottom:8px; }
  .upi-input-wrap input { width:100%; border:2px solid #E5E7EB; border-radius:var(--radius-sm); padding:11px 14px; font-family:var(--font); font-size:14px; color:var(--dark); outline:none; transition:border 0.2s; }
  .upi-input-wrap input:focus { border-color:var(--primary); }
  .upi-apps { display:flex; gap:10px; margin-top:12px; flex-wrap:wrap; }
  .upi-app { display:flex; flex-direction:column; align-items:center; gap:4px; cursor:pointer; }
  .upi-app-icon { width:48px; height:48px; border-radius:14px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.12); }
  .upi-app-icon img { width:100%; height:100%; object-fit:cover; }
  .upi-app span { font-size:10px; font-weight:700; color:var(--gray); }
  .card-input-wrap { background:var(--white); border-radius:var(--radius-sm); padding:16px; box-shadow:var(--shadow); margin-bottom:22px; display:none; }
  .card-input-wrap.show { display:block; }
  .card-input-wrap label { font-size:12px; font-weight:700; color:var(--gray); display:block; margin-bottom:8px; }
  .card-input-wrap input { width:100%; border:2px solid #E5E7EB; border-radius:var(--radius-sm); padding:11px 14px; font-family:var(--font); font-size:14px; color:var(--dark); outline:none; transition:border 0.2s; margin-bottom:10px; }
  .card-input-wrap input:focus { border-color:var(--primary); }
  .card-row { display:flex; gap:10px; }
  .card-row input { flex:1; }
  .tips-row { display:flex; gap:10px; margin-bottom:22px; }
  .tip-btn { flex:1; padding:10px 4px; border-radius:var(--radius-sm); border:2px solid #E5E7EB; background:var(--white); font-family:var(--font); font-size:13px; font-weight:800; color:var(--gray); cursor:pointer; text-align:center; transition:all 0.2s; }
  .tip-btn.selected { border-color:var(--primary); background:var(--primary-pale); color:var(--primary); }
  .pay-now-btn { width:100%; background:linear-gradient(135deg,var(--primary),var(--primary-light)); color:white; border:none; padding:18px; border-radius:var(--radius-sm); font-family:var(--font); font-size:17px; font-weight:800; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px; box-shadow:0 8px 24px rgba(255,96,0,0.35); transition:transform 0.2s; margin-bottom:12px; }
  .pay-now-btn:active { transform:scale(0.97); }
  .pay-now-btn:disabled { opacity:0.6; cursor:not-allowed; }
  .secure-note { text-align:center; font-size:11px; color:var(--gray); font-weight:600; display:flex; align-items:center; justify-content:center; gap:5px; }
  .pay-success-wrap { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:40px 20px; text-align:center; }
  .pay-success-circle { width:110px; height:110px; border-radius:50%; background:linear-gradient(135deg,var(--success),#34D399); display:flex; align-items:center; justify-content:center; font-size:50px; margin-bottom:20px; box-shadow:0 8px 30px rgba(16,185,129,0.4); animation:popIn 0.5s cubic-bezier(.34,1.56,.64,1); }
  @keyframes popIn { from{transform:scale(0);opacity:0} to{transform:scale(1);opacity:1} }
  .pay-success-wrap h2 { font-size:26px; font-weight:900; color:var(--dark); margin-bottom:8px; }
  .pay-success-wrap p { font-size:14px; color:var(--gray); margin-bottom:6px; }
  .pay-ref { background:var(--light); border-radius:var(--radius-sm); padding:12px 20px; margin:16px 0; font-size:13px; font-weight:700; color:var(--dark); }
  .pay-ref span { color:var(--primary); }
  .go-home-btn { background:var(--primary); color:white; border:none; padding:14px 32px; border-radius:var(--radius-sm); font-family:var(--font); font-size:15px; font-weight:800; cursor:pointer; margin-top:10px; }

  /* ── STATUS ── */
  .status-wrap { padding:24px 20px; flex:1; }
  .status-card { background:var(--white); border-radius:var(--radius); padding:24px; box-shadow:var(--shadow); text-align:center; margin-bottom:20px; }
  .status-icon { font-size:60px; margin-bottom:12px; }
  .status-label { font-size:13px; font-weight:700; color:var(--gray); letter-spacing:1px; text-transform:uppercase; }
  .status-value { font-size:24px; font-weight:900; color:var(--dark); margin:6px 0; }
  .order-id { font-size:12px; color:var(--gray); font-weight:600; }
  .progress-steps { display:flex; flex-direction:column; gap:0; margin-bottom:20px; }
  .step-row { display:flex; gap:14px; align-items:flex-start; }
  .step-line-wrap { display:flex; flex-direction:column; align-items:center; }
  .step-dot { width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:14px; flex-shrink:0; }
  .step-dot.done { background:var(--success); color:white; }
  .step-dot.current { background:var(--primary); color:white; animation:pulse 1.5s infinite; }
  .step-dot.pending { background:var(--light); color:var(--gray); }
  @keyframes pulse { 0%,100%{box-shadow:0 0 0 0 rgba(255,96,0,0.4)} 50%{box-shadow:0 0 0 8px rgba(255,96,0,0)} }
  .step-connector { width:2px; height:30px; background:#E5E7EB; }
  .step-connector.done { background:var(--success); }
  .step-info { padding:4px 0 24px; }
  .step-name { font-size:14px; font-weight:800; color:var(--dark); }
  .step-time { font-size:11px; color:var(--gray); font-weight:600; margin-top:2px; }
  .pay-from-status-btn { width:100%; background:linear-gradient(135deg,#10B981,#059669); color:white; border:none; padding:15px; border-radius:var(--radius-sm); font-family:var(--font); font-size:15px; font-weight:800; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px; box-shadow:0 6px 20px rgba(16,185,129,0.3); margin-top:16px; }

  /* ── ASSIST ── */
  .assist-wrap { padding:20px; display:flex; flex-direction:column; gap:14px; flex:1; }
  .assist-card { background:var(--white); border-radius:var(--radius-sm); padding:16px 18px; display:flex; align-items:center; gap:14px; box-shadow:var(--shadow); cursor:pointer; transition:transform 0.2s; }
  .assist-card:active { transform:scale(0.97); }
  .assist-icon { width:50px; height:50px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; }
  .assist-icon.orange { background:var(--primary-pale); }
  .assist-icon.green { background:#D1FAE5; }
  .assist-icon.blue { background:#DBEAFE; }
  .assist-icon.yellow { background:#FEF3C7; }
  .assist-info h3 { font-size:14px; font-weight:800; color:var(--dark); }
  .assist-info p { font-size:12px; color:var(--gray); margin-top:2px; }
  .assist-card .arr { margin-left:auto; color:var(--gray); font-size:14px; }
  .assist-sent { background:var(--primary-pale); border:2px solid var(--primary); }
  .assist-sent .assist-icon { background:var(--primary); }

  /* ── COMBOS ── */
  .combo-wrap { padding:16px 20px 100px; display:flex; flex-direction:column; gap:14px; }
  .combo-card { background:var(--white); border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow); cursor:pointer; transition:transform 0.2s; }
  .combo-card:active { transform:scale(0.98); }
  .combo-banner { padding:18px 20px; display:flex; justify-content:space-between; align-items:center; }
  .combo-banner-left h3 { font-size:16px; font-weight:900; color:white; }
  .combo-banner-left p { font-size:12px; color:rgba(255,255,255,0.85); margin-top:2px; }
  .combo-img { width:80px; height:80px; border-radius:12px; overflow:hidden; flex-shrink:0; box-shadow:0 4px 14px rgba(0,0,0,0.25); }
  .combo-img img { width:100%; height:100%; object-fit:cover; }
  .combo-items-row { padding:12px 16px; display:flex; gap:8px; flex-wrap:wrap; }
  .combo-item-tag { background:var(--primary-pale); color:var(--primary); font-size:11px; font-weight:700; padding:4px 10px; border-radius:20px; }
  .combo-bottom { padding:10px 16px 14px; display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--light); }
  .combo-price { font-size:20px; font-weight:900; color:var(--primary); }
  .combo-save { font-size:11px; color:var(--success); font-weight:700; }
  .combo-add-btn { background:var(--primary); color:white; border:none; padding:10px 20px; border-radius:12px; font-family:var(--font); font-size:13px; font-weight:800; cursor:pointer; }

  /* ── BOTTOM NAV ── */
  .bottom-nav {
    position:fixed; bottom:0; left:50%; transform:translateX(-50%);
    width:100%; max-width:430px; background:var(--white);
    padding:10px 20px 18px; display:flex; justify-content:space-around;
    box-shadow:0 -4px 20px rgba(0,0,0,0.08); z-index:100;
  }
  .nav-item { display:flex; flex-direction:column; align-items:center; gap:4px; cursor:pointer; padding:4px 14px; border:none; background:none; }
  .nav-item i { font-size:20px; color:var(--gray); transition:color 0.2s; }
  .nav-item span { font-size:10px; font-weight:700; color:var(--gray); }
  .nav-item.active i { color:var(--primary); }
  .nav-item.active span { color:var(--primary); }

  /* ── PROFILE ── */
  .profile-wrap { padding:24px 20px 100px; }
  .profile-hero { background:linear-gradient(135deg,var(--primary),var(--primary-light)); border-radius:var(--radius); padding:28px 24px; display:flex; gap:16px; align-items:center; margin-bottom:24px; box-shadow:0 8px 30px rgba(255,96,0,0.25); }
  .profile-avatar { width:68px; height:68px; border-radius:20px; background:rgba(255,255,255,0.25); display:flex; align-items:center; justify-content:center; font-size:32px; border:2px solid rgba(255,255,255,0.4); }
  .profile-info h2 { font-size:20px; font-weight:900; color:white; }
  .profile-info p { font-size:12px; color:rgba(255,255,255,0.8); margin-top:3px; }
  .table-tag { display:inline-block; background:rgba(255,255,255,0.25); color:white; font-size:11px; font-weight:700; padding:4px 12px; border-radius:20px; margin-top:8px; }
  .profile-section-title { font-size:12px; font-weight:700; color:var(--gray); text-transform:uppercase; letter-spacing:1px; margin-bottom:10px; }
  .profile-menu { display:flex; flex-direction:column; gap:2px; background:var(--white); border-radius:var(--radius-sm); overflow:hidden; box-shadow:var(--shadow); margin-bottom:20px; }
  .profile-menu-item { display:flex; align-items:center; gap:14px; padding:14px 18px; cursor:pointer; border:none; background:white; width:100%; text-align:left; border-bottom:1px solid var(--light); transition:background 0.15s; }
  .profile-menu-item:last-child { border-bottom:none; }
  .profile-menu-item:active { background:var(--light); }
  .profile-menu-icon { width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:16px; }
  .profile-menu-label { font-size:14px; font-weight:700; color:var(--dark); flex:1; }

  /* ── MISC ── */
  .empty-cart { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:40px; text-align:center; gap:14px; }
  .empty-cart .empty-emoji { font-size:72px; }
  .empty-cart h3 { font-size:18px; font-weight:800; color:var(--dark); }
  .empty-cart p { font-size:13px; color:var(--gray); }
  .go-menu-btn { background:var(--primary); color:white; border:none; padding:12px 28px; border-radius:var(--radius-sm); font-family:var(--font); font-size:14px; font-weight:800; cursor:pointer; margin-top:6px; }

  .no-items { text-align:center; padding:40px 20px; color:var(--gray); font-size:14px; font-weight:600; }
  .no-items .no-emoji { font-size:48px; display:block; margin-bottom:10px; }

  .toast { position:fixed; bottom:90px; left:50%; transform:translateX(-50%); background:var(--dark); color:white; padding:12px 24px; border-radius:50px; font-size:13px; font-weight:700; z-index:200; display:flex; align-items:center; gap:8px; box-shadow:0 8px 24px rgba(0,0,0,0.25); animation:toastIn 0.3s ease; white-space:nowrap; }
  @keyframes toastIn { from{opacity:0;transform:translateX(-50%) translateY(20px)} to{opacity:1;transform:translateX(-50%) translateY(0)} }

  .spinner { display:inline-block; width:20px; height:20px; border:3px solid rgba(255,255,255,0.3); border-top-color:white; border-radius:50%; animation:spin 0.7s linear infinite; }
  @keyframes spin { to{transform:rotate(360deg)} }
</style>
</head>
<body>

<!-- ============ HOME PAGE ============ -->
<div class="page active" id="page-home">
  <div class="topbar">
    <div class="topbar-left">
      <div class="greeting"><?= $greet ?></div>
      <div class="name">Table #<?= $tableNo ?></div>
    </div>
    <div class="topbar-right">
      <button class="icon-btn light" onclick="goPage('page-assist')">
        <i class="fas fa-bell"></i>
        <span class="badge" id="assist-badge" style="display:none">!</span>
      </button>
      <button class="icon-btn orange" onclick="goPage('page-cart')">
        <i class="fas fa-shopping-cart"></i>
        <span class="badge" id="nav-badge">0</span>
      </button>
    </div>
  </div>

  <div class="search-wrap">
    <div class="search-box">
      <i class="fas fa-search"></i>
      <input type="text" placeholder="Search for food..." id="search-input" oninput="filterFood()">
    </div>
  </div>

  <!-- Sliding Banner -->
  <div class="banner-slider-wrap">
    <div class="banner-slides" id="banner-slides">
      <div class="banner" style="background:linear-gradient(135deg,#FF6000 0%,#FF8C42 60%,#FFC107 100%)">
        <div class="banner-label">Today's Special</div>
        <h2>Delicious<br><span>Biryani</span> 🍚</h2>
        <div class="banner-sub">Fresh & Hot. Order Now!</div>
        <div class="banner-dots" id="banner-dots"></div>
        <div class="banner-img"><img src="https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=200&q=80" alt="Biryani" onerror="this.parentElement.textContent='🍚'"></div>
      </div>
      <div class="banner" style="background:linear-gradient(135deg,#10B981 0%,#059669 60%,#34D399 100%)">
        <div class="banner-label">Chef's Pick</div>
        <h2>Fresh<br><span>Seafood</span> 🦐</h2>
        <div class="banner-sub">Coastal Catch. Served Fresh!</div>
        <div class="banner-dots"></div>
        <div class="banner-img"><img src="https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=200&q=80" alt="Seafood" onerror="this.parentElement.textContent='🦐'"></div>
      </div>
      <div class="banner" style="background:linear-gradient(135deg,#8B5CF6 0%,#6D28D9 60%,#A78BFA 100%)">
        <div class="banner-label">Sweet Treat</div>
        <h2>Heavenly<br><span>Desserts</span> 🍮</h2>
        <div class="banner-sub">Satisfy your sweet cravings!</div>
        <div class="banner-dots"></div>
        <div class="banner-img"><img src="https://images.unsplash.com/photo-1551024506-0bccd828d307?w=200&q=80" alt="Desserts" onerror="this.parentElement.textContent='🍮'"></div>
      </div>
      <div class="banner" style="background:linear-gradient(135deg,#EF4444 0%,#DC2626 60%,#F87171 100%)">
        <div class="banner-label">Bestseller</div>
        <h2>Spicy<br><span>Chicken</span> 🍗</h2>
        <div class="banner-sub">Hot & Crispy. Must Try!</div>
        <div class="banner-dots"></div>
        <div class="banner-img"><img src="https://images.unsplash.com/photo-1598103442097-8b74394b95c3?w=200&q=80" alt="Chicken" onerror="this.parentElement.textContent='🍗'"></div>
      </div>
    </div>
  </div>

  <div class="sec-header"><div class="sec-title">Categories</div></div>
  <div class="categories-row" id="cat-row"></div>

  <div class="sec-header">
    <div class="sec-title" id="popular-title">Popular Items</div>
    <button class="see-all" onclick="filterCat('all')">See All</button>
  </div>
  <div class="popular-scroll" id="popular-scroll"></div>

  <div class="sec-header"><div class="sec-title" id="menu-section-title">All Menu</div></div>
  <div class="food-list" id="food-list"></div>
</div>

<!-- ============ CART PAGE ============ -->
<div class="page" id="page-cart">
  <div class="cart-header-bar">
    <button class="back-btn" onclick="goPage('page-home')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">My Cart</div>
    <div class="cart-count-badge" id="cart-count-badge">0 items</div>
  </div>
  <div id="cart-body"></div>
</div>

<!-- ============ PAYMENT PAGE ============ -->
<div class="page" id="page-payment">
  <div class="cart-header-bar">
    <button class="back-btn" onclick="goPage('page-cart')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">Payment</div>
    <div style="margin-left:auto;font-size:20px;">🔒</div>
  </div>
  <div id="payment-body"></div>
</div>

<!-- ============ STATUS PAGE ============ -->
<div class="page" id="page-status">
  <div class="cart-header-bar">
    <button class="back-btn" onclick="goPage('page-home')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">Order Status</div>
    <button onclick="pollStatus()" style="margin-left:auto;background:var(--primary-pale);color:var(--primary);border:none;border-radius:10px;padding:6px 12px;font-family:var(--font);font-size:12px;font-weight:700;cursor:pointer;">
      <i class="fas fa-sync"></i> Refresh
    </button>
  </div>
  <div class="status-wrap">
    <div class="status-card">
      <div class="status-icon" id="status-icon">⏳</div>
      <div class="status-label">Current Status</div>
      <div class="status-value" id="status-value">Pending</div>
      <div class="order-id" id="order-id-disp">Waiting for order...</div>
    </div>
    <div class="progress-steps" id="progress-steps"></div>
    <button class="pay-from-status-btn" id="pay-from-status-btn" onclick="goPayment()" style="display:none">
      <i class="fas fa-credit-card"></i> Pay Bill Now
    </button>
  </div>
</div>

<!-- ============ ASSIST PAGE ============ -->
<div class="page" id="page-assist">
  <div class="cart-header-bar">
    <button class="back-btn" onclick="goPage('page-home')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">Assistance</div>
  </div>
  <div class="assist-wrap">
    <div class="assist-card" id="assist-waiter" onclick="callAssist('Waiter',this)">
      <div class="assist-icon orange"><i class="fas fa-user-tie"></i></div>
      <div class="assist-info"><h3>Call Waiter</h3><p>Request a waiter at your table</p></div>
      <i class="fas fa-chevron-right arr"></i>
    </div>
    <div class="assist-card" id="assist-water" onclick="callAssist('Water',this)">
      <div class="assist-icon blue"><i class="fas fa-tint"></i></div>
      <div class="assist-info"><h3>Request Water</h3><p>Get fresh water for your table</p></div>
      <i class="fas fa-chevron-right arr"></i>
    </div>
    <div class="assist-card" id="assist-bill" onclick="callAssist('Bill',this)">
      <div class="assist-icon green"><i class="fas fa-file-invoice-dollar"></i></div>
      <div class="assist-info"><h3>Request Bill</h3><p>Get your bill ready to pay</p></div>
      <i class="fas fa-chevron-right arr"></i>
    </div>
    <div class="assist-card" id="assist-cutlery" onclick="callAssist('Cutlery',this)">
      <div class="assist-icon yellow"><i class="fas fa-utensils"></i></div>
      <div class="assist-info"><h3>Request Cutlery</h3><p>Need extra cutlery or napkins?</p></div>
      <i class="fas fa-chevron-right arr"></i>
    </div>
    <div class="assist-card" onclick="goPage('page-combo')">
      <div class="assist-icon orange"><i class="fas fa-bolt"></i></div>
      <div class="assist-info"><h3>Fast Combo Orders</h3><p>Quick preset combo meals</p></div>
      <i class="fas fa-chevron-right arr"></i>
    </div>
  </div>
</div>

<!-- ============ COMBO PAGE ============ -->
<div class="page" id="page-combo">
  <div class="cart-header-bar">
    <button class="back-btn" onclick="goPage('page-assist')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">Fast Combos</div>
  </div>
  <div class="combo-wrap" id="combo-list"></div>
</div>

<!-- ============ PROFILE PAGE ============ -->
<div class="page" id="page-profile">
  <div class="topbar">
    <div class="topbar-left"><div class="name">Profile</div></div>
  </div>
  <div class="profile-wrap">
    <div class="profile-hero">
      <div class="profile-avatar">👤</div>
      <div class="profile-info">
        <h2>Guest User</h2>
        <p>Dine-in Customer</p>
        <div class="table-tag"><i class="fas fa-chair"></i> Table <?= $tableNo ?></div>
      </div>
    </div>
    <div class="profile-section-title">Quick Actions</div>
    <div class="profile-menu">
      <button class="profile-menu-item" onclick="goPage('page-status')">
        <div class="profile-menu-icon" style="background:#FFF0E8">📦</div>
        <div class="profile-menu-label">My Orders</div>
        <i class="fas fa-chevron-right" style="color:var(--gray);font-size:12px"></i>
      </button>
      <button class="profile-menu-item" onclick="goPayment()">
        <div class="profile-menu-icon" style="background:#D1FAE5">💳</div>
        <div class="profile-menu-label">Pay Bill</div>
        <i class="fas fa-chevron-right" style="color:var(--gray);font-size:12px"></i>
      </button>
      <button class="profile-menu-item" onclick="goPage('page-assist')">
        <div class="profile-menu-icon" style="background:#DBEAFE">🔔</div>
        <div class="profile-menu-label">Request Assistance</div>
        <i class="fas fa-chevron-right" style="color:var(--gray);font-size:12px"></i>
      </button>
      <button class="profile-menu-item" onclick="goPage('page-combo')">
        <div class="profile-menu-icon" style="background:#FEF3C7">⚡</div>
        <div class="profile-menu-label">Fast Combos</div>
        <i class="fas fa-chevron-right" style="color:var(--gray);font-size:12px"></i>
      </button>
    </div>
    <div class="profile-section-title">Info</div>
    <div class="profile-menu">
      <div class="profile-menu-item">
        <div class="profile-menu-icon" style="background:#FEF3C7;padding:0;overflow:hidden"><img src="logo.png" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;"></div>
        <div class="profile-menu-label">Restaurant</div>
        <span style="color:var(--gray);font-size:12px;font-weight:600">Recursive Restaurant</span>
      </div>
      <div class="profile-menu-item">
        <div class="profile-menu-icon" style="background:#F3E8FF">📶</div>
        <div class="profile-menu-label">Table Number</div>
        <span style="color:var(--primary);font-size:14px;font-weight:800">#<?= $tableNo ?></span>
      </div>
    </div>
  </div>
</div>

<!-- ============ BOTTOM NAV ============ -->
<div class="bottom-nav" id="main-nav">
  <button class="nav-item active" onclick="navTo('page-home',this)">
    <i class="fas fa-home"></i><span>Home</span>
  </button>
  <button class="nav-item" onclick="navTo('page-cart',this)">
    <i class="fas fa-shopping-cart"></i><span>Cart</span>
  </button>
  <button class="nav-item" onclick="navTo('page-status',this)">
    <i class="fas fa-receipt"></i><span>Orders</span>
  </button>
  <button class="nav-item" onclick="navTo('page-assist',this)">
    <i class="fas fa-bell"></i><span>Assist</span>
  </button>
  <button class="nav-item" onclick="navTo('page-profile',this)">
    <i class="fas fa-user"></i><span>Profile</span>
  </button>
</div>

<script>
const TABLE_NO = <?= $tableNo ?>;

// ── DB DATA FROM PHP ──
const menuData = <?php
// ── BUG FIX: Map ALL fields including is_popular, prep_time, is_fast ──
$mapped = [];
foreach($menuItems as $item) {
  $get = function($keys, $default='') use ($item) {
    foreach((array)$keys as $k) {
      if(isset($item[$k]) && $item[$k] !== '') return $item[$k];
    }
    return $default;
  };
  $cat = $get(['category','cat','type'], 'Starters');
  $mapped[] = [
    'id'       => (int)$get(['id'], 0),
    'name'     => $get(['name','item_name','food_name']),
    'desc'     => $get(['description','desc','details']),
    'price'    => (float)$get(['price','cost','amount'], 0),
    'cat'      => $cat,
    'image'    => $get(['image_url','image','photo','img']),
    'badge'    => $get(['badge','tag','label']),
    'rating'   => (float)$get(['rating'], 4.5),
    // ── FIX: Use correct DB column name is_popular ──
    'popular'  => (bool)(int)$get(['is_popular','popular','featured'], 0),
    // ── FIX: Use correct DB column name is_veg ──
    'is_veg'   => (bool)(int)$get(['is_veg','veg','vegetarian'], 1),
    // ── FIX: Map prep_time and is_fast which were missing ──
    'prep_time'=> (int)$get(['prep_time','preptime'], 0),
    'is_fast'  => (bool)(int)$get(['is_fast','fast'], 0),
  ];
}
echo json_encode($mapped, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>;

// ── FIX: Added Starters + all categories that exist in DB ──
const catConfig = {
  'Starters'    : { emoji:'🍢', img:'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=120&q=75', color:'#FF6000' },
  'Main Course' : { emoji:'🍛', img:'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=120&q=75', color:'#F59E0B' },
  'Biryani'     : { emoji:'🍚', img:'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=120&q=75', color:'#EF4444' },
  'Seafood'     : { emoji:'🦐', img:'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=120&q=75', color:'#3B82F6' },
  'Fast Food'   : { emoji:'🍔', img:'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=120&q=75', color:'#8B5CF6' },
  'Desserts'    : { emoji:'🍮', img:'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=120&q=75', color:'#EC4899' },
  'Beverages'   : { emoji:'🥤', img:'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=120&q=75', color:'#10B981' },
  'Rice'        : { emoji:'🍚', img:'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=120&q=75', color:'#F59E0B' },
  'Curry'       : { emoji:'🍛', img:'https://images.unsplash.com/photo-1547592180-85f173990554?w=120&q=75', color:'#EF4444' },
  'Chicken'     : { emoji:'🍗', img:'https://images.unsplash.com/photo-1598103442097-8b74394b95c3?w=120&q=75', color:'#DC2626' },
  'Salads'      : { emoji:'🥗', img:'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=120&q=75', color:'#10B981' },
};

// ── FALLBACK IMAGE MAP ──
const foodImages = {
  'Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Masala Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Ghee Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Onion Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Plain Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Uttapam':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Appam':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Parotta':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Idli':'https://images.unsplash.com/photo-1630383249896-424e482df921?w=400&q=80',
  'Idly':'https://images.unsplash.com/photo-1630383249896-424e482df921?w=400&q=80',
  'Medu Vada':'https://images.unsplash.com/photo-1630383249896-424e482df921?w=400&q=80',
  'Vada':'https://images.unsplash.com/photo-1630383249896-424e482df921?w=400&q=80',
  'Puttu':'https://images.unsplash.com/photo-1630383249896-424e482df921?w=400&q=80',
  'Pongal':'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=400&q=80',
  'Ven Pongal':'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=400&q=80',
  'Upma':'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=400&q=80',
  'Gobi Manchurian':'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=400&q=80',
  'Poori':'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=400&q=80',
  'Puri':'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=400&q=80',
  'Samosa':'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=400&q=80',
  'Halwa':'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=400&q=80',
  'Chapati':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Chapathi':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Naan':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Garlic Naan':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Roti':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Sambar':'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80',
  'Rasam':'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80',
  'Dal Makhani':'https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=400&q=80',
  'Palak Paneer':'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400&q=80',
  'Paneer Tikka':'https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?w=400&q=80',
  'Paneer Butter Masala':'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?w=400&q=80',
  'Butter Chicken':'https://images.unsplash.com/photo-1588166524941-3bf61a9c41db?w=400&q=80',
  'Chicken Curry':'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=400&q=80',
  'Mutton Curry':'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=400&q=80',
  'Egg Curry':'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=400&q=80',
  'Chicken 65':'https://images.unsplash.com/photo-1598103442097-8b74394b95c3?w=400&q=80',
  'Chilli Chicken':'https://images.unsplash.com/photo-1598103442097-8b74394b95c3?w=400&q=80',
  'Egg Bhurji':'https://images.unsplash.com/photo-1598103442097-8b74394b95c3?w=400&q=80',
  'Chicken Biryani':'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80',
  'Mutton Biryani':'https://images.unsplash.com/photo-1589302168068-964664d93dc0?w=400&q=80',
  'Veg Biryani':'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?w=400&q=80',
  'Egg Biryani':'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80',
  'Prawn Biryani':'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80',
  'Fish Biryani':'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80',
  'Chicken Fried Rice':'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80',
  'Fried Rice':'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=400&q=80',
  'Curd Rice':'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=400&q=80',
  'Lemon Rice':'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=400&q=80',
  'Jeera Rice':'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=400&q=80',
  'Tomato Rice':'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=400&q=80',
  'Prawn Masala':'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',
  'Prawn Fry':'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',
  'Prawn Pepper Fry':'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',
  'Crab Masala':'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',
  'Squid Fry':'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',
  'Lobster Masala':'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',
  'Fish Fry':'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=400&q=80',
  'Fish Curry':'https://images.unsplash.com/photo-1625398407796-82650a8c135f?w=400&q=80',
  'Veg Burger':'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80',
  'Chicken Burger':'https://images.unsplash.com/photo-1561758033-d89a9ad46330?w=400&q=80',
  'Chicken Sandwich':'https://images.unsplash.com/photo-1561758033-d89a9ad46330?w=400&q=80',
  'French Fries':'https://images.unsplash.com/photo-1576107232684-1279f390859f?w=400&q=80',
  'Pizza':'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=80',
  'Hakka Noodles':'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400&q=80',
  'Chicken Noodles':'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400&q=80',
  'Gulab Jamun':'https://images.unsplash.com/photo-1666471198527-c07f15be5050?w=400&q=80',
  'Ice Cream':'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=400&q=80',
  'Brownie':'https://images.unsplash.com/photo-1607920592519-bab2a80efd5a?w=400&q=80',
  'Kheer':'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?w=400&q=80',
  'Payasam':'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?w=400&q=80',
  'Filter Coffee':'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80',
  'Coffee':'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80',
  'Tea':'https://images.unsplash.com/photo-1561336313-0bd5e0b27ec8?w=400&q=80',
  'Mango Lassi':'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400&q=80',
  'Buttermilk':'https://images.unsplash.com/photo-1571066811602-716837d681de?w=400&q=80',
  'Tender Coconut':'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&q=80',
};

function getImage(item) {
  // ── FIX: Name-based map FIRST (correct images), DB URL only as last resort ──
  if (foodImages[item.name]) return foodImages[item.name];
  // Partial name match
  for (const key of Object.keys(foodImages)) {
    if (item.name.toLowerCase().includes(key.toLowerCase())) return foodImages[key];
  }
  // DB image URL — only use if it's NOT a generic Unsplash URL that might be wrong
  if (item.image && (item.image.startsWith('http://') || item.image.startsWith('https://'))) return item.image;
  // Category fallback
  const cfg = catConfig[item.cat];
  if (cfg && cfg.img) return cfg.img;
  return 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&q=80';
}

// ── STATE ──
let cart = {};
let currentFilter = 'all';
let currentOrderId = null;
let statusTimer = null;
let sentAssist = new Set();
let bannerIdx = 0;
let bannerTimer = null;
let selectedPayMethod = 'upi';
let selectedTip = 0;
let pendingPayTotal = 0;

const allData = menuData.length > 0 ? menuData : getDemoMenu();

// ── INIT ──
window.onload = () => {
  renderCategories();
  renderPopular(allData);
  renderList(allData);
  renderCombos();
  checkOrderStatus();
  initBannerSlider();
};

// ── BANNER ──
function initBannerSlider() {
  const slides = document.getElementById('banner-slides');
  const count = slides.children.length;
  const dotsContainer = slides.children[0].querySelector('.banner-dots');
  for (let i = 0; i < count; i++) {
    const d = document.createElement('div');
    d.className = 'dot' + (i===0?' active':'');
    d.onclick = () => goSlide(i);
    dotsContainer.appendChild(d);
  }
  bannerTimer = setInterval(() => goSlide((bannerIdx + 1) % count), 4000);
}
function goSlide(idx) {
  bannerIdx = idx;
  document.getElementById('banner-slides').style.transform = `translateX(-${idx * 100}%)`;
  const dots = document.querySelectorAll('#banner-slides .banner-dots:first-of-type .dot');
  dots.forEach((d, i) => d.classList.toggle('active', i === idx));
}

// ── RENDER CATEGORIES ──
// ── FIX: Include categories from actual DB data, not just catConfig ──
function renderCategories() {
  // Get unique categories from actual data
  const dataCats = [...new Set(allData.map(f => f.cat))];
  const cats = ['all', ...dataCats];

  const row = document.getElementById('cat-row');
  row.innerHTML = cats.map(cat => {
    const isAll = cat === 'all';
    const cfg = catConfig[cat] || { emoji:'🍽️', img:'', color:'#FF6000' };
    const count = isAll ? allData.length : allData.filter(f => f.cat === cat).length;
    if (!isAll && count === 0) return '';
    return `
    <div class="cat-chip ${isAll?'active':''}" onclick="filterCat('${cat}', this)" id="chip-${cat.replace(/\s/g,'_')}">
      <div class="cat-icon">
        ${isAll
          ? '🍽️'
          : cfg.img
            ? `<img src="${cfg.img}" alt="${cat}" onerror="this.parentElement.innerHTML='${cfg.emoji}'">`
            : cfg.emoji
        }
      </div>
      <div class="cat-name">${isAll ? 'All' : cat}</div>
      <div class="cat-count">${count}</div>
    </div>`;
  }).join('');
}

// ── RENDER POPULAR ──
function renderPopular(data) {
  const pop = data.filter(f => f.popular);
  const el = document.getElementById('popular-scroll');
  if (pop.length === 0) { el.innerHTML = ''; return; }
  el.innerHTML = pop.map(f => {
    const img = getImage(f);
    const badgeCls = getBadgeCls(f.badge);
    return `
    <div class="food-card" onclick="addToCart(${f.id})">
      <div class="food-card-img">
        <img src="${img}" alt="${f.name}" loading="lazy" onerror="this.parentElement.innerHTML='<span style=font-size:54px>🍽️</span>'">
        ${f.badge ? `<div class="food-badge ${badgeCls}">${f.badge}</div>` : ''}
      </div>
      <div class="food-card-body">
        ${vegDot(f)}
        <div class="food-name">${f.name}${f.is_fast ? '<span class="fast-tag">⚡ Fast</span>' : ''}</div>
        <div class="food-desc">${f.desc || ''}</div>
        <div class="food-bottom">
          <div class="food-price">₹${f.price}</div>
          <button class="add-btn" onclick="event.stopPropagation();addToCart(${f.id})">+</button>
        </div>
      </div>
    </div>`;
  }).join('');
}

function getBadgeCls(badge) {
  if(!badge) return '';
  const b = badge.toLowerCase();
  if(b==='hot') return 'hot';
  if(b.includes('chef')) return 'chef';
  if(b==='special') return 'special';
  if(b==='premium') return 'premium';
  return '';
}

// ── RENDER LIST (grouped by category) ──
function renderList(data) {
  const el = document.getElementById('food-list');
  if (!data || data.length === 0) {
    el.innerHTML = `<div class="no-items"><span class="no-emoji">🔍</span>No items found</div>`;
    return;
  }

  if (currentFilter !== 'all') {
    el.innerHTML = data.map(f => foodListCard(f)).join('');
    return;
  }

  // Group by category from actual data order
  const groups = {};
  data.forEach(f => {
    if (!groups[f.cat]) groups[f.cat] = [];
    groups[f.cat].push(f);
  });

  const catOrder = ['Starters','Main Course','Biryani','Seafood','Fast Food','Desserts','Beverages','Rice','Curry','Chicken','Salads'];
  const orderedCats = [...catOrder.filter(c => groups[c]), ...Object.keys(groups).filter(c => !catOrder.includes(c))];

  el.innerHTML = orderedCats.map(cat => {
    const items = groups[cat];
    const cfg = catConfig[cat] || { emoji:'🍽️', img:'', color:'#FF6000' };
    return `
      <div class="cat-section-header">
        <div class="cat-section-icon">
          ${cfg.img ? `<img src="${cfg.img}" alt="${cat}" onerror="this.innerHTML='${cfg.emoji}'">` : cfg.emoji}
        </div>
        <div class="cat-section-title">${cfg.emoji} ${cat}</div>
        <div class="cat-section-count">${items.length} items</div>
      </div>
      ${items.map(f => foodListCard(f)).join('')}
    `;
  }).join('');
}

function foodListCard(f) {
  const qty = cart[f.id] || 0;
  const img = getImage(f);
  const badgeCls = getBadgeCls(f.badge);
  const badgeColor = badgeCls==='hot'?'#ef4444':badgeCls==='chef'?'#8B5CF6':badgeCls==='special'?'#F59E0B':badgeCls==='premium'?'#1E293B':'#10B981';
  return `
  <div class="food-list-card">
    <div class="food-list-img">
      <img src="${img}" alt="${f.name}" loading="lazy" onerror="this.parentElement.innerHTML='<span style=font-size:38px>🍽️</span>'">
    </div>
    <div class="food-list-info">
      <div>
        ${vegDot(f)}
        <div class="food-list-name">
          ${f.name}
          ${f.is_fast ? '<span class="fast-tag">⚡ Fast</span>' : ''}
          ${f.badge ? `<span style="font-size:9px;background:${badgeColor};color:white;padding:2px 6px;border-radius:5px;font-weight:800;margin-left:3px">${f.badge}</span>` : ''}
        </div>
        <div class="food-list-desc">${f.desc || ''}</div>
      </div>
      <div class="food-list-bottom">
        <div>
          <div style="font-size:15px;font-weight:900;color:var(--primary)">₹${f.price}</div>
          <div style="display:flex;gap:8px;align-items:center">
            <div class="rating"><i class="fas fa-star"></i> ${f.rating}</div>
            ${f.prep_time > 0 ? `<div class="prep-time">⏱ ${f.prep_time} min</div>` : ''}
          </div>
        </div>
        <div class="qty-ctrl">
          ${qty > 0 ? `<button class="qty-btn minus" onclick="changeQty(${f.id},-1)">−</button><div class="qty-num" id="qty-${f.id}">${qty}</div>` : ''}
          <button class="qty-btn plus" onclick="addToCart(${f.id})">+</button>
        </div>
      </div>
    </div>
  </div>`;
}

// ── FILTER ──
function filterCat(cat, el) {
  currentFilter = cat;
  document.querySelectorAll('.cat-chip').forEach(c => c.classList.remove('active'));
  if (el) el.classList.add('active');
  else {
    const chip = document.getElementById('chip-' + cat.replace(/\s/g,'_')) || document.querySelector('.cat-chip');
    if (chip) chip.classList.add('active');
  }
  const base = cat === 'all' ? allData : allData.filter(f => f.cat === cat);
  const q = document.getElementById('search-input').value.toLowerCase();
  const filtered = base.filter(f => f.name.toLowerCase().includes(q) || (f.desc||'').toLowerCase().includes(q));

  document.getElementById('menu-section-title').textContent = cat === 'all' ? 'All Menu' : cat;
  document.getElementById('popular-title').textContent = cat === 'all' ? 'Popular Items' : `Popular ${cat}`;

  renderPopular(base);
  renderList(filtered);
}

function filterFood() {
  const q = document.getElementById('search-input').value.toLowerCase();
  const base = currentFilter === 'all' ? allData : allData.filter(f => f.cat === currentFilter);
  renderList(base.filter(f => f.name.toLowerCase().includes(q) || (f.desc||'').toLowerCase().includes(q)));
}

// ── VEG DOT ──
function vegDot(item) {
  if (item.is_veg) return `<div class="type-label veg"><span class="veg-dot"></span>Veg</div>`;
  return `<div class="type-label nonveg"><span class="nonveg-dot"></span>Non-Veg</div>`;
}

// ── CART OPS ──
function addToCart(id) {
  cart[id] = (cart[id] || 0) + 1;
  updateBadge();
  showToast('✅ Added to cart!');
  renderList(currentFilter === 'all' ? allData : allData.filter(f => f.cat === currentFilter));
}
function changeQty(id, delta) {
  cart[id] = Math.max(0, (cart[id] || 0) + delta);
  if (cart[id] === 0) delete cart[id];
  updateBadge();
  renderList(currentFilter === 'all' ? allData : allData.filter(f => f.cat === currentFilter));
}
function updateBadge() {
  const total = Object.values(cart).reduce((a, b) => a + b, 0);
  document.getElementById('nav-badge').textContent = total;
  document.getElementById('cart-count-badge').textContent = total + ' item' + (total !== 1 ? 's' : '');
}

// ── CART RENDER ──
function renderCart() {
  const keys = Object.keys(cart).map(Number);
  const body = document.getElementById('cart-body');
  if (keys.length === 0) {
    body.innerHTML = `
      <div class="empty-cart">
        <div class="empty-emoji">🛒</div>
        <h3>Your cart is empty</h3>
        <p>Add some delicious food from our menu!</p>
        <button class="go-menu-btn" onclick="goPage('page-home')">Browse Menu</button>
      </div>`;
    return;
  }
  const items = keys.map(id => ({ ...allData.find(f => f.id === id), qty: cart[id] }));
  const subtotal = items.reduce((s, i) => s + i.price * i.qty, 0);
  const tax = Math.round(subtotal * 0.05);
  const serviceCharge = 30;
  const total = subtotal + tax + serviceCharge;

  body.innerHTML = `
    <div class="cart-items-list">
      ${items.map(i => {
        const img = getImage(i);
        return `
        <div class="cart-item">
          <div class="cart-item-img">
            <img src="${img}" alt="${i.name}" loading="lazy" onerror="this.parentElement.innerHTML='<span style=font-size:30px>🍽️</span>'">
          </div>
          <div class="cart-item-info">
            <div class="cart-item-name">${i.name}</div>
            <div class="cart-item-price">₹${i.price} × ${i.qty} = ₹${i.price * i.qty}</div>
          </div>
          <div class="cart-item-right">
            <button class="remove-btn" onclick="removeItem(${i.id})"><i class="fas fa-trash"></i></button>
            <div class="qty-ctrl">
              <button class="qty-btn minus" onclick="cartChange(${i.id},-1)">−</button>
              <div class="qty-num">${i.qty}</div>
              <button class="qty-btn plus" onclick="cartChange(${i.id},1)">+</button>
            </div>
          </div>
        </div>`;
      }).join('')}
    </div>
    <div class="summary-card">
      <div class="summary-row"><span>Subtotal</span><span>₹${subtotal}</span></div>
      <div class="summary-row"><span>Tax (5%)</span><span>₹${tax}</span></div>
      <div class="summary-row"><span>Service Charge</span><span>₹${serviceCharge}</span></div>
      <div class="summary-row total"><span>Total</span><span>₹${total}</span></div>
    </div>
    <div class="instr-wrap">
      <textarea rows="2" placeholder="Special instructions (optional)..." id="special-instr"></textarea>
    </div>
    <button class="place-order-btn" id="place-btn" onclick="placeOrder(${total})">
      <i class="fas fa-check-circle"></i> Place Order · ₹${total}
    </button>
    <button class="place-order-btn" style="background:linear-gradient(135deg,#10B981,#059669);box-shadow:0 8px 24px rgba(16,185,129,0.3);margin-top:-8px;" onclick="goToDirectPay(${total})">
      <i class="fas fa-credit-card"></i> Pay Now · ₹${total}
    </button>
    <div style="height:80px"></div>`;
}

function removeItem(id) { delete cart[id]; updateBadge(); renderCart(); }
function cartChange(id, delta) {
  cart[id] = Math.max(1, (cart[id] || 1) + delta);
  updateBadge(); renderCart();
}
function goToDirectPay(total) {
  pendingPayTotal = total;
  renderPaymentPage(total);
  goPage('page-payment');
}

// ── NAVIGATION ──
function goPage(id) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  if (id === 'page-cart')   renderCart();
  if (id === 'page-status') { renderStatus(); startStatusPolling(); }
  else stopStatusPolling();
  window.scrollTo(0,0);
}
function navTo(id, btn) {
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  btn.classList.add('active');
  goPage(id);
}
function goPayment() {
  const keys = Object.keys(cart).map(Number);
  let total = 0;
  if (keys.length > 0) {
    const items = keys.map(id => ({ ...allData.find(f => f.id === id), qty: cart[id] }));
    const subtotal = items.reduce((s, i) => s + i.price * i.qty, 0);
    total = subtotal + Math.round(subtotal * 0.05) + 30;
  } else {
    total = parseInt(localStorage.getItem('mk_order_total') || '0');
  }
  pendingPayTotal = total;
  renderPaymentPage(total);
  goPage('page-payment');
}

// ── PLACE ORDER ──
async function placeOrder(total) {
  const keys = Object.keys(cart).map(Number);
  if (keys.length === 0) return;
  const btn = document.getElementById('place-btn');
  btn.disabled = true;
  btn.innerHTML = '<div class="spinner"></div> Placing Order...';
  const itemNames = keys.map(id => {
    const item = allData.find(f => f.id === id);
    return item ? `${item.name} x${cart[id]}` : '';
  }).filter(Boolean).join(', ');
  const instructions = document.getElementById('special-instr')?.value || '';
  const fd = new FormData();
  fd.append('table_no', TABLE_NO);
  fd.append('items', itemNames);
  fd.append('total_price', total);
  fd.append('instructions', instructions);
  keys.forEach(id => { fd.append('item_ids[]', id); fd.append('item_qtys[]', cart[id]); });
  try {
    const res = await fetch('place_order.php', { method: 'POST', body: fd });
    const json = await res.json();
    if (json.success) {
      currentOrderId = json.order_id;
      localStorage.setItem('mk_order_id', currentOrderId);
      localStorage.setItem('mk_table', TABLE_NO);
      localStorage.setItem('mk_order_total', total);
      cart = {}; updateBadge();
      showToast('🎉 Order placed! #' + currentOrderId);
      setTimeout(() => goPage('page-status'), 700);
    } else {
      showToast('❌ ' + (json.message || 'Order failed. Try again.'));
      btn.disabled = false;
      btn.innerHTML = '<i class="fas fa-check-circle"></i> Place Order · ₹' + total;
    }
  } catch (e) {
    currentOrderId = 'DEMO' + Math.floor(Math.random() * 9000 + 1000);
    localStorage.setItem('mk_order_id', currentOrderId);
    localStorage.setItem('mk_order_total', total);
    cart = {}; updateBadge();
    showToast('🎉 Order placed! #' + currentOrderId);
    setTimeout(() => goPage('page-status'), 700);
  }
}

// ── PAYMENT ──
function renderPaymentPage(total) {
  selectedPayMethod = 'upi'; selectedTip = 0;
  const tips = [0, 20, 50, 100];
  document.getElementById('payment-body').innerHTML = `
    <div id="payment-main-view">
      <div class="payment-wrap">
        <div class="payment-total-card">
          <div class="payment-total-label">Amount to Pay</div>
          <div class="payment-total-amt" id="pay-amt-display">₹${total}</div>
          <div class="payment-total-sub">Table #${TABLE_NO} · Recursive Restaurant</div>
        </div>
        <div class="payment-section-title">Add a Tip 💝</div>
        <div class="tips-row">
          ${tips.map(t => `<button class="tip-btn${t===0?' selected':''}" onclick="selectTip(${t},this,${total})">${t===0?'No Tip':'₹'+t}</button>`).join('')}
        </div>
        <div class="payment-section-title">Choose Payment Method</div>
        <div class="payment-methods">
          <div class="pay-method selected" id="pm-upi" onclick="selectPayMethod('upi')">
            <div class="pay-method-icon" style="background:#E8F5E9"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo-vector.svg/200px-UPI-Logo-vector.svg.png" style="width:38px;height:auto" onerror="this.parentElement.innerHTML='💳'" alt="UPI"></div>
            <div class="pay-method-info"><h4>UPI Payment</h4><p>GPay, PhonePe, Paytm, BHIM</p></div>
            <div class="radio-dot"></div>
          </div>
          <div class="pay-method" id="pm-card" onclick="selectPayMethod('card')">
            <div class="pay-method-icon" style="background:#EDE7F6"><i class="fas fa-credit-card" style="color:#7B1FA2;font-size:22px"></i></div>
            <div class="pay-method-info"><h4>Debit / Credit Card</h4><p>Visa, Mastercard, RuPay</p></div>
            <div class="radio-dot"></div>
          </div>
          <div class="pay-method" id="pm-cash" onclick="selectPayMethod('cash')">
            <div class="pay-method-icon" style="background:#E8F5E9"><i class="fas fa-money-bill-wave" style="color:#2E7D32;font-size:22px"></i></div>
            <div class="pay-method-info"><h4>Pay at Counter</h4><p>Cash / POS at billing desk</p></div>
            <div class="radio-dot"></div>
          </div>
          <div class="pay-method" id="pm-wallet" onclick="selectPayMethod('wallet')">
            <div class="pay-method-icon" style="background:#FFF8E1"><i class="fas fa-wallet" style="color:#F57F17;font-size:22px"></i></div>
            <div class="pay-method-info"><h4>Digital Wallet</h4><p>Paytm Wallet, Amazon Pay</p></div>
            <div class="radio-dot"></div>
          </div>
        </div>
        <div class="upi-input-wrap show" id="upi-wrap">
          <label>Enter UPI ID</label>
          <input type="text" id="upi-id" placeholder="yourname@upi" autocomplete="off">
          <div style="font-size:12px;color:var(--gray);margin-top:6px;font-weight:600;">Or pay with</div>
          <div class="upi-apps">
            <div class="upi-app" onclick="showToast('Opening GPay...')"><div class="upi-app-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f2/Google_Pay_Logo.svg/200px-Google_Pay_Logo.svg.png" alt="GPay" onerror="this.parentElement.textContent='G'"></div><span>GPay</span></div>
            <div class="upi-app" onclick="showToast('Opening PhonePe...')"><div class="upi-app-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/71/PhonePe_Logo.png/200px-PhonePe_Logo.png" alt="PhonePe" onerror="this.parentElement.textContent='P'"></div><span>PhonePe</span></div>
            <div class="upi-app" onclick="showToast('Opening Paytm...')"><div class="upi-app-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Paytm_Logo_%28standalone%29.svg/200px-Paytm_Logo_%28standalone%29.svg.png" alt="Paytm" onerror="this.parentElement.textContent='P'"></div><span>Paytm</span></div>
            <div class="upi-app" onclick="showToast('Opening BHIM...')"><div class="upi-app-icon" style="background:#1A237E;display:flex;align-items:center;justify-content:center;border-radius:14px;"><span style="color:white;font-size:14px;font-weight:800;">B</span></div><span>BHIM</span></div>
          </div>
        </div>
        <div class="card-input-wrap" id="card-wrap">
          <label>Card Number</label>
          <input type="text" id="card-num" placeholder="1234 5678 9012 3456" maxlength="19" oninput="formatCard(this)">
          <label>Cardholder Name</label>
          <input type="text" id="card-name" placeholder="Name on card">
          <div class="card-row">
            <div style="flex:1"><label>Expiry</label><input type="text" id="card-exp" placeholder="MM/YY" maxlength="5" oninput="formatExpiry(this)"></div>
            <div style="flex:1"><label>CVV</label><input type="password" id="card-cvv" placeholder="•••" maxlength="3"></div>
          </div>
        </div>
        <button class="pay-now-btn" id="pay-now-btn" onclick="processPayment()">
          <i class="fas fa-lock"></i> Pay Securely · <span id="pay-btn-amt">₹${total}</span>
        </button>
        <div class="secure-note"><i class="fas fa-shield-alt" style="color:var(--success)"></i> 100% Secure & Encrypted</div>
        <div style="height:80px"></div>
      </div>
    </div>`;
}

function selectPayMethod(m) {
  selectedPayMethod = m;
  ['upi','card','cash','wallet'].forEach(x => document.getElementById('pm-'+x)?.classList.toggle('selected', x===m));
  document.getElementById('upi-wrap')?.classList.toggle('show', m==='upi');
  document.getElementById('card-wrap')?.classList.toggle('show', m==='card');
}
function selectTip(amount, btn, base) {
  selectedTip = amount;
  document.querySelectorAll('.tip-btn').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');
  const t = base + amount;
  document.getElementById('pay-amt-display').textContent = '₹'+t;
  document.getElementById('pay-btn-amt').textContent = '₹'+t;
}
function formatCard(i) { let v=i.value.replace(/\D/g,'').substring(0,16); i.value=v.replace(/(.{4})/g,'$1 ').trim(); }
function formatExpiry(i) { let v=i.value.replace(/\D/g,'').substring(0,4); if(v.length>=2) v=v.substring(0,2)+'/'+v.substring(2); i.value=v; }

async function processPayment() {
  const btn = document.getElementById('pay-now-btn');
  btn.disabled = true; btn.innerHTML = '<div class="spinner"></div> Processing...';
  if (selectedPayMethod === 'cash') { setTimeout(() => showPaySuccess('CASH', pendingPayTotal+selectedTip), 1000); return; }
  if (selectedPayMethod === 'upi') {
    const upiId = document.getElementById('upi-id')?.value?.trim();
    if (!upiId) { showToast('⚠️ Please enter UPI ID'); btn.disabled=false; btn.innerHTML='<i class="fas fa-lock"></i> Pay Securely · ₹'+(pendingPayTotal+selectedTip); return; }
  }
  if (selectedPayMethod === 'card') {
    const num=document.getElementById('card-num')?.value?.replace(/\s/g,'');
    const name=document.getElementById('card-name')?.value?.trim();
    const exp=document.getElementById('card-exp')?.value?.trim();
    const cvv=document.getElementById('card-cvv')?.value?.trim();
    if (!num||num.length<16||!name||!exp||!cvv||cvv.length<3) { showToast('⚠️ Please fill all card details'); btn.disabled=false; btn.innerHTML='<i class="fas fa-lock"></i> Pay Securely · ₹'+(pendingPayTotal+selectedTip); return; }
  }
  try {
    const fd=new FormData(); fd.append('table_no',TABLE_NO); fd.append('amount',pendingPayTotal+selectedTip); fd.append('method',selectedPayMethod); fd.append('order_id',currentOrderId||''); fd.append('tip',selectedTip);
    const res=await fetch('process_payment.php',{method:'POST',body:fd});
    const json=await res.json();
    showPaySuccess(json.ref||'REF'+Date.now(), pendingPayTotal+selectedTip);
  } catch(e) { setTimeout(()=>showPaySuccess('REF'+Math.floor(Math.random()*900000+100000),pendingPayTotal+selectedTip),1800); }
}

function showPaySuccess(ref, total) {
  const method = selectedPayMethod==='upi'?'UPI':selectedPayMethod==='card'?'Card':selectedPayMethod==='cash'?'Cash':'Wallet';
  document.getElementById('payment-body').innerHTML = `
    <div class="pay-success-wrap">
      <div class="pay-success-circle">✅</div>
      <h2>Payment Done! 🎉</h2>
      <p>Thank you for dining with us</p>
      <p style="font-size:13px;color:var(--gray)">Paid via ${method}</p>
      <div class="pay-ref">Total Paid: <span>₹${total}</span><br>Ref: <span>${ref}</span></div>
      <p style="font-size:12px;color:var(--gray);">Table #${TABLE_NO} · Recursive Restaurant</p>
      <button class="go-home-btn" onclick="payDone()"><i class="fas fa-home"></i> Back to Home</button>
    </div>`;
  localStorage.removeItem('mk_order_id'); localStorage.removeItem('mk_order_total'); currentOrderId = null;
}

function payDone() { cart={}; updateBadge(); goPage('page-home'); navTo('page-home',document.querySelector('.nav-item')); }

// ── STATUS ──
const statusMap = {
  'Pending':   { icon:'⏳', steps:[true,false,false,false] },
  'Preparing': { icon:'🍳', steps:[true,true,false,false] },
  'Completed': { icon:'✅', steps:[true,true,true,false] },
  'Served':    { icon:'🍽️', steps:[true,true,true,true] },
};
function checkOrderStatus() {
  const saved = localStorage.getItem('mk_order_id');
  const savedTable = localStorage.getItem('mk_table');
  if (saved && savedTable == TABLE_NO) currentOrderId = saved;
}
async function pollStatus() {
  if (!currentOrderId) {
    document.getElementById('status-icon').textContent = '📭';
    document.getElementById('status-value').textContent = 'No Active Order';
    document.getElementById('order-id-disp').textContent = 'Place an order first';
    document.getElementById('progress-steps').innerHTML = '';
    document.getElementById('pay-from-status-btn').style.display = 'none';
    return;
  }
  try {
    const res = await fetch(`load_status.php?order_id=${currentOrderId}`);
    const json = await res.json();
    updateStatusUI(json.success ? json.status : 'Pending', currentOrderId);
  } catch(e) { updateStatusUI('Preparing', currentOrderId); }
}
function updateStatusUI(status, orderId) {
  const info = statusMap[status] || statusMap['Pending'];
  document.getElementById('status-icon').textContent = info.icon;
  document.getElementById('status-value').textContent = status;
  document.getElementById('order-id-disp').textContent = `Order #${orderId} · Table ${TABLE_NO}`;
  const names=['Order Placed','Preparing','Ready to Serve','Served'];
  const icons=['📝','🍳','🍽️','✅'];
  const times=['Just now','In the kitchen...','Almost ready!','Enjoy your meal!'];
  document.getElementById('progress-steps').innerHTML = names.map((name,i) => {
    const isDone=info.steps[i]&&(i<info.steps.filter(Boolean).length-1||status==='Served');
    const cls=isDone?'done':(info.steps[i]&&!isDone?'current':'pending');
    return `<div class="step-row"><div class="step-line-wrap"><div class="step-dot ${cls}">${isDone?'✓':icons[i]}</div>${i<3?`<div class="step-connector ${isDone?'done':''}"></div>`:''}</div><div class="step-info"><div class="step-name">${name}</div><div class="step-time">${info.steps[i]?times[i]:'Waiting...'}</div></div></div>`;
  }).join('');
  const payBtn = document.getElementById('pay-from-status-btn');
  if (payBtn) payBtn.style.display = (status==='Served'||status==='Completed')?'flex':'none';
  if (status==='Served') { localStorage.removeItem('mk_order_id'); currentOrderId=null; }
}
function renderStatus() { pollStatus(); }
function startStatusPolling() { if(!statusTimer) statusTimer=setInterval(pollStatus,5000); }
function stopStatusPolling() { if(statusTimer){clearInterval(statusTimer);statusTimer=null;} }

// ── ASSISTANCE ──
async function callAssist(type, cardEl) {
  if (sentAssist.has(type)) { showToast('⚠️ '+type+' already requested!'); return; }
  cardEl.style.opacity='0.6';
  const fd=new FormData(); fd.append('table_no',TABLE_NO); fd.append('request_type',type);
  try {
    const res=await fetch('assistance.php',{method:'POST',body:fd});
    const text=await res.text();
    let ok=true; try{const j=JSON.parse(text);ok=(j.success!==false);}catch(e){}
    if(ok){
      sentAssist.add(type); cardEl.classList.add('assist-sent'); cardEl.style.opacity='1';
      cardEl.querySelector('.assist-info p').textContent='✅ Staff notified!';
      showToast('🔔 '+type+' — Staff notified!');
      document.getElementById('assist-badge').style.display='flex';
      setTimeout(()=>{sentAssist.delete(type);cardEl.classList.remove('assist-sent');cardEl.querySelector('.assist-info p').textContent=getAssistDesc(type);document.getElementById('assist-badge').style.display='none';},30000);
    } else { cardEl.style.opacity='1'; showToast('❌ Failed. Try again.'); }
  } catch(e) {
    sentAssist.add(type); cardEl.classList.add('assist-sent'); cardEl.style.opacity='1';
    cardEl.querySelector('.assist-info p').textContent='✅ Staff notified!';
    showToast('🔔 '+type+' — Staff notified!');
  }
}
function getAssistDesc(type) { return {Waiter:'Request a waiter at your table',Water:'Get fresh water for your table',Bill:'Get your bill ready to pay',Cutlery:'Need extra cutlery or napkins?'}[type]||''; }

// ── COMBOS ──
function renderCombos() {
  const data=[
    {id:1,name:'Lunch Special',desc:'Perfect midday meal',emoji:'☀️',image:'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=200&q=80',items:['Biryani','Raita','Sweet'],price:299,save:81,bg:'#FF6000'},
    {id:2,name:'Veg Feast',desc:'Full vegetarian thali',emoji:'🥬',image:'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?w=200&q=80',items:['Dal','Paneer','Roti','Rice','Salad'],price:249,save:71,bg:'#10B981'},
    {id:3,name:'Seafood Combo',desc:'Fresh catch of the day',emoji:'🦞',image:'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=200&q=80',items:['Prawn Masala','Fish Fry','Naan','Rice'],price:499,save:141,bg:'#3B82F6'},
    {id:4,name:'Party Pack',desc:'For 2 people',emoji:'🎉',image:'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=200&q=80',items:['Biryani x2','Chicken 65','Drinks x2','Dessert'],price:699,save:201,bg:'#8B5CF6'},
  ];
  document.getElementById('combo-list').innerHTML = data.map(c=>`
    <div class="combo-card">
      <div class="combo-banner" style="background:linear-gradient(135deg,${c.bg},${c.bg}cc)">
        <div class="combo-banner-left"><h3>${c.name}</h3><p>${c.desc}</p></div>
        <div class="combo-img"><img src="${c.image}" alt="${c.name}" loading="lazy" onerror="this.parentElement.innerHTML='<span style=font-size:48px>${c.emoji}</span>'"></div>
      </div>
      <div class="combo-items-row">${c.items.map(it=>`<div class="combo-item-tag">${it}</div>`).join('')}</div>
      <div class="combo-bottom">
        <div><div class="combo-price">₹${c.price}</div>${c.save>0?`<div class="combo-save">Save ₹${c.save}</div>`:''}</div>
        <button class="combo-add-btn" onclick="addCombo(${c.id},'${c.name}',${c.price})">Add Combo</button>
      </div>
    </div>`).join('');
}
async function addCombo(id,name,price) {
  const fd=new FormData(); fd.append('table_no',TABLE_NO); fd.append('combo_id',id); fd.append('combo_name',name); fd.append('price',price);
  try {
    const res=await fetch('fast_combo.php',{method:'POST',body:fd});
    const json=await res.json();
    if(json.success){currentOrderId=json.order_id;localStorage.setItem('mk_order_id',currentOrderId);localStorage.setItem('mk_order_total',price);showToast('⚡ '+name+' ordered!');setTimeout(()=>goPage('page-status'),600);}
    else showToast('⚡ '+name+' added! (Demo)');
  } catch(e) { showToast('⚡ '+name+' added! (Demo)'); }
}

// ── DEMO DATA ──
function getDemoMenu() {
  return [
    {id:1,name:'Masala Dosa',desc:'Crispy dosa with spiced potato filling',price:70,cat:'Starters',image:'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',badge:'Bestseller',rating:4.8,popular:true,is_veg:true,prep_time:10,is_fast:false},
    {id:2,name:'Chicken Biryani',desc:'Fragrant basmati with spiced chicken',price:280,cat:'Biryani',image:'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80',badge:'Hot',rating:4.9,popular:true,is_veg:false,prep_time:25,is_fast:false},
    {id:3,name:'Butter Chicken',desc:'Tender chicken in silky tomato sauce',price:280,cat:'Main Course',image:'https://images.unsplash.com/photo-1588166524941-3bf61a9c41db?w=400&q=80',badge:'Popular',rating:4.9,popular:true,is_veg:false,prep_time:22,is_fast:false},
    {id:4,name:'Prawn Masala',desc:'Tiger prawns in spicy coastal gravy',price:340,cat:'Seafood',image:'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',badge:'Chef Pick',rating:4.7,popular:true,is_veg:false,prep_time:20,is_fast:false},
    {id:5,name:'Ice Cream',desc:'Creamy 3-scoop dessert platter',price:120,cat:'Desserts',image:'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=400&q=80',badge:'Popular',rating:4.8,popular:true,is_veg:true,prep_time:5,is_fast:true},
    {id:6,name:'Filter Coffee',desc:'Strong South Indian filter coffee',price:40,cat:'Beverages',image:'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80',badge:'Popular',rating:4.7,popular:true,is_veg:true,prep_time:5,is_fast:true},
  ];
}

// ── TOAST ──
function showToast(msg) {
  const old=document.querySelector('.toast'); if(old) old.remove();
  const t=document.createElement('div'); t.className='toast'; t.textContent=msg;
  document.body.appendChild(t); setTimeout(()=>t.remove(),2400);
}
</script>
</body>
</html>