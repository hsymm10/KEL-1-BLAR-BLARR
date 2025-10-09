<?php
session_start();
include("config/db.php");

$msg = "";

// Jika user sudah daftar, simpan email + kode di session
if (!isset($_SESSION['verify_email'])) {
    header("Location: register.php");
    exit();
}

$email = $_SESSION['verify_email'];

if (isset($_POST['verify'])) {
    $code = $_POST['code'];

    // Ambil kode verifikasi dari database
    $sql = "SELECT * FROM admin WHERE email='$email' AND verify_code='$code'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // update status verified
        $conn->query("UPDATE admin SET is_verified=1 WHERE email='$email'");
        unset($_SESSION['verify_email']);
        header("Location: index.php");
        exit();
    } else {
        $msg = "Kode salah atau sudah kadaluarsa!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify Code - BorneON</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: #c9e6b8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      display: flex;
      width: 850px;
      background: #f2f9e9;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    .form-section {
      flex: 1;
      padding: 40px;
      text-align: center;
    }
    .image-section {
      flex: 1;
    }
    .image-section img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    h2 {
      margin-bottom: 10px;
      font-size: 26px;
      color: #1a1a1a;
    }
    p {
      font-size: 14px;
      margin-bottom: 20px;
    }
    .code-input {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-bottom: 20px;
    }
    .code-input input {
      width: 50px;
      height: 50px;
      font-size: 20px;
      text-align: center;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    .btn {
      width: 100%;
      padding: 12px;
      background-color: #4a7023;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
    }
    .btn:hover {
      background-color: #3d5c1b;
    }
    .msg {
      color: red;
      margin-bottom: 10px;
    }
    .extra {
      margin-top: 15px;
      font-size: 14px;
    }
    .extra a {
      color: #4a7023;
      text-decoration: none;
    }
  </style>
</head>
<body>

<div class="container">
  <!-- Bagian Form -->
  <div class="form-section">
    <h2>Verify Code</h2>
    <p>Silakan masukkan kode yang telah dikirim ke email anda</p>

    <?php if ($msg != "") { echo "<p class='msg'>$msg</p>"; } ?>

    <form method="POST">
      <div class="code-input">
        <input type="text" name="code" maxlength="6" placeholder="------" required>
      </div>
      <button type="submit" name="verify" class="btn">Verify</button>
    </form>

    <div class="extra">
      Tidak menerima kode? <a href="resend_code.php">Kirim Ulang Kode</a>
    </div>
  </div>

  <!-- Bagian Gambar -->
  <div class="image-section">
    <img src="assets/img/background.jpg" alt="Background">
  </div>
</div>

</body>
</html>
