<?php
require_once 'includes/config.php';

// Kiểm tra cấu trúc bảng ticket_bookings
echo "<h2>Cấu trúc bảng ticket_bookings:</h2>";
$sql = "DESCRIBE ticket_bookings";
$result = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($result)) {
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}

// Kiểm tra dữ liệu trong bảng
echo "<h2>Dữ liệu trong bảng ticket_bookings:</h2>";
$sql = "SELECT * FROM ticket_bookings LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
echo "<pre>";
print_r($row);
echo "</pre>";
?>
