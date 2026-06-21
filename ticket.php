<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$page_title = 'Đặt vé điểm đến';
require_once 'includes/config.php';

$destination_id = isset($_GET['destination_id']) ? (int)$_GET['destination_id'] : 0;
if($destination_id === 0) {
    header('Location: destinations.php');
    exit();
}

// Kiểm tra đăng nhập - nếu chưa đăng nhập thì chuyển đến trang đăng nhập
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect_to=' . urlencode('ticket.php?destination_id=' . $destination_id));
    exit();
}

require_once 'includes/header.php';

$ticket_error = '';

// Create ticket bookings table if not exists
$sql_create = "CREATE TABLE IF NOT EXISTS ticket_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(20) UNIQUE NOT NULL,
    user_id INT,
    destination_id INT NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    ticket_count INT DEFAULT 1,
    visit_date DATE NULL DEFAULT NULL,
    total_price DECIMAL(12,2) NOT NULL,
    note TEXT,
    status ENUM('pending','confirmed','cancelled','used') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$create_table_result = mysqli_query($conn, $sql_create);
if ($create_table_result === false) {
    $ticket_error = 'Lỗi cơ sở dữ liệu: ' . mysqli_error($conn);
} else {
    $column_check = mysqli_query($conn, "SHOW COLUMNS FROM ticket_bookings LIKE 'visit_date'");
    if ($column_check && mysqli_num_rows($column_check) == 0) {
        mysqli_query($conn, "ALTER TABLE ticket_bookings ADD COLUMN visit_date DATE NULL DEFAULT NULL AFTER ticket_count");
    }
}

$sql = "SELECT * FROM destinations WHERE id = $destination_id";
$result = mysqli_query($conn, $sql);
$destination = mysqli_fetch_assoc($result);
if(!$destination) {
    header('Location: destinations.php');
    exit();
}

$ticket_success = false;
$ticket_success_message = '';
$ticket_id = 0;
$ticket_data = [];

$min_visit_date = date('Y-m-d', strtotime('+1 day'));
$max_visit_date = date('Y-m-d', strtotime('+180 days'));

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $ticket_count = max(1, (int)$_POST['ticket_count']);
    $visit_date = $_POST['visit_date'];
    $note = mysqli_real_escape_string($conn, $_POST['note']);

    if(empty($fullname) || empty($email) || empty($phone) || empty($visit_date)) {
        $ticket_error = 'Vui lòng điền đầy đủ thông tin bao gồm ngày tham quan.';
    } elseif($visit_date < date('Y-m-d')) {
        $ticket_error = 'Ngày tham quan không được nhỏ hơn ngày hiện tại!';
    } elseif($visit_date > $max_visit_date) {
        $ticket_error = 'Ngày tham quan không được quá 180 ngày kể từ hôm nay!';
    } else {
        $price = $destination['price'];
        $total_price = $price * $ticket_count;
        $booking_code = 'TD' . date('Ymd') . rand(100, 999);
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL';

        $sql_insert = "INSERT INTO ticket_bookings (booking_code, user_id, destination_id, fullname, email, phone, ticket_count, visit_date, total_price, note)
            VALUES ('$booking_code', $user_id, $destination_id, '$fullname', '$email', '$phone', $ticket_count, '$visit_date', $total_price, '$note')";

        if(mysqli_query($conn, $sql_insert)) {
            $ticket_id = mysqli_insert_id($conn);
            $ticket_success = true;
            $ticket_success_message = '✅ Đặt vé thành công! Mã vé của bạn là <strong>' . htmlspecialchars($booking_code, ENT_QUOTES, 'UTF-8') . '</strong>.';
        } else {
            $ticket_error = 'Lỗi khi tạo vé: ' . mysqli_error($conn);
        }
    }
}
?>

<style>
    .ticket-page { padding: 100px 0 50px; background: #f8f9fa; min-height: 100vh; }
    .ticket-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; max-width: 1100px; margin: 0 auto; }
    .ticket-card, .ticket-summary, .ticket-bill { background: white; border-radius: 18px; padding: 28px; box-shadow: 0 10px 30px rgba(18,38,63,0.08); }
    .ticket-card h3, .ticket-summary h3, .ticket-bill h3 { font-size: 26px; margin-bottom: 20px; color: #2c3e50; }
    .ticket-info { display: grid; gap: 14px; }
    .ticket-info-item { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
    .ticket-info-item:last-child { border-bottom: none; }
    .ticket-info-item strong { color: #333; }
    .ticket-price { font-size: 28px; font-weight: 700; color: #ff6b6b; }
    .ticket-form .form-group { margin-bottom: 18px; }
    .ticket-form label { display: block; margin-bottom: 8px; color: #333; font-weight: 600; }
    .ticket-form input, .ticket-form select, .ticket-form textarea { width: 100%; padding: 12px 14px; border: 1px solid #ddd; border-radius: 12px; font-size: 15px; }
    .ticket-form textarea { resize: vertical; min-height: 120px; }
    .btn-print, .btn-submit { display: inline-block; padding: 12px 22px; background: #ff6b6b; color: white; border-radius: 10px; text-decoration: none; border: none; cursor: pointer; }
    .btn-print:hover, .btn-submit:hover { background: #ff4f5b; }
    .ticket-bill { border: 1px solid #e8e8e8; }
    .ticket-bill p { margin: 8px 0; color: #4d4d4d; }
    .ticket-bill .bill-title { margin-bottom: 20px; }
    .alert { padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; }
    .alert-error { background: #fff0f0; color: #a12b2b; border: 1px solid #f5c2c2; }
    @media (max-width: 980px) { .ticket-grid { grid-template-columns: 1fr; } }
    @media print {
        .header, .footer, .ticket-page, .section-header { display: none !important; }
        body { background: white; }
        .ticket-bill { box-shadow: none; border: none; page-break-inside: avoid; }
    }
</style>

<div class="ticket-page">
    <div class="container">
        <div class="section-header">
            <h2>Đặt vé online - <?php echo htmlspecialchars($destination['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p>Đặt vé online nhanh chóng, in bill hoặc lưu trên app để trình cho nhân viên kiểm vé khi đến địa điểm.</p>
        </div>

        <?php if($ticket_error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($ticket_error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <div class="ticket-grid">
            <div class="ticket-card">
                <h3>Chi tiết vé</h3>
                <div class="ticket-info">
                    <div class="ticket-info-item"><strong>Điểm đến</strong><span><?php echo htmlspecialchars($destination['name'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                    <div class="ticket-info-item"><strong>Địa chỉ</strong><span><?php echo htmlspecialchars($destination['location'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                    <div class="ticket-info-item"><strong>Giá vé</strong><span class="ticket-price"><?php echo number_format($destination['price']); ?>đ / vé</span></div>
                    <div class="ticket-info-item"><strong>Loại</strong><span><?php echo htmlspecialchars($destination['type'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                    <div class="ticket-info-item"><strong>Đánh giá</strong><span><?php echo number_format($destination['rating'], 1); ?> ★</span></div>
                </div>
                <div style="margin-top:20px; line-height:1.8; color:#555;">
                    <?php echo nl2br(htmlspecialchars($destination['description'], ENT_QUOTES, 'UTF-8')); ?>
                </div>
            </div>

            <div class="ticket-summary">
                <?php if($ticket_success): ?>
                    <div class="alert alert-success" style="background:#e6ffed;color:#1f6f2f;border:1px solid #b4e5c2;">
                        <?php echo $ticket_success_message; ?>
                    </div>
                    <div style="margin-bottom: 20px; color: #334; line-height: 1.7;">
                        Cảm ơn bạn đã đặt vé. Chúng tôi sẽ liên hệ lại sớm nhất để xác nhận thông tin.
                    </div>
                    <a class="btn-submit" href="ticket-detail.php?id=<?php echo $ticket_id; ?>" style="display:block; text-align:center; margin-bottom:12px;">Xem chi tiết vé</a>
                    <a class="btn-submit" href="my-tickets.php" style="display:block; text-align:center; background:#28a745;">Xem lịch sử vé</a>
                <?php else: ?>
                    <form class="ticket-form" method="post" action="ticket.php?destination_id=<?php echo $destination_id; ?>">
                        <div class="form-group">
                            <label>Họ tên</label>
                            <input type="text" name="fullname" required placeholder="Nguyễn Văn A" value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" required placeholder="example@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="tel" name="phone" required placeholder="0901234567" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Số lượng vé</label>
                            <select name="ticket_count" required>
                                <?php for($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo (isset($_POST['ticket_count']) && $_POST['ticket_count'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?> vé</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Ngày tham quan</label>
                            <input type="date" name="visit_date" required 
                                   min="<?php echo $min_visit_date; ?>" 
                                   max="<?php echo $max_visit_date; ?>"
                                   value="<?php echo isset($_POST['visit_date']) ? htmlspecialchars($_POST['visit_date'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                            <div style="font-size: 12px; color: #666; margin-top: 5px;">
                                <i class="fas fa-info-circle"></i> Từ <?php echo date('d/m/Y', strtotime('+1 day')); ?> đến <?php echo date('d/m/Y', strtotime('+180 days')); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <textarea name="note" rows="4" placeholder="Yêu cầu thêm (nếu có)"><?php echo isset($_POST['note']) ? htmlspecialchars($_POST['note'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                        </div>
                        <button type="submit" class="btn-submit">Hoàn tất đặt vé</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
