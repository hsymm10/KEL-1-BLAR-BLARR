<?php
include("../config/db.php");
$result = $conn->query("SELECT * FROM aktivitas ORDER BY waktu DESC LIMIT 5");
while ($row = $result->fetch_assoc()) {
    echo '<li class="activity-item">
            <div class="activity-icon"><i class="fas fa-bell"></i></div>
            <div class="activity-content">
                <div class="activity-title">'.htmlspecialchars($row["judul"]).'</div>
                <div class="activity-time">'.date("d M Y, H:i", strtotime($row["waktu"])).'</div>
            </div>
          </li>';
}
?>
