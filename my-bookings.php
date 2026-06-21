<?php
$page_title = 'Lịch sử đặt tour';
require_once 'includes/config.php';
require_once 'includes/header.php';

// Kiểm tra đăng nhập
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách đặt tour của user
$sql = "SELECT b.*, t.name as tour_name, t.duration, t.departure_location, t.image as tour_image
        FROM bookings b 
        JOIN tours t ON b.tour_id = t.id 
        WHERE b.user_id = $user_id
        ORDER BY b.created_at DESC";
$result = mysqli_query($conn, $sql);
$bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<style>
    .bookings-page { padding: 100px 0 50px; background: #f8f9fa; min-height: 100vh; }
    .page-header { text-align: center; margin-bottom: 40px; }
    .page-header h1 { font-size: 36px; color: #2c3e50; margin-bottom: 10px; }
    .page-header p { color: #666; font-size: 18px; }
    
    .booking-card { 
        background: white; 
        border-radius: 15px; 
        overflow: hidden; 
        margin-bottom: 25px; 
        box-shadow: 0 5px 20px rgba(0,0,0,0.08); 
        transition: transform 0.3s; 
    }
    .booking-card:hover { transform: translateY(-3px); }
    .booking-header { 
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
        color: white; 
        padding: 15px 20px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        flex-wrap: wrap; 
        gap: 10px; 
    }
    .booking-code { font-size: 18px; font-weight: bold; }
    .booking-code i { margin-right: 8px; }
    .booking-body { display: flex; padding: 20px; gap: 20px; flex-wrap: wrap; }
    .booking-image { width: 180px; height: 130px; border-radius: 10px; overflow: hidden; }
    .booking-image img { width: 100%; height: 100%; object-fit: cover; }
    .booking-info { flex: 1; min-width: 250px; }
    .booking-info h3 { font-size: 20px; color: #2c3e50; margin-bottom: 10px; }
    .booking-details { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin: 15px 0; }
    .detail-item { display: flex; align-items: center; gap: 8px; color: #555; font-size: 14px; }
    .detail-item i { width: 20px; color: #ff6b6b; }
    .booking-footer { 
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
    .status-completed { background: #17a2b8; color: white; }
    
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
        .booking-body { flex-direction: column; }
        .booking-image { width: 100%; height: 180px; }
        .booking-footer { flex-direction: column; align-items: stretch; }
    }
</style>

<div class="bookings-page">
    <div class="container">
        <div class="page-header">
            <div style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: bold; margin-bottom: 15px;">🚌 ĐƠN TOUR DU LỊCH</div>
            <h1><i class="fas fa-bus"></i> Lịch sử đặt tour</h1>
            <p>Danh sách các gói tour du lịch bạn đã đặt</p>
        </div>
        
        <?php if(count($bookings) > 0): ?>
            <?php foreach($bookings as $booking): ?>
            <div class="booking-card">
                <div class="booking-header">
                    <div>
                        <div class="booking-code">
                            <i class="fas fa-ticket-alt"></i> <?php echo htmlspecialchars($booking['booking_code'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <div style="font-size: 13px; opacity: 0.9;">Đặt ngày <?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></div>
                    </div>
                    <span class="status status-<?php echo $booking['status']; ?>">
                        <?php 
                        $status_text = [
                            'pending' => 'Chờ xác nhận',
                            'confirmed' => 'Đã xác nhận',
                            'cancelled' => 'Đã hủy',
                            'completed' => 'Hoàn thành'
                        ];
                        echo $status_text[$booking['status']] ?? 'Không xác định';
                        ?>
                    </span>
                </div>
                
                <div class="booking-body">
                    <?php if($booking['tour_image']): ?>
                    <div class="booking-image">
                        <img src="<?php echo BASE_URL; ?>uploads/<?php echo htmlspecialchars($booking['tour_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($booking['tour_name'], ENT_QUOTES, 'UTF-8'); ?>" onerror="this.src='https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=400'">
                    </div>
                    <?php endif; ?>
                    
                    <div class="booking-info">
                        <h3><?php echo htmlspecialchars($booking['tour_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <div class="booking-details">
                            <div class="detail-item">
                                <i class="fas fa-clock"></i>
                                <span><?php echo htmlspecialchars($booking['duration'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($booking['departure_location'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-users"></i>
                                <span><?php echo $booking['people_count']; ?> người</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                <span><?php echo date('d/m/Y', strtotime($booking['departure_date'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="booking-footer">
                    <span class="total-price">Tổng tiền: <?php echo number_format($booking['total_price']); ?>đ</span>
                    <a href="booking-detail.php?id=<?php echo $booking['id']; ?>" style="background: #ff6b6b; color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 14px; transition: all 0.3s; display: inline-block;">
                        <i class="fas fa-print"></i> Xem & In
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-result">
                <i class="fas fa-inbox"></i>
                <p>Bạn chưa đặt tour nào</p>
                <a href="<?php echo BASE_URL; ?>tours.php">Khám phá tour ngay</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>