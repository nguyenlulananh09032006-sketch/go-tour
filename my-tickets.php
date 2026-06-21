<?php
$page_title = 'Lịch sử vé điểm đến';
require_once 'includes/config.php';
require_once 'includes/header.php';

// Kiểm tra đăng nhập
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách vé của user
$sql = "SELECT tb.*, d.name as destination_name, d.location, d.image as destination_image
        FROM ticket_bookings tb 
        JOIN destinations d ON tb.destination_id = d.id 
        WHERE tb.user_id = $user_id
        ORDER BY tb.created_at DESC";
$result = mysqli_query($conn, $sql);
$tickets = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<style>
    .tickets-page { padding: 100px 0 50px; background: #f8f9fa; min-height: 100vh; }
    .page-header { text-align: center; margin-bottom: 40px; }
    .page-header h1 { font-size: 36px; color: #2c3e50; margin-bottom: 10px; }
    .page-header p { color: #666; font-size: 18px; }
    
    .ticket-card { 
        background: white; 
        border-radius: 15px; 
        overflow: hidden; 
        margin-bottom: 25px; 
        box-shadow: 0 5px 20px rgba(0,0,0,0.08); 
        transition: transform 0.3s; 
    }
    .ticket-card:hover { transform: translateY(-3px); }
    .ticket-header { 
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
        color: white; 
        padding: 15px 20px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        flex-wrap: wrap; 
        gap: 10px; 
    }
    .ticket-code { font-size: 18px; font-weight: bold; }
    .ticket-code i { margin-right: 8px; }
    .ticket-body { display: flex; padding: 20px; gap: 20px; flex-wrap: wrap; }
    .ticket-image { width: 180px; height: 130px; border-radius: 10px; overflow: hidden; }
    .ticket-image img { width: 100%; height: 100%; object-fit: cover; }
    .ticket-info { flex: 1; min-width: 250px; }
    .ticket-info h3 { font-size: 20px; color: #2c3e50; margin-bottom: 10px; }
    .ticket-details { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin: 15px 0; }
    .detail-item { display: flex; align-items: center; gap: 8px; color: #555; font-size: 14px; }
    .detail-item i { width: 20px; color: #ff6b6b; }
    .ticket-footer { 
        background: #f8f9fa; 
        padding: 15px 20px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        flex-wrap: wrap; 
        gap: 15px; 
    }
    .total-price { font-size: 22px; font-weight: bold; color: #ff6b6b; }
    .status { 
        display: inline-block; 
        padding: 8px 16px; 
        border-radius: 20px; 
        font-size: 13px; 
        font-weight: bold; 
    }
    .status-pending { background: #ffc107; color: #333; }
    .status-confirmed { background: #28a745; color: white; }
    .status-cancelled { background: #dc3545; color: white; }
    .status-used { background: #17a2b8; color: white; }
    .btn-print { 
        background: #ff6b6b; 
        color: white; 
        padding: 8px 18px; 
        border-radius: 8px; 
        text-decoration: none; 
        font-size: 14px; 
        transition: all 0.3s; 
        border: none; 
        cursor: pointer;
    }
    .btn-print:hover { background: #ff5252; }
    
    .no-result { 
        text-align: center; 
        padding: 80px 30px; 
        background: white; 
        border-radius: 15px; 
    }
    .no-result i { 
        font-size: 64px; 
        color: #ccc; 
        margin-bottom: 20px; 
        display: block;
    }
    .no-result p { color: #999; margin-bottom: 20px; }
    .no-result a { 
        background: #ff6b6b; 
        color: white; 
        padding: 10px 25px; 
        border-radius: 8px; 
        text-decoration: none; 
        display: inline-block;
    }
    
    @media (max-width: 768px) {
        .ticket-body { flex-direction: column; }
        .ticket-image { width: 100%; height: 180px; }
        .ticket-footer { flex-direction: column; align-items: stretch; }
        .ticket-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="tickets-page">
    <div class="container">
        <div class="page-header">
            <div style="display: inline-block; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: bold; margin-bottom: 15px;">🎟️ VÉ ĐIỂM ĐẾN</div>
            <h1><i class="fas fa-map-marked-alt"></i> Lịch sử vé điểm đến</h1>
            <p>Danh sách các vé tham quan địa điểm bạn đã mua</p>
        </div>
        
        <?php if(count($tickets) > 0): ?>
            <?php foreach($tickets as $ticket): ?>
            <div class="ticket-card">
                <div class="ticket-header">
                    <div>
                        <div class="ticket-code">
                            <i class="fas fa-barcode"></i> <?php echo htmlspecialchars($ticket['booking_code'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <div style="font-size: 13px; opacity: 0.9;">Đặt ngày <?php echo date('d/m/Y H:i', strtotime($ticket['created_at'])); ?></div>
                    </div>
                    <span class="status status-<?php echo $ticket['status']; ?>">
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
                </div>
                
                <div class="ticket-body">
                    <?php if($ticket['destination_image']): ?>
                    <div class="ticket-image">
                        <img src="<?php echo BASE_URL; ?>uploads/<?php echo htmlspecialchars($ticket['destination_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($ticket['destination_name'], ENT_QUOTES, 'UTF-8'); ?>" onerror="this.src='https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400'">
                    </div>
                    <?php endif; ?>
                    
                    <div class="ticket-info">
                        <h3><?php echo htmlspecialchars($ticket['destination_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <div class="ticket-details">
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($ticket['location'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-tickets-alt"></i>
                                <span><?php echo $ticket['ticket_count']; ?> vé</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                <span><?php echo isset($ticket['visit_date']) && $ticket['visit_date'] ? date('d/m/Y', strtotime($ticket['visit_date'])) : 'N/A'; ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-dollar-sign"></i>
                                <span><?php echo number_format($ticket['total_price']); ?>đ</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="ticket-footer">
                    <span class="total-price">Tổng thanh toán: <?php echo number_format($ticket['total_price']); ?>đ</span>
                    <a href="ticket-detail.php?id=<?php echo $ticket['id']; ?>" class="btn-print">
                        <i class="fas fa-print"></i> Xem & In
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-result">
                <i class="fas fa-inbox"></i>
                <p>Bạn chưa đặt vé nào</p>
                <a href="<?php echo BASE_URL; ?>destinations.php">Khám phá địa điểm ngay</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function printTicket(bookingCode) {
    // Tìm thẻ card tương ứng và in nó
    alert('Tính năng in vé đang được phát triển. Mã vé: ' + bookingCode);
}
</script>

<?php require_once 'includes/footer.php'; ?>
