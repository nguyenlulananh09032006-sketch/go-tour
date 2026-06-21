<?php
// backend/controllers/booking-controller.php

$tour_id = isset($_GET['tour_id']) ? (int)$_GET['tour_id'] : 0;

// Nếu không có tour_id thì chuyển hướng về trang giới thiệu tour (trong đó có khuyến mãi)
if($tour_id == 0) {
    header('Location: tours.php');
    exit();
}

// Kiểm tra đăng nhập - nếu chưa đăng nhập thì chuyển đến trang đăng nhập
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect_to=' . urlencode('booking.php?tour_id=' . $tour_id));
    exit();
}

// Lấy thông tin tour theo id
$sql = "SELECT * FROM tours WHERE id = $tour_id AND status = 'available'";
$result = mysqli_query($conn, $sql);
$tour = mysqli_fetch_assoc($result);

if(!$tour) {
    $error_tour = true;
} else {
    $error_tour = false;
}

$message = '';
$message_type = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && !$error_tour) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $people_count = (int)$_POST['people_count'];
    $departure_date = $_POST['departure_date'];
    $note = mysqli_real_escape_string($conn, $_POST['note']);
    
    // ===== KIỂM TRA NGÀY THÁNG =====
    $today = date('Y-m-d');
    $min_date = date('Y-m-d', strtotime('+1 day')); // Ngày nhỏ nhất là ngày mai
    
    // Kiểm tra ngày không được để trống
    if(empty($departure_date)) {
        $message = "❌ Vui lòng chọn ngày khởi hành!";
        $message_type = 'error';
    }
    // Kiểm tra ngày không được nhỏ hơn ngày hiện tại
    elseif($departure_date < $today) {
        $message = "❌ Ngày khởi hành không được nhỏ hơn ngày hiện tại! Vui lòng chọn ngày khác.";
        $message_type = 'error';
    }
    // Kiểm tra ngày không được là ngày quá xa (tối đa 180 ngày)
    elseif(strtotime($departure_date) > strtotime('+180 days')) {
        $message = "❌ Ngày khởi hành không được quá 180 ngày kể từ hôm nay!";
        $message_type = 'error';
    }
    else {
        $price = $tour['discount_price'] ? $tour['discount_price'] : $tour['price'];
        $total_price = $price * $people_count;
        $booking_code = 'GO' . date('Ymd') . rand(100, 999);
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL';
        
        $sql = "INSERT INTO bookings (booking_code, user_id, tour_id, fullname, email, phone, people_count, departure_date, total_price, note) 
                VALUES ('$booking_code', $user_id, $tour_id, '$fullname', '$email', '$phone', $people_count, '$departure_date', $total_price, '$note')";
        
        if(mysqli_query($conn, $sql)) {
            $message = "✅ Đặt tour thành công! Mã đơn: <strong>$booking_code</strong><br>Chúng tôi sẽ liên hệ xác nhận trong thời gian sớm nhất.";
            $message_type = 'success';
        } else {
            $message = "❌ Lỗi: " . mysqli_error($conn);
            $message_type = 'error';
        }
    }
}

// Lấy ngày tối thiểu cho input date (ngày mai)
$min_date = date('Y-m-d', strtotime('+1 day'));
// Lấy ngày tối đa (6 tháng sau)
$max_date = date('Y-m-d', strtotime('+180 days'));
?>
