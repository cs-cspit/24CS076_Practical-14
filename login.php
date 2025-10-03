<?php
session_start();
require_once 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === "" || $password === "") {
        $msg = "❌ Fill both fields.";
    } else {
        $sql = "SELECT id, username, password, role, status FROM users WHERE username = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $row = $res->fetch_assoc();
            // compare plaintext password
            if ($row['status'] !== 'active') {
                $msg = "❌ Account inactive.";
            } elseif ($password === $row['password']) {
                // success
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];
                if ($row['role'] === 'admin') {
                    header("Location: admin.php");
                    exit;
                } else {
                    header("Location: dashboard.php");
                    exit;
                }
            } else {
                $msg = "❌ Invalid password!";
            }
        } else {
            $msg = "❌ User not found!";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login</title>
<style>
    * { box-sizing: border-box; }
    body { font-family: "Segoe UI", sans-serif; background:#f6f9fc; margin:0; height:100vh; display:flex; align-items:center; justify-content:center; }
    .card { width:100%; max-width:380px; background:#fff; padding:24px; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,0.08); }
    h2 { text-align:center; color:#333; margin-top:0; }
    input { width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:6px; }
    button { width:100%; padding:12px; background:#4facfe; color:#fff; border:none; border-radius:6px; font-size:16px; cursor:pointer; }
    button:hover { background:#3182ce; }
    .msg { text-align:center; color:#d9534f; font-weight:600; margin-top:10px; }
    p.link { text-align:center; margin-top:12px; }
    a { color:#3182ce; text-decoration:none; }
</style>
</head>
<body>
  <div class="card">
    <h2>🔑 Login</h2>
    <form method="post" autocomplete="off">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <?php if ($msg): ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <p class="link">Test accounts: admin/admin , srujal/srujal123</p>
  </div>
</body>
</html>
