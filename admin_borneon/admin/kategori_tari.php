<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

// Data awal (jika kosong)
if (!isset($_SESSION['tari_tradisional'])) {
    $_SESSION['tari_tradisional'] = [
        ["id" => 1, "nama" => "Tari Saman", "asal" => "Aceh", "keterangan" => "Tari cepat dan dinamis yang menggambarkan kekompakan masyarakat Gayo.", "gambar" => "tari_saman.jpg"],
        ["id" => 2, "nama" => "Tari Piring", "asal" => "Sumatera Barat", "keterangan" => "Tari energik dengan piring yang mencerminkan rasa syukur masyarakat Minangkabau.", "gambar" => "tari_piring.jpg"],
        ["id" => 3, "nama" => "Tari Kecak", "asal" => "Bali", "keterangan" => "Tari kolosal tanpa alat musik yang menampilkan kisah Ramayana.", "gambar" => "tari_kecak.jpg"]
    ];
}

// Folder upload
$upload_dir = "../uploads/tari/";
if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);

// Tambah atau Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $asal = htmlspecialchars($_POST['asal']);
    $keterangan = htmlspecialchars($_POST['keterangan']);
    $gambar = $_POST['gambar_lama'] ?? 'default-tari.jpg';

    // Upload baru jika ada file
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $file_name = 'tari_' . time() . '_' . uniqid() . '.' . $ext;
        $file_path = $upload_dir . $file_name;
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed) && move_uploaded_file($_FILES['gambar']['tmp_name'], $file_path)) {
            $gambar = $file_name;
        }
    }

    if (!empty($_POST['edit_id'])) {
        // Update
        foreach ($_SESSION['tari_tradisional'] as &$tari) {
            if ($tari['id'] == $_POST['edit_id']) {
                $tari['nama'] = $nama;
                $tari['asal'] = $asal;
                $tari['keterangan'] = $keterangan;
                $tari['gambar'] = $gambar;
                break;
            }
        }
    } else {
        // Tambah baru
        $id = count($_SESSION['tari_tradisional']) + 1;
        $_SESSION['tari_tradisional'][] = [
            "id" => $id,
            "nama" => $nama,
            "asal" => $asal,
            "keterangan" => $keterangan,
            "gambar" => $gambar
        ];
    }

    header("Location: kategori_tari.php");
    exit();
}

// Hapus
if (isset($_GET['hapus'])) {
    $_SESSION['tari_tradisional'] = array_values(array_filter($_SESSION['tari_tradisional'], fn($x) => $x['id'] != $_GET['hapus']));
    header("Location: kategori_tari.php");
    exit();
}

// Edit
$item_to_edit = null;
if (isset($_GET['edit'])) {
    foreach ($_SESSION['tari_tradisional'] as $tari) {
        if ($tari['id'] == $_GET['edit']) {
            $item_to_edit = $tari;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tari Tradisional - BorneON</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
    body{
        background:linear-gradient(135deg,#3e7a40 0%,#2d572c 100%);
        min-height:100vh;display:flex;justify-content:center;align-items:flex-start;
        padding:50px 20px;position:relative;
    }
    .btn-back-fixed{
        position:fixed;top:25px;left:25px;background:linear-gradient(135deg,#3e7a40,#2d572c);
        color:#fff;padding:12px 18px;border-radius:10px;font-weight:600;
        display:flex;align-items:center;gap:8px;text-decoration:none;
        box-shadow:0 6px 20px rgba(0,0,0,0.2);z-index:100;
    }
    .btn-back-fixed:hover{transform:translateY(-3px);background:linear-gradient(135deg,#2d572c,#3e7a40);}
    .main-container{
        background:#fff;padding:40px;border-radius:20px;
        box-shadow:0 10px 30px rgba(0,0,0,0.2);
        max-width:1000px;width:100%;animation:fadeIn .5s ease;
    }
    @keyframes fadeIn{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
    .page-header{text-align:center;margin-bottom:30px;}
    .page-icon{
        background:linear-gradient(135deg,#3e7a40,#2d572c);width:80px;height:80px;
        border-radius:20px;display:flex;align-items:center;justify-content:center;
        color:#fff;font-size:1.8rem;margin:0 auto 20px;
    }
    .page-title{font-size:2.2rem;color:#2d2d2d;}
    .page-subtitle{color:#777;margin-top:5px;}
    form{margin-bottom:40px;}
    label{display:block;font-weight:600;margin-bottom:6px;}
    input,textarea{
        width:100%;padding:10px 12px;border-radius:10px;
        border:1.5px solid #ccc;font-size:1rem;
    }
    input:focus,textarea:focus{border-color:#3e7a40;outline:none;}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
    .form-group.full{grid-column:1 / -1;}
    .btn-submit{
        background:linear-gradient(135deg,#3e7a40,#2d572c);
        color:#fff;border:none;padding:12px 30px;border-radius:10px;
        cursor:pointer;font-weight:600;display:flex;align-items:center;gap:8px;
        margin:0 auto;
    }
    .btn-submit:hover{background:linear-gradient(135deg,#2d572c,#3e7a40);transform:scale(1.05);}
    .card-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;}
    .card{border-radius:15px;overflow:hidden;box-shadow:0 8px 20px rgba(0,0,0,0.1);transition:.3s;background:white;}
    .card:hover{transform:translateY(-5px);}
    .card img{width:100%;height:180px;object-fit:cover;}
    .card-content{padding:15px;}
    .card-content h3{color:#333;margin-bottom:8px;}
    .card-content p{color:#555;font-size:.9rem;}
    .card-actions{display:flex;justify-content:space-between;margin-top:10px;}
    .btn-action{flex:1;text-align:center;border:none;padding:8px 0;border-radius:8px;
        color:white;font-weight:600;cursor:pointer;transition:.3s;margin:0 5px;}
    .btn-edit{background:#2196f3;}.btn-edit:hover{background:#1976d2;}
    .btn-delete{background:#f44336;}.btn-delete:hover{background:#d32f2f;}
</style>
</head>
<body>

<a href="kategori.php" class="btn-back-fixed">
    <i class="fa-solid fa-arrow-left"></i> 
</a>

<div class="main-container">
    <div class="page-header">
        <div class="page-icon"><i class="fa-solid fa-person-dancing"></i></div>
        <h1 class="page-title">Tari Tradisional</h1>
        <p class="page-subtitle">Kelola data tari tradisional Indonesia</p>
    </div>

    <!-- Form -->
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="edit_id" value="<?= $item_to_edit['id'] ?? '' ?>">
        <input type="hidden" name="gambar_lama" value="<?= $item_to_edit['gambar'] ?? '' ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>Nama Tari Tradisional</label>
                <input type="text" name="nama" value="<?= $item_to_edit['nama'] ?? '' ?>" required>
            </div>
            <div class="form-group">
                <label>Asal Daerah</label>
                <input type="text" name="asal" value="<?= $item_to_edit['asal'] ?? '' ?>" required>
            </div>
            <div class="form-group full">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="3" required><?= $item_to_edit['keterangan'] ?? '' ?></textarea>
            </div>
            <div class="form-group full">
                <label>Gambar Tari</label>
                <input type="file" name="gambar" accept="image/*">
                <?php if (isset($item_to_edit['gambar'])): ?>
                    <div style="margin-top:10px;">
                        <img src="../uploads/tari/<?= htmlspecialchars($item_to_edit['gambar']) ?>" width="150" style="border-radius:10px;">
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-<?= isset($item_to_edit) ? 'save' : 'plus' ?>"></i>
            <?= isset($item_to_edit) ? 'Update Tari Tradisional' : 'Tambah Tari Tradisional' ?>
        </button>
    </form>

    <!-- Daftar Tari -->
    <div class="card-grid">
        <?php foreach ($_SESSION['tari_tradisional'] as $tari): ?>
        <div class="card">
            <img src="../uploads/tari/<?= htmlspecialchars($tari['gambar']); ?>"
                 alt="<?= htmlspecialchars($tari['nama']); ?>"
                 onerror="this.src='https://via.placeholder.com/300x180/3e7a40/ffffff?text=<?= urlencode($tari['nama']); ?>'">
            <div class="card-content">
                <h3><?= htmlspecialchars($tari['nama']); ?></h3>
                <p><b>Asal:</b> <?= htmlspecialchars($tari['asal']); ?></p>
                <p><?= htmlspecialchars($tari['keterangan']); ?></p>
                <div class="card-actions">
                    <a href="?edit=<?= $tari['id'] ?>" class="btn-action btn-edit"><i class="fa-solid fa-edit"></i> Edit</a>
                    <a href="?hapus=<?= $tari['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fa-solid fa-trash"></i> Hapus</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
