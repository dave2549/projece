<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "expiry_db");
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = trim($_POST['item_name']);
    $expiry_date = $_POST['expiry_date'];
    $user_id = $_SESSION['user_id'];

    if (!empty($item_name) && !empty($expiry_date)) {
        if (strtotime($expiry_date) < strtotime(date("Y-m-d"))) {
            $error_message = "วันหมดอายุไม่สามารถเป็นอดีตได้";
        } else {
            $stmt = $conn->prepare("INSERT INTO items (user_id, item_name, expiry_date) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $item_name, $expiry_date);
            if ($stmt->execute()) {
                // เมื่อเพิ่มสำเร็จ ให้ redirect กลับไปหน้า dashboard พร้อมข้อมูลสินค้า
                header("Location: dashboard.php?status=added&item=" . urlencode($item_name));
                exit();
            } else {
                $error_message = "เกิดข้อผิดพลาด: " . $stmt->error;
            }
        }
    } else {
        $error_message = "กรุณากรอกข้อมูลให้ครบถ้วน";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มสินค้าใหม่</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            background: linear-gradient(135deg, #e6a4a4, #f7bfbf, #a0c4d6, #a7e9af);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            background: linear-gradient(to bottom right, #ffffff, #eeeeee);
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            color: #444;
        }

        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        button {
            margin-top: 25px;
            width: 100%;
            background: linear-gradient(to right, #9b59b6, #ff6ec4);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background: linear-gradient(to right, #8e44ad, #ff5eb8);
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #6c63ff;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>เพิ่มสินค้าใหม่</h2>
        <?php if (!empty($error_message)): ?>
            <p class="error-message"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>
        <form method="POST">
            <label for="item_name">ชื่อสินค้า:</label>
            <input type="text" name="item_name" id="item_name" required>

            <label for="expiry_date">วันหมดอายุ:</label>
            <input type="date" name="expiry_date" id="expiry_date" required>

            <button type="submit">เพิ่มสินค้า</button>
        </form>
        <a class="back-link" href="dashboard.php">← บัญชีของคุณ</a>
    </div>
</body>
</html>
