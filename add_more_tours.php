<?php
// add_more_tours.php - Script thêm tour du lịch mới vào CSDL
require_once __DIR__ . '/backend/config/config.php';

echo "<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>Thêm Tours - GO Tour</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; max-width: 500px; }
        h2 { color: #2c3e50; }
        .success { color: #2ecc71; font-weight: bold; margin-bottom: 20px; font-size: 18px; }
        .info { color: #7f8c8d; margin-bottom: 30px; font-size: 14px; line-height: 1.6; }
        .btn { display: inline-block; padding: 12px 24px; background: #ff6b6b; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; transition: 0.3s; }
        .btn:hover { background: #ff5252; }
    </style>
</head>
<body>
    <div class='card'>";

// Danh sách các tour mới muốn thêm
$new_tours = [
    [
        'name' => 'Tour Eo Gió - Tịnh Xá Ngọc Hòa - Đồi Cát Phương Mai 1 Ngày',
        'duration' => '1 ngày',
        'departure_location' => 'Quy Nhơn',
        'price' => 450000,
        'discount_price' => 390000,
        'schedule' => "Sáng: Đón khách tại Quy Nhơn, tham quan Tịnh Xá Ngọc Hòa chiêm ngưỡng tượng đôi Phật Quan Thế Âm cao nhất Việt Nam. Viếng thăm Eo Gió - eo biển đón hoàng hôn và bình minh đẹp nhất Việt Nam.\nChiều: Chinh phục Đồi Cát Phương Mai, trượt cát và ngắm nhìn bán đảo Phương Mai từ trên cao. Trở về Quy Nhơn.",
        'included' => 'Hướng dẫn viên địa phương, xe đưa đón đời mới, nước suối, vé vào cổng Eo Gió, đồi cát.',
        'excluded' => 'Ăn trưa, chi phí cá nhân ngoài chương trình.',
        'image' => 'tour-4.jpg',
        'is_hot' => 1
    ],
    [
        'name' => 'Tour Quy Nhơn - Phú Yên 1 Ngày (Gành Đá Đĩa - Bãi Xép - Tháp Nghinh Phong)',
        'duration' => '1 ngày',
        'departure_location' => 'Quy Nhơn',
        'price' => 750000,
        'discount_price' => 699000,
        'schedule' => "Sáng: Xuất phát đi Phú Yên. Viếng thăm nhà thờ cổ Mằng Lăng nơi lưu giữ cuốn sách chữ Quốc ngữ đầu tiên. Khám phá kỳ quan thiên nhiên Gành Đá Đĩa độc đáo.\nTrưa: Ăn trưa hải sản tại đầm Ô Loan.\nChiều: Check-in Bãi Xép - Gành Ông (phim trường Tôi Thấy Hoa Vàng Trên Cỏ Xanh). Chụp ảnh lưu niệm tại Tháp Nghinh Phong (Tuy Hòa). Quay về Quy Nhơn.",
        'included' => 'Xe du lịch máy lạnh, hướng dẫn viên suốt tuyến, ăn trưa hải sản tại Ô Loan, vé tham quan các điểm, bảo hiểm du lịch.',
        'excluded' => 'Thuế VAT, các dịch vụ tự túc tại điểm tham quan.',
        'image' => 'tour-5.jpg',
        'is_hot' => 0
    ],
    [
        'name' => 'Tour Đảo Hòn Khô - Câu cá - Lặn ngắm san hô nửa ngày',
        'duration' => 'Nửa ngày',
        'departure_location' => 'Nhơn Hải, Quy Nhơn',
        'price' => 350000,
        'discount_price' => null,
        'schedule' => "Sáng: Di chuyển đến làng chài Nhơn Hải, lên Cano khứ hồi đi đảo Hòn Khô. Tự do tắm biển, check-in con đường đi giữa biển độc đáo.\nTắm biển, lặn ngắm san hô với kính lặn và áo phao. Tự tay trải nghiệm câu cá trên biển.\nTrưa: Về lại đất liền tắm tráng nước ngọt. Kết thúc chương trình.",
        'included' => 'Cano di chuyển khứ hồi, kính lặn, áo phao, hướng dẫn tắm san hô, nước suối.',
        'excluded' => 'Bữa ăn trưa, phương tiện di chuyển từ Quy Nhơn đến Nhơn Hải.',
        'image' => 'tour-6.jpg',
        'is_hot' => 0
    ],
    [
        'name' => 'Tour Tây Sơn Hào Kiệt 1 Ngày (Bảo tàng Quang Trung - Hầm Hô)',
        'duration' => '1 ngày',
        'departure_location' => 'Quy Nhơn',
        'price' => 690000,
        'discount_price' => 599000,
        'schedule' => "Sáng: Đón khách đi Tây Sơn. Dâng hương tại Đền thờ Tây Sơn Tam Kiệt, xem biểu diễn Nhạc võ Tây Sơn hào hùng tại Bảo tàng Quang Trung.\nTrưa: Ăn trưa đặc sản Tây Sơn (chim mía, ré bò, bánh ít lá gai).\nChiều: Đi thuyền trên sông Kút tham quan khu du lịch sinh thái Hầm Hô, đắm mình trong thiên nhiên mát rượi. Trở về Quy Nhơn.",
        'included' => 'Xe đưa đón, hướng dẫn viên, vé vào cổng các điểm, xem nhạc võ, thuyền Hầm Hô, ăn trưa đặc sản Tây Sơn.',
        'excluded' => 'Nước uống ngoài menu bữa ăn, chi phí cá nhân.',
        'image' => 'tour-7.jpg',
        'is_hot' => 1
    ]
];

$inserted_count = 0;
$skipped_count = 0;

foreach($new_tours as $t) {
    // Kiểm tra xem tour đã tồn tại chưa để tránh trùng lặp
    $name = mysqli_real_escape_string($conn, $t['name']);
    $check_query = "SELECT id FROM tours WHERE name = '$name'";
    $check_res = mysqli_query($conn, $check_query);
    
    if(mysqli_num_rows($check_res) == 0) {
        $duration = mysqli_real_escape_string($conn, $t['duration']);
        $departure_location = mysqli_real_escape_string($conn, $t['departure_location']);
        $price = $t['price'];
        $discount_price = $t['discount_price'] !== null ? $t['discount_price'] : "NULL";
        $schedule = mysqli_real_escape_string($conn, $t['schedule']);
        $included = mysqli_real_escape_string($conn, $t['included']);
        $excluded = mysqli_real_escape_string($conn, $t['excluded']);
        $image = mysqli_real_escape_string($conn, $t['image']);
        $is_hot = $t['is_hot'];
        
        $sql = "INSERT INTO tours (name, duration, departure_location, price, discount_price, schedule, included, excluded, image, is_hot, status) 
                VALUES ('$name', '$duration', '$departure_location', $price, $discount_price, '$schedule', '$included', '$excluded', '$image', $is_hot, 'available')";
        
        if(mysqli_query($conn, $sql)) {
            $inserted_count++;
        } else {
            echo "<p style='color: red;'>Lỗi khi thêm tour '" . htmlspecialchars($t['name']) . "': " . mysqli_error($conn) . "</p>";
        }
    } else {
        $skipped_count++;
    }
}

if ($inserted_count > 0) {
    echo "<div class='success'>🎉 Thêm thành công $inserted_count tour mới!</div>";
} else {
    echo "<div class='success' style='color: #3498db;'>ℹ️ Không có tour mới nào được thêm (các tour đã tồn tại sẵn).</div>";
}

echo "<div class='info'>
        Đã thêm thành công dữ liệu vào bảng <strong>tours</strong> trong cơ sở dữ liệu của bạn.<br>
        Bỏ qua trùng lặp: $skipped_count tour.<br>
        <em>Bạn hãy xóa file này sau khi chạy để đảm bảo an toàn cho dự án.</em>
      </div>
      <a href='index.php' class='btn'>Về trang chủ xem kết quả</a>
    </div>
</body>
</html>";
?>
