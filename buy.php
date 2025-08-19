<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$productId = intval($_GET['product_id']);
$conn = new mysqli("localhost", "root", "", "expiry_db");
$product = $conn->query("SELECT * FROM products WHERE id = $productId")->fetch_assoc();

if (!$product) {
    echo "สินค้าไม่ถูกต้อง";
    exit;
}

echo "คุณซื้อสินค้า: " . htmlspecialchars($product['name']) . " ในราคา " . number_format($product['price'], 2) . " บาท<br>";
echo "<a href='shop.php'>กลับไปหน้าร้าน</a>";
