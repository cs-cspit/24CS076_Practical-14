<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

// fetch users
$res = $conn->query("SELECT id, username, role, status, password FROM users ORDER BY id ASC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
<style>
    * { box-sizing: border-box; }
    body { font-family:"Segoe UI",sans-serif; background:#f6f9fc; margin:0; padding:20px; }
    .container { max-width:1000px; margin:20px auto; }
    h2 { text-align:center; color:#333; }
    table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 8px 20px rgba(0,0,0,0.06); border-radius:8px; overflow:hidden; }
    th, td { padding:12px; text-align:center; border-bottom:1px solid #eee; }
    th { background:#4facfe; color:#fff; }
    tr:nth-child(even) td { background:#fbfdff; }
    a.btn { padding:6px 10px; border-radius:6px; color:#fff; text-decoration:none; display:inline-block; }
    .edit { background:#16a34a; }
    .delete { background:#ef4444; }
    .logout { display:block; width:120px; margin:16px auto; padding:10px; background:#ef4444; color:#fff; text-align:center; border-radius:8px; text-decoration:none; }
</style>
</head>
<body>
  <div class="container">
    <h2>👨‍💼 Admin Dashboard</h2>
    <table>
      <tr><th>ID</th><th>Username</th><th>Password (plain)</th><th>Role</th><th>Status</th><th>Actions</th></tr>
      <?php while ($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['password']); ?></td>
        <td><?php echo $row['role']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td>
          <a class="btn edit" href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a>
          <a class="btn delete" href="delete_user.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>

    <a class="logout" href="logout.php">Logout</a>
  </div>
</body>
</html>
