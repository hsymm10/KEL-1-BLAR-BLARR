<?php
session_start();
include("../config/db.php");

$msg = "";

if (isset($_POST['check_email'])) {
    $email = trim($_POST['email']);

    $sql = "SELECT * FROM admin WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $_SESSION['reset_email'] = $email;
        header("Location: reset_password.php");
        exit();
    } else {
        $msg = "Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Lupa Password - BorneON</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}

    body {display:flex;min-height:100vh;}

    /* Panel kiri (form) */
    .left-panel {
      flex:1;
      display:flex;align-items:center;justify-content:center;
      background:#fff;padding:40px;
    }
    .form-box {
      width:100%;max-width:400px;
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

    /* Panel kanan (gambar) */
    .right-panel {
      flex:1;
      background:url('../img/gambar3.jpg') no-repeat center center/cover;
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
      font-size:2.4rem;font-weight:700;margin-bottom:15px;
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
      <h2><i class="fas fa-key"></i> Reset Password</h2>
      <?php if ($msg != ""): ?>
        <div class="msg"><?= htmlspecialchars($msg); ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" placeholder="contoh: admin@borneon.id" required>
        </div>
        <button type="submit" name="check_email" class="btn-submit">
          <i class="fas fa-paper-plane"></i> Kirim Link Reset
        </button>
      </form>

      <div class="back-link">
        <a href="index.php">← Kembali ke Login</a>
      </div>
    </div>
  </div>

  <!-- Panel kanan: gambar -->
  <div class="right-panel">
    <div class="content">
      <h1>Lupa Password?</h1>
      <p>Masukkan email yang terdaftar untuk mengatur ulang kata sandi akun BorneON Anda.</p>
    </div>
  </div>
</body>
</html>
