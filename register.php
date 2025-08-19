<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "expiry_db");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['password'];

    if ($password !== $confirm_password) {
        $error = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "อีเมลนี้ถูกใช้งานแล้ว กรุณาใช้อีเมลอื่น";
        } else {
            $stmt->close();
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $fullname, $email, $hashed_password);
            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $error = "เกิดข้อผิดพลาดในการสมัคร กรุณาลองใหม่อีกครั้ง";
            }
        }
        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <title>สมัครสมาชิก</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kanit&display=swap');

        body {
            font-family: 'Kanit', sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-container {
            background: white;
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            width: 400px;
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            color: #555;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        input {
            padding: 14px 18px;
            border: 2px solid #74b9ff;
            border-radius: 12px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        input:focus {
            border-color: #0984e3;
            outline: none;
        }

        button {
            background: linear-gradient(90deg, #0984e3, #74b9ff);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 15px;
            font-size: 18px;
            cursor: pointer;
            font-weight: 700;
            transition: background 0.4s ease;
            box-shadow: 0 6px 18px rgba(9, 132, 227, 0.6);
        }

        button:hover {
            background: linear-gradient(90deg, #74b9ff, #0984e3);
        }

        .error-message {
            margin-top: 10px;
            color: #d63031;
            font-weight: 600;
            font-size: 14px;
            background: #ffe6e6;
            padding: 10px 15px;
            border-radius: 12px;
            border: 1px solid #ff7675;
        }

        .login-link {
            margin-top: 16px;
            font-size: 14px;
        }

        .login-link a {
            color: #0984e3;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="register-container">
    <h2>สมัครสมาชิก</h2>
    <form method="POST" action="">
        <input type="text" name="fullname" placeholder="ชื่อ-นามสกุล" required />
        <input type="email" name="email" placeholder="อีเมล" required />
        <input type="password" name="password" placeholder="รหัสผ่าน" required />
        <input type="password" name="password_confirm" placeholder="ยืนยันรหัสผ่าน" required />
        <button type="submit">สมัครสมาชิก</button>
    </form>

    <?php if (isset($error)): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="login-link">
        มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a>
    </div>
</div>
</body>
</html>
