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

$user_id = $_SESSION['user_id'];

// ดึงข้อมูลผู้ใช้
$sql_user = $conn->prepare("SELECT fullname, email, profile_img FROM users WHERE id = ?");
$sql_user->bind_param("i", $user_id);
$sql_user->execute();
$result_user = $sql_user->get_result();
$user_data = $result_user->fetch_assoc();

// อัปเดตโปรไฟล์
$update_message = '';
if (isset($_POST['update_profile'])) {
    $new_fullname = trim($_POST['fullname']);
    $new_email = trim($_POST['email']);
    $new_img = $user_data['profile_img'];

    // อัปโหลดรูปถ้ามี
    if(isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] === 0){
        $ext = pathinfo($_FILES['profile_img']['name'], PATHINFO_EXTENSION);
        if(!is_dir('uploads')) mkdir('uploads', 0777, true);
        $new_img = "uploads/profile_".$user_id.".".$ext;
        move_uploaded_file($_FILES['profile_img']['tmp_name'], $new_img);
    }

    if (!empty($new_fullname) && !empty($new_email)) {
        $stmt_update = $conn->prepare("UPDATE users SET fullname=?, email=?, profile_img=? WHERE id=?");
        $stmt_update->bind_param("sssi", $new_fullname, $new_email, $new_img, $user_id);
        if ($stmt_update->execute()) {
            $update_message = "อัปเดตโปรไฟล์เรียบร้อยแล้ว!";
            $user_data['fullname'] = $new_fullname;
            $user_data['email'] = $new_email;
            $user_data['profile_img'] = $new_img;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8" />
<title>โปรไฟล์ผู้ใช้</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.5.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
<style>
@import url('https://fonts.googleapis.com/css2?family=Kanit&display=swap');
body {
    font-family: 'Kanit', sans-serif;
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 50%, #7b92ff 100%);
    min-height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;
    color: #fff;
    flex-direction: column;
}
.profile-container {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 25px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    max-width: 700px;
    width: 100%;
    padding: 50px 60px;
    text-align: center;
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.3);
}
.profile-img {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    object-fit: cover;
    border: 6px solid rgba(255,255,255,0.8);
    margin-bottom: 30px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.35), 0 0 15px rgba(255,255,255,0.5);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}
.profile-img:hover { transform: scale(1.12); }
@keyframes profile-update {
  0% { transform: scale(1) rotate(0deg); }
  25% { transform: scale(1.05) rotate(-2deg); }
  50% { transform: scale(1.1) rotate(2deg); }
  75% { transform: scale(1.05) rotate(-1deg); }
  100% { transform: scale(1) rotate(0deg); }
}
.profile-img.update-animate { animation: profile-update 0.8s ease; }
#notify {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    background: #6a11cb;
    color: #fff;
    padding: 25px 40px;
    border-radius: 15px;
    font-size: 1.3rem;
    font-weight: 600;
    z-index: 9999;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    transition: transform 0.3s ease, opacity 0.3s ease;
    opacity: 0;
}
#notify.show {
    transform: translate(-50%, -50%) scale(1);
    opacity: 1;
}
.profile-form { background: rgba(255,255,255,0.2); padding:20px; border-radius:15px; margin-bottom:30px; }
.profile-form table { width:100%; }
.profile-form table td { padding:10px; color:#fff; vertical-align: middle; }
.profile-form input { width:100%; padding:8px; border-radius:6px; border:none; }
.profile-form button { margin-top:15px; padding:10px 15px; border-radius:8px; border:none; background:#6a11cb; color:#fff; cursor:pointer; }
.profile-form button:hover { background:#2575fc; }

.btn-group-top { display:flex; justify-content:center; gap:35px; margin-bottom:25px; flex-wrap:wrap; }
.btn-profile { width:240px; font-size:1.3rem; padding:16px 0; border-radius:50px; font-weight:700; background: linear-gradient(135deg, #7853f5 0%, #3b8efc 100%); color:#fff; border:none; display:flex; align-items:center; justify-content:center; gap:12px; }
.btn-profile:hover { background: linear-gradient(135deg, #3b8efc 0%, #7853f5 100%); transform:translateY(-5px); }
.btn-logout { width:280px; font-size:1.4rem; margin-top:25px; padding:18px 0; border-radius:50px; font-weight:700; border:2.5px solid #ff4b6e; color:#ff4b6e; background:transparent; display:inline-flex; align-items:center; justify-content:center; gap:14px; }
.btn-logout:hover { background:#ff4b6e; color:white; transform:translateY(-5px); }
</style>
</head>
<body>

<div id="notify"></div>

<div class="profile-container">
    <img src="<?= htmlspecialchars($user_data['profile_img'] ? $user_data['profile_img'] : 'https://i.pravatar.cc/180?img=12') ?>" alt="รูปโปรไฟล์ของคุณ" class="profile-img" id="profileImg" />

    <h1><?= htmlspecialchars($user_data['fullname']) ?></h1>
    <p class="email"><?= htmlspecialchars($user_data['email']) ?></p>

    <form class="profile-form" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td>ชื่อผู้ใช้:</td>
                <td><input type="text" name="fullname" value="<?= htmlspecialchars($user_data['fullname']) ?>" required></td>
            </tr>
            <tr>
                <td>อีเมล:</td>
                <td><input type="email" name="email" value="<?= htmlspecialchars($user_data['email']) ?>" required></td>
            </tr>
        </table>
        <input type="file" name="profile_img" id="profileInput" accept="image/*" style="display:none;">
        <button type="submit" name="update_profile">บันทึกการเปลี่ยนแปลง</button>
    </form>

    <nav class="btn-group-top">
      <a href="dashboard.php" class="btn btn-profile"><i class="fas fa-user"></i> ไปยังบัญชีของคุณ</a>
      <a href="add_item.php" class="btn btn-profile"><i class="fas fa-plus-circle"></i> เพิ่มสินค้าใหม่</a>
    </nav>

    <a href="logout.php" class="btn btn-logout"><i class="fas fa-sign-out-alt"></i> ออกจากระบบ</a>
</div>

<script>
const profileImg = document.getElementById('profileImg');
const profileInput = document.getElementById('profileInput');

profileImg.addEventListener('click', () => {
    profileInput.click();
});

// preview รูปทันที
profileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if(file){
        profileImg.src = URL.createObjectURL(file);
        profileImg.classList.add('update-animate');
        setTimeout(()=> profileImg.classList.remove('update-animate'), 800);
    }
});

// แจ้งเตือน + animation
<?php if($update_message): ?>
window.addEventListener('load', () => {
    const notify = document.getElementById('notify');
    notify.textContent = "<?= $update_message ?>";
    notify.classList.add('show');

    setTimeout(() => { notify.classList.remove('show'); }, 2000);
});
<?php endif; ?>
</script>

</body>
</html>
