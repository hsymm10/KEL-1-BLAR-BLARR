<?php
session_start();
include("../config/db.php");

// cek login
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

$email = $_SESSION['admin'];
$conn->query("UPDATE admin SET status='Aktif' WHERE email='$email'");

// ambil semua data admin
$data = $conn->query("SELECT * FROM admin ORDER BY id DESC");

$msg = "";
$msg_type = "";

// hapus admin → hanya boleh hapus diri sendiri
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek = $conn->query("SELECT email,foto FROM admin WHERE id='$id'")->fetch_assoc();

    if ($cek['email'] != $_SESSION['admin']) {
        $msg = "Anda tidak punya izin menghapus admin lain!";
        $msg_type = "error";
    } else {
        if ($cek['foto'] != "avatar.png" && file_exists("../uploads/" . $cek['foto'])) {
            unlink("../uploads/" . $cek['foto']);
        }
        $conn->query("DELETE FROM admin WHERE id='$id'");
        session_destroy();
        header("Location: ../index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Admin - BorneON</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: #f5f9ec;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #3e7a40 0%, #2d572c 100%);
            height: 100vh;
            padding: 20px 15px;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
            opacity: 0;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .sidebar h3 {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
            color: #fff;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .toggle-btn {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: rotate(90deg);
        }

        .sidebar-menu {
            list-style: none;
            flex-grow: 1;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: white;
            padding: 14px 16px;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .sidebar-menu a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: left 0.5s;
        }

        .sidebar-menu a:hover::before {
            left: 100%;
        }

        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .sidebar-menu i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar-menu .logout {
            background: rgba(220, 53, 69, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu .logout:hover {
            background: rgba(220, 53, 69, 1);
            transform: translateX(5px);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
            margin-left: 280px;
            transition: margin-left 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
        }

        .main-content.expanded {
            margin-left: 0;
        }

        .content-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .menu-toggle {
            display: none;
            background: #3e7a40;
            border: none;
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 10px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            transition: all 0.3s ease;
            font-size: 1.2rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .menu-toggle:hover {
            background: #4a8c4c;
            transform: scale(1.05);
        }

        .content-header h1 {
            color: #2d572c;
            font-size: 2rem;
            font-weight: 600;
        }

        .admin-count {
            background: linear-gradient(135deg, #3e7a40, #2d572c);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Management Admin Styles */
        .management-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .message {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .message i {
            font-size: 1.2rem;
        }

        /* Admin Cards Grid */
        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .admin-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .admin-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #3e7a40, #2d572c);
        }

        .admin-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .admin-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .admin-card:hover .admin-avatar {
            border-color: #3e7a40;
            transform: scale(1.05);
        }

        .admin-info {
            flex: 1;
        }

        .admin-info h3 {
            color: #333;
            margin-bottom: 5px;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .admin-info p {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 8px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-aktif {
            background: #e0f8e9;
            color: #2e7d32;
        }

        .status-non {
            background: #fde0e0;
            color: #c62828;
        }

        .status i {
            font-size: 0.7rem;
        }

        .admin-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #2196f3;
            color: white;
            flex: 1;
            justify-content: center;
        }

        .btn-edit:hover {
            background: #1976d2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(33, 150, 243, 0.3);
        }

        .btn-delete {
            background: #f44336;
            color: white;
            flex: 1;
            justify-content: center;
        }

        .btn-delete:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(244, 67, 54, 0.3);
        }

        .current-user-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ff9800;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .no-permission {
            text-align: center;
            padding: 15px;
            background: #fff3cd;
            border-radius: 8px;
            color: #856404;
            font-weight: 500;
            margin-top: 15px;
        }

        /* Floating toggle button when sidebar is collapsed */
        .floating-toggle {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: #3e7a40;
            border: none;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 99;
            transition: all 0.3s ease;
        }
        
        .floating-toggle:hover {
            background: #4a8c4c;
            transform: scale(1.1);
        }
        
        .sidebar.collapsed ~ .floating-toggle {
            display: flex;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                opacity: 0;
            }
            
            .sidebar.active {
                transform: translateX(0);
                opacity: 1;
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            
            .menu-toggle {
                display: flex;
            }
            
            .admin-grid {
                grid-template-columns: 1fr;
            }
            
            .content-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .admin-header {
                flex-direction: column;
                text-align: center;
            }
            
            .admin-actions {
                flex-direction: column;
            }
        }

        /* Animasi untuk ikon */
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .sidebar-menu a:hover i {
            animation: bounce 0.5s ease;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3>Super Admin</h3>
            </div>
            <button class="toggle-btn" id="closeSidebar">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-chart-bar"></i> Dashboard</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="management.php" class="active"><i class="fas fa-users"></i> Admin</a></li>
            <li><a href="kategori.php"><i class="fas fa-folder"></i> Kategori Budaya</a></li>
        </ul>
        <div class="sidebar-footer">
            <ul class="sidebar-menu">
                <li><a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Floating Toggle Button -->
    <button class="floating-toggle" id="floatingToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="content-header">
            <div class="header-left">
                <button class="menu-toggle" id="openSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>Management Admin</h1>
            </div>
            <div class="admin-count">
                <i class="fas fa-users"></i>
                <?php 
                    $count = $data->num_rows;
                    echo $count . " Admin";
                ?>
            </div>
        </div>
        
        <div class="management-container">
            <?php if ($msg != "") { ?>
                <div class="message <?php echo $msg_type; ?>">
                    <i class="fas <?php echo $msg_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                    <?php echo $msg; ?>
                </div>
            <?php } ?>

            <!-- Daftar Admin -->
            <div class="admin-grid">
                <?php 
                // Reset pointer data untuk loop ulang
                $data->data_seek(0);
                while ($row = $data->fetch_assoc()) { 
                    $isCurrentUser = ($row['email'] == $_SESSION['admin']);
                ?>
                <div class="admin-card">
                    <?php if ($isCurrentUser) { ?>
                        <div class="current-user-badge">
                            <i class="fas fa-user"></i> Anda
                        </div>
                    <?php } ?>
                    
                    <div class="admin-header">
                        <img src="../uploads/<?= $row['foto'] ?>" class="admin-avatar" onerror="this.src='../assets/img/avatar.png'">
                        <div class="admin-info">
                            <h3><?= $row['nama'] ?></h3>
                            <p><?= $row['email'] ?></p>
                            <?php if ($row['status'] == "Aktif") { ?>
                                <span class="status status-aktif">
                                    <i class="fas fa-circle"></i> Aktif
                                </span>
                            <?php } else { ?>
                                <span class="status status-non">
                                    <i class="fas fa-circle"></i> Nonaktif
                                </span>
                            <?php } ?>
                        </div>
                    </div>
                    
                    <!-- Hanya user login bisa edit/hapus akun sendiri -->
                    <?php if ($isCurrentUser) { ?>
                        <div class="admin-actions">
                            <a href="edit_admin.php?id=<?= $row['id'] ?>" class="btn btn-edit">
                                <i class="fas fa-edit"></i> Edit Profil
                            </a>
                            <a href="management.php?hapus=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus akun anda sendiri? Tindakan ini tidak dapat dibatalkan!')">
                                <i class="fas fa-trash"></i> Hapus Akun
                            </a>
                        </div>
                    <?php } else { ?>
                        <div class="no-permission">
                            <i class="fas fa-info-circle"></i> Hanya dapat mengelola akun sendiri
                        </div>
                    <?php } ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const closeSidebar = document.getElementById('closeSidebar');
            const openSidebar = document.getElementById('openSidebar');
            const floatingToggle = document.getElementById('floatingToggle');
            
            // Toggle sidebar
            function toggleSidebar() {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
            }
            
            // Event listeners
            closeSidebar.addEventListener('click', toggleSidebar);
            openSidebar.addEventListener('click', toggleSidebar);
            floatingToggle.addEventListener('click', toggleSidebar);
            
            // Untuk perangkat mobile
            if (window.innerWidth <= 768) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
            }
            
            // Animasi untuk menu aktif
            const menuItems = document.querySelectorAll('.sidebar-menu a');
            menuItems.forEach(item => {
                item.addEventListener('click', function() {
                    menuItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Pada perangkat mobile, tutup sidebar setelah memilih menu
                    if (window.innerWidth <= 768) {
                        toggleSidebar();
                    }
                });
            });
            
            // Tutup sidebar jika klik di luar area sidebar (untuk perangkat mobile)
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 768 && 
                    !sidebar.contains(event.target) && 
                    !openSidebar.contains(event.target) &&
                    !sidebar.classList.contains('collapsed')) {
                    toggleSidebar();
                }
            });

            // Auto-hide message after 5 seconds
            const message = document.querySelector('.message');
            if (message) {
                setTimeout(() => {
                    message.style.opacity = '0';
                    message.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => {
                        message.remove();
                    }, 500);
                }, 5000);
            }
        });
    </script>
</body>
</html>