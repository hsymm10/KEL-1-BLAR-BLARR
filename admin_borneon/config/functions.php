<?php
function logAktivitas($conn, $judul) {
    if (!$conn) return;
    $stmt = $conn->prepare("INSERT INTO aktivitas (judul) VALUES (?)");
    $stmt->bind_param("s", $judul);
    $stmt->execute();
}
?>
