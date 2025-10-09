<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

// Data kategori budaya (untuk card)
$kategori_budaya = [
    [
        "nama" => "Pakaian Adat",
        "ikon" => "fa-shirt",
        "warna" => "linear-gradient(135deg, #4a8c4c, #2d572c)",
        "jumlah" => 24,
        "link" => "kategori_pakaian.php"
    ],
    [
        "nama" => "Musik Tradisional",
        "ikon" => "fa-music",
        "warna" => "linear-gradient(135deg, #66bb6a, #388e3c)",
        "jumlah" => 18,
        "link" => "kategori_musik.php"
    ],
    [
        "nama" => "Tari Tradisional",
        "ikon" => "fa-person-dancing",
        "warna" => "linear-gradient(135deg, #81c784, #43a047)",
        "jumlah" => 32,
        "link" => "kategori_tari.php"
    ],
    [
        "nama" => "Kuliner",
        "ikon" => "fa-bowl-food",
        "warna" => "linear-gradient(135deg, #a5d6a7, #4caf50)",
        "jumlah" => 45,
        "link" => "kategori_kuliner.php"
    ]
];

// Dummy data tabel budaya
$budaya = [
    ["id" => 1, "nama" => "Batik", "kategori" => "Pakaian Adat", "tanggal" => "2025-01-01", "keterangan" => "Kain tradisional khas Indonesia dengan motif yang kaya makna filosofis."],
    ["id" => 2, "nama" => "Gamelan", "kategori" => "Musik Tradisional", "tanggal" => "2025-01-05", "keterangan" => "Ansambel musik khas Jawa dan Bali yang terdiri dari berbagai alat musik perkusi."],
    ["id" => 3, "nama" => "Tari Saman", "kategori" => "Tari Tradisional", "tanggal" => "2025-01-10", "keterangan" => "Tarian cepat dan dinamis dari Aceh yang terkenal dengan gerakan tangan yang sinkron."],
    ["id" => 4, "nama" => "Rendang", "kategori" => "Kuliner", "tanggal" => "2025-01-15", "keterangan" => "Makanan khas Minangkabau yang mendunia dengan cita rasa rempah yang kaya."]
];
$total_data = count($budaya);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kategori Budaya - BorneON</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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
        background: #f5f7fa;
        overflow-x: hidden;
    }

    /* ===== Sidebar Styles ===== */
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
        transform: translateX(-3px);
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

    /* ===== Main Content ===== */
    .main-content {
        flex: 1;
        padding: 30px;
        margin-left: 280px;
        transition: margin-left 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
        min-height: 100vh;
        background: linear-gradient(135deg, #f5f9f5 0%, #e8f5e8 100%);
    }

    .main-content.expanded {
        margin-left: 0;
    }

    .content-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 40px;
        padding: 20px 0;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 15px;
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
        font-size: 2.2rem;
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .data-count {
        background: linear-gradient(135deg, #3e7a40, #2d572c);
        color: white;
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1rem;
        box-shadow: 0 4px 15px rgba(62, 122, 64, 0.3);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ===== Card Section ===== */
    .section-title {
        color: #2d572c;
        font-size: 1.6rem;
        font-weight: 600;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title i {
        color: #3e7a40;
        font-size: 1.4rem;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }

    .category-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        color: white;
        font-weight: 600;
        position: relative;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        overflow: hidden;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: rgba(255,255,255,0.5);
    }

    .category-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .card-content {
        position: relative;
        z-index: 2;
    }

    .card-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 10px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .card-count {
        font-size: 0.9rem;
        opacity: 0.9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-icon {
        position: absolute;
        bottom: 20px;
        right: 20px;
        font-size: 3.5rem;
        opacity: 0.7;
        transition: all 0.3s ease;
        z-index: 1;
    }

    .category-card:hover .card-icon {
        transform: scale(1.1) rotate(5deg);
        opacity: 0.9;
    }

    .card-arrow {
        position: absolute;
        top: 20px;
        right: 20px;
        opacity: 0.8;
        transition: all 0.3s ease;
    }

    .category-card:hover .card-arrow {
        transform: translate(3px, -3px);
    }

    /* ===== Table Section ===== */
    .table-section {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-top: 20px;
    }

    .table-header {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 25px 30px;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-header h3 {
        color: #2d572c;
        font-size: 1.4rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-header h3 i {
        color: #3e7a40;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: linear-gradient(135deg, #3e7a40, #2d572c);
    }

    th {
        color: white;
        padding: 18px 20px;
        text-align: left;
        font-weight: 600;
        font-size: 0.95rem;
        border: none;
        position: relative;
    }

    th:after {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 1px;
        height: 20px;
        background: rgba(255, 255, 255, 0.3);
    }

    th:last-child:after {
        display: none;
    }

    tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f0f0f0;
    }

    tbody tr:hover {
        background: #f8f9fa;
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    td {
        padding: 18px 20px;
        border: none;
        color: #555;
        vertical-align: middle;
        font-size: 0.95rem;
    }

    .id-cell {
        font-weight: 700;
        color: #2d572c;
        font-size: 1rem;
    }

    .name-cell {
        font-weight: 600;
        color: #333;
    }

    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #e3f2fd;
        color: #1976d2;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .category-badge:hover {
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(25, 118, 210, 0.2);
    }

    .date-cell {
        white-space: nowrap;
        font-size: 0.9rem;
        color: #666;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .date-cell i {
        color: #3e7a40;
        font-size: 0.8rem;
    }

    .keterangan-cell {
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #666;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-edit {
        background: #2196f3;
        color: white;
    }

    .btn-edit:hover {
        background: #1976d2;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(33, 150, 243, 0.3);
    }

    .btn-delete {
        background: #f44336;
        color: white;
    }

    .btn-delete:hover {
        background: #d32f2f;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(244, 67, 54, 0.3);
    }

    /* Floating Toggle Button */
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
    @media (max-width: 1024px) {
        .card-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
        
        .main-content {
            margin-left: 0;
        }
    }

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
            padding: 20px;
            margin-left: 0;
        }
        
        .menu-toggle {
            display: flex;
        }
        
        .content-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .card-grid {
            grid-template-columns: 1fr;
        }
        
        .table-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-action {
            justify-content: center;
        }
        
        table {
            display: block;
            overflow-x: auto;
        }
    }

    /* Animations */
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

    .category-card, .table-section {
        animation: fadeInUp 0.6s ease;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    .sidebar-menu a:hover i {
        animation: bounce 0.5s ease;
    }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-container">
            <div class="logo">
                <i class="fas fa-user-shield"></i>
            </div>
            <h3>Super Admin</h3>
        </div>
        <button class="toggle-btn" id="closeSidebar">
            <i class="fas fa-arrow-left"></i>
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
        <div class="header-left">
            <button class="menu-toggle" id="openSidebar">
                <i class="fas fa-bars"></i>
            </button>
            <h1>Kategori Budaya</h1>
        </div>
        <div class="data-count">
            <i class="fas fa-database"></i>
            Total <?= $total_data; ?> Data Budaya
        </div>
    </div>

    <!-- Card Section -->
    <h2 class="section-title">
        <i class="fas fa-layer-group"></i>
        Kategori Budaya
    </h2>
    
    <div class="card-grid">
        <?php foreach ($kategori_budaya as $kat): ?>
        <div class="category-card" style="background:<?= $kat['warna']; ?>;" 
             onclick="window.location.href='<?= $kat['link']; ?>'">
            <div class="card-content">
                <div class="card-title"><?= $kat['nama']; ?></div>
                <div class="card-count">
                    <i class="fas fa-file-alt"></i>
                    <?= $kat['jumlah']; ?> Data Budaya
                </div>
            </div>
            <i class="fa-solid <?= $kat['ikon']; ?> card-icon"></i>
            <div class="card-arrow">
                <i class="fa-solid fa-arrow-right"></i>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Table Section -->
    <div class="table-section">
        <div class="table-header">
            <h3>
                <i class="fas fa-list-ul"></i>
                Daftar Budaya Terbaru
            </h3>
            <div style="color: #666; font-size: 0.9rem; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-info-circle"></i>
                Menampilkan <?= $total_data; ?> data budaya
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Budaya</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($budaya as $row): ?>
                <tr>
                    <td class="id-cell">#<?= $row['id']; ?></td>
                    <td class="name-cell"><?= $row['nama']; ?></td>
                    <td>
                        <span class="category-badge">
                            <i class="fas fa-tag"></i>
                            <?= $row['kategori']; ?>
                        </span>
                    </td>
                    <td class="date-cell">
                        <i class="fas fa-calendar-alt"></i>
                        <?= date("d M Y", strtotime($row['tanggal'])); ?>
                    </td>
                    <td class="keterangan-cell" title="<?= htmlspecialchars($row['keterangan']); ?>">
                        <?= $row['keterangan']; ?>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="#" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="#" class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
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
                !floatingToggle.contains(event.target) &&
                !sidebar.classList.contains('collapsed')) {
                toggleSidebar();
            }
        });

        // Animasi untuk card saat dihover
        const cards = document.querySelectorAll('.category-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    });
</script>

</body>
</html>