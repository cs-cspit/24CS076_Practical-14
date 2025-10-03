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

// prevent deleting yourself
$stmt0 = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt0->bind_param("i", $id);
$stmt0->execute();
$r0 = $stmt0->get_result();
if ($r0 && $r0->num_rows === 1) {
    $u = $r0->fetch_assoc();
    if ($u['username'] === $_SESSION['username']) {
        $stmt0->close();
        header("Location: admin.php");
        exit;
    }
}
$stmt0->close();

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: admin.php");
exit;
