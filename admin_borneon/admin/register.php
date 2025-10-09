<?php
session_start();
include("../config/db.php");

$msg = "";

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); // plain text, langsung tersimpan

    // Upload foto profil
    $foto = "avatar.png";
    if (!empty($_FILES['foto']['name'])) {
        $upload_dir = "../uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $foto = time() . "_" . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto);
    }

    if ($nama === "" || $email === "" || $password === "") {
        $msg = "Semua field harus diisi!";
    } else {
        $cek = $conn->prepare("SELECT id FROM admin WHERE email = ?");
        $cek->bind_param("s", $email);
        $cek->execute();
        $res = $cek->get_result();

        if ($res && $res->num_rows > 0) {
            $msg = "Email sudah terdaftar!";
        } else {
            $cek->close();
            $insert = $conn->prepare("INSERT INTO admin (nama, email, password, foto, is_verified) VALUES (?, ?, ?, ?, 1)");
            $insert->bind_param("ssss", $nama, $email, $password, $foto);
            if ($insert->execute()) {
                header("Location: index.php");
                exit();
            } else {
                $msg = "Terjadi kesalahan: " . $conn->error;
            }
            $insert->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register - BorneON</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}

    body {display:flex;min-height:100vh;}

    /* Panel kiri: form */
    .left-panel {
      flex:1;
      display:flex;align-items:center;justify-content:center;
      background:#fff;padding:40px;
    }
    .form-box {
      width:100%;max-width:420px;
      padding:30px;border-radius:12px;
      box-shadow:0 8px 25px rgba(0,0,0,0.1);
      animation:slideIn 0.9s ease;
    }
    @keyframes slideIn {
      from {opacity:0; transform:translateX(-40px);}
      to {opacity:1; transform:translateX(0);}
    }

    .form-box h2 {
      text-align:center;
      background:linear-gradient(135deg,#3e7a40,#2d572c);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      font-weight:700;
      margin-bottom:20px;
    }
    .msg {background:#fdecea;color:#c62828;padding:10px;border-radius:8px;margin-bottom:12px;text-align:center;}

    .form-group {margin-bottom:15px;}
    .form-group label {font-weight:600;display:block;margin-bottom:5px;color:#555;}
    .form-group input {
      width:100%;padding:12px;border:2px solid #ddd;border-radius:8px;font-size:1rem;
      transition:border-color 0.3s ease;
    }
    .form-group input:focus {
      border-color:#3e7a40;outline:none;box-shadow:0 0 0 3px rgba(62,122,64,0.1);
    }

    .btn-submit {
      width:100%;padding:12px;
      background:linear-gradient(135deg,#3e7a40,#2d572c);
      color:white;border:none;border-radius:8px;
      font-size:1rem;font-weight:bold;cursor:pointer;
      transition:all 0.3s ease;
      display:flex;align-items:center;justify-content:center;gap:8px;
    }
    .btn-submit:hover {background:#2d572c;transform:translateY(-2px);}

    .links {text-align:center;margin-top:15px;}
    .links a {color:#3e7a40;text-decoration:none;font-weight:500;}
    .links a:hover {text-decoration:underline;}

    /* Panel kanan: gambar */
    .right-panel {
      flex:1;
      background:url('../img/gambar2.jpg') no-repeat center center/cover;
      display:flex;flex-direction:column;align-items:center;justify-content:center;
      color:white;text-shadow:0 2px 6px rgba(0,0,0,0.6);
      padding:40px;position:relative;
      animation:fadeIn 1.2s ease;
    }
    .right-panel::after {
      content:"";position:absolute;top:0;left:0;right:0;bottom:0;
      background:rgba(0,0,0,0.45);
    }
    .right-panel .content {
      position:relative;z-index:2;text-align:center;max-width:420px;
    }
    .right-panel h1 {
      font-size:2.6rem;font-weight:700;margin-bottom:15px;
      background:linear-gradient(135deg,#7fff7f,#2d572c);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }
    .right-panel p {font-size:1.1rem;line-height:1.6;}

    @keyframes fadeIn {
      from {opacity:0; transform:translateY(20px);}
      to {opacity:1; transform:translateY(0);}
    }

    @media (max-width:768px) {
      body {flex-direction:column;}
      .right-panel {height:220px;flex:none;}
      .form-box {padding:20px;}
    }
  </style>
</head>
<body>
  <!-- Panel kiri: form -->
  <div class="left-panel">
    <div class="form-box">
      <h2><i class="fas fa-user-plus"></i> Buat Akun Baru</h2>
      <?php if ($msg != ""): ?>
        <div class="msg"><?php echo htmlspecialchars($msg); ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="text" name="password" required>
        </div>
        <div class="form-group">
          <label>Foto Profil</label>
          <input type="file" name="foto" accept="image/*">
        </div>
        <button type="submit" name="register" class="btn-submit">
          <i class="fas fa-paper-plane"></i> Daftar
        </button>
      </form>

      <div class="links">
        Sudah punya akun? <a href="index.php">Login di sini</a>
      </div>
    </div>
  </div>

  <!-- Panel kanan: gambar -->
  <div class="right-panel">
    <div class="content">
      <h1>Daftar Admin</h1>
      <p>Buat akun baru untuk mengakses dashboard admin BorneON dan kelola data budaya.</p>
    </div>
  </div>
</body>
</html>
