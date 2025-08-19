<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$conn = new mysqli("localhost", "root", "", "expiry_db");

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM items WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();

header("Location: dashboard.php");
?>

