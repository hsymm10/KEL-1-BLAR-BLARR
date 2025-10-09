<?php
session_start();
include("../config/db.php");
include("../config/functions.php"); // berisi fungsi logAktivitas()

// Cek login
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

// Ambil data statistik
$total_admin = $conn->query("SELECT COUNT(*) AS jml FROM admin")->fetch_assoc()['jml'] ?? 0;
$total_kategori = $conn->query("SELECT COUNT(*) AS jml FROM kategori_budaya")->fetch_assoc()['jml'] ?? 4; // default 4 kategori
$admin_aktif = $total_admin;

// Log otomatis ketika dashboard dibuka
logAktivitas($conn, "Dashboard dibuka oleh admin " . $_SESSION['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - BorneON</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{display:flex;min-height:100vh;background:#f5f9ec;overflow-x:hidden;}
.sidebar{
    width:280px;background:linear-gradient(180deg,#3e7a40 0%,#2d572c 100%);
    color:white;height:100vh;padding:20px 15px;position:fixed;left:0;top:0;
    box-shadow:4px 0 15px rgba(0,0,0,0.1);display:flex;flex-direction:column;
    transition:all .4s cubic-bezier(0.175,0.885,0.32,1.1);
}
.sidebar.collapsed{transform:translateX(-100%);opacity:0;}
.sidebar-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:30px;padding-bottom:15px;border-bottom:1px solid rgba(255,255,255,.2);}
.logo-container{display:flex;align-items:center;gap:12px;}
.logo{width:40px;height:40px;background:rgba(255,255,255,.2);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;}
.sidebar h3{font-size:1.4rem;font-weight:600;color:#fff;}
.toggle-btn{background:rgba(255,255,255,.15);border:none;color:white;width:36px;height:36px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.3s;}
.toggle-btn:hover{background:rgba(255,255,255,.25);transform:translateX(-3px);}
.sidebar-menu{list-style:none;flex-grow:1;}
.sidebar-menu a{
    display:flex;align-items:center;color:white;padding:14px 16px;text-decoration:none;
    border-radius:10px;transition:.3s;position:relative;overflow:hidden;
}
.sidebar-menu a::before{
    content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.15),transparent);
    transition:left .5s;
}
.sidebar-menu a:hover::before{left:100%;}
.sidebar-menu a:hover{background:rgba(255,255,255,.1);transform:translateX(5px);}
.sidebar-menu a.active{background:rgba(255,255,255,.15);}
.sidebar-menu i{margin-right:12px;font-size:1.2rem;width:24px;text-align:center;}
.sidebar-footer{margin-top:auto;padding-top:20px;border-top:1px solid rgba(255,255,255,.2);}
.logout{background:rgba(220,53,69,.8);border:1px solid rgba(255,255,255,.1);}
.logout:hover{background:rgba(220,53,69,1);}
.main-content{flex:1;padding:30px;margin-left:280px;transition:margin-left .4s;}
.main-content.expanded{margin-left:0;}
.content-header{display:flex;align-items:center;margin-bottom:30px;}
.menu-toggle{display:none;background:#3e7a40;border:none;color:white;width:45px;height:45px;border-radius:10px;cursor:pointer;margin-right:15px;transition:.3s;font-size:1.2rem;box-shadow:0 4px 8px rgba(0,0,0,.1);}
.menu-toggle:hover{background:#4a8c4c;transform:scale(1.05);}
.content-header h1{color:#2d572c;font-size:2rem;font-weight:600;}
.welcome-section{background:linear-gradient(135deg,#3e7a40,#2d572c);color:white;padding:25px;border-radius:15px;margin-bottom:30px;box-shadow:0 8px 20px rgba(0,0,0,.1);}
.welcome-section h2{font-size:1.8rem;margin-bottom:10px;}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:25px;margin-bottom:30px;}
.card{background:white;padding:25px;border-radius:15px;text-align:center;box-shadow:0 5px 15px rgba(0,0,0,.08);transition:.3s;position:relative;overflow:hidden;}
.card:hover{transform:translateY(-5px);box-shadow:0 10px 25px rgba(0,0,0,.15);}
.card::before{content:'';position:absolute;top:0;left:0;width:100%;height:5px;}
.card.green::before{background:#4caf50;}
.card.blue::before{background:#2196f3;}
.card.orange::before{background:#ff9800;}
.card-icon{font-size:2.5rem;margin-bottom:15px;opacity:.8;}
.card.green .card-icon{color:#4caf50;}
.card.blue .card-icon{color:#2196f3;}
.card.orange .card-icon{color:#ff9800;}
.card h3{font-size:1rem;color:#666;margin-bottom:10px;text-transform:uppercase;letter-spacing:1px;}
.card .number{font-size:2.2rem;font-weight:700;color:#333;}
.activities{background:white;padding:25px;border-radius:15px;box-shadow:0 5px 15px rgba(0,0,0,.08);}
.activities h3{color:#2d572c;margin-bottom:20px;font-size:1.5rem;padding-bottom:10px;border-bottom:2px solid #f0f0f0;}
.activity-list{list-style:none;}
.activity-item{display:flex;align-items:center;padding:15px 0;border-bottom:1px solid #f5f5f5;}
.activity-item:last-child{border-bottom:none;}
.activity-icon{width:40px;height:40px;border-radius:50%;background:#f0f7f0;display:flex;align-items:center;justify-content:center;margin-right:15px;color:#3e7a40;}
.activity-title{font-weight:600;margin-bottom:5px;}
.activity-time{font-size:.85rem;color:#888;}
.floating-toggle{position:fixed;bottom:20px;left:20px;background:#3e7a40;border:none;color:white;width:50px;height:50px;border-radius:50%;cursor:pointer;display:none;align-items:center;justify-content:center;font-size:1.3rem;box-shadow:0 4px 12px rgba(0,0,0,.2);z-index:99;transition:.3s;}
.floating-toggle:hover{background:#4a8c4c;transform:scale(1.1);}
.sidebar.collapsed~.floating-toggle{display:flex;}
@media(max-width:768px){
.sidebar{transform:translateX(-100%);opacity:0;}
.sidebar.active{transform:translateX(0);opacity:1;}
.main-content{margin-left:0;padding:20px;}
.menu-toggle{display:flex;}
.cards{grid-template-columns:1fr;}
}
</style>
</head>
<body>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-container">
            <div class="logo"><i class="fas fa-user-shield"></i></div>
            <h3>Super Admin</h3>
        </div>
        <button class="toggle-btn" id="closeSidebar"><i class="fas fa-arrow-left"></i></button>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" class="active"><i class="fas fa-chart-bar"></i> Dashboard</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="management.php"><i class="fas fa-users"></i> Admin</a></li>
        <li><a href="kategori.php"><i class="fas fa-folder"></i> Kategori Budaya</a></li>
    </ul>
    <div class="sidebar-footer">
        <ul class="sidebar-menu">
            <li><a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</div>

<!-- Floating Toggle Button -->
<button class="floating-toggle" id="floatingToggle"><i class="fas fa-bars"></i></button>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <div class="content-header">
        <button class="menu-toggle" id="openSidebar"><i class="fas fa-bars"></i></button>
        <h1>Dashboard Admin</h1>
    </div>
    
    <div class="welcome-section">
        <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['admin']); ?>!</h2>
        <p>Selamat datang di Dashboard BorneON. Kelola data budaya dengan mudah dan efisien.</p>
    </div>

    <div class="cards">
        <div class="card green">
            <div class="card-icon"><i class="fas fa-user-check"></i></div>
            <h3>Admin Aktif</h3>
            <div class="number"><?= $admin_aktif; ?></div>
        </div>
        <div class="card blue">
            <div class="card-icon"><i class="fas fa-users"></i></div>
            <h3>Total Admin</h3>
            <div class="number"><?= $total_admin; ?></div>
        </div>
        <div class="card orange">
            <div class="card-icon"><i class="fas fa-folder-open"></i></div>
            <h3>Kategori Budaya</h3>
            <div class="number"><?= $total_kategori; ?></div>
        </div>
    </div>

    <div class="activities">
        <h3>Aktivitas Terakhir</h3>
        <ul class="activity-list" id="activityList">
            <!-- Data real-time akan dimuat lewat AJAX -->
        </ul>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',()=>{
    const sidebar=document.getElementById('sidebar');
    const mainContent=document.getElementById('mainContent');
    const closeSidebar=document.getElementById('closeSidebar');
    const openSidebar=document.getElementById('openSidebar');
    const floatingToggle=document.getElementById('floatingToggle');
    const toggleSidebar=()=>{sidebar.classList.toggle('collapsed');mainContent.classList.toggle('expanded');};
    closeSidebar.addEventListener('click',toggleSidebar);
    openSidebar.addEventListener('click',toggleSidebar);
    floatingToggle.addEventListener('click',toggleSidebar);
    if(window.innerWidth<=768){sidebar.classList.add('collapsed');mainContent.classList.add('expanded');}
    setInterval(()=>{fetch('fetch_aktivitas.php')
        .then(res=>res.text())
        .then(html=>document.getElementById('activityList').innerHTML=html);
    },5000);
});
</script>
</body>
</html>
