<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // เชื่อมต่อฐานข้อมูล
    $conn = new mysqli("localhost", "root", "", "expiry_db");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // รับค่าจากฟอร์ม
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // เตรียมคำสั่ง SQL ตรวจสอบอีเมล
    $stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // ถ้ามีอีเมลนี้ในฐานข้อมูล
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($user_id, $fullname, $hashed_password);
        $stmt->fetch();

        // ตรวจสอบรหัสผ่าน
        if (password_verify($password, $hashed_password)) {
            // สร้าง session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['fullname'] = $fullname;

            // ไปที่หน้า dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $error = "ไม่พบบัญชีผู้ใช้นี้";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <title>เข้าสู่ระบบ</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kanit&display=swap');
        body {
            font-family: 'Kanit', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(-45deg, #0984e3, #6c5ce7, #d63031, #fdcb6e, #0984e3);
            background-size: 500% 500%;
            animation: gradientBG 20s ease infinite;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            25% { background-position: 25% 50%; }
            50% { background-position: 50% 50%; }
            75% { background-position: 75% 50%; }
            100% { background-position: 0% 50%; }
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            width: 360px;
            text-align: center;
            backdrop-filter: blur(15px);
            transition: box-shadow 0.3s ease;
        }
        .login-container:hover {
            box-shadow: 0 20px 50px rgba(214, 48, 49, 0.4);
        }
        h2 {
            margin-bottom: 30px;
            color: #6c5ce7;
            font-weight: 700;
            font-size: 32px;
            letter-spacing: 1.2px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            text-align: left;
            margin-bottom: 8px;
            font-weight: 600;
            color: #6c5ce7;
            font-size: 15px;
        }
        input[type="email"], input[type="password"] {
            padding: 14px 18px;
            margin-bottom: 22px;
            border: 2px solid #6c5ce7;
            border-radius: 12px;
            font-size: 17px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        input[type="email"]:focus, input[type="password"]:focus {
            border-color: #d63031;
            outline: none;
            box-shadow: 0 0 12px #d63031;
        }
        button {
            background: linear-gradient(90deg, #6c5ce7, #d63031);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 15px;
            font-size: 20px;
            cursor: pointer;
            font-weight: 700;
            transition: background 0.4s ease, box-shadow 0.4s ease;
            box-shadow: 0 6px 18px rgba(214, 48, 49, 0.5);
        }
        button:hover {
            background: linear-gradient(90deg, #fdcb6e, #0984e3);
            box-shadow: 0 8px 25px rgba(253, 203, 110, 0.7);
        }
        .btn-register {
            display: inline-block;
            margin-top: 20px;
            padding: 14px 24px;
            font-size: 18px;
            font-weight: 700;
            color: #6c5ce7;
            background: transparent;
            border: 2.5px solid #6c5ce7;
            border-radius: 15px;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-register:hover {
            background: #6c5ce7;
            color: white;
            box-shadow: 0 8px 25px rgba(108, 92, 231, 0.7);
            text-decoration: none;
        }
        .error-message {
            margin-top: -15px;
            margin-bottom: 20px;
            color: #d63031;
            font-weight: 600;
            font-size: 14px;
            background: #ffe6e6;
            padding: 10px 15px;
            border-radius: 12px;
            border: 1px solid #ff7675;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>เข้าสู่ระบบ</h2>
        <form method="POST" action="">
            <label for="email">อีเมล</label>
            <input id="email" name="email" type="email" placeholder="กรอกอีเมล" required />

            <label for="password">รหัสผ่าน</label>
            <input id="password" name="password" type="password" placeholder="กรอกรหัสผ่าน" required />

            <button type="submit">เข้าสู่ระบบ</button>
        </form>

        <a href="register.php" class="btn-register">สมัครสมาชิก</a>

        <?php if (isset($error)): ?>
            <div class="error-message"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
