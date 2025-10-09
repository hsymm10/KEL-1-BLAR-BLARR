<?php
session_start();
include("../config/db.php");

$error_message = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); // plain text

    if ($email === "" || $password === "") {
        $error_message = "Email dan password harus diisi!";
    } else {
        $sql = "SELECT * FROM admin WHERE email = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            $_SESSION['admin'] = $admin['email'];
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['nama'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error_message = "Email atau password salah!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login Admin - BorneON</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}

    body {display:flex;min-height:100vh;}

    /* Panel kiri: gambar */
    .left-panel {
      flex:1;
      background:url('../img/gambar.jpg') no-repeat center center/cover; /* ganti dengan gambar Anda */
      position:relative;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:30px;
      color:white;
      text-align:center;
    }
    .left-panel::after {
      content:"";
      position:absolute;
      top:0;left:0;right:0;bottom:0;
      background:rgba(0,0,0,0.5);
    }
    .left-panel .content {
      position:relative;
      z-index:2;
      max-width:420px;
      animation:fadeIn 1.2s ease;
    }
    .left-panel h1 {
      font-size:2.6rem;
      margin-bottom:15px;
      font-weight:700;
    }
    .left-panel p {font-size:1.1rem;line-height:1.6;}

    @keyframes fadeIn {
      from {opacity:0; transform:translateY(20px);}
      to {opacity:1; transform:translateY(0);}
    }

    /* Panel kanan: form login */
    .right-panel {
      flex:1;
      display:flex;
      align-items:center;
      justify-content:center;
      background:#fff;
      padding:40px;
    }
    .login-box {
      width:100%;
      max-width:400px;
      padding:35px;
      border-radius:14px;
      box-shadow:0 8px 25px rgba(0,0,0,0.15);
      animation:slideIn 0.8s ease;
    }
    @keyframes slideIn {
      from {opacity:0; transform:translateX(40px);}
      to {opacity:1; transform:translateX(0);}
    }

    .login-box h2 {
      text-align:center;
      color:#2d572c;
      margin-bottom:20px;
      font-size:1.8rem;
      font-weight:700;
    }
    .error {
      background:#fdecea;
      color:#c62828;
      padding:10px;
      border-radius:8px;
      margin-bottom:15px;
      text-align:center;
    }

    .form-group {margin-bottom:18px;}
    .form-group label {font-weight:600;display:block;margin-bottom:6px;color:#444;}
    .form-group input {
      width:100%;
      padding:12px;
      border:2px solid #ddd;
      border-radius:8px;
      font-size:1rem;
      transition:border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .form-group input:focus {
      border-color:#2d572c;
      outline:none;
      box-shadow:0 0 0 3px rgba(45,87,44,0.15);
    }
    
    .btn-submit {
      width:100%;
      padding:12px;
      background:#2d572c;
      color:white;
      border:none;
      border-radius:8px;
      font-size:1rem;
      font-weight:bold;
      cursor:pointer;
      transition:all 0.3s ease;
      display:flex;
      align-items:center;
      justify-content:center;
      gap:8px;
    }
    .btn-submit:hover {
      background:#244d28;
      transform:translateY(-2px);
    }
    
    .links {text-align:center;margin-top:20px;}
    .links a {
      color:#2d572c;
      text-decoration:none;
      font-weight:500;
      margin:0 10px;
      transition:color 0.3s ease;
    }
    .links a:hover {color:#1b3d1d;text-decoration:underline;}

    @media (max-width:768px) {
      body {flex-direction:column;}
      .left-panel {height:220px;flex:none;}
      .right-panel {padding:20px;}
      .left-panel .content h1 {font-size:2rem;}
      .left-panel .content p {font-size:0.95rem;}
    }
  </style>
</head>
<body>
  <!-- Panel kiri -->
  <div class="left-panel">
    <div class="content">
      <h1>Selamat Datang</h1>
      <p>Masuk ke dashboard admin BorneON untuk mengelola data budaya, tradisi, dan konten lainnya.</p>
    </div>
  </div>

  <!-- Panel kanan -->
  <div class="right-panel">
    <div class="login-box">
      <h2>Login Admin</h2>

      <?php if (!empty($error_message)): ?>
        <div class="error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error_message); ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>
        <button type="submit" name="login" class="btn-submit">
          <i class="fas fa-sign-in-alt"></i> Login
        </button>
      </form>

      <div class="links">
        <a href="register.php"><i class="fas fa-user-plus"></i> Daftar</a>
        <a href="forgot_password.php"><i class="fas fa-key"></i> Lupa Password?</a>
      </div>
    </div>
  </div>
</body>
</html>
