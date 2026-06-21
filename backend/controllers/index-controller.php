<?php
// backend/controllers/index-controller.php

// Lấy địa điểm nổi bật
$sql_featured = "SELECT * FROM destinations WHERE is_featured = 1 LIMIT 6";
$result_featured = mysqli_query($conn, $sql_featured);

// Lấy tour hot
$sql_hot_tours = "SELECT * FROM tours WHERE is_hot = 1 AND status = 'available' LIMIT 4";
$result_hot_tours = mysqli_query($conn, $sql_hot_tours);
?>
