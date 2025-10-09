<?php
session_start();
include("../config/db.php");

// cek login
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

$email = $_SESSION['admin'];
$sql = "SELECT * FROM admin WHERE email='$email'";
$user = $conn->query($sql)->fetch_assoc();

$msg = "";
$msg_type = ""; // success atau error

// Update Profil
if (isset($_POST['update_profile'])) {
    $new_name = $_POST['nama'];
    $new_email = $_POST['email'];

    $update = $conn->query("UPDATE admin SET nama='$new_name', email='$new_email' WHERE email='$email'");

    if ($update) {
        $_SESSION['admin'] = $new_email;
        $msg = "Profil berhasil diperbarui!";
        $msg_type = "success";
        // Update data user
        $user['nama'] = $new_name;
        $user['email'] = $new_email;
    } else {
        $msg = "Gagal update profil!";
        $msg_type = "error";
    }
}

// Ubah Password
if (isset($_POST['update_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    $hash_db = $user['password'];

    if (!password_verify($current_pass, $hash_db)) {
        $msg = "Password lama salah!";
        $msg_type = "error";
    } elseif ($new_pass !== $confirm_pass) {
        $msg = "Password baru tidak cocok!";
        $msg_type = "error";
    } else {
        $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $conn->query("UPDATE admin SET password='$new_hash' WHERE email='$email'");
        $msg = "Password berhasil diubah!";
        $msg_type = "success";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Admin - BorneON</title>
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
            margin-bottom: 30px;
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

        /* Profile Styles */
        .profile-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .profile-header {
            background: linear-gradient(135deg, #3e7a40, #2d572c);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .profile-info h2 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .profile-info p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .profile-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .profile-box:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .profile-box h3 {
            color: #2d572c;
            margin-bottom: 20px;
            font-size: 1.4rem;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #3e7a40;
            box-shadow: 0 0 0 3px rgba(62, 122, 64, 0.1);
        }

        .btn {
            padding: 12px 25px;
            background: #3e7a40;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            background: #2d572c;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn i {
            font-size: 0.9rem;
        }

        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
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
            
            .profile-header {
                flex-direction: column;
                text-align: center;
                padding: 25px;
            }
            
            .profile-avatar {
                width: 80px;
                height: 80px;
                font-size: 2rem;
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
            <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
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
    <button class="floating-toggle" id="floatingToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="content-header">
            <button class="menu-toggle" id="openSidebar">
                <i class="fas fa-bars"></i>
            </button>
            <h1>Profile Admin</h1>
        </div>
        
        <div class="profile-container">
            <?php if ($msg != "") { ?>
                <div class="message <?php echo $msg_type; ?>">
                    <i class="fas <?php echo $msg_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                    <?php echo $msg; ?>
                </div>
            <?php } ?>

            <!-- Header Profil -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="profile-info">
                    <h2><?php echo $user['nama']; ?></h2>
                    <p><?php echo $user['email']; ?></p>
                    <p><small>Super Administrator</small></p>
                </div>
            </div>

            <!-- Update Profil -->
            <div class="profile-box">
                <h3><i class="fas fa-user-edit"></i> Update Profil</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control" value="<?php echo $user['nama']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
                    </div>
                    <button type="submit" name="update_profile" class="btn">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- Ubah Password -->
            <div class="profile-box">
                <h3><i class="fas fa-lock"></i> Ubah Password</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="current_password">Password Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Masukkan password saat ini" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password">Password Baru</label>
                        <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Masukkan password baru" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Konfirmasi Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Konfirmasi password baru" required>
                    </div>
                    <button type="submit" name="update_password" class="btn">
                        <i class="fas fa-key"></i> Ubah Password
                    </button>
                </form>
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