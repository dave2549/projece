<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = new mysqli("localhost", "root", "", "expiry_db");

// ตรวจสอบ sort
$sort = $_GET['sort'] ?? 'id';
$allowed = ['id', 'item_name', 'expiry_date'];
if (!in_array($sort, $allowed)) $sort = 'id';

// อ่าน search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// เพิ่มสินค้า AJAX
if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');

    if (isset($_POST['add_item'])) {
        $item_name = trim($_POST['item_name']);
        $expiry_date = $_POST['expiry_date'];
        if ($item_name && $expiry_date) {
            $stmt = $conn->prepare("INSERT INTO items (user_id, item_name, expiry_date) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $item_name, $expiry_date);
            if ($stmt->execute()) {
                $id = $stmt->insert_id;
                echo json_encode(['status'=>'success','action'=>'added','item'=>['id'=>$id,'name'=>$item_name,'expiry'=>$expiry_date]]);
                exit();
            }
        }
        echo json_encode(['status'=>'error','message'=>'กรุณากรอกข้อมูลให้ครบ']);
        exit();
    }

    if (isset($_POST['edit_item'])) {
        $item_id = $_POST['item_id'];
        $item_name = trim($_POST['item_name']);
        $expiry_date = $_POST['expiry_date'];
        if ($item_id && $item_name && $expiry_date) {
            $stmt = $conn->prepare("UPDATE items SET item_name=?, expiry_date=? WHERE id=? AND user_id=?");
            $stmt->bind_param("ssii", $item_name, $expiry_date, $item_id, $user_id);
            if ($stmt->execute()) {
                echo json_encode(['status'=>'success','action'=>'edited','item'=>['id'=>$item_id,'name'=>$item_name,'expiry'=>$expiry_date]]);
                exit();
            }
        }
        echo json_encode(['status'=>'error','message'=>'กรุณากรอกข้อมูลให้ครบ']);
        exit();
    }
}

// ดึงข้อมูลรายการ
$query = $search !== ''
    ? "SELECT * FROM items WHERE user_id = $user_id AND item_name LIKE '%$search%' ORDER BY $sort ASC"
    : "SELECT * FROM items WHERE user_id = $user_id ORDER BY $sort ASC";

$result = $conn->query($query);
$items = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* --- CSS เดิม --- */
* { box-sizing: border-box; }
body, h1, h2, p, ul, li, div, input, button, a { margin:0; padding:0; font-family:'Kanit', sans-serif; }
ul { list-style:none; }
a { text-decoration:none; }
body {
    margin:0;
    background: linear-gradient(-45deg,#ff9a9e,#ff6a88,#ffb347,#ff7e5f);
    background-size:600% 600%;
    animation: gradientAnim 25s ease infinite;
}
@keyframes gradientAnim {0%{background-position:0% 50%;}50%{background-position:100% 50%;}100%{background-position:0% 50%;}}
.menu-toggle {position:fixed; top:20px; left:20px; font-size:35px; cursor:pointer; z-index:1100; color:#fff; text-shadow:1px 1px 3px rgba(0,0,0,0.5);}
.sidebar {position:fixed; top:0; left:-260px; width:260px; height:100%; background:rgba(255,255,255,0.92); padding:30px; box-shadow:4px 0 15px rgba(0,0,0,0.2); transition:left 0.3s ease; z-index:1000;}
.sidebar.active { left:0; }
body.sidebar-open { margin-left:260px; }
.sidebar h2 { color:#ad1457; margin-bottom:25px; font-size:24px; text-align:center; }
.sidebar ul li { margin:20px 0; }
.sidebar ul li a { color:#ad1457; font-size:18px; padding:8px; border-radius:6px; transition: background 0.3s;}
.sidebar ul li a:hover { background: rgba(173,20,87,0.12); }

.content { max-width:1100px; margin:60px auto; padding:30px; background:rgba(255,255,255,0.88); border-radius:16px; box-shadow:0 10px 40px rgba(0,0,0,0.2);}
.content h1 { text-align:center; color:#880e4f; margin-bottom:30px; font-size:32px; }

.controls { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; margin-bottom:25px; gap:12px;}
.search-form { display:flex; align-items:center; }
.search-form input[type="text"] { padding:10px 14px; border:2px solid #ad1457; border-radius:8px 0 0 8px; font-size:16px; outline:none; width:240px; background:#fff; }
.search-form button { padding:10px 16px; border:2px solid #ad1457; border-left:none; background:#e91e63; color:#fff; cursor:pointer; border-radius:0 8px 8px 0; font-size:16px; transition: background 0.3s ease, transform 0.15s ease;}
.search-form button:hover { background:#ad1457;}
.search-form button:active { transform:scale(0.98); }

.sort-links { font-size:16px; color:#ad1457;}
.sort-links a { margin:0 8px; font-weight:bold; color:#d81b60; transition: color 0.2s, text-decoration-color 0.2s;}
.sort-links a.active, .sort-links a:hover { color:#880e4f; text-decoration:underline; text-decoration-color:#ff69b4; }

.table-container { overflow-x:auto; border-radius:12px; box-shadow:0 4px 25px rgba(255,105,180,0.28); transition: all 0.3s ease;}
table { width:100%; border-collapse:collapse; position:relative;}
thead th { background: linear-gradient(to right,#ff69b4,#ff1493); color:#fff; padding:16px; font-size:18px; text-align:left; position:sticky; top:0; z-index:5; border:none;}
tbody tr { transition: background 0.3s, transform 0.18s;}
tbody tr:nth-child(even){background:rgba(255,182,193,0.22);}
tbody tr:hover { background: rgba(255,105,180,0.28); transform:scale(1.01);}
td { padding:14px; font-size:16px; color:#4a0037; }

.badge { padding:4px 10px; border-radius:20px; font-size:14px; color:#fff; font-weight:bold; }
.badge.green  { background:#ff8c42; }
.badge.orange { background:#ff4d6d; }
.badge.red    { background:#c2185b; }

.btn-action a { display:inline-flex; justify-content:center; align-items:center; width:34px; height:34px; background:#ffc1cc; border-radius:50%; font-size:16px; margin-right:8px; transition:background 0.25s, transform 0.18s, color 0.25s; color:#4a0037; }
.btn-action a:hover { background:#ff69b4; transform:scale(1.1); color:#fff; }

.add-item-btn { padding:10px 20px; border:none; border-radius:8px; background:#ad1457; color:#fff; cursor:pointer; font-size:16px; transition:background 0.3s;}
.add-item-btn:hover { background:#e91e63; }

.flash { animation: flashAnim 1s; }
@keyframes flashAnim {0%{background-color:#ffff99;}50%{background-color:#fff;}100%{background-color:#ffff99;}}

@media (max-width:768px) { .controls{flex-direction:column;align-items:stretch;} .search-form{margin-bottom:12px;} .search-form input[type="text"]{width:100%;} }
@media (max-width:480px) { .content{padding:20px;} }
</style>
</head>
<body>

<div class="menu-toggle" id="menuToggle">☰</div>
<div class="sidebar" id="sidebarMenu">
  <h2>เมนู</h2>
  <ul>
    <li><a href="index.php">หน้าหลัก</a></li>
    <li><a href="#" id="openAddItem">เพิ่มสินค้า</a></li>
    <li><a href="logout.php" style="color: #d32f2f;">ออกจากระบบ</a></li>
  </ul>
</div>

<div class="content">
  <h1>บัญชีของคุณ</h1>
  <div class="controls">
    <form class="search-form" method="get" action="">
      <input type="text" name="search" placeholder="ค้นหาสินค้า..." value="<?= htmlspecialchars($search) ?>" />
      <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>" />
      <button type="submit">🔍 ค้นหา</button>
    </form>
    <div class="sort-links">
      จัดเรียง:
      <a href="?sort=item_name&search=<?= urlencode($search) ?>" class="<?= $sort==='item_name'?'active':'' ?>">ชื่อ</a>
      <a href="?sort=expiry_date&search=<?= urlencode($search) ?>" class="<?= $sort==='expiry_date'?'active':'' ?>">วันหมดอายุ</a>
      <a href="?sort=id&search=<?= urlencode($search) ?>" class="<?= $sort==='id'?'active':'' ?>">เพิ่มล่าสุด</a>
    </div>
  </div>

  <button class="add-item-btn" id="openAddItemBtn">➕ เพิ่มสินค้าใหม่</button>

  <div class="table-container">
    <table id="itemsTable">
      <thead>
        <tr>
          <th>สินค้า</th>
          <th>วันหมดอายุ</th>
          <th>เวลาที่เหลือ</th>
          <th>จัดการ</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
        <?php
          $today = new DateTime();
          $expiry = new DateTime($item['expiry_date']);
          $interval = $today->diff($expiry);
          if ($expiry < $today) {
            $remaining = '<span class="badge red">หมดอายุแล้ว</span>';
          } elseif ($interval->days === 0) {
            $remaining = '<span class="badge orange">วันนี้</span>';
          } elseif ($interval->days <= 7) {
            $remaining = '<span class="badge orange">'.$interval->days.' วัน</span>';
          } else {
            $remaining = '<span class="badge green">'.$interval->days.' วัน</span>';
          }
        ?>
        <tr data-id="<?= $item['id'] ?>">
          <td><?= htmlspecialchars($item['item_name']) ?></td>
          <td><?= htmlspecialchars($item['expiry_date']) ?></td>
          <td><?= $remaining ?></td>
          <td class="btn-action">
            <a href="#" class="edit-item" data-id="<?= $item['id'] ?>" data-name="<?= htmlspecialchars($item['item_name']) ?>" data-date="<?= $item['expiry_date'] ?>" title="แก้ไข">📝</a>
            <a href="#" class="delete-link" data-url="delete_item.php?id=<?= $item['id'] ?>" title="ลบ">❌</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
// --- Toggle Sidebar ---
document.addEventListener('DOMContentLoaded', function(){
  const menuToggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebarMenu');

  menuToggle.addEventListener('click', function() {
    sidebar.classList.toggle('active');
    document.body.classList.toggle('sidebar-open');
  });

  const tableBody = document.querySelector('#itemsTable tbody');

  // ลบสินค้า
  document.querySelectorAll('.delete-link').forEach(el=>{
    el.addEventListener('click', function(e){
      e.preventDefault();
      const url = this.getAttribute('data-url');
      Swal.fire({
        title: 'ยืนยันการลบ?',
        text: 'คุณต้องการลบสินค้านี้ใช่หรือไม่',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e91e63',
        cancelButtonColor: '#9e9e9e',
        confirmButtonText: 'ใช่, ลบเลย',
        cancelButtonText: 'ยกเลิก'
      }).then((result) => { if(result.isConfirmed) window.location.href = url; });
    });
  });

  // AJAX เพิ่มสินค้า
  document.getElementById('openAddItemBtn').addEventListener('click', function(){
    Swal.fire({
      title:'เพิ่มสินค้าใหม่',
      html:`<input type="text" id="item_name" class="swal2-input" placeholder="ชื่อสินค้า">
            <input type="date" id="expiry_date" class="swal2-input">`,
      focusConfirm:false,
      showCancelButton:true,
      confirmButtonText:'เพิ่ม',
      preConfirm:()=>{
        const name = Swal.getPopup().querySelector('#item_name').value;
        const date = Swal.getPopup().querySelector('#expiry_date').value;
        if(!name || !date) Swal.showValidationMessage('กรุณากรอกข้อมูลให้ครบ');
        return {name,date};
      }
    }).then(result=>{
      if(result.isConfirmed){
        const formData = new FormData();
        formData.append('add_item',1);
        formData.append('item_name',result.value.name);
        formData.append('expiry_date',result.value.date);

        fetch('<?= $_SERVER['PHP_SELF'] ?>', {method:'POST', body:formData, headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(res=>res.json())
        .then(data=>{
          if(data.status==='success'){
            // สร้างแถวใหม่
            const tr = document.createElement('tr');
            tr.dataset.id = data.item.id;
            tr.classList.add('flash');
            tr.innerHTML = `<td>${data.item.name}</td>
                            <td>${data.item.expiry}</td>
                            <td><span class="badge green">${Math.ceil((new Date(data.item.expiry)-new Date())/(1000*60*60*24))} วัน</span></td>
                            <td class="btn-action">
                              <a href="#" class="edit-item" data-id="${data.item.id}" data-name="${data.item.name}" data-date="${data.item.expiry}" title="แก้ไข">📝</a>
                              <a href="#" class="delete-link" data-url="delete_item.php?id=${data.item.id}" title="ลบ">❌</a>
                            </td>`;
            tableBody.prepend(tr);

            Swal.fire({title:'เพิ่มสินค้าเรียบร้อย!', text:`สินค้า: ${data.item.name}`, icon:'success', confirmButtonColor:'#e91e63', confirmButtonText:'ตกลง'});
          } else {
            Swal.fire({title:'เกิดข้อผิดพลาด', text:data.message, icon:'error', confirmButtonColor:'#e91e63', confirmButtonText:'ตกลง'});
          }
        });
      }
    });
  });

  // AJAX แก้ไขสินค้า
  tableBody.addEventListener('click', function(e){
    if(e.target.classList.contains('edit-item')){
      e.preventDefault();
      const el = e.target;
      const id = el.dataset.id;
      const name = el.dataset.name;
      const date = el.dataset.date;

      Swal.fire({
        title:'แก้ไขสินค้า',
        html:`<input type="text" id="item_name" class="swal2-input" value="${name}">
              <input type="date" id="expiry_date" class="swal2-input" value="${date}">`,
        focusConfirm:false,
        showCancelButton:true,
        confirmButtonText:'บันทึก',
        preConfirm:()=>{
          const n = Swal.getPopup().querySelector('#item_name').value;
          const d = Swal.getPopup().querySelector('#expiry_date').value;
          if(!n || !d) Swal.showValidationMessage('กรุณากรอกข้อมูลให้ครบ');
          return {name:n,date:d};
        }
      }).then(result=>{
        if(result.isConfirmed){
          const formData = new FormData();
          formData.append('edit_item',1);
          formData.append('item_id',id);
          formData.append('item_name',result.value.name);
          formData.append('expiry_date',result.value.date);

          fetch('<?= $_SERVER['PHP_SELF'] ?>',{method:'POST',body:formData,headers:{'X-Requested-With':'XMLHttpRequest'}})
          .then(res=>res.json())
          .then(data=>{
            if(data.status==='success'){
              const tr = tableBody.querySelector(`tr[data-id="${id}"]`);
              const remainingDays = Math.ceil((new Date(data.item.expiry)-new Date())/(1000*60*60*24));
              let badge='';
              if(new Date(data.item.expiry)<new Date()) badge='<span class="badge red">หมดอายุแล้ว</span>';
              else if(remainingDays===0) badge='<span class="badge orange">วันนี้</span>';
              else if(remainingDays<=7) badge=`<span class="badge orange">${remainingDays} วัน</span>`;
              else badge=`<span class="badge green">${remainingDays} วัน</span>`;
              tr.innerHTML=`<td>${data.item.name}</td>
                            <td>${data.item.expiry}</td>
                            <td>${badge}</td>
                            <td class="btn-action">
                              <a href="#" class="edit-item" data-id="${data.item.id}" data-name="${data.item.name}" data-date="${data.item.expiry}" title="แก้ไข">📝</a>
                              <a href="#" class="delete-link" data-url="delete_item.php?id=${data.item.id}" title="ลบ">❌</a>
                            </td>`;
              tr.classList.add('flash');
              Swal.fire({title:'แก้ไขสินค้าเรียบร้อย!', text:`สินค้า: ${data.item.name}`, icon:'success', confirmButtonColor:'#e91e63', confirmButtonText:'ตกลง'});
            } else {
              Swal.fire({title:'เกิดข้อผิดพลาด', text:data.message, icon:'error', confirmButtonColor:'#e91e63', confirmButtonText:'ตกลง'});
            }
          });
        }
      });
    }
  });
});
</script>
</body>
</html>
