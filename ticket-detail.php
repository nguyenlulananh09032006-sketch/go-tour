<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$page_title = 'Chi tiết vé';
require_once 'includes/config.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$ticket_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($ticket_id === 0) {
    header('Location: my-tickets.php');
    exit();
}

// Lấy chi tiết vé
$sql = "SELECT tb.*, d.name as destination_name, d.location, d.description, d.image as destination_image, d.type, d.rating
        FROM ticket_bookings tb 
        JOIN destinations d ON tb.destination_id = d.id 
        WHERE tb.id = $ticket_id AND tb.user_id = $user_id";
$result = mysqli_query($conn, $sql);
if($result === false) {
    die('Lỗi truy vấn chi tiết vé: ' . mysqli_error($conn));
}
$ticket = mysqli_fetch_assoc($result);

if(!$ticket) {
    header('Location: my-tickets.php');
    exit();
}

require_once 'includes/header.php';
?>

<style>
    .ticket-detail-page { padding: 100px 0 50px; background: #f8f9fa; min-height: 100vh; }
    .detail-container { max-width: 900px; margin: 0 auto; background: white; border-radius: 15px; padding: 40px; box-shadow: 0 5px 30px rgba(0,0,0,0.1); }
    .detail-header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid #f0f0f0; padding-bottom: 20px; }
    .detail-header h1 { font-size: 32px; color: #2c3e50; margin-bottom: 10px; }
    .detail-header .booking-code { font-size: 18px; color: #666; }
    
    .section { margin-bottom: 30px; }
    .section-title { font-size: 20px; font-weight: bold; color: #2c3e50; margin-bottom: 15px; border-left: 4px solid #ff6b6b; padding-left: 12px; }
    .section-content { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
    .info-row { padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
    .info-row:last-child { border-bottom: none; }
    .info-label { color: #666; font-weight: 600; font-size: 14px; text-transform: uppercase; }
    .info-value { color: #2c3e50; font-size: 16px; margin-top: 5px; }
    
    .destination-image { width: 100%; height: 300px; border-radius: 10px; object-fit: cover; margin-bottom: 30px; }
    .status-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-weight: bold; margin-bottom: 15px; }
    .status-pending { background: #ffc107; color: #333; }
    .status-confirmed { background: #28a745; color: white; }
    .status-cancelled { background: #dc3545; color: white; }
    .status-used { background: #17a2b8; color: white; }
    
    .total-section { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 30px; border-radius: 10px; text-align: center; margin: 30px 0; }
    .total-price { font-size: 48px; font-weight: bold; margin: 10px 0; }
    .price-label { font-size: 16px; opacity: 0.9; }
    
    .action-buttons { display: flex; gap: 15px; justify-content: center; margin-top: 30px; flex-wrap: wrap; }
    .btn-print, .btn-back { padding: 12px 30px; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; transition: all 0.3s; }
    .btn-print { background: #ff6b6b; color: white; }
    .btn-print:hover { background: #ff5252; }
    .btn-back { background: #6c757d; color: white; text-decoration: none; display: inline-block; }
    .btn-back:hover { background: #5a6268; }
    
    .description-section { margin: 20px 0; }
    .description-text { color: #555; line-height: 1.8; white-space: pre-wrap; }
    
    .qr-section { text-align: center; margin: 20px 0; padding: 20px; background: #f9f9f9; border-radius: 10px; }
    .qr-section p { color: #666; margin-top: 10px; font-size: 14px; }
    
    @media (max-width: 768px) {
        .detail-container { padding: 20px; }
        .section-content { grid-template-columns: 1fr; }
        .total-price { font-size: 36px; }
        .action-buttons { flex-direction: column; }
        .btn-print, .btn-back { width: 100%; }
    }
    
    @media print {
        body { background: white; }
        .ticket-detail-page { padding: 0; background: white; }
        .detail-container { box-shadow: none; padding: 0; }
        .action-buttons { display: none; }
        .detail-header { page-break-after: avoid; }
        .section { page-break-inside: avoid; }
    }
</style>

<div class="ticket-detail-page">
    <div class="container">
        <div class="detail-container">
            <div class="detail-header">
                <span class="status-badge status-<?php echo $ticket['status']; ?>">
                    <?php 
                    $status_text = [
                        'pending' => 'Chờ xác nhận',
                        'confirmed' => 'Đã xác nhận',
                        'cancelled' => 'Đã hủy',
                        'used' => 'Đã dùng'
                    ];
                    echo $status_text[$ticket['status']] ?? 'Không xác định';
                    ?>
                </span>
                <h1><i class="fas fa-map-marked-alt"></i> <?php echo htmlspecialchars($ticket['destination_name'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <div class="booking-code">Mã vé: <strong><?php echo htmlspecialchars($ticket['booking_code'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
            </div>
            
            <?php if($ticket['destination_image']): ?>
            <img src="<?php echo BASE_URL; ?>uploads/<?php echo htmlspecialchars($ticket['destination_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($ticket['destination_name'], ENT_QUOTES, 'UTF-8'); ?>" class="destination-image" onerror="this.src='https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=800'">
            <?php endif; ?>
            
            <!-- Thông tin khách hàng -->
            <div class="section">
                <h3 class="section-title"><i class="fas fa-user"></i> Thông tin khách hàng</h3>
                <div class="section-content">
                    <div class="info-row">
                        <div class="info-label">Tên khách</div>
                        <div class="info-value"><?php echo htmlspecialchars($ticket['fullname'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?php echo htmlspecialchars($ticket['email'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Số điện thoại</div>
                        <div class="info-value"><?php echo htmlspecialchars($ticket['phone'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Ngày đặt</div>
                        <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($ticket['created_at'])); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Thông tin vé -->
            <div class="section">
                <h3 class="section-title"><i class="fas fa-ticket-alt"></i> Thông tin vé</h3>
                <div class="section-content">
                    <div class="info-row">
                        <div class="info-label">Điểm đến</div>
                        <div class="info-value"><?php echo htmlspecialchars($ticket['destination_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Địa chỉ</div>
                        <div class="info-value"><?php echo htmlspecialchars($ticket['location'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Loại địa điểm</div>
                        <div class="info-value"><?php echo htmlspecialchars($ticket['type'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Đánh giá</div>
                        <div class="info-value"><?php echo number_format($ticket['rating'], 1); ?> ⭐</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Số vé</div>
                        <div class="info-value"><?php echo $ticket['ticket_count']; ?> vé</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Ngày tham quan</div>
                        <div class="info-value"><?php echo date('d/m/Y', strtotime($ticket['visit_date'])); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Đơn giá</div>
                        <div class="info-value"><?php echo number_format($ticket['total_price'] / $ticket['ticket_count']); ?>đ/vé</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Trạng thái</div>
                        <div class="info-value">
                            <span class="status-badge status-<?php echo $ticket['status']; ?>">
                                <?php echo $status_text[$ticket['status']] ?? 'Không xác định'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mô tả địa điểm -->
            <div class="section">
                <h3 class="section-title"><i class="fas fa-info-circle"></i> Mô tả địa điểm</h3>
                <div class="description-section">
                    <div class="description-text"><?php echo nl2br(htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8')); ?></div>
                </div>
            </div>
            
            <!-- Ghi chú -->
            <?php if($ticket['note']): ?>
            <div class="section">
                <h3 class="section-title"><i class="fas fa-sticky-note"></i> Ghi chú</h3>
                <div class="info-value" style="padding: 15px; background: #f9f9f9; border-radius: 8px; border-left: 4px solid #ff6b6b;">
                    <?php echo nl2br(htmlspecialchars($ticket['note'], ENT_QUOTES, 'UTF-8')); ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Tổng tiền -->
            <div class="total-section">
                <div class="price-label">Tổng thanh toán</div>
                <div class="total-price"><?php echo number_format($ticket['total_price']); ?>đ</div>
            </div>
            
            <!-- Action buttons -->
            <div class="action-buttons">
                <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> In bill vé</button>
                <a href="my-tickets.php" class="btn-back"><i class="fas fa-arrow-left"></i> Quay lại</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
