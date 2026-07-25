<?php
ob_start();
session_start();
include("../config/db.php");
ob_clean();

if(isset($_SESSION['admin'])){
  header("Location: " . ($_SESSION['role']==='admin' ? 'dashboard.php' : 'kitchen.php'));
  exit;
}

$error = "";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username = $_POST['username'] ?? '';
  $password = md5($_POST['password'] ?? '');
  $role     = $_POST['role'] ?? '';
  $stmt = $conn->prepare("SELECT id,role FROM users WHERE username=? AND password=? AND role=?");
  $stmt->bind_param("sss",$username,$password,$role);
  $stmt->execute();
  $res = $stmt->get_result();
  if($res && $res->num_rows===1){
    $user = $res->fetch_assoc();
    $_SESSION['admin'] = $user['id'];
    $_SESSION['role']  = $user['role'];
    header("Location: ".($user['role']==='admin'?'dashboard.php':'kitchen.php'));
    exit;
  } else {
    $error = "Invalid credentials";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Recursive Restaurant — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Nunito',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#0f0f14;overflow:hidden}
.bg{position:fixed;inset:0;z-index:0}
.bg-circle{position:absolute;border-radius:50%;filter:blur(80px);opacity:0.35}
.c1{width:500px;height:500px;background:#FF6000;top:-100px;left:-100px;animation:float1 8s ease-in-out infinite}
.c2{width:400px;height:400px;background:#FF3C00;bottom:-80px;right:-80px;animation:float2 10s ease-in-out infinite}
.c3{width:300px;height:300px;background:#FFC107;top:50%;left:50%;transform:translate(-50%,-50%);animation:float3 6s ease-in-out infinite}
@keyframes float1{0%,100%{transform:translate(0,0)}50%{transform:translate(30px,30px)}}
@keyframes float2{0%,100%{transform:translate(0,0)}50%{transform:translate(-20px,-20px)}}
@keyframes float3{0%,100%{transform:translate(-50%,-50%)}50%{transform:translate(-48%,-52%)}}
.card{position:relative;z-index:1;background:rgba(255,255,255,0.06);backdrop-filter:blur(30px);border:1px solid rgba(255,255,255,0.12);border-radius:28px;padding:48px 40px;width:100%;max-width:420px;box-shadow:0 30px 80px rgba(0,0,0,0.5)}
.logo-wrap{text-align:center;margin-bottom:8px}
.logo-wrap img{width:72px;height:72px;border-radius:18px;object-fit:cover;border:2px solid rgba(255,255,255,0.2)}
.logo-emoji{font-size:56px;display:block;text-align:center;margin-bottom:8px}
h1{text-align:center;font-size:22px;font-weight:900;color:#fff;margin-bottom:4px}
.sub{text-align:center;font-size:13px;color:rgba(255,255,255,0.45);margin-bottom:32px}
.error-box{background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.4);color:#fca5a5;padding:10px 16px;border-radius:12px;font-size:13px;font-weight:700;margin-bottom:20px;text-align:center}
.field{position:relative;margin-bottom:16px}
.field i{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.4);font-size:15px}
.field input,.field select{width:100%;padding:14px 16px 14px 44px;background:rgba(255,255,255,0.08);border:1.5px solid rgba(255,255,255,0.12);border-radius:14px;color:#fff;font-family:'Nunito',sans-serif;font-size:14px;font-weight:600;outline:none;transition:border 0.2s;-webkit-appearance:none}
.field input::placeholder{color:rgba(255,255,255,0.3)}
.field input:focus,.field select:focus{border-color:#FF6000}
.field select option{background:#1a1a2e;color:#fff}
.eye-btn{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:rgba(255,255,255,0.4);cursor:pointer;font-size:15px}
.login-btn{width:100%;padding:15px;background:linear-gradient(135deg,#FF6000,#FF8C42);border:none;border-radius:14px;color:#fff;font-family:'Nunito',sans-serif;font-size:16px;font-weight:800;cursor:pointer;margin-top:8px;transition:transform 0.2s,box-shadow 0.2s;box-shadow:0 8px 24px rgba(255,96,0,0.4)}
.login-btn:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(255,96,0,0.5)}
.login-btn:active{transform:scale(0.98)}
.footer{text-align:center;font-size:11px;color:rgba(255,255,255,0.2);margin-top:24px;font-weight:600}
</style>
</head>
<body>
<div class="bg">
  <div class="bg-circle c1"></div>
  <div class="bg-circle c2"></div>
  <div class="bg-circle c3"></div>
</div>
<div class="card">
  <div class="logo-wrap"><img src="logo.png" alt="Recursive Restaurant Logo"></div>
  <h1>Recursive Restaurant</h1>
  <p class="sub">Admin Panel — Sign in to continue</p>
  <?php if($error): ?><div class="error-box"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
  <form method="POST">
    <div class="field">
      <i class="fas fa-user"></i>
      <input type="text" name="username" placeholder="Username" required autocomplete="off">
    </div>
    <div class="field">
      <i class="fas fa-lock"></i>
      <input type="password" name="password" id="passInput" placeholder="Password" required>
      <button type="button" class="eye-btn" onclick="document.getElementById('passInput').type=document.getElementById('passInput').type==='password'?'text':'password'">
        <i class="fas fa-eye"></i>
      </button>
    </div>
    <div class="field">
      <i class="fas fa-shield-halved"></i>
      <select name="role" required>
        <option value="">Select Role</option>
        <option value="admin">👑 Owner / Admin</option>
        <option value="kitchen">👨‍🍳 Kitchen Staff</option>
      </select>
    </div>
    <button type="submit" class="login-btn"><i class="fas fa-right-to-bracket"></i> Sign In</button>
  </form>
  <p class="footer">Recursive Restaurant Management System</p>
</div>
</body>
</html>
