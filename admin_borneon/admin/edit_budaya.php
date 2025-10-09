<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

// cek apakah ada ID
if (!isset($_GET['id'])) {
    header("Location: kategori.php");
    exit();
}

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM budaya WHERE id=$id");
$row = $data->fetch_assoc();

$msg = "";
$msg_type = "";

// Proses update
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    // cek upload file
    $media = $row['media'];
    if ($_FILES['media']['name'] != "") {
        // Hapus file lama jika ada
        if ($media != "" && file_exists("../uploads/" . $media)) {
            unlink("../uploads/" . $media);
        }
        $media = time() . "_" . basename($_FILES['media']['name']);
        move_uploaded_file($_FILES['media']['tmp_name'], "../uploads/" . $media);
    }

    $sql = "UPDATE budaya SET 
            nama='$nama', 
            kategori='$kategori', 
            tanggal='$tanggal', 
            media='$media', 
            keterangan='$keterangan'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: kategori.php");
        exit();
    } else {
        $msg = "Gagal memperbarui data!";
        $msg_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Budaya - BorneON</title>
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
            background: linear-gradient(135deg, #f5f9ec 0%, #e8f5e8 100%);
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
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .content-header h1 i {
            color: #3e7a40;
        }

        /* Form Container */
        .form-container {
            max-width: 800px;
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
            animation: slideDown 0.5s ease;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-box {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #555;
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group label i {
            color: #3e7a40;
            font-size: 1.1rem;
            width: 20px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .form-control:focus {
            outline: none;
            border-color: #3e7a40;
            background: white;
            box-shadow: 0 0 0 3px rgba(62, 122, 64, 0.1);
            transform: translateY(-2px);
        }

        .form-control:hover {
            border-color: #bdbdbd;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
            line-height: 1.5;
        }

        /* Media Preview Section */
        .media-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            border: 2px dashed #dee2e6;
        }

        .current-media {
            text-align: center;
            margin-bottom: 20px;
        }

        .current-media img,
        .current-media video {
            max-width: 250px;
            max-height: 200px;
            border-radius: 10px;
            border: 3px solid #e0e0e0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .no-media {
            color: #999;
            font-style: italic;
            padding: 20px;
            text-align: center;
            background: #f0f0f0;
            border-radius: 8px;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #666;
            font-weight: 500;
            text-align: center;
            justify-content: center;
        }

        .file-input-label:hover {
            background: #e9ecef;
            border-color: #3e7a40;
            color: #3e7a40;
        }

        .file-input-label i {
            font-size: 1.4rem;
        }

        .file-preview {
            margin-top: 15px;
            text-align: center;
            display: none;
        }

        .file-preview img,
        .file-preview video {
            max-width: 200px;
            max-height: 150px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e0e0e0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            justify-content: center;
        }

        .btn-update {
            background: linear-gradient(135deg, #2196f3, #1976d2);
            color: white;
            flex: 2;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(33, 150, 243, 0.4);
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            flex: 1;
        }

        .btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
        }

        .btn i {
            font-size: 0.9rem;
        }

        /* Floating toggle button */
        .floating-toggle {
            position: fixed;
            bottom: 25px;
            left: 25px;
            background: #3e7a40;
            border: none;
            color: white;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            z-index: 99;
            transition: all 0.3s ease;
        }
        
        .floating-toggle:hover {
            background: #4a8c4c;
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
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
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-box {
                padding: 25px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
            
            .current-media img,
            .current-media video {
                max-width: 200px;
            }
        }

        /* Animations */
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .sidebar-menu a:hover i {
            animation: bounce 0.5s ease;
        }

        .form-group {
            animation: fadeIn 0.6s ease;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        .form-group:nth-child(5) { animation-delay: 0.5s; }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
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
                <h3>BorneON</h3>
            </div>
            <button class="toggle-btn" id="closeSidebar">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-chart-bar"></i> Dashboard</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="management.php"><i class="fas fa-users"></i> Admin</a></li>
            <li><a href="kategori.php" class="active"><i class="fas fa-folder"></i> Kategori Budaya</a></li>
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
            <h1>
                <i class="fas fa-edit"></i>
                Edit Data Budaya
            </h1>
        </div>
        
        <div class="form-container">
            <?php if ($msg != "") { ?>
                <div class="message <?php echo $msg_type; ?>">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo $msg; ?>
                </div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data" class="form-box">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama">
                            <i class="fas fa-tag"></i> Nama Budaya
                        </label>
                        <input type="text" id="nama" name="nama" class="form-control" 
                               value="<?php echo htmlspecialchars($row['nama']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="kategori">
                            <i class="fas fa-list"></i> Kategori
                        </label>
                        <select id="kategori" name="kategori" class="form-control" required>
                            <option value="Pakaian" <?php if($row['kategori']=="Pakaian") echo "selected"; ?>>Pakaian Adat</option>
                            <option value="Musik" <?php if($row['kategori']=="Musik") echo "selected"; ?>>Musik Tradisional</option>
                            <option value="Tari" <?php if($row['kategori']=="Tari") echo "selected"; ?>>Tari Tradisional</option>
                            <option value="Kuliner" <?php if($row['kategori']=="Kuliner") echo "selected"; ?>>Kuliner</option>
                            <option value="Rumah" <?php if($row['kategori']=="Rumah") echo "selected"; ?>>Rumah Adat</option>
                            <option value="Senjata" <?php if($row['kategori']=="Senjata") echo "selected"; ?>>Senjata Tradisional</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tanggal">
                            <i class="fas fa-calendar"></i> Tanggal
                        </label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control" 
                               value="<?php echo $row['tanggal']; ?>" required>
                    </div>

                    <div class="form-group full-width">
                        <label>
                            <i class="fas fa-image"></i> Media Saat Ini
                        </label>
                        <div class="media-section">
                            <?php if ($row['media'] != "") { ?>
                                <div class="current-media">
                                    <?php 
                                    $file_extension = strtolower(pathinfo($row['media'], PATHINFO_EXTENSION));
                                    if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) { ?>
                                        <img src="../uploads/<?php echo $row['media']; ?>" 
                                             alt="<?php echo htmlspecialchars($row['nama']); ?>"
                                             onerror="this.style.display='none'; document.getElementById('noMedia').style.display='block'">
                                    <?php } else { ?>
                                        <video controls>
                                            <source src="../uploads/<?php echo $row['media']; ?>" type="video/<?php echo $file_extension; ?>">
                                        </video>
                                    <?php } ?>
                                    <p style="margin-top: 10px; color: #666; font-size: 0.9rem;">
                                        <i class="fas fa-info-circle"></i> Media saat ini
                                    </p>
                                </div>
                            <?php } else { ?>
                                <div class="no-media" id="noMedia">
                                    <i class="fas fa-image" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                    <p>Tidak ada media yang diunggah</p>
                                </div>
                            <?php } ?>
                            
                            <label for="media" style="margin-top: 15px; display: block;">
                                <i class="fas fa-sync"></i> Ganti Media
                            </label>
                            <div class="file-input-wrapper">
                                <input type="file" id="media" name="media" class="file-input" accept="image/*,video/*">
                                <label for="media" class="file-input-label">
                                    <i class="fas fa-upload"></i>
                                    <span>Pilih file gambar atau video baru...</span>
                                </label>
                            </div>
                            <div class="file-preview" id="filePreview"></div>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="keterangan">
                            <i class="fas fa-file-alt"></i> Keterangan
                        </label>
                        <textarea id="keterangan" name="keterangan" class="form-control" 
                                  placeholder="Deskripsi lengkap tentang budaya ini..."><?php echo htmlspecialchars($row['keterangan']); ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update" class="btn btn-update">
                        <i class="fas fa-save"></i> Perbarui Data
                    </button>
                    <a href="kategori.php" class="btn btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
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

            // File preview functionality
            const fileInput = document.getElementById('media');
            const filePreview = document.getElementById('filePreview');
            
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (file.type.startsWith('image/')) {
                            filePreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                        } else if (file.type.startsWith('video/')) {
                            filePreview.innerHTML = `<video controls><source src="${e.target.result}" type="${file.type}"></video>`;
                        }
                        filePreview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                } else {
                    filePreview.style.display = 'none';
                }
            });

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const nama = document.getElementById('nama').value.trim();
                const kategori = document.getElementById('kategori').value;
                const tanggal = document.getElementById('tanggal').value;
                
                if (!nama || !kategori || !tanggal) {
                    e.preventDefault();
                    alert('Harap lengkapi semua field yang wajib diisi!');
                    return;
                }
            });
        });
    </script>
</body>
</html>