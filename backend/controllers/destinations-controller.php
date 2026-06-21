<?php
// backend/controllers/destinations-controller.php

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
$type = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : '';

$sql = "SELECT * FROM destinations WHERE 1=1";
if($keyword) {
    $sql .= " AND (name LIKE '%$keyword%' OR location LIKE '%$keyword%')";
}
if($type) {
    $sql .= " AND type = '$type'";
}
$sql .= " ORDER BY is_featured DESC";
$result = mysqli_query($conn, $sql);
?>
