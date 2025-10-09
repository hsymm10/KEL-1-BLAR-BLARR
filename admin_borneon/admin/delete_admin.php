<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$cek = $conn->query("SELECT email,foto FROM admin WHERE id='$id'")->fetch_assoc();

if ($cek['email'] == $_SESSION['admin']) {
    echo "<script>alert('Tidak bisa hapus akun yang sedang login!'); window.location='management.php';</script>";
    exit();
}

if ($cek['foto'] != "avatar.png" && file_exists("../uploads/".$cek['foto'])) {
    unlink("../uploads/".$cek['foto']);
}

$conn->query("DELETE FROM admin WHERE id='$id'");
echo "<script>alert('Admin berhasil dihapus!'); window.location='management.php';</script>";
?>
