<?php
$conn = new mysqli("localhost", "root", "", "expiry_db");

$today = date('Y-m-d');
$future = date('Y-m-d', strtotime('+3 days'));

$items = $conn->query("SELECT users.username, items.item_name, items.expiry_date
                       FROM items
                       JOIN users ON users.id = items.user_id
                       WHERE expiry_date BETWEEN '$today' AND '$future'");

while ($row = $items->fetch_assoc()) {
    $to = $row['username']; // ต้องใช้ email เป็น username
    $subject = "สินค้าใกล้หมดอายุ: " . $row['item_name'];
    $message = "รายการ '" . $row['item_name'] . "' จะหมดอายุวันที่ " . $row['expiry_date'];
    mail($to, $subject, $message);
}
?>
