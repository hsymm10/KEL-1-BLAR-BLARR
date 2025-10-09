<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BorneON - Login Page</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-color: #ffffff;
    }
    .logo-container {
      cursor: pointer;
      text-align: center;
      transition: transform 0.3s ease;
    }
    .logo-container:hover {
      transform: scale(1.05);
    }
    img {
      max-width: 250px;
    }
  </style>
</head>
<body>

  <!-- Logo yang bisa diklik -->
  <div class="logo-container" onclick="window.location.href='index.php'">
    <img src="../img/logo.jpg" alt="BorneON Logo">
  </div>

</body>
</html>
