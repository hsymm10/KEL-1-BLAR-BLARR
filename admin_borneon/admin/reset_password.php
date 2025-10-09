<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];
$msg = "";

// Jika submit form
if (isset($_POST['reset_password'])) {
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($new_pass !== $confirm_pass) {
        $msg = "Password baru dan konfirmasi tidak sama!";
    } elseif (strlen($new_pass) < 4) {
        $msg = "Password minimal 4 karakter!";
    } else {
        // Simpan password langsung tanpa hash
        $conn->query("UPDATE admin SET password='$new_pass' WHERE email='$email'");
        unset($_SESSION['reset_email']);
        header("Location: index.php?reset=success");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password - BorneON</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}

    body {display:flex;min-height:100vh;}

    /* Panel kiri = gambar */
    .left-panel {
      flex:1;
      background:url('../img/gambarr1.jpg') no-repeat center center/cover;
      display:flex;flex-direction:column;align-items:center;justify-content:center;
      color:white;text-shadow:0 2px 6px rgba(0,0,0,0.6);
      padding:40px;position:relative;
      animation:fadeIn 1.2s ease;
    }
    .left-panel::after {
      content:"";position:absolute;top:0;left:0;right:0;bottom:0;
      background:rgba(0,0,0,0.45);
    }
    .left-panel .content {
      position:relative;z-index:2;text-align:center;max-width:420px;
    }
    .left-panel h1 {
      font-size:2.4rem;font-weight:700;margin-bottom:15px;
      background:linear-gradient(135deg,#7fff7f,#2d572c);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }
    .left-panel p {font-size:1.1rem;line-height:1.6;}

    @keyframes fadeIn {
      from {opacity:0; transform:translateY(20px);}
      to {opacity:1; transform:translateY(0);}
    }

    /* Panel kanan = form */
    .right-panel {
      flex:1;
      display:flex;align-items:center;justify-content:center;
      background:#fff;
      padding:40px;
    }
    .form-box {
      width:100%;max-width:400px;
      padding:30px;border-radius:12px;
      box-shadow:0 8px 25px rgba(0,0,0,0.1);
      animation:slideIn 0.9s ease;
    }
    @keyframes slideIn {
      from {opacity:0; transform:translateX(40px);}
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
    .msg {
      background:#fdecea;color:#c62828;
      padding:10px;border-radius:8px;
      margin-bottom:12px;text-align:center;
    }
    .form-group {margin-bottom:18px;}
    .form-group label {font-weight:600;display:block;margin-bottom:5px;color:#555;}
    .form-group input {
      width:100%;padding:12px;border:2px solid #ddd;border-radius:8px;font-size:1rem;
      transition:border-color 0.3s ease;
    }
    .form-group input:focus {
      border-color:#3e7a40;outline:none;
      box-shadow:0 0 0 3px rgba(62,122,64,0.1);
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
    .back-link {text-align:center;margin-top:15px;}
    .back-link a {color:#3e7a40;text-decoration:none;font-weight:500;}
    .back-link a:hover {text-decoration:underline;}

    @media (max-width:768px) {
      body {flex-direction:column;}
      .left-panel {height:220px;flex:none;}
    }
  </style>
</head>
<body>
  <!-- Panel kiri: gambar -->
  <div class="left-panel">
    <div class="content">
      <h1>Reset Password</h1>
      <p>Masukkan password baru untuk akun Anda. Pastikan mudah diingat namun sulit ditebak.</p>
    </div>
  </div>

  <!-- Panel kanan: form -->
  <div class="right-panel">
    <div class="form-box">
      <h2><i class="fas fa-lock"></i> Atur Ulang Password</h2>
      <?php if ($msg != ""): ?>
        <div class="msg"><?= $msg; ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Password Baru</label>
          <input type="text" name="new_password" placeholder="Masukkan password baru" required>
        </div>
        <div class="form-group">
          <label>Konfirmasi Password</label>
          <input type="text" name="confirm_password" placeholder="Ulangi password baru" required>
        </div>
        <button type="submit" name="reset_password" class="btn-submit">
          <i class="fas fa-save"></i> Simpan Password
        </button>
      </form>

      <div class="back-link">
        <a href="index.php">← Kembali ke Login</a>
      </div>
    </div>
  </div>
</body>
</html>
