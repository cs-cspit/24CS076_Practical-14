<?php
session_start();
if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'user') {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>User Dashboard</title>
<style>
  *{box-sizing:border-box}
  body{font-family:"Segoe UI",sans-serif;background:#f6f9fc;margin:0;height:100vh;display:flex;align-items:center;justify-content:center;}
  .card{background:#fff;padding:30px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.06);width:360px;text-align:center}
  a{display:inline-block;margin-top:14px;padding:10px 18px;background:#ef4444;color:#fff;text-decoration:none;border-radius:8px}
</style>
</head>
<body>
  <div class="card">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 🎉</h2>
    <p>You are logged in as <strong>User</strong>.</p>
    <a href="logout.php">Logout</a>
  </div>
</body>
</html>
