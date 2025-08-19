<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$conn = new mysqli("localhost", "root", "", "expiry_db");
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['item_name'];
    $date = $_POST['expiry_date'];
    $stmt = $conn->prepare("UPDATE items SET item_name=?, expiry_date=? WHERE id=? AND user_id=?");
    $stmt->bind_param("ssii", $name, $date, $id, $_SESSION['user_id']);
    $stmt->execute();
    header("Location: dashboard.php");
}

$result = $conn->query("SELECT * FROM items WHERE id=$id AND user_id=" . $_SESSION['user_id']);
$item = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสินค้า</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Kanit', sans-serif;
            background: linear-gradient(135deg, #f5d0fe, #c8b6ff, #b8e0ff);
            background-size: 300% 300%;
            animation: bgAnimation 20s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        @keyframes bgAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form-container {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 18px;
            padding: 40px 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            width: 90%;
            max-width: 480px;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        h2 {
            font-size: 26px;
            color: #5e548e;
            margin-bottom: 25px;
        }

        label {
            display: block;
            text-align: left;
            font-weight: 600;
            color: #555;
            margin: 15px 0 5px;
        }

        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 14px 16px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 12px;
            box-sizing: border-box;
            transition: 0.25s ease;
            background-color: #fefefe;
        }

        input:focus {
            border-color: #a076f9;
            box-shadow: 0 0 8px rgba(160, 118, 249, 0.3);
            outline: none;
        }

        button {
            width: 100%;
            background: linear-gradient(to right, #a076f9, #f78bdc);
            color: white;
            font-size: 16px;
            padding: 14px;
            border: none;
            border-radius: 12px;
            margin-top: 25px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background: linear-gradient(to right, #8b5cf6, #ee60b8);
            transform: translateY(-2px);
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #6c63ff;
            text-decoration: none;
            transition: 0.2s ease;
            font-size: 15px;
        }

        a:hover {
            text-decoration: underline;
            color: #4739c4;
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 30px 20px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>🛍️ แก้ไขข้อมูลสินค้า</h2>
        <form method="POST">
            <label for="item_name">ชื่อสินค้า:</label>
            <input type="text" name="item_name" id="item_name" value="<?= htmlspecialchars($item['item_name']) ?>" required>

            <label for="expiry_date">วันหมดอายุ:</label>
            <input type="date" name="expiry_date" id="expiry_date" value="<?= htmlspecialchars($item['expiry_date']) ?>" required>

            <button type="submit">💾 บันทึก</button>
        </form>
        <a href="dashboard.php">← กลับสู่บัญชีของคุณ</a>
    </div>
</body>
</html>
