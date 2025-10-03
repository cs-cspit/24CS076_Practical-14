<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin.php");
    exit;
}
$id = intval($_GET['id']);
$msg = "";

// fetch
$stmt = $conn->prepare("SELECT id, username, password, role, status FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows !== 1) {
    $stmt->close();
    header("Location: admin.php");
    exit;
}
$user = $res->fetch_assoc();
$stmt->close();

// handle post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? 'user';
    $status = $_POST['status'] ?? 'active';
    $password = trim($_POST['password'] ?? '');

    if (!in_array($role, ['user','admin']) || !in_array($status, ['active','inactive'])) {
        $msg = "❌ Invalid role or status.";
    } else {
        if ($password !== '') {
            if (strlen($password) < 3) {
                $msg = "❌ Password too short (min 3).";
            } else {
                $upd = $conn->prepare("UPDATE users SET role = ?, status = ?, password = ? WHERE id = ?");
                $upd->bind_param("sssi", $role, $status, $password, $id);
            }
        } else {
            $upd = $conn->prepare("UPDATE users SET role = ?, status = ? WHERE id = ?");
            $upd->bind_param("ssi", $role, $status, $id);
        }

        if (isset($upd)) {
            if ($upd->execute()) {
                $upd->close();
                header("Location: admin.php");
                exit;
            } else {
                $msg = "❌ Update failed.";
                $upd->close();
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit User</title>
<style>
  *{box-sizing:border-box}
  body{font-family:"Segoe UI",sans-serif;background:#f6f9fc;margin:0;height:100vh;display:flex;align-items:center;justify-content:center;}
  .card{width:100%;max-width:420px;background:#fff;padding:20px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.06);}
  h2{text-align:center;margin-top:0;color:#333;}
  label{display:block;margin:10px 0 6px;color:#444}
  input, select { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; }
  .row{display:flex; gap:10px;}
  .half{flex:1;}
  button{width:100%;padding:12px;margin-top:12px;border:none;background:#4facfe;color:#fff;border-radius:6px;cursor:pointer}
  .msg{color:#d9534f;text-align:center;font-weight:600}
  a{display:block;text-align:center;margin-top:10px;color:#3182ce;text-decoration:none}
</style>
</head>
<body>
  <div class="card">
    <h2>Edit: <?php echo htmlspecialchars($user['username']); ?></h2>
    <?php if ($msg): ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <form method="post">
      <label>Username</label>
      <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>

      <label>Role</label>
      <select name="role">
        <option value="user" <?php if($user['role']==='user') echo 'selected'; ?>>User</option>
        <option value="admin" <?php if($user['role']==='admin') echo 'selected'; ?>>Admin</option>
      </select>

      <label>Status</label>
      <select name="status">
        <option value="active" <?php if($user['status']==='active') echo 'selected'; ?>>Active</option>
        <option value="inactive" <?php if($user['status']==='inactive') echo 'selected'; ?>>Inactive</option>
      </select>

      <label>New password (leave blank to keep)</label>
      <input type="text" name="password" placeholder="Enter new plain password (min 3)">

      <button type="submit">Update User</button>
    </form>
    <a href="admin.php">← Back to Admin</a>
  </div>
</body>
</html>
