<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("ID admin tidak ditemukan!");
}
$id = $_GET['id'];

// hanya boleh edit data sendiri
$cek = $conn->query("SELECT * FROM admin WHERE id='$id'")->fetch_assoc();
if ($cek['email'] != $_SESSION['admin']) {
    die("Anda tidak punya izin untuk mengedit admin lain!");
}

$admin = $cek;
$msg = "";
$msg_type = "";

// update data
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $foto = $admin['foto'];
    if (!empty($_FILES['foto']['name'])) {
        if ($foto != "avatar.png" && file_exists("../uploads/" . $foto)) {
            unlink("../uploads/" . $foto);
        }
        $foto = time() . "_" . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/" . $foto);
    }

    if ($password != "") {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $conn->query("UPDATE admin SET nama='$nama', email='$email', password='$password_hash', foto='$foto' WHERE id='$id'");
    } else {
        $conn->query("UPDATE admin SET nama='$nama', email='$email', foto='$foto' WHERE id='$id'");
    }

    $_SESSION['admin'] = $email;
    $msg = "Profil berhasil diperbarui!";
    $msg_type = "success";
    $admin = $conn->query("SELECT * FROM admin WHERE id='$id'")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - BorneON</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f9ec 0%, #e8f5e8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            width: 100%;
        }

        .form-box {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #3e7a40 0%, #2d572c 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-header h2 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .form-header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .form-content {
            padding: 40px;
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

        .profile-section {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 15px;
            border-left: 4px solid #3e7a40;
        }

        .profile-avatar {
            position: relative;
            width: 100px;
            height: 100px;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .profile-avatar:hover img {
            border-color: #3e7a40;
            transform: scale(1.05);
        }

        .avatar-overlay {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #3e7a40;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .avatar-overlay:hover {
            background: #2d572c;
            transform: scale(1.1);
        }

        .profile-info h3 {
            color: #333;
            margin-bottom: 5px;
            font-size: 1.3rem;
        }

        .profile-info p {
            color: #666;
            font-size: 0.95rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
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
            gap: 10px;
            padding: 12px 16px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #666;
            font-weight: 500;
        }

        .file-input-label:hover {
            background: #e9ecef;
            border-color: #3e7a40;
            color: #3e7a40;
        }

        .file-input-label i {
            font-size: 1.2rem;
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
            gap: 8px;
            padding: 14px 28px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            justify-content: center;
        }

        .btn-update {
            background: linear-gradient(135deg, #3e7a40 0%, #2d572c 100%);
            color: white;
            flex: 2;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(62, 122, 64, 0.3);
        }

        .btn-back {
            background: #6c757d;
            color: white;
            flex: 1;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
        }

        .btn i {
            font-size: 0.9rem;
        }

        .password-note {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 12px 15px;
            margin-top: 8px;
            font-size: 0.85rem;
            color: #856404;
        }

        .password-note i {
            margin-right: 5px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-content {
                padding: 25px;
            }
            
            .profile-section {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .form-header {
                padding: 20px;
            }
            
            .form-header h2 {
                font-size: 1.5rem;
            }
            
            .form-content {
                padding: 20px;
            }
        }

        /* Animation for form elements */
        .form-group {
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

        /* Stagger animation for form groups */
        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <div class="form-header">
                <h2>
                    <i class="fas fa-user-edit"></i>
                    Edit Profil Admin
                </h2>
                <p>Perbarui informasi profil Anda</p>
            </div>

            <div class="form-content">
                <?php if ($msg != "") { ?>
                    <div class="message <?php echo $msg_type; ?>">
                        <i class="fas <?php echo $msg_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                        <?php echo $msg; ?>
                    </div>
                <?php } ?>

                <form method="POST" enctype="multipart/form-data">
                    <!-- Profile Section -->
                    <div class="profile-section">
                        <div class="profile-avatar">
                            <img src="../uploads/<?= $admin['foto'] ?>" alt="Foto Profil" onerror="this.src='../assets/img/avatar.png'">
                            <div class="avatar-overlay" onclick="document.getElementById('foto').click()">
                                <i class="fas fa-camera"></i>
                            </div>
                        </div>
                        <div class="profile-info">
                            <h3><?= $admin['nama'] ?></h3>
                            <p><?= $admin['email'] ?></p>
                            <p><small>Terdaftar sebagai Administrator</small></p>
                        </div>
                    </div>

                    <!-- Form Fields -->
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nama">
                                <i class="fas fa-user"></i> Nama Lengkap
                            </label>
                            <input type="text" id="nama" name="nama" class="form-control" value="<?= $admin['nama'] ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i> Alamat Email
                            </label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= $admin['email'] ?>" required>
                        </div>

                        <div class="form-group full-width">
                            <label for="password">
                                <i class="fas fa-lock"></i> Password Baru
                            </label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                            <div class="password-note">
                                <i class="fas fa-info-circle"></i>
                                Biarkan kosong jika tidak ingin mengubah password. Password akan di-hash secara otomatis.
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label>
                                <i class="fas fa-image"></i> Foto Profil
                            </label>
                            <div class="file-input-wrapper">
                                <input type="file" id="foto" name="foto" class="file-input" accept="image/*">
                                <label for="foto" class="file-input-label">
                                    <i class="fas fa-upload"></i>
                                    <span>Pilih file foto baru...</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="form-actions">
                        <button type="submit" name="update" class="btn btn-update">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="management.php" class="btn btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File input preview
            const fileInput = document.getElementById('foto');
            const avatarImg = document.querySelector('.profile-avatar img');
            
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatarImg.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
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

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const nama = document.getElementById('nama').value.trim();
                const email = document.getElementById('email').value.trim();
                
                if (!nama || !email) {
                    e.preventDefault();
                    alert('Harap lengkapi semua field yang wajib diisi!');
                    return;
                }
                
                // Email validation
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    e.preventDefault();
                    alert('Format email tidak valid!');
                    return;
                }
            });
        });
    </script>
</body>
</html>