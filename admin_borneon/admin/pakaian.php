<?php
session_start();
include("../config/db.php");

// cek login
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

// filter pencarian
$where = "kategori='Pakaian'";
if (isset($_GET['q']) && $_GET['q'] != "") {
    $q = $_GET['q'];
    $where .= " AND nama LIKE '%$q%'";
}
if (isset($_GET['tgl']) && $_GET['tgl'] != "") {
    $tgl = $_GET['tgl'];
    $where .= " AND tanggal = '$tgl'";
}

$data = $conn->query("SELECT * FROM budaya WHERE $where ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pakaian Adat</title>
  <style>
    body { margin:0; font-family:Arial; display:flex; }
    .sidebar { width:220px; background:#2d572c; height:100vh; padding:20px; color:white; }
    .sidebar a { display:block; color:white; padding:12px; text-decoration:none; margin:5px 0; border-radius:8px; }
    .sidebar a:hover { background:#3e7a40; }
    .main { flex:1; background:#f5f9ec; padding:20px; }
    table { width:100%; border-collapse:collapse; background:white; }
    th,td { border:1px solid #ddd; padding:8px; text-align:center; }
    th { background:#2d572c; color:white; }
    img { max-width:60px; }
    .btn { padding:5px 10px; border:none; border-radius:5px; cursor:pointer; }
    .edit { background:#2196f3; color:white; }
    .delete { background:#f44336; color:white; }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h3><?php echo $_SESSION['admin']; ?></h3>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="profile.php">👤 Profile</a>
    <a href="management.php">👥 Admin</a>
    <a href="kategori.php">📂 Kategori Budaya</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <!-- Main -->
  <div class="main">
    <h2>👘 Data Pakaian Adat</h2>
    <form method="GET">
      <input type="text" name="q" placeholder="Search...">
      <input type="date" name="tgl">
      <button type="submit">Filter</button>
    </form>
    <br>
    <table>
      <tr>
        <th>ID</th><th>Nama</th><th>Tanggal</th><th>Media</th><th>Keterangan</th><th>Aksi</th>
      </tr>
      <?php while($row=$data->fetch_assoc()){ ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo date("d M Y", strtotime($row['tanggal'])); ?></td>
        <td><?php if($row['media']!=""){ ?><img src="../uploads/<?php echo $row['media']; ?>"><?php } ?></td>
        <td><?php echo $row['keterangan']; ?></td>
        <td>
          <a href="edit_budaya.php?id=<?php echo $row['id']; ?>"><button class="btn edit">✏ Edit</button></a>
          <a href="hapus_budaya.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')"><button class="btn delete">🗑 Hapus</button></a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>
