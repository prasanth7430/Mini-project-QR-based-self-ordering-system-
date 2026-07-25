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
if($hour < 12) $greet = "Good Morning";
elseif($hour < 17) $greet = "Good Afternoon";
else $greet = "Good Evening";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>Recursive Restaurant — Table <?= $tableNo ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --orange: #FC8019;
  --orange-dark: #E16B0B;
  --orange-pale: #FFF3E8;
  --orange-light: #FFECE0;
  --green: #3D9B35;
  --green-pale: #EAF6E8;
  --red: #D0021B;
  --red-pale: #FFEBEC;
  --dark: #282C3F;
  --dark2: #535665;
  --gray: #93959F;
  --border: #E9E9EB;
  --bg: #F4F4F5;
  --white: #FFFFFF;
  --font: 'DM Sans', sans-serif;
  --font-serif: 'DM Serif Display', serif;
  --radius: 16px;
  --radius-sm: 10px;
  --shadow: 0 2px 16px rgba(40,44,63,0.08);
  --shadow-md: 0 4px 24px rgba(40,44,63,0.12);
}

* { margin:0; padding:0; box-sizing:border-box; -webkit-tap-highlight-color: transparent; }
html { scroll-behavior: smooth; }
body {
  font-family: var(--font);
  background: var(--bg);
  max-width: 430px;
  margin: 0 auto;
  min-height: 100vh;
  overflow-x: hidden;
  position: relative;
}

/* ── PAGE SYSTEM ── */
.page { display:none; flex-direction:column; min-height:100vh; }
.page.active { display:flex; }

/* ══════════════════════════════════
   TOP HEADER
══════════════════════════════════ */
.header {
  background: var(--white);
  padding: 14px 18px 12px;
  position: sticky; top: 0; z-index: 100;
  border-bottom: 1px solid var(--border);
}
.header-top { display:flex; justify-content:space-between; align-items:center; margin-bottom: 10px; }
.header-greet { font-size: 11px; color: var(--gray); font-weight: 500; text-transform: uppercase; letter-spacing: 0.8px; }
.header-name { font-size: 17px; font-weight: 700; color: var(--dark); display:flex; align-items:center; gap:6px; }
.header-name .table-chip {
  font-size: 11px; font-weight: 600; background: var(--orange-pale);
  color: var(--orange-dark); padding: 2px 8px; border-radius: 20px;
}
.header-actions { display:flex; gap:8px; align-items:center; }
.h-btn {
  width: 38px; height: 38px; border-radius: 50%; border: none;
  display:flex; align-items:center; justify-content:center;
  cursor: pointer; font-size: 15px; position: relative;
  transition: transform 0.15s;
}
.h-btn:active { transform: scale(0.9); }
.h-btn.cart { background: var(--orange); color: white; }
.h-btn.bell { background: var(--bg); color: var(--dark2); }
.h-badge {
  position:absolute; top:-3px; right:-3px;
  background: var(--red); color: white;
  font-size: 9px; font-weight: 700;
  width: 16px; height: 16px; border-radius: 50%;
  display:flex; align-items:center; justify-content:center;
  border: 2px solid white;
}

/* ── SEARCH ── */
.search-bar {
  display:flex; align-items:center; gap:8px;
  background: var(--bg); border-radius: 10px; padding: 9px 13px;
  border: 1.5px solid var(--border);
}
.search-bar i { color: var(--gray); font-size: 14px; }
.search-bar input {
  border:none; background:transparent; font-family:var(--font);
  font-size: 13px; color: var(--dark); width:100%; outline:none;
  font-weight: 500;
}
.search-bar input::placeholder { color: var(--gray); }

/* ══════════════════════════════════
   VEG / NON-VEG TOGGLE (Swiggy style)
══════════════════════════════════ */
.filter-bar {
  background: var(--white);
  padding: 10px 18px 0;
  display: flex;
  align-items: center;
  gap: 10px;
  border-bottom: 1px solid var(--border);
  overflow-x: auto;
  scrollbar-width: none;
}
.filter-bar::-webkit-scrollbar { display:none; }

.veg-toggle-wrap {
  display: flex; align-items: center; gap: 6px;
  padding: 6px 12px; border-radius: 20px;
  border: 1.5px solid var(--border);
  cursor: pointer; white-space: nowrap;
  transition: all 0.2s; flex-shrink: 0;
  margin-bottom: 10px;
  user-select: none;
}
.veg-toggle-wrap.active-veg { border-color: var(--green); background: var(--green-pale); }
.veg-toggle-wrap.active-nonveg { border-color: var(--red); background: var(--red-pale); }

.veg-square {
  width: 16px; height: 16px; border-radius: 3px; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
}
.veg-square.veg { border: 1.5px solid var(--green); }
.veg-square.veg::after { content:''; width:8px; height:8px; border-radius:50%; background:var(--green); display:block; }
.veg-square.nonveg { border: 1.5px solid var(--red); }
.veg-square.nonveg::after { content:''; width:0; height:0; border-left:5px solid transparent; border-right:5px solid transparent; border-bottom:9px solid var(--red); display:block; margin-top:1px; }

.veg-toggle-label { font-size: 12px; font-weight: 600; color: var(--dark); }
.veg-toggle-wrap.active-veg .veg-toggle-label { color: var(--green); }
.veg-toggle-wrap.active-nonveg .veg-toggle-label { color: var(--red); }

/* Toggle switch */
.toggle-switch {
  width: 28px; height: 16px; border-radius: 8px; background: var(--border);
  position: relative; transition: background 0.2s;
}
.toggle-switch::after {
  content:''; position:absolute; top:2px; left:2px;
  width:12px; height:12px; border-radius:50%; background:white;
  transition: transform 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.veg-toggle-wrap.active-veg .toggle-switch { background: var(--green); }
.veg-toggle-wrap.active-veg .toggle-switch::after { transform: translateX(12px); }
.veg-toggle-wrap.active-nonveg .toggle-switch { background: var(--red); }
.veg-toggle-wrap.active-nonveg .toggle-switch::after { transform: translateX(12px); }

/* Rating filter */
.rating-filter {
  display:flex; align-items:center; gap:5px;
  padding: 6px 12px; border-radius: 20px;
  border: 1.5px solid var(--border);
  cursor:pointer; white-space:nowrap; flex-shrink:0;
  font-size: 12px; font-weight: 600; color: var(--dark);
  transition: all 0.2s;
  margin-bottom: 10px;
}
.rating-filter.active { border-color: var(--orange); background: var(--orange-pale); color: var(--orange-dark); }
.rating-filter i { color: #F4A732; font-size: 11px; }

/* ══════════════════════════════════
   BANNER HERO
══════════════════════════════════ */
.hero-banner {
  margin: 14px 16px; border-radius: var(--radius); overflow: hidden;
  position: relative; height: 150px;
}
.hero-slides { display:flex; transition: transform 0.5s cubic-bezier(.4,0,.2,1); height:100%; }
.hero-slide {
  min-width: 100%; height:100%; position:relative;
  display:flex; align-items:center; padding:20px;
}
.hero-slide img {
  position:absolute; inset:0; width:100%; height:100%; object-fit:cover;
}
.hero-overlay {
  position:absolute; inset:0;
  background: linear-gradient(90deg, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0.2) 60%, transparent 100%);
}
.hero-text { position:relative; z-index:2; }
.hero-tag { font-size: 10px; font-weight: 700; color: var(--orange); text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 4px; }
.hero-title { font-family: var(--font-serif); font-size: 22px; color: white; line-height: 1.15; }
.hero-title em { color: #FFC542; font-style: normal; }
.hero-sub { font-size: 11px; color: rgba(255,255,255,0.8); margin-top: 4px; font-weight: 500; }
.hero-dots { position:absolute; bottom:10px; left:50%; transform:translateX(-50%); display:flex; gap:5px; z-index:3; }
.h-dot { width:6px; height:6px; border-radius:3px; background:rgba(255,255,255,0.45); transition:all 0.3s; }
.h-dot.on { background:white; width:16px; }

/* ══════════════════════════════════
   CATEGORIES
══════════════════════════════════ */
.section-header { display:flex; justify-content:space-between; align-items:center; padding: 16px 18px 8px; }
.sec-title { font-size: 16px; font-weight: 700; color: var(--dark); }
.see-all-btn { font-size: 12px; font-weight: 600; color: var(--orange); background:none; border:none; cursor:pointer; }

.cats-row {
  display:flex; gap:10px; padding: 4px 18px 16px; overflow-x:auto; scrollbar-width:none;
}
.cats-row::-webkit-scrollbar { display:none; }
.cat-pill {
  display:flex; flex-direction:column; align-items:center; gap:6px;
  cursor:pointer; flex-shrink:0; transition: transform 0.2s;
}
.cat-pill:active { transform: scale(0.9); }
.cat-img {
  width: 64px; height: 64px; border-radius: 16px; overflow:hidden;
  border: 2px solid transparent; background: var(--white);
  box-shadow: 0 2px 12px rgba(0,0,0,0.08);
  transition: all 0.25s;
}
.cat-img img { width:100%; height:100%; object-fit:cover; }
.cat-pill.on .cat-img { border-color: var(--orange); box-shadow: 0 4px 16px rgba(252,128,25,0.3); }
.cat-label { font-size: 11px; font-weight: 600; color: var(--dark2); transition: color 0.2s; }
.cat-pill.on .cat-label { color: var(--orange); }
.cat-count-badge { font-size: 9px; font-weight: 700; color: var(--orange); background: var(--orange-pale); padding: 1px 6px; border-radius: 10px; }

/* ══════════════════════════════════
   POPULAR HORIZONTAL SCROLL
══════════════════════════════════ */
.pop-scroll {
  display:flex; gap:12px; padding: 4px 18px 18px; overflow-x:auto; scrollbar-width:none;
}
.pop-scroll::-webkit-scrollbar { display:none; }
.pop-card {
  min-width: 155px; background: var(--white); border-radius: var(--radius);
  overflow:hidden; box-shadow: var(--shadow); cursor:pointer;
  flex-shrink:0; border: 1px solid var(--border);
  transition: transform 0.2s, box-shadow 0.2s;
}
.pop-card:active { transform: scale(0.96); }
.pop-card-img {
  height: 108px; overflow:hidden; position:relative; background: #f8eee0;
}
.pop-card-img img { width:100%; height:100%; object-fit:cover; transition: transform 0.4s; }
.pop-card:hover .pop-card-img img { transform: scale(1.06); }
.pop-offer-badge {
  position:absolute; bottom:6px; left:6px; background:rgba(0,0,0,0.65);
  backdrop-filter: blur(4px); color:white; font-size:9px; font-weight:700;
  padding: 3px 7px; border-radius: 6px; letter-spacing: 0.3px;
}
.pop-veg-indicator {
  position:absolute; top:7px; left:7px;
  width: 15px; height: 15px; border-radius: 3px;
  background: white; display:flex; align-items:center; justify-content:center;
}
.pop-veg-indicator.veg { border: 1.5px solid var(--green); }
.pop-veg-indicator.veg::after { content:''; width:7px; height:7px; border-radius:50%; background:var(--green); display:block; }
.pop-veg-indicator.nonveg { border: 1.5px solid var(--red); }
.pop-veg-indicator.nonveg::after { content:''; width:0; height:0; border-left:4px solid transparent; border-right:4px solid transparent; border-bottom:8px solid var(--red); display:block; margin-top:1px; }
.pop-card-body { padding: 10px 10px 11px; }
.pop-name { font-size: 12px; font-weight: 700; color: var(--dark); margin-bottom:3px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.pop-rating { font-size: 10px; color: var(--dark2); margin-bottom:6px; }
.pop-rating i { color: #F4A732; font-size: 9px; }
.pop-bottom { display:flex; justify-content:space-between; align-items:center; }
.pop-price { font-size: 13px; font-weight: 700; color: var(--dark); }
.pop-add {
  width: 28px; height: 28px; border-radius: 8px; border: 1.5px solid var(--orange);
  background: white; color: var(--orange); font-size: 18px; font-weight: 300;
  display:flex; align-items:center; justify-content:center; cursor:pointer;
  transition: all 0.15s; line-height:1;
}
.pop-add:active { background: var(--orange); color:white; transform: scale(0.88); }

/* ══════════════════════════════════
   MENU LIST
══════════════════════════════════ */
.menu-list { padding: 0 16px 110px; display:flex; flex-direction:column; gap:0; }

.cat-group-header {
  display:flex; align-items:center; gap:10px;
  padding: 20px 2px 10px; position: sticky; top: 0;
}
.cat-group-line { flex:1; height:1px; background: var(--border); }
.cat-group-name { font-size: 15px; font-weight: 700; color: var(--dark); white-space: nowrap; }
.cat-group-count {
  font-size: 11px; font-weight: 600; color: var(--orange);
  background: var(--orange-pale); padding: 2px 8px; border-radius: 10px; white-space:nowrap;
}

.menu-item {
  background: var(--white); border-radius: 12px;
  display:flex; gap:12px; padding: 14px 13px;
  margin-bottom: 10px;
  border: 1px solid var(--border);
  cursor:pointer; transition: box-shadow 0.2s;
  position: relative;
}
.menu-item:active { box-shadow: var(--shadow); }

.menu-item-left { flex:1; min-width:0; }
.menu-item-top { display:flex; align-items:center; gap:6px; margin-bottom:5px; }

/* Veg/NonVeg indicator in list */
.vi {
  width: 16px; height: 16px; border-radius: 3px; flex-shrink:0;
  display:flex; align-items:center; justify-content:center;
}
.vi.veg { border: 1.5px solid var(--green); }
.vi.veg::after { content:''; width:8px; height:8px; border-radius:50%; background:var(--green); display:block; }
.vi.nonveg { border: 1.5px solid var(--red); }
.vi.nonveg::after { content:''; width:0; height:0; border-left:5px solid transparent; border-right:5px solid transparent; border-bottom:9px solid var(--red); display:block; margin-top:1px; }

.menu-item-badge {
  font-size: 9px; font-weight: 700; padding: 2px 6px; border-radius: 5px;
  text-transform: uppercase; letter-spacing: 0.3px;
}
.badge-bestseller { background: #FFF3E0; color: #E65100; }
.badge-hot { background: #FFEBEE; color: #C62828; }
.badge-new { background: #E8F5E9; color: #2E7D32; }
.badge-chef { background: #EDE7F6; color: #4527A0; }
.badge-special { background: #FFF8E1; color: #F57F17; }

.fast-badge { font-size:9px; font-weight:700; color:#F59E0B; background:#FEF3C7; padding:1px 5px; border-radius:4px; }

.menu-name { font-size: 14px; font-weight: 700; color: var(--dark); margin-bottom:4px; line-height:1.3; }
.menu-desc { font-size: 11.5px; color: var(--gray); line-height: 1.45; margin-bottom:8px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.menu-meta { display:flex; align-items:center; gap:10px; }
.menu-price { font-size: 14px; font-weight: 700; color: var(--dark); }
.menu-stars { font-size: 11px; color: var(--dark2); }
.menu-stars i { color: #F4A732; font-size: 10px; }
.menu-time { font-size: 10px; color: var(--gray); }

.menu-item-right { display:flex; flex-direction:column; align-items:flex-end; justify-content:space-between; flex-shrink:0; }
.menu-img-wrap {
  width: 88px; height: 88px; border-radius: 12px; overflow:hidden;
  background: #F8EEE0; position:relative; flex-shrink:0;
}
.menu-img-wrap img { width:100%; height:100%; object-fit:cover; transition: transform 0.35s; }
.menu-item:hover .menu-img-wrap img { transform: scale(1.08); }

/* Add button styles */
.add-ctrl {
  display:flex; align-items:center; gap:0;
  background: var(--white); border: 1.5px solid var(--orange);
  border-radius: 8px; overflow:hidden;
  box-shadow: 0 2px 8px rgba(252,128,25,0.2);
  margin-top: 6px;
}
.qty-minus, .qty-plus {
  width: 30px; height: 30px; border:none; background:none; cursor:pointer;
  font-size: 16px; color: var(--orange); font-weight: 700;
  display:flex; align-items:center; justify-content:center;
  transition: background 0.15s;
}
.qty-minus:active, .qty-plus:active { background: var(--orange-pale); }
.qty-num { font-size: 13px; font-weight: 700; color: var(--orange); min-width:22px; text-align:center; }

.add-btn-simple {
  display:flex; align-items:center; gap:4px;
  padding: 7px 14px; border-radius: 8px;
  background: var(--white); border: 1.5px solid var(--orange);
  color: var(--orange); font-family: var(--font); font-size: 13px; font-weight: 700;
  cursor:pointer; transition: all 0.15s; margin-top:6px;
}
.add-btn-simple:active { background: var(--orange); color: white; transform: scale(0.95); }
.add-btn-simple i { font-size: 11px; }

/* No items */
.no-items { text-align:center; padding:50px 20px; color:var(--gray); }
.no-items .ni-icon { font-size:48px; display:block; margin-bottom:10px; }

/* ══════════════════════════════════
   CART PAGE
══════════════════════════════════ */
.cart-header {
  background: var(--white); padding: 16px 18px;
  display:flex; align-items:center; gap:12px;
  border-bottom: 1px solid var(--border);
  position:sticky; top:0; z-index:50;
}
.back-btn {
  width:34px; height:34px; border-radius:10px; border:none;
  background:var(--bg); cursor:pointer; display:flex; align-items:center; justify-content:center;
  font-size:14px; color:var(--dark2);
}
.cart-title { font-size:17px; font-weight:700; color:var(--dark); }
.items-count-tag { margin-left:auto; font-size:12px; font-weight:600; color:var(--orange); background:var(--orange-pale); padding:4px 10px; border-radius:12px; }

.cart-list { padding:14px 16px; display:flex; flex-direction:column; gap:10px; }
.cart-item {
  background:var(--white); border-radius:12px; padding:12px;
  display:flex; align-items:center; gap:10px; border:1px solid var(--border);
}
.cart-item-img { width:58px; height:58px; border-radius:10px; overflow:hidden; background:#F8EEE0; flex-shrink:0; }
.cart-item-img img { width:100%; height:100%; object-fit:cover; }
.cart-item-info { flex:1; min-width:0; }
.cart-item-name { font-size:13px; font-weight:700; color:var(--dark); }
.cart-item-price { font-size:12px; color:var(--orange); font-weight:600; margin-top:2px; }
.cart-del-btn { width:26px; height:26px; border-radius:8px; border:none; background:#FFEBEC; color:var(--red); cursor:pointer; font-size:12px; display:flex; align-items:center; justify-content:center; }
.summary-box { margin:0 16px 14px; background:var(--white); border-radius:12px; padding:16px; border:1px solid var(--border); }
.s-row { display:flex; justify-content:space-between; font-size:13px; color:var(--dark2); padding:5px 0; font-weight:500; }
.s-row.total { border-top: 1.5px dashed var(--border); margin-top:8px; padding-top:12px; font-size:15px; font-weight:700; color:var(--dark); }
.s-row.total span:last-child { color:var(--orange); }
.special-inp { margin:0 16px 14px; }
.special-inp textarea { width:100%; border-radius:10px; border:1.5px solid var(--border); padding:10px 14px; font-family:var(--font); font-size:13px; resize:none; outline:none; color:var(--dark); }
.special-inp textarea:focus { border-color:var(--orange); }
.order-btn { margin:0 16px 12px; background:var(--orange); color:white; border:none; width:calc(100% - 32px); padding:15px; border-radius:12px; font-family:var(--font); font-size:15px; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px; box-shadow:0 6px 20px rgba(252,128,25,0.35); transition:transform 0.2s; }
.order-btn:active { transform:scale(0.97); }
.order-btn:disabled { opacity:0.6; }
.pay-btn { margin:0 16px 12px; background:var(--dark); color:white; border:none; width:calc(100% - 32px); padding:15px; border-radius:12px; font-family:var(--font); font-size:15px; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px; transition:transform 0.2s; }
.pay-btn:active { transform:scale(0.97); }

.empty-cart { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:40px; text-align:center; gap:12px; }
.empty-cart h3 { font-size:17px; font-weight:700; color:var(--dark); }
.empty-cart p { font-size:13px; color:var(--gray); }
.go-menu { background:var(--orange); color:white; border:none; padding:12px 28px; border-radius:10px; font-family:var(--font); font-size:14px; font-weight:700; cursor:pointer; }

/* ══════════════════════════════════
   PAYMENT PAGE
══════════════════════════════════ */
.pay-wrap { padding:18px 16px 100px; }
.pay-total-card { background:var(--dark); border-radius:var(--radius); padding:22px 20px; text-align:center; margin-bottom:18px; }
.pay-total-label { font-size:12px; color:rgba(255,255,255,0.6); font-weight:500; letter-spacing:0.5px; }
.pay-total-amt { font-family:var(--font-serif); font-size:40px; color:white; margin:4px 0; }
.pay-total-sub { font-size:11px; color:rgba(255,255,255,0.5); }
.pay-sec-title { font-size:11px; font-weight:700; color:var(--gray); text-transform:uppercase; letter-spacing:1px; margin-bottom:10px; }
.pay-methods { display:flex; flex-direction:column; gap:8px; margin-bottom:18px; }
.pay-method { background:var(--white); border-radius:12px; padding:13px 15px; display:flex; align-items:center; gap:12px; cursor:pointer; border:2px solid transparent; transition:all 0.2s; border:1px solid var(--border); }
.pay-method.sel { border-color:var(--orange); background:var(--orange-pale); }
.pm-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.pm-info h4 { font-size:13px; font-weight:700; color:var(--dark); }
.pm-info p { font-size:11px; color:var(--gray); margin-top:1px; }
.pm-radio { margin-left:auto; width:18px; height:18px; border-radius:50%; border:2px solid var(--border); display:flex; align-items:center; justify-content:center; }
.pay-method.sel .pm-radio { border-color:var(--orange); background:var(--orange); }
.pay-method.sel .pm-radio::after { content:''; width:6px; height:6px; border-radius:50%; background:white; display:block; }
.upi-wrap, .card-wrap { background:var(--white); border-radius:12px; padding:14px; border:1px solid var(--border); margin-bottom:18px; display:none; }
.upi-wrap.show, .card-wrap.show { display:block; }
.upi-wrap label, .card-wrap label { font-size:11px; font-weight:700; color:var(--gray); display:block; margin-bottom:6px; }
.upi-wrap input, .card-wrap input { width:100%; border:1.5px solid var(--border); border-radius:9px; padding:10px 13px; font-family:var(--font); font-size:13px; color:var(--dark); outline:none; transition:border 0.2s; margin-bottom:8px; }
.upi-wrap input:focus, .card-wrap input:focus { border-color:var(--orange); }
.tips-row { display:flex; gap:8px; margin-bottom:18px; }
.tip-btn { flex:1; padding:9px 4px; border-radius:10px; border:1.5px solid var(--border); background:var(--white); font-family:var(--font); font-size:12px; font-weight:700; color:var(--dark2); cursor:pointer; text-align:center; transition:all 0.2s; }
.tip-btn.sel { border-color:var(--orange); background:var(--orange-pale); color:var(--orange-dark); }
.pay-now-btn { width:100%; background:var(--orange); color:white; border:none; padding:16px; border-radius:12px; font-family:var(--font); font-size:16px; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px; box-shadow:0 6px 20px rgba(252,128,25,0.35); transition:transform 0.2s; margin-bottom:10px; }
.pay-now-btn:active { transform:scale(0.97); }
.pay-now-btn:disabled { opacity:0.6; }
.secure-note { text-align:center; font-size:11px; color:var(--gray); display:flex; align-items:center; justify-content:center; gap:5px; }
.pay-success-wrap { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:40px 20px; text-align:center; }
.pay-success-circle { width:100px; height:100px; border-radius:50%; background:var(--green); display:flex; align-items:center; justify-content:center; font-size:44px; margin-bottom:20px; animation:pop 0.5s cubic-bezier(.34,1.56,.64,1); }
@keyframes pop { from{transform:scale(0);opacity:0} to{transform:scale(1);opacity:1} }
.pay-success-wrap h2 { font-size:24px; font-weight:700; color:var(--dark); margin-bottom:6px; }
.pay-ref { background:var(--bg); border-radius:10px; padding:10px 18px; margin:14px 0; font-size:13px; color:var(--dark); font-weight:600; }
.pay-ref span { color:var(--orange); }
.go-home-btn { background:var(--orange); color:white; border:none; padding:13px 30px; border-radius:10px; font-family:var(--font); font-size:14px; font-weight:700; cursor:pointer; margin-top:8px; }
.card-row { display:flex; gap:8px; }
.card-row input { flex:1; }

/* ══════════════════════════════════
   STATUS PAGE
══════════════════════════════════ */
.status-wrap { padding:20px 16px; flex:1; }
.status-card { background:var(--white); border-radius:var(--radius); padding:22px; border:1px solid var(--border); text-align:center; margin-bottom:18px; }
.s-icon { font-size:54px; margin-bottom:10px; }
.s-label { font-size:11px; font-weight:700; color:var(--gray); text-transform:uppercase; letter-spacing:0.8px; }
.s-value { font-size:22px; font-weight:700; color:var(--dark); margin:5px 0; }
.s-orderid { font-size:12px; color:var(--gray); }
.prog-steps { display:flex; flex-direction:column; }
.prog-row { display:flex; gap:12px; align-items:flex-start; }
.prog-line-col { display:flex; flex-direction:column; align-items:center; }
.prog-dot { width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; flex-shrink:0; }
.prog-dot.done { background:var(--green); color:white; }
.prog-dot.curr { background:var(--orange); color:white; animation:pulse 1.5s infinite; }
.prog-dot.pend { background:var(--bg); color:var(--gray); border:1.5px solid var(--border); }
@keyframes pulse { 0%,100%{box-shadow:0 0 0 0 rgba(252,128,25,0.4)} 50%{box-shadow:0 0 0 8px rgba(252,128,25,0)} }
.prog-connector { width:2px; height:28px; background:var(--border); }
.prog-connector.done { background:var(--green); }
.prog-info { padding:3px 0 22px; }
.prog-name { font-size:13px; font-weight:700; color:var(--dark); }
.prog-time { font-size:11px; color:var(--gray); margin-top:1px; }
.pay-from-status { width:100%; background:var(--green); color:white; border:none; padding:14px; border-radius:12px; font-family:var(--font); font-size:14px; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px; margin-top:14px; }

/* ══════════════════════════════════
   ASSIST PAGE
══════════════════════════════════ */
.assist-list { padding:16px; display:flex; flex-direction:column; gap:10px; }
.assist-card { background:var(--white); border-radius:12px; padding:14px 16px; display:flex; align-items:center; gap:12px; border:1px solid var(--border); cursor:pointer; transition:all 0.2s; }
.assist-card:active { transform:scale(0.97); }
.assist-icon-wrap { width:46px; height:46px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.ai-orange { background:var(--orange-pale); }
.ai-blue { background:#EEF4FF; }
.ai-green { background:#EAFAF0; }
.ai-yellow { background:#FFF8E6; }
.assist-info h3 { font-size:13px; font-weight:700; color:var(--dark); }
.assist-info p { font-size:11.5px; color:var(--gray); margin-top:1px; }
.assist-arr { margin-left:auto; color:var(--gray); font-size:12px; }
.assist-sent-card { background:var(--green-pale); border-color:var(--green) !important; }

/* ══════════════════════════════════
   COMBO PAGE
══════════════════════════════════ */
.combo-list { padding:14px 16px 100px; display:flex; flex-direction:column; gap:12px; }
.combo-card { background:var(--white); border-radius:var(--radius); overflow:hidden; border:1px solid var(--border); cursor:pointer; }
.combo-banner { padding:16px 18px; display:flex; justify-content:space-between; align-items:center; }
.combo-banner-left h3 { font-size:15px; font-weight:700; color:white; }
.combo-banner-left p { font-size:11px; color:rgba(255,255,255,0.8); margin-top:2px; }
.combo-img { width:74px; height:74px; border-radius:12px; overflow:hidden; flex-shrink:0; }
.combo-img img { width:100%; height:100%; object-fit:cover; }
.combo-tags { padding:10px 16px; display:flex; gap:6px; flex-wrap:wrap; }
.combo-tag { background:var(--orange-pale); color:var(--orange-dark); font-size:10px; font-weight:600; padding:3px 8px; border-radius:10px; }
.combo-foot { padding:8px 16px 12px; display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border); }
.combo-price { font-size:18px; font-weight:700; color:var(--dark); }
.combo-save { font-size:10px; color:var(--green); font-weight:600; }
.combo-add-btn { background:var(--orange); color:white; border:none; padding:9px 18px; border-radius:10px; font-family:var(--font); font-size:12px; font-weight:700; cursor:pointer; }

/* ══════════════════════════════════
   PROFILE PAGE
══════════════════════════════════ */
.profile-content { padding:18px 16px 100px; }
.profile-hero-card { background:var(--orange); border-radius:var(--radius); padding:24px 20px; display:flex; gap:14px; align-items:center; margin-bottom:20px; }
.profile-avatar { width:62px; height:62px; border-radius:18px; background:rgba(255,255,255,0.25); display:flex; align-items:center; justify-content:center; font-size:28px; border:2px solid rgba(255,255,255,0.4); }
.profile-hero-info h2 { font-size:18px; font-weight:700; color:white; }
.profile-hero-info p { font-size:12px; color:rgba(255,255,255,0.8); margin-top:2px; }
.profile-table-chip { display:inline-block; background:rgba(255,255,255,0.25); color:white; font-size:11px; font-weight:600; padding:3px 10px; border-radius:12px; margin-top:7px; }
.profile-section-label { font-size:11px; font-weight:700; color:var(--gray); text-transform:uppercase; letter-spacing:0.8px; margin-bottom:8px; padding: 0 2px; }
.profile-menu { background:var(--white); border-radius:12px; border:1px solid var(--border); overflow:hidden; margin-bottom:18px; }
.profile-menu-item { display:flex; align-items:center; gap:12px; padding:13px 15px; cursor:pointer; border:none; background:white; width:100%; text-align:left; border-bottom:1px solid var(--border); transition:background 0.15s; }
.profile-menu-item:last-child { border-bottom:none; }
.profile-menu-item:active { background:var(--bg); }
.pm-ico { width:34px; height:34px; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:15px; flex-shrink:0; }
.profile-menu-label { font-size:13px; font-weight:600; color:var(--dark); flex:1; }

/* ══════════════════════════════════
   BOTTOM NAV
══════════════════════════════════ */
.bottom-nav {
  position:fixed; bottom:0; left:50%; transform:translateX(-50%);
  width:100%; max-width:430px; background:var(--white);
  padding:8px 20px 20px; display:flex; justify-content:space-around;
  border-top:1px solid var(--border); z-index:100;
}
.nav-btn { display:flex; flex-direction:column; align-items:center; gap:3px; cursor:pointer; padding:4px 12px; border:none; background:none; }
.nav-btn i { font-size:19px; color:var(--gray); transition:color 0.2s; }
.nav-btn span { font-size:9.5px; font-weight:600; color:var(--gray); }
.nav-btn.on i { color:var(--orange); }
.nav-btn.on span { color:var(--orange); }

/* ══════════════════════════════════
   TOAST
══════════════════════════════════ */
.toast {
  position:fixed; bottom:85px; left:50%; transform:translateX(-50%);
  background:var(--dark); color:white; padding:11px 22px;
  border-radius:40px; font-size:12px; font-weight:600; z-index:300;
  display:flex; align-items:center; gap:7px; white-space:nowrap;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
  animation: toastIn 0.3s ease;
}
@keyframes toastIn { from{opacity:0;transform:translateX(-50%) translateY(16px)} to{opacity:1;transform:translateX(-50%) translateY(0)} }

.spinner { display:inline-block; width:18px; height:18px; border:2.5px solid rgba(255,255,255,0.35); border-top-color:white; border-radius:50%; animation:spin 0.7s linear infinite; }
@keyframes spin { to{transform:rotate(360deg)} }
</style>
</head>
<body>

<!-- ════════════ HOME PAGE ════════════ -->
<div class="page active" id="page-home">
  <div class="header">
    <div class="header-top">
      <div>
        <div class="header-greet"><?= $greet ?> 👋</div>
        <div class="header-name">
          Recursive Restaurant
          <span class="table-chip"><i class="fas fa-chair" style="font-size:9px"></i> T<?= $tableNo ?></span>
        </div>
      </div>
      <div class="header-actions">
        <button class="h-btn bell" onclick="goPage('page-assist')">
          <i class="fas fa-bell"></i>
          <span class="h-badge" id="assist-badge" style="display:none">!</span>
        </button>
        <button class="h-btn cart" onclick="goPage('page-cart')">
          <i class="fas fa-shopping-bag"></i>
          <span class="h-badge" id="nav-badge">0</span>
        </button>
      </div>
    </div>
    <div class="search-bar">
      <i class="fas fa-search"></i>
      <input type="text" placeholder="Search dishes, beverages..." id="search-input" oninput="doSearch()">
    </div>
  </div>

  <!-- Veg/NonVeg Filter Bar -->
  <div class="filter-bar" id="filter-bar">
    <div class="veg-toggle-wrap" id="veg-toggle" onclick="toggleVeg()">
      <div class="veg-square veg"></div>
      <div class="toggle-switch" id="veg-switch"></div>
      <span class="veg-toggle-label">Veg</span>
    </div>
    <div class="veg-toggle-wrap" id="nonveg-toggle" onclick="toggleNonVeg()">
      <div class="veg-square nonveg"></div>
      <div class="toggle-switch" id="nonveg-switch"></div>
      <span class="veg-toggle-label">Non-Veg</span>
    </div>
    <div class="rating-filter" id="rating-filter" onclick="toggleRatingFilter()">
      <i class="fas fa-star"></i> 4.0+
    </div>
  </div>

  <!-- Hero Banner -->
  <div style="margin:12px 16px; border-radius:var(--radius); overflow:hidden; position:relative; height:148px;">
    <div id="hero-slides" style="display:flex; height:100%; transition:transform 0.5s cubic-bezier(.4,0,.2,1)">
      <div style="min-width:100%;height:100%;position:relative;display:flex;align-items:center;padding:18px;">
        <img src="https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=600&q=80" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'">
        <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.68) 0%,rgba(0,0,0,0.15) 65%,transparent 100%)"></div>
        <div style="position:relative;z-index:2">
          <div style="font-size:10px;font-weight:700;color:var(--orange);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:3px">Today's Special</div>
          <div style="font-family:var(--font-serif);font-size:22px;color:white;line-height:1.15">Fragrant <em style="color:#FFC542;font-style:normal">Biryani</em></div>
          <div style="font-size:11px;color:rgba(255,255,255,0.8);margin-top:3px;font-weight:500">Fresh & Aromatic. Order Now!</div>
        </div>
      </div>
      <div style="min-width:100%;height:100%;position:relative;display:flex;align-items:center;padding:18px;">
        <img src="https://images.unsplash.com/photo-1598103442097-8b74394b95c3?w=600&q=80" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'">
        <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.68) 0%,rgba(0,0,0,0.15) 65%,transparent 100%)"></div>
        <div style="position:relative;z-index:2">
          <div style="font-size:10px;font-weight:700;color:#FFC542;text-transform:uppercase;letter-spacing:1.2px;margin-bottom:3px">Bestseller</div>
          <div style="font-family:var(--font-serif);font-size:22px;color:white;line-height:1.15">Crispy <em style="color:#FC8019;font-style:normal">Chicken 65</em></div>
          <div style="font-size:11px;color:rgba(255,255,255,0.8);margin-top:3px;font-weight:500">Spicy. Crunchy. Irresistible!</div>
        </div>
      </div>
      <div style="min-width:100%;height:100%;position:relative;display:flex;align-items:center;padding:18px;">
        <img src="https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=600&q=80" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'">
        <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.68) 0%,rgba(0,0,0,0.15) 65%,transparent 100%)"></div>
        <div style="position:relative;z-index:2">
          <div style="font-size:10px;font-weight:700;color:#4CAF50;text-transform:uppercase;letter-spacing:1.2px;margin-bottom:3px">Morning Delight</div>
          <div style="font-family:var(--font-serif);font-size:22px;color:white;line-height:1.15">Crispy <em style="color:#FFC542;font-style:normal">Masala Dosa</em></div>
          <div style="font-size:11px;color:rgba(255,255,255,0.8);margin-top:3px;font-weight:500">South Indian Classic. Must Try!</div>
        </div>
      </div>
    </div>
    <div id="hero-dots" style="position:absolute;bottom:10px;left:50%;transform:translateX(-50%);display:flex;gap:5px;z-index:3"></div>
  </div>

  <div class="section-header"><div class="sec-title">Categories</div></div>
  <div class="cats-row" id="cats-row"></div>

  <div class="section-header">
    <div class="sec-title" id="popular-section-title">🔥 Popular Picks</div>
    <button class="see-all-btn" onclick="filterCat('all')">See All</button>
  </div>
  <div class="pop-scroll" id="pop-scroll"></div>

  <div class="section-header">
    <div class="sec-title" id="menu-section-title">Full Menu</div>
  </div>
  <div class="menu-list" id="menu-list"></div>
</div>

<!-- ════════════ CART PAGE ════════════ -->
<div class="page" id="page-cart">
  <div class="cart-header">
    <button class="back-btn" onclick="goPage('page-home')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">My Cart</div>
    <div class="items-count-tag" id="cart-count-tag">0 items</div>
  </div>
  <div id="cart-body"></div>
</div>

<!-- ════════════ PAYMENT PAGE ════════════ -->
<div class="page" id="page-payment">
  <div class="cart-header">
    <button class="back-btn" onclick="goPage('page-cart')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">Payment</div>
    <div style="margin-left:auto;font-size:18px">🔒</div>
  </div>
  <div id="payment-body"></div>
</div>

<!-- ════════════ STATUS PAGE ════════════ -->
<div class="page" id="page-status">
  <div class="cart-header">
    <button class="back-btn" onclick="goPage('page-home')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">Order Status</div>
    <button onclick="pollStatus()" style="margin-left:auto;background:var(--orange-pale);color:var(--orange-dark);border:none;border-radius:8px;padding:5px 11px;font-family:var(--font);font-size:12px;font-weight:600;cursor:pointer"><i class="fas fa-sync-alt"></i> Refresh</button>
  </div>
  <div class="status-wrap">
    <div class="status-card">
      <div class="s-icon" id="s-icon">⏳</div>
      <div class="s-label">Current Status</div>
      <div class="s-value" id="s-value">Pending</div>
      <div class="s-orderid" id="s-orderid">Waiting for order...</div>
    </div>
    <div class="prog-steps" id="prog-steps"></div>
    <button class="pay-from-status" id="pay-from-status" onclick="goPayment()" style="display:none"><i class="fas fa-credit-card"></i> Pay Bill Now</button>
  </div>
</div>

<!-- ════════════ ASSIST PAGE ════════════ -->
<div class="page" id="page-assist">
  <div class="cart-header">
    <button class="back-btn" onclick="goPage('page-home')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">Assistance</div>
  </div>
  <div class="assist-list">
    <div class="assist-card" id="ac-Waiter" onclick="callAssist('Waiter',this)">
      <div class="assist-icon-wrap ai-orange"><i class="fas fa-user-tie"></i></div>
      <div class="assist-info"><h3>Call Waiter</h3><p>Request a waiter at your table</p></div>
      <i class="fas fa-chevron-right assist-arr"></i>
    </div>
    <div class="assist-card" id="ac-Water" onclick="callAssist('Water',this)">
      <div class="assist-icon-wrap ai-blue"><i class="fas fa-tint"></i></div>
      <div class="assist-info"><h3>Request Water</h3><p>Get fresh water for your table</p></div>
      <i class="fas fa-chevron-right assist-arr"></i>
    </div>
    <div class="assist-card" id="ac-Bill" onclick="callAssist('Bill',this)">
      <div class="assist-icon-wrap ai-green"><i class="fas fa-file-invoice-dollar"></i></div>
      <div class="assist-info"><h3>Request Bill</h3><p>Get your bill ready to pay</p></div>
      <i class="fas fa-chevron-right assist-arr"></i>
    </div>
    <div class="assist-card" id="ac-Cutlery" onclick="callAssist('Cutlery',this)">
      <div class="assist-icon-wrap ai-yellow"><i class="fas fa-utensils"></i></div>
      <div class="assist-info"><h3>Request Cutlery</h3><p>Need extra cutlery or napkins?</p></div>
      <i class="fas fa-chevron-right assist-arr"></i>
    </div>
    <div class="assist-card" onclick="goPage('page-combo')">
      <div class="assist-icon-wrap ai-orange"><i class="fas fa-bolt"></i></div>
      <div class="assist-info"><h3>Fast Combo Orders</h3><p>Quick preset combo meals</p></div>
      <i class="fas fa-chevron-right assist-arr"></i>
    </div>
  </div>
</div>

<!-- ════════════ COMBO PAGE ════════════ -->
<div class="page" id="page-combo">
  <div class="cart-header">
    <button class="back-btn" onclick="goPage('page-assist')"><i class="fas fa-arrow-left"></i></button>
    <div class="cart-title">Fast Combos</div>
  </div>
  <div class="combo-list" id="combo-list"></div>
</div>

<!-- ════════════ PROFILE PAGE ════════════ -->
<div class="page" id="page-profile">
  <div class="cart-header">
    <div class="cart-title">Profile</div>
  </div>
  <div class="profile-content">
    <div class="profile-hero-card">
      <div class="profile-avatar">👤</div>
      <div class="profile-hero-info">
        <h2>Guest User</h2>
        <p>Dine-in Customer</p>
        <div class="profile-table-chip"><i class="fas fa-chair" style="font-size:9px"></i> Table <?= $tableNo ?></div>
      </div>
    </div>
    <div class="profile-section-label">Quick Actions</div>
    <div class="profile-menu" style="margin-bottom:18px">
      <button class="profile-menu-item" onclick="goPage('page-status')">
        <div class="pm-ico" style="background:#FFF0E8">📦</div>
        <div class="profile-menu-label">My Orders</div>
        <i class="fas fa-chevron-right" style="color:var(--gray);font-size:11px"></i>
      </button>
      <button class="profile-menu-item" onclick="goPayment()">
        <div class="pm-ico" style="background:#EAF6E8">💳</div>
        <div class="profile-menu-label">Pay Bill</div>
        <i class="fas fa-chevron-right" style="color:var(--gray);font-size:11px"></i>
      </button>
      <button class="profile-menu-item" onclick="goPage('page-assist')">
        <div class="pm-ico" style="background:#EEF4FF">🔔</div>
        <div class="profile-menu-label">Request Assistance</div>
        <i class="fas fa-chevron-right" style="color:var(--gray);font-size:11px"></i>
      </button>
      <button class="profile-menu-item" onclick="goPage('page-combo')">
        <div class="pm-ico" style="background:#FFF8E6">⚡</div>
        <div class="profile-menu-label">Fast Combos</div>
        <i class="fas fa-chevron-right" style="color:var(--gray);font-size:11px"></i>
      </button>
    </div>
    <div class="profile-section-label">Info</div>
    <div class="profile-menu">
      <div class="profile-menu-item">
        <div class="pm-ico" style="background:#FFF8E6;overflow:hidden;padding:0"><img src="logo.png" style="width:100%;height:100%;object-fit:cover;border-radius:9px"></div>
        <div class="profile-menu-label">Restaurant</div>
        <span style="color:var(--gray);font-size:11px;font-weight:500">Recursive Restaurant</span>
      </div>
      <div class="profile-menu-item">
        <div class="pm-ico" style="background:#F3E8FF">📶</div>
        <div class="profile-menu-label">Table Number</div>
        <span style="color:var(--orange);font-size:13px;font-weight:700">#<?= $tableNo ?></span>
      </div>
    </div>
  </div>
</div>

<!-- ════════════ BOTTOM NAV ════════════ -->
<div class="bottom-nav" id="main-nav">
  <button class="nav-btn on" onclick="navTo('page-home',this)"><i class="fas fa-home"></i><span>Home</span></button>
  <button class="nav-btn" onclick="navTo('page-cart',this)"><i class="fas fa-shopping-bag"></i><span>Cart</span></button>
  <button class="nav-btn" onclick="navTo('page-status',this)"><i class="fas fa-receipt"></i><span>Orders</span></button>
  <button class="nav-btn" onclick="navTo('page-assist',this)"><i class="fas fa-bell"></i><span>Help</span></button>
  <button class="nav-btn" onclick="navTo('page-profile',this)"><i class="fas fa-user"></i><span>Profile</span></button>
</div>

<script>
const TABLE_NO = <?= $tableNo ?>;

const menuData = <?php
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
    'popular'  => (bool)(int)$get(['is_popular','popular','featured'], 0),
    'is_veg'   => (bool)(int)$get(['is_veg','veg','vegetarian'], 1),
    'prep_time'=> (int)$get(['prep_time','preptime'], 0),
    'is_fast'  => (bool)(int)$get(['is_fast','fast'], 0),
  ];
}
echo json_encode($mapped, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>;

// ── Category Config ──
const catConfig = {
  'Starters'    : { emoji:'🍢', img:'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=120&q=75' },
  'Main Course' : { emoji:'🍛', img:'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=120&q=75' },
  'Biryani'     : { emoji:'🍚', img:'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=120&q=75' },
  'Seafood'     : { emoji:'🦐', img:'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=120&q=75' },
  'Fast Food'   : { emoji:'🍔', img:'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=120&q=75' },
  'Desserts'    : { emoji:'🍮', img:'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=120&q=75' },
  'Beverages'   : { emoji:'🥤', img:'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=120&q=75' },
  'Rice'        : { emoji:'🍚', img:'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=120&q=75' },
  'Curry'       : { emoji:'🍛', img:'https://images.unsplash.com/photo-1547592180-85f173990554?w=120&q=75' },
  'Chicken'     : { emoji:'🍗', img:'https://images.unsplash.com/photo-1598103442097-8b74394b95c3?w=120&q=75' },
  'Salads'      : { emoji:'🥗', img:'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=120&q=75' },
};

// ── Food image map ──
const foodImgMap = {
  'Masala Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Ghee Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Onion Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Plain Dosa':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Idli':'https://images.unsplash.com/photo-1630383249896-424e482df921?w=400&q=80',
  'Idly':'https://images.unsplash.com/photo-1630383249896-424e482df921?w=400&q=80',
  'Vada':'https://images.unsplash.com/photo-1630383249896-424e482df921?w=400&q=80',
  'Medu Vada':'https://images.unsplash.com/photo-1630383249896-424e482df921?w=400&q=80',
  'Pongal':'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=400&q=80',
  'Ven Pongal':'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=400&q=80',
  'Upma':'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=400&q=80',
  'Uttapam':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Appam':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Parotta':'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=400&q=80',
  'Samosa':'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=400&q=80',
  'Poori':'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=400&q=80',
  'Chapati':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Chapathi':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Naan':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Garlic Naan':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Roti':'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
  'Paneer Tikka':'https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?w=400&q=80',
  'Palak Paneer':'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400&q=80',
  'Paneer Butter Masala':'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?w=400&q=80',
  'Dal Makhani':'https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=400&q=80',
  'Sambar':'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80',
  'Rasam':'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80',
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
  'Fried Rice':'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=400&q=80',
  'Chicken Fried Rice':'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80',
  'Curd Rice':'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=400&q=80',
  'Lemon Rice':'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=400&q=80',
  'Jeera Rice':'https://images.unsplash.com/photo-1536304929831-ee1ca9d44906?w=400&q=80',
  'Prawn Masala':'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',
  'Prawn Fry':'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',
  'Crab Masala':'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=400&q=80',
  'Fish Fry':'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=400&q=80',
  'Fish Curry':'https://images.unsplash.com/photo-1625398407796-82650a8c135f?w=400&q=80',
  'Veg Burger':'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80',
  'Chicken Burger':'https://images.unsplash.com/photo-1561758033-d89a9ad46330?w=400&q=80',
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
  'Gobi Manchurian':'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=400&q=80',
};

function getImg(item) {
  if (foodImgMap[item.name]) return foodImgMap[item.name];
  for (const k of Object.keys(foodImgMap)) {
    if (item.name.toLowerCase().includes(k.toLowerCase()) || k.toLowerCase().includes(item.name.toLowerCase())) return foodImgMap[k];
  }
  if (item.image && item.image.startsWith('http')) return item.image;
  const cfg = catConfig[item.cat];
  if (cfg && cfg.img) return cfg.img;
  return 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&q=80';
}

// ── STATE ──
let cart = {};
let activeCat = 'all';
let vegFilter = false;   // true = show only veg
let nonvegFilter = false; // true = show only non-veg
let ratingFilter = false; // true = show only 4.0+
let currentOrderId = null;
let statusTimer = null;
let sentAssist = new Set();
let heroIdx = 0, heroTimer = null;
let selPayMethod = 'upi';
let selTip = 0;
let pendingTotal = 0;

const allData = menuData.length > 0 ? menuData : getDemoMenu();

// ── INIT ──
window.onload = () => {
  renderCats();
  renderPopular(allData);
  renderMenuList(allData);
  renderCombos();
  checkStoredOrder();
  initHeroSlider();
};

// ── HERO SLIDER ──
function initHeroSlider() {
  const slides = document.getElementById('hero-slides');
  const count = slides.children.length;
  const dotsEl = document.getElementById('hero-dots');
  for (let i = 0; i < count; i++) {
    const d = document.createElement('div');
    d.className = 'h-dot' + (i === 0 ? ' on' : '');
    d.onclick = () => goHeroSlide(i);
    dotsEl.appendChild(d);
  }
  heroTimer = setInterval(() => goHeroSlide((heroIdx + 1) % count), 4500);
}
function goHeroSlide(idx) {
  heroIdx = idx;
  document.getElementById('hero-slides').style.transform = `translateX(-${idx * 100}%)`;
  document.querySelectorAll('.h-dot').forEach((d, i) => d.classList.toggle('on', i === idx));
}

// ── VEG/NONVEG TOGGLES ──
function toggleVeg() {
  if (nonvegFilter) { nonvegFilter = false; document.getElementById('nonveg-toggle').classList.remove('active-nonveg'); }
  vegFilter = !vegFilter;
  const el = document.getElementById('veg-toggle');
  el.classList.toggle('active-veg', vegFilter);
  applyFilters();
}
function toggleNonVeg() {
  if (vegFilter) { vegFilter = false; document.getElementById('veg-toggle').classList.remove('active-veg'); }
  nonvegFilter = !nonvegFilter;
  const el = document.getElementById('nonveg-toggle');
  el.classList.toggle('active-nonveg', nonvegFilter);
  applyFilters();
}
function toggleRatingFilter() {
  ratingFilter = !ratingFilter;
  document.getElementById('rating-filter').classList.toggle('active', ratingFilter);
  applyFilters();
}

function applyFilters() {
  const base = activeCat === 'all' ? allData : allData.filter(f => f.cat === activeCat);
  const q = document.getElementById('search-input').value.toLowerCase();
  let res = base;
  if (vegFilter) res = res.filter(f => f.is_veg);
  if (nonvegFilter) res = res.filter(f => !f.is_veg);
  if (ratingFilter) res = res.filter(f => f.rating >= 4.0);
  if (q) res = res.filter(f => f.name.toLowerCase().includes(q) || (f.desc||'').toLowerCase().includes(q));
  renderPopular(res);
  renderMenuList(res);
}

function doSearch() { applyFilters(); }

// ── CATEGORIES ──
function renderCats() {
  const dataCats = [...new Set(allData.map(f => f.cat))];
  const cats = ['all', ...dataCats];
  const row = document.getElementById('cats-row');
  row.innerHTML = cats.map(cat => {
    const isAll = cat === 'all';
    const cfg = catConfig[cat] || { emoji:'🍽️', img:'' };
    const count = isAll ? allData.length : allData.filter(f => f.cat === cat).length;
    if (!isAll && count === 0) return '';
    return `
    <div class="cat-pill ${isAll?'on':''}" onclick="filterCat('${cat}',this)" id="cp-${cat.replace(/\s/g,'_')}">
      <div class="cat-img">
        ${isAll ? `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:28px;background:linear-gradient(135deg,#FFF3E8,#FFE0C4)">🍽️</div>`
                : cfg.img ? `<img src="${cfg.img}" alt="${cat}" loading="lazy" onerror="this.parentElement.innerHTML='<div style=display:flex;align-items:center;justify-content:center;height:100%;font-size:28px>${cfg.emoji}</div>'">`
                          : `<div style="display:flex;align-items:center;justify-content:center;height:100%;font-size:28px">${cfg.emoji}</div>`}
      </div>
      <div class="cat-label">${isAll ? 'All' : cat}</div>
      <div class="cat-count-badge">${count}</div>
    </div>`;
  }).join('');
}

function filterCat(cat, el) {
  activeCat = cat;
  document.querySelectorAll('.cat-pill').forEach(c => c.classList.remove('on'));
  if (el) el.classList.add('on');
  else { const cp = document.getElementById('cp-' + cat.replace(/\s/g,'_')); if (cp) cp.classList.add('on'); }
  document.getElementById('menu-section-title').textContent = cat === 'all' ? 'Full Menu' : cat;
  applyFilters();
}

// ── POPULAR ──
function renderPopular(data) {
  const pop = data.filter(f => f.popular).slice(0, 10);
  const el = document.getElementById('pop-scroll');
  if (pop.length === 0) { el.innerHTML = ''; return; }
  el.innerHTML = pop.map(f => {
    const img = getImg(f);
    const badgeCls = getBadgeCls(f.badge);
    return `
    <div class="pop-card" onclick="quickAdd(${f.id})">
      <div class="pop-card-img">
        <img src="${img}" alt="${f.name}" loading="lazy" onerror="this.parentElement.innerHTML='<div style=display:flex;align-items:center;justify-content:center;height:100%;font-size:44px>🍽️</div>'">
        <div class="pop-veg-indicator ${f.is_veg?'veg':'nonveg'}"></div>
        ${f.badge ? `<div class="pop-offer-badge">${f.badge}</div>` : ''}
      </div>
      <div class="pop-card-body">
        <div class="pop-name">${f.name}</div>
        <div class="pop-rating"><i class="fas fa-star"></i> ${f.rating}${f.is_fast?'  <span style="font-size:9px;color:#F59E0B;font-weight:700">⚡Fast</span>':''}</div>
        <div class="pop-bottom">
          <div class="pop-price">₹${f.price}</div>
          <div class="pop-add" onclick="event.stopPropagation();quickAdd(${f.id})">+</div>
        </div>
      </div>
    </div>`;
  }).join('');
}

function getBadgeCls(badge) {
  if (!badge) return '';
  const b = badge.toLowerCase();
  if (b === 'hot') return 'badge-hot';
  if (b.includes('chef')) return 'badge-chef';
  if (b === 'new') return 'badge-new';
  if (b === 'special') return 'badge-special';
  return 'badge-bestseller';
}

// ── MENU LIST ──
function renderMenuList(data) {
  const el = document.getElementById('menu-list');
  if (!data || data.length === 0) {
    el.innerHTML = `<div class="no-items"><span class="ni-icon">🔍</span>No items match your filter</div>`;
    return;
  }

  if (activeCat !== 'all') {
    el.innerHTML = data.map(f => menuCard(f)).join('');
    return;
  }

  const groups = {};
  data.forEach(f => { if (!groups[f.cat]) groups[f.cat] = []; groups[f.cat].push(f); });
  const catOrder = ['Starters','Main Course','Biryani','Seafood','Fast Food','Desserts','Beverages','Rice','Curry','Chicken','Salads'];
  const orderedCats = [...catOrder.filter(c => groups[c]), ...Object.keys(groups).filter(c => !catOrder.includes(c))];

  el.innerHTML = orderedCats.map(cat => {
    const items = groups[cat];
    const cfg = catConfig[cat] || { emoji:'🍽️' };
    return `
      <div class="cat-group-header">
        <span class="cat-group-name">${cfg.emoji} ${cat}</span>
        <div class="cat-group-line"></div>
        <span class="cat-group-count">${items.length} items</span>
      </div>
      ${items.map(f => menuCard(f)).join('')}
    `;
  }).join('');
}

function menuCard(f) {
  const qty = cart[f.id] || 0;
  const img = getImg(f);
  const badgeCls = getBadgeCls(f.badge);
  return `
  <div class="menu-item">
    <div class="menu-item-left">
      <div class="menu-item-top">
        <div class="vi ${f.is_veg?'veg':'nonveg'}"></div>
        ${f.badge ? `<span class="menu-item-badge ${badgeCls}">${f.badge}</span>` : ''}
        ${f.is_fast ? `<span class="fast-badge">⚡ Fast</span>` : ''}
      </div>
      <div class="menu-name">${f.name}</div>
      <div class="menu-desc">${f.desc || 'A delicious dish from our kitchen'}</div>
      <div class="menu-meta">
        <span class="menu-price">₹${f.price}</span>
        <span class="menu-stars"><i class="fas fa-star"></i> ${f.rating}</span>
        ${f.prep_time > 0 ? `<span class="menu-time">⏱ ${f.prep_time}m</span>` : ''}
      </div>
    </div>
    <div class="menu-item-right">
      <div class="menu-img-wrap">
        <img src="${img}" alt="${f.name}" loading="lazy" onerror="this.parentElement.innerHTML='<div style=display:flex;align-items:center;justify-content:center;height:100%;font-size:38px>🍽️</div>'">
      </div>
      ${qty > 0
        ? `<div class="add-ctrl">
             <button class="qty-minus" onclick="changeQty(${f.id},-1)">−</button>
             <span class="qty-num" id="qn-${f.id}">${qty}</span>
             <button class="qty-plus" onclick="changeQty(${f.id},+1)">+</button>
           </div>`
        : `<button class="add-btn-simple" onclick="addItem(${f.id})"><i class="fas fa-plus"></i> Add</button>`
      }
    </div>
  </div>`;
}

// ── CART OPS ──
function addItem(id) { cart[id] = (cart[id] || 0) + 1; updateBadge(); showToast('✅ Added to cart'); refreshList(); }
function quickAdd(id) { addItem(id); }
function changeQty(id, d) {
  cart[id] = Math.max(0, (cart[id] || 0) + d);
  if (cart[id] === 0) delete cart[id];
  updateBadge(); refreshList();
}
function refreshList() {
  const data = activeCat === 'all' ? allData : allData.filter(f => f.cat === activeCat);
  let res = data;
  if (vegFilter) res = res.filter(f => f.is_veg);
  if (nonvegFilter) res = res.filter(f => !f.is_veg);
  if (ratingFilter) res = res.filter(f => f.rating >= 4.0);
  const q = document.getElementById('search-input').value.toLowerCase();
  if (q) res = res.filter(f => f.name.toLowerCase().includes(q));
  renderMenuList(res);
}
function updateBadge() {
  const total = Object.values(cart).reduce((a, b) => a + b, 0);
  document.getElementById('nav-badge').textContent = total;
  document.getElementById('cart-count-tag').textContent = total + ' item' + (total !== 1 ? 's' : '');
}

// ── CART RENDER ──
function renderCart() {
  const keys = Object.keys(cart).map(Number);
  const body = document.getElementById('cart-body');
  if (keys.length === 0) {
    body.innerHTML = `
      <div class="empty-cart">
        <div style="font-size:70px">🛒</div>
        <h3>Your cart is empty</h3>
        <p>Add some delicious food to get started!</p>
        <button class="go-menu" onclick="goPage('page-home')">Browse Menu</button>
      </div>`;
    return;
  }
  const items = keys.map(id => ({ ...allData.find(f => f.id === id), qty: cart[id] }));
  const subtotal = items.reduce((s, i) => s + i.price * i.qty, 0);
  const tax = Math.round(subtotal * 0.05);
  const svc = 30;
  const total = subtotal + tax + svc;
  body.innerHTML = `
    <div class="cart-list">
      ${items.map(i => {
        const img = getImg(i);
        return `
        <div class="cart-item">
          <div class="cart-item-img"><img src="${img}" alt="${i.name}" loading="lazy" onerror="this.parentElement.innerHTML='<div style=display:flex;align-items:center;justify-content:center;height:100%;font-size:28px>🍽️</div>'"></div>
          <div class="cart-item-info">
            <div class="cart-item-name">${i.name}</div>
            <div class="cart-item-price">₹${i.price} × ${i.qty} = ₹${i.price * i.qty}</div>
          </div>
          <div>
            <button class="cart-del-btn" onclick="delItem(${i.id})" style="margin-bottom:8px"><i class="fas fa-trash-alt"></i></button>
            <div class="add-ctrl">
              <button class="qty-minus" onclick="cartQty(${i.id},-1)">−</button>
              <span class="qty-num">${i.qty}</span>
              <button class="qty-plus" onclick="cartQty(${i.id},+1)">+</button>
            </div>
          </div>
        </div>`;
      }).join('')}
    </div>
    <div class="summary-box">
      <div class="s-row"><span>Subtotal</span><span>₹${subtotal}</span></div>
      <div class="s-row"><span>Taxes & Charges (5%)</span><span>₹${tax}</span></div>
      <div class="s-row"><span>Service Charge</span><span>₹${svc}</span></div>
      <div class="s-row total"><span>To Pay</span><span>₹${total}</span></div>
    </div>
    <div class="special-inp">
      <textarea rows="2" placeholder="Any special instructions? (optional)" id="special-instr"></textarea>
    </div>
    <button class="order-btn" id="place-btn" onclick="placeOrder(${total})">
      <i class="fas fa-check-circle"></i> Place Order · ₹${total}
    </button>
    <button class="pay-btn" onclick="directPay(${total})">
      <i class="fas fa-credit-card"></i> Pay Now · ₹${total}
    </button>
    <div style="height:80px"></div>`;
}
function delItem(id) { delete cart[id]; updateBadge(); renderCart(); }
function cartQty(id, d) { cart[id] = Math.max(1, (cart[id]||1)+d); updateBadge(); renderCart(); }
function directPay(total) { pendingTotal = total; renderPayPage(total); goPage('page-payment'); }

// ── NAVIGATION ──
function goPage(id) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  if (id === 'page-cart') renderCart();
  if (id === 'page-status') { renderStatus(); startPoll(); } else stopPoll();
  window.scrollTo(0, 0);
}
function navTo(id, btn) {
  document.querySelectorAll('.nav-btn').forEach(n => n.classList.remove('on'));
  btn.classList.add('on');
  goPage(id);
}
function goPayment() {
  const keys = Object.keys(cart).map(Number);
  let total = 0;
  if (keys.length > 0) {
    const items = keys.map(id => ({ ...allData.find(f => f.id === id), qty: cart[id] }));
    const sub = items.reduce((s, i) => s + i.price * i.qty, 0);
    total = sub + Math.round(sub * 0.05) + 30;
  } else {
    total = parseInt(localStorage.getItem('mk_order_total') || '0');
  }
  pendingTotal = total;
  renderPayPage(total);
  goPage('page-payment');
}

// ── PLACE ORDER ──
async function placeOrder(total) {
  const keys = Object.keys(cart).map(Number);
  if (!keys.length) return;
  const btn = document.getElementById('place-btn');
  btn.disabled = true;
  btn.innerHTML = '<div class="spinner"></div> Placing Order...';
  const itemNames = keys.map(id => { const it = allData.find(f => f.id === id); return it ? `${it.name} x${cart[id]}` : ''; }).filter(Boolean).join(', ');
  const instr = document.getElementById('special-instr')?.value || '';
  const fd = new FormData();
  fd.append('table_no', TABLE_NO); fd.append('items', itemNames);
  fd.append('total_price', total); fd.append('instructions', instr);
  keys.forEach(id => { fd.append('item_ids[]', id); fd.append('item_qtys[]', cart[id]); });
  try {
    const res = await fetch('place_order.php', { method:'POST', body:fd });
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
  } catch(e) {
    currentOrderId = 'DEMO' + Math.floor(Math.random() * 9000 + 1000);
    localStorage.setItem('mk_order_id', currentOrderId);
    localStorage.setItem('mk_order_total', total);
    cart = {}; updateBadge();
    showToast('🎉 Order placed! #' + currentOrderId);
    setTimeout(() => goPage('page-status'), 700);
  }
}

// ── PAYMENT PAGE ──
function renderPayPage(total) {
  selPayMethod = 'upi'; selTip = 0;
  document.getElementById('payment-body').innerHTML = `
  <div id="pay-main">
    <div class="pay-wrap">
      <div class="pay-total-card">
        <div class="pay-total-label">AMOUNT TO PAY</div>
        <div class="pay-total-amt" id="pay-amt">₹${total}</div>
        <div class="pay-total-sub">Table #${TABLE_NO} · Recursive Restaurant</div>
      </div>
      <div class="pay-sec-title">Add a Tip 💝</div>
      <div class="tips-row">
        ${[0,20,50,100].map(t => `<button class="tip-btn${t===0?' sel':''}" onclick="selTipFn(${t},this,${total})">${t===0?'No Tip':'₹'+t}</button>`).join('')}
      </div>
      <div class="pay-sec-title">Payment Method</div>
      <div class="pay-methods">
        <div class="pay-method sel" id="pm-upi" onclick="selPM('upi')">
          <div class="pm-icon" style="background:#E8F5E9"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo-vector.svg/200px-UPI-Logo-vector.svg.png" style="width:36px;height:auto" alt="UPI" onerror="this.parentElement.innerHTML='💳'"></div>
          <div class="pm-info"><h4>UPI Payment</h4><p>GPay, PhonePe, Paytm, BHIM</p></div>
          <div class="pm-radio"></div>
        </div>
        <div class="pay-method" id="pm-card" onclick="selPM('card')">
          <div class="pm-icon" style="background:#EDE7F6"><i class="fas fa-credit-card" style="color:#7B1FA2;font-size:20px"></i></div>
          <div class="pm-info"><h4>Debit / Credit Card</h4><p>Visa, Mastercard, RuPay</p></div>
          <div class="pm-radio"></div>
        </div>
        <div class="pay-method" id="pm-cash" onclick="selPM('cash')">
          <div class="pm-icon" style="background:#E8F5E9"><i class="fas fa-money-bill-wave" style="color:#2E7D32;font-size:20px"></i></div>
          <div class="pm-info"><h4>Pay at Counter</h4><p>Cash / POS at billing desk</p></div>
          <div class="pm-radio"></div>
        </div>
        <div class="pay-method" id="pm-wallet" onclick="selPM('wallet')">
          <div class="pm-icon" style="background:#FFF8E1"><i class="fas fa-wallet" style="color:#F57F17;font-size:20px"></i></div>
          <div class="pm-info"><h4>Digital Wallet</h4><p>Paytm Wallet, Amazon Pay</p></div>
          <div class="pm-radio"></div>
        </div>
      </div>
      <div class="upi-wrap show" id="upi-wrap">
        <label>UPI ID</label>
        <input type="text" id="upi-id" placeholder="yourname@upi" autocomplete="off">
        <div style="font-size:11px;color:var(--gray);font-weight:500;margin-bottom:8px">Or pay with app</div>
        <div style="display:flex;gap:12px">
          <div style="display:flex;flex-direction:column;align-items:center;gap:4px;cursor:pointer" onclick="showToast('Opening GPay...')">
            <div style="width:46px;height:46px;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1)"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f2/Google_Pay_Logo.svg/200px-Google_Pay_Logo.svg.png" style="width:100%;height:100%;object-fit:cover" alt="GPay" onerror="this.parentElement.textContent='G'"></div>
            <span style="font-size:10px;color:var(--gray);font-weight:600">GPay</span>
          </div>
          <div style="display:flex;flex-direction:column;align-items:center;gap:4px;cursor:pointer" onclick="showToast('Opening PhonePe...')">
            <div style="width:46px;height:46px;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1)"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/71/PhonePe_Logo.png/200px-PhonePe_Logo.png" style="width:100%;height:100%;object-fit:cover" alt="PhonePe" onerror="this.parentElement.textContent='P'"></div>
            <span style="font-size:10px;color:var(--gray);font-weight:600">PhonePe</span>
          </div>
          <div style="display:flex;flex-direction:column;align-items:center;gap:4px;cursor:pointer" onclick="showToast('Opening Paytm...')">
            <div style="width:46px;height:46px;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1)"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Paytm_Logo_%28standalone%29.svg/200px-Paytm_Logo_%28standalone%29.svg.png" style="width:100%;height:100%;object-fit:cover" alt="Paytm" onerror="this.parentElement.textContent='P'"></div>
            <span style="font-size:10px;color:var(--gray);font-weight:600">Paytm</span>
          </div>
        </div>
      </div>
      <div class="card-wrap" id="card-wrap">
        <label>Card Number</label>
        <input type="text" id="card-num" placeholder="1234 5678 9012 3456" maxlength="19" oninput="fmtCard(this)">
        <label>Cardholder Name</label>
        <input type="text" id="card-name" placeholder="Name on card">
        <div class="card-row">
          <div style="flex:1"><label>Expiry</label><input type="text" id="card-exp" placeholder="MM/YY" maxlength="5" oninput="fmtExp(this)"></div>
          <div style="flex:1"><label>CVV</label><input type="password" id="card-cvv" placeholder="•••" maxlength="3"></div>
        </div>
      </div>
      <button class="pay-now-btn" id="pay-now-btn" onclick="processPayment()">
        <i class="fas fa-lock"></i> Pay Securely · <span id="pay-btn-amt">₹${total}</span>
      </button>
      <div class="secure-note"><i class="fas fa-shield-alt" style="color:var(--green);font-size:12px"></i> 100% Secure & Encrypted</div>
      <div style="height:80px"></div>
    </div>
  </div>`;
}
function selPM(m) {
  selPayMethod = m;
  ['upi','card','cash','wallet'].forEach(x => document.getElementById('pm-'+x)?.classList.toggle('sel', x===m));
  document.getElementById('upi-wrap')?.classList.toggle('show', m==='upi');
  document.getElementById('card-wrap')?.classList.toggle('show', m==='card');
}
function selTipFn(amt, btn, base) {
  selTip = amt;
  document.querySelectorAll('.tip-btn').forEach(b => b.classList.remove('sel'));
  btn.classList.add('sel');
  const t = base + amt;
  document.getElementById('pay-amt').textContent = '₹'+t;
  document.getElementById('pay-btn-amt').textContent = '₹'+t;
}
function fmtCard(i) { let v=i.value.replace(/\D/g,'').substring(0,16); i.value=v.replace(/(.{4})/g,'$1 ').trim(); }
function fmtExp(i) { let v=i.value.replace(/\D/g,'').substring(0,4); if(v.length>=2) v=v.substring(0,2)+'/'+v.substring(2); i.value=v; }

async function processPayment() {
  const btn = document.getElementById('pay-now-btn');
  btn.disabled = true; btn.innerHTML = '<div class="spinner"></div> Processing...';
  if (selPayMethod === 'cash') { setTimeout(() => showPaySuccess('CASH', pendingTotal+selTip), 1000); return; }
  if (selPayMethod === 'upi') {
    const uid = document.getElementById('upi-id')?.value?.trim();
    if (!uid) { showToast('⚠️ Please enter UPI ID'); btn.disabled=false; btn.innerHTML='<i class="fas fa-lock"></i> Pay Securely · ₹'+(pendingTotal+selTip); return; }
  }
  if (selPayMethod === 'card') {
    const num=document.getElementById('card-num')?.value?.replace(/\s/g,'');
    const name=document.getElementById('card-name')?.value?.trim();
    const exp=document.getElementById('card-exp')?.value?.trim();
    const cvv=document.getElementById('card-cvv')?.value?.trim();
    if (!num||num.length<16||!name||!exp||!cvv||cvv.length<3) { showToast('⚠️ Fill all card details'); btn.disabled=false; btn.innerHTML='<i class="fas fa-lock"></i> Pay Securely · ₹'+(pendingTotal+selTip); return; }
  }
  try {
    const fd=new FormData(); fd.append('table_no',TABLE_NO); fd.append('amount',pendingTotal+selTip); fd.append('method',selPayMethod); fd.append('order_id',currentOrderId||''); fd.append('tip',selTip);
    const res=await fetch('process_payment.php',{method:'POST',body:fd});
    const json=await res.json();
    showPaySuccess(json.ref||'REF'+Date.now(), pendingTotal+selTip);
  } catch(e) { setTimeout(()=>showPaySuccess('REF'+Math.floor(Math.random()*900000+100000),pendingTotal+selTip),1600); }
}
function showPaySuccess(ref, total) {
  const m = {upi:'UPI',card:'Card',cash:'Cash',wallet:'Wallet'}[selPayMethod]||'UPI';
  document.getElementById('payment-body').innerHTML = `
    <div class="pay-success-wrap">
      <div class="pay-success-circle">✅</div>
      <h2>Payment Done! 🎉</h2>
      <p style="color:var(--dark2)">Thank you for dining with us</p>
      <p style="font-size:12px;color:var(--gray)">Paid via ${m}</p>
      <div class="pay-ref">Total Paid: <span>₹${total}</span> &nbsp;|&nbsp; Ref: <span>${ref}</span></div>
      <p style="font-size:11px;color:var(--gray)">Table #${TABLE_NO} · Recursive Restaurant</p>
      <button class="go-home-btn" onclick="payDone()"><i class="fas fa-home"></i> Back to Home</button>
    </div>`;
  localStorage.removeItem('mk_order_id'); localStorage.removeItem('mk_order_total'); currentOrderId=null;
}
function payDone() { cart={}; updateBadge(); goPage('page-home'); navTo('page-home',document.querySelector('.nav-btn')); }

// ── STATUS ──
const statusMap = {
  'Pending':   { icon:'⏳', steps:[true,false,false,false] },
  'Preparing': { icon:'🍳', steps:[true,true,false,false] },
  'Completed': { icon:'✅', steps:[true,true,true,false] },
  'Served':    { icon:'🍽️', steps:[true,true,true,true] },
};
function checkStoredOrder() {
  const saved = localStorage.getItem('mk_order_id');
  const savedTbl = localStorage.getItem('mk_table');
  if (saved && savedTbl == TABLE_NO) currentOrderId = saved;
}
async function pollStatus() {
  if (!currentOrderId) {
    document.getElementById('s-icon').textContent = '📭';
    document.getElementById('s-value').textContent = 'No Active Order';
    document.getElementById('s-orderid').textContent = 'Place an order first';
    document.getElementById('prog-steps').innerHTML = '';
    document.getElementById('pay-from-status').style.display = 'none';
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
  document.getElementById('s-icon').textContent = info.icon;
  document.getElementById('s-value').textContent = status;
  document.getElementById('s-orderid').textContent = `Order #${orderId} · Table ${TABLE_NO}`;
  const names=['Order Placed','Preparing','Ready to Serve','Served'];
  const icons=['📝','🍳','🍽️','✅'];
  const times=['Just now','In the kitchen...','Almost ready!','Enjoy your meal!'];
  document.getElementById('prog-steps').innerHTML = names.map((name,i) => {
    const isDone = info.steps[i] && (i < info.steps.filter(Boolean).length - 1 || status === 'Served');
    const cls = isDone ? 'done' : (info.steps[i] && !isDone ? 'curr' : 'pend');
    return `<div class="prog-row"><div class="prog-line-col"><div class="prog-dot ${cls}">${isDone?'✓':icons[i]}</div>${i<3?`<div class="prog-connector ${isDone?'done':''}"></div>`:''}</div><div class="prog-info"><div class="prog-name">${name}</div><div class="prog-time">${info.steps[i]?times[i]:'Waiting...'}</div></div></div>`;
  }).join('');
  const payBtn = document.getElementById('pay-from-status');
  if (payBtn) payBtn.style.display = (status==='Served'||status==='Completed') ? 'flex' : 'none';
  if (status === 'Served') { localStorage.removeItem('mk_order_id'); currentOrderId = null; }
}
function renderStatus() { pollStatus(); }
function startPoll() { if (!statusTimer) statusTimer = setInterval(pollStatus, 5000); }
function stopPoll() { if (statusTimer) { clearInterval(statusTimer); statusTimer = null; } }

// ── ASSIST ──
async function callAssist(type, cardEl) {
  if (sentAssist.has(type)) { showToast('⚠️ ' + type + ' already requested!'); return; }
  cardEl.style.opacity = '0.6';
  const fd = new FormData(); fd.append('table_no', TABLE_NO); fd.append('request_type', type);
  try {
    const res = await fetch('assistance.php', { method:'POST', body:fd });
    const text = await res.text();
    let ok = true; try { const j = JSON.parse(text); ok = (j.success !== false); } catch(e){}
    if (ok) {
      sentAssist.add(type); cardEl.classList.add('assist-sent-card'); cardEl.style.opacity='1';
      cardEl.querySelector('.assist-info p').textContent = '✅ Staff notified!';
      showToast('🔔 ' + type + ' — Staff notified!');
      document.getElementById('assist-badge').style.display = 'flex';
      setTimeout(() => {
        sentAssist.delete(type); cardEl.classList.remove('assist-sent-card'); cardEl.style.opacity='1';
        const desc = {Waiter:'Request a waiter at your table',Water:'Get fresh water for your table',Bill:'Get your bill ready to pay',Cutlery:'Need extra cutlery or napkins?'};
        cardEl.querySelector('.assist-info p').textContent = desc[type] || '';
        document.getElementById('assist-badge').style.display = 'none';
      }, 30000);
    } else { cardEl.style.opacity='1'; showToast('❌ Failed. Try again.'); }
  } catch(e) {
    sentAssist.add(type); cardEl.classList.add('assist-sent-card'); cardEl.style.opacity='1';
    cardEl.querySelector('.assist-info p').textContent = '✅ Staff notified!';
    showToast('🔔 ' + type + ' — Staff notified!');
  }
}

// ── COMBOS ──
function renderCombos() {
  const combos = [
    {id:1,name:'Lunch Special',desc:'Perfect midday meal',emoji:'☀️',img:'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=200&q=80',tags:['Biryani','Raita','Sweet'],price:299,save:81,bg:'#FC8019'},
    {id:2,name:'Veg Feast',desc:'Full vegetarian thali',emoji:'🥬',img:'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?w=200&q=80',tags:['Dal','Paneer','Roti','Rice','Salad'],price:249,save:71,bg:'#3D9B35'},
    {id:3,name:'Seafood Combo',desc:'Fresh catch of the day',emoji:'🦞',img:'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=200&q=80',tags:['Prawn Masala','Fish Fry','Naan','Rice'],price:499,save:141,bg:'#1565C0'},
    {id:4,name:'Party Pack',desc:'For 2 people',emoji:'🎉',img:'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=200&q=80',tags:['Biryani x2','Chicken 65','Drinks x2','Dessert'],price:699,save:201,bg:'#6A1B9A'},
  ];
  document.getElementById('combo-list').innerHTML = combos.map(c => `
    <div class="combo-card">
      <div class="combo-banner" style="background:${c.bg}">
        <div class="combo-banner-left"><h3>${c.name}</h3><p>${c.desc}</p></div>
        <div class="combo-img"><img src="${c.img}" alt="${c.name}" loading="lazy" onerror="this.parentElement.innerHTML='<div style=display:flex;align-items:center;justify-content:center;height:100%;font-size:36px>${c.emoji}</div>'"></div>
      </div>
      <div class="combo-tags">${c.tags.map(t=>`<span class="combo-tag">${t}</span>`).join('')}</div>
      <div class="combo-foot">
        <div><div class="combo-price">₹${c.price}</div><div class="combo-save">Save ₹${c.save}</div></div>
        <button class="combo-add-btn" onclick="addCombo(${c.id},'${c.name}',${c.price})">Add Combo</button>
      </div>
    </div>`).join('');
}
async function addCombo(id, name, price) {
  const fd = new FormData(); fd.append('table_no', TABLE_NO); fd.append('combo_id', id); fd.append('combo_name', name); fd.append('price', price);
  try {
    const res = await fetch('fast_combo.php', { method:'POST', body:fd });
    const json = await res.json();
    if (json.success) { currentOrderId=json.order_id; localStorage.setItem('mk_order_id',currentOrderId); localStorage.setItem('mk_order_total',price); showToast('⚡ '+name+' ordered!'); setTimeout(()=>goPage('page-status'),600); }
    else showToast('⚡ '+name+' added! (Demo)');
  } catch(e) { showToast('⚡ '+name+' added! (Demo)'); }
}

// ── DEMO DATA ──
function getDemoMenu() {
  return [
    {id:1,name:'Masala Dosa',desc:'Crispy dosa with spiced potato filling',price:70,cat:'Starters',image:'',badge:'Bestseller',rating:4.8,popular:true,is_veg:true,prep_time:10,is_fast:false},
    {id:2,name:'Idli Sambar',desc:'Soft steamed idlis with coconut chutney',price:50,cat:'Starters',image:'',badge:'New',rating:4.6,popular:true,is_veg:true,prep_time:5,is_fast:true},
    {id:3,name:'Medu Vada',desc:'Crispy lentil donuts with chutney',price:60,cat:'Starters',image:'',badge:'',rating:4.4,popular:false,is_veg:true,prep_time:8,is_fast:false},
    {id:4,name:'Chicken Biryani',desc:'Fragrant basmati with spiced chicken and saffron',price:280,cat:'Biryani',image:'',badge:'Hot',rating:4.9,popular:true,is_veg:false,prep_time:25,is_fast:false},
    {id:5,name:'Mutton Biryani',desc:'Slow cooked mutton in aromatic biryani',price:340,cat:'Biryani',image:'',badge:'Chef Pick',rating:4.8,popular:true,is_veg:false,prep_time:30,is_fast:false},
    {id:6,name:'Veg Biryani',desc:'Fragrant vegetable biryani with raita',price:180,cat:'Biryani',image:'',badge:'',rating:4.5,popular:false,is_veg:true,prep_time:20,is_fast:false},
    {id:7,name:'Butter Chicken',desc:'Tender chicken in silky tomato cream sauce',price:280,cat:'Main Course',image:'',badge:'Popular',rating:4.9,popular:true,is_veg:false,prep_time:22,is_fast:false},
    {id:8,name:'Palak Paneer',desc:'Cottage cheese in spiced spinach gravy',price:220,cat:'Main Course',image:'',badge:'',rating:4.6,popular:false,is_veg:true,prep_time:18,is_fast:false},
    {id:9,name:'Dal Makhani',desc:'Creamy black lentils slow cooked overnight',price:180,cat:'Main Course',image:'',badge:'',rating:4.7,popular:true,is_veg:true,prep_time:15,is_fast:false},
    {id:10,name:'Prawn Masala',desc:'Tiger prawns in spicy coastal gravy',price:340,cat:'Seafood',image:'',badge:'Chef Pick',rating:4.7,popular:true,is_veg:false,prep_time:20,is_fast:false},
    {id:11,name:'Fish Fry',desc:'Crispy fried fish with curry leaves',price:260,cat:'Seafood',image:'',badge:'',rating:4.5,popular:false,is_veg:false,prep_time:15,is_fast:false},
    {id:12,name:'Crab Masala',desc:'Fresh crab in rich Kerala masala',price:420,cat:'Seafood',image:'',badge:'Special',rating:4.8,popular:true,is_veg:false,prep_time:25,is_fast:false},
    {id:13,name:'Chicken 65',desc:'Spicy deep fried chicken with curry leaves',price:220,cat:'Chicken',image:'',badge:'Hot',rating:4.8,popular:true,is_veg:false,prep_time:18,is_fast:false},
    {id:14,name:'Veg Burger',desc:'Crispy veggie patty with lettuce and mayo',price:120,cat:'Fast Food',image:'',badge:'',rating:4.3,popular:false,is_veg:true,prep_time:10,is_fast:true},
    {id:15,name:'Chicken Burger',desc:'Juicy chicken patty with special sauce',price:160,cat:'Fast Food',image:'',badge:'',rating:4.5,popular:false,is_veg:false,prep_time:12,is_fast:true},
    {id:16,name:'Gulab Jamun',desc:'Soft milk solid balls in sugar syrup',price:80,cat:'Desserts',image:'',badge:'',rating:4.7,popular:true,is_veg:true,prep_time:5,is_fast:true},
    {id:17,name:'Ice Cream',desc:'3-scoop creamy ice cream platter',price:120,cat:'Desserts',image:'',badge:'Popular',rating:4.8,popular:true,is_veg:true,prep_time:3,is_fast:true},
    {id:18,name:'Filter Coffee',desc:'Strong South Indian filter coffee',price:40,cat:'Beverages',image:'',badge:'Popular',rating:4.7,popular:true,is_veg:true,prep_time:5,is_fast:true},
    {id:19,name:'Mango Lassi',desc:'Chilled mango yoghurt drink',price:70,cat:'Beverages',image:'',badge:'',rating:4.6,popular:false,is_veg:true,prep_time:5,is_fast:true},
    {id:20,name:'Tender Coconut',desc:'Fresh tender coconut with straw',price:50,cat:'Beverages',image:'',badge:'',rating:4.8,popular:false,is_veg:true,prep_time:2,is_fast:true},
  ];
}

// ── TOAST ──
function showToast(msg) {
  const old = document.querySelector('.toast'); if (old) old.remove();
  const t = document.createElement('div'); t.className = 'toast'; t.textContent = msg;
  document.body.appendChild(t); setTimeout(() => t.remove(), 2400);
}
</script>
</body>
</html>