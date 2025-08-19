<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>เมนูสามขีด</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
    }

    .menu-toggle {
      position: absolute;
      top: 15px;
      right: 20px;
      font-size: 30px;
      cursor: pointer;
    }

    .sidebar {
      position: fixed;
      left: -250px;
      top: 0;
      width: 250px;
      height: 100%;
      background-color: #f9f9f9;
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
      padding: 20px;
      transition: left 0.3s ease;
      z-index: 1000;
    }

    .sidebar.active {
      left: 0;
    }

    .sidebar img.logo {
      width: 100px;
      margin-bottom: 20px;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
    }

    .sidebar ul li {
      margin: 15px 0;
    }

    .sidebar ul li a {
      text-decoration: none;
      color: #333;
      font-size: 16px;
    }

    .sidebar ul li a:hover {
      color: #007bff;
    }

    .btn {
      display: inline-block;
      background-color: #007bff;
      color: white;
      padding: 6px 10px;
      border-radius: 5px;
    }

    .btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<!-- ปุ่มเมนูสามขีด -->
<div class="menu-toggle" onclick="toggleMenu()">☰</div>

<!-- เมนูด้านข้าง -->
<div class="sidebar" id="sidebarMenu">
  <img src="logo.png" class="logo" alt="Logo">

  <ul class="menu">
    <li><a href="index.php">🏠 หน้าหลัก</a></li>
    <li><a href="topup.php">💰 เติมเงิน</a></li>
    <li><a href="checkcode.php">🔍 เช็คโค้ด</a></li>
    <li><a href="shop.php">🛒 ร้านค้า</a></li>
    <li><a href="howto.php">❓ วิธีใช้</a></li>
    <li><a href="contact.php">📞 ติดต่อ</a></li>
    <li><a href="login.php">➡️ เข้าสู่ระบบ</a></li>
    <li><a href="register.php" class="btn">👤 สมัครสมาชิก</a></li>

    <!-- ✅ เพิ่มรายการใหม่ตรงนี้ -->
    <li><a href="add_item.php">➕ เพิ่มสินค้า</a></li>
    <li><a href="logout.php" style="color: red;">🚪 Logout</a></li>
  </ul>
</div>

<script>
  function toggleMenu() {
    document.getElementById("sidebarMenu").classList.toggle("active");
  }
</script>

</body>
</html>
