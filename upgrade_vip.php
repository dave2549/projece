<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

// ทำการอัปเดต is_vip ในตาราง users
$conn = new mysqli("localhost", "root", "", "expiry_db");
$stmt = $conn->prepare("UPDATE users SET is_vip = 1 WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();

header("Location: shop.php");
exit;
?>
