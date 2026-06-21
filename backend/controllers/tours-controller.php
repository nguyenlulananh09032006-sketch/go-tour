<?php
// backend/controllers/tours-controller.php

// Hiển thị phần giới thiệu và các tour khuyến mãi (có discount hoặc đánh dấu Hot)
// Query promotional tours (discounted or marked hot)
$sql_promo = "SELECT * FROM tours WHERE status = 'available' AND (discount_price IS NOT NULL OR is_hot = 1) ORDER BY is_hot DESC, discount_price IS NOT NULL DESC";
$result_promo = mysqli_query($conn, $sql_promo);
$promo_error = '';
if($result_promo === false) {
    $promo_error = mysqli_error($conn);
}
?>
