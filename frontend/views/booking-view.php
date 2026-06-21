<?php
// frontend/views/booking-view.php
$page_title = 'Đặt tour';
require_once BASE_PATH . 'frontend/includes/header.php';
?>

<style>
    .booking-page { padding: 100px 0 50px; background: #f8f9fa; min-height: 100vh; }
    .booking-container { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; max-width: 1000px; margin: 0 auto; }
    .booking-form, .tour-summary { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
    .booking-form h3, .tour-summary h3 { font-size: 24px; color: #2c3e50; margin-bottom: 25px; border-bottom: 2px solid #ff6b6b; display: inline-block; padding-bottom: 10px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
    .form-group label .required { color: #dc3545; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #ff6b6b; }
    .form-group input.error { border-color: #dc3545; }
    .error-message { color: #dc3545; font-size: 13px; margin-top: 5px; display: block; }
    .btn-submit { width: 100%; padding: 14px; background: #ff6b6b; color: white; border: none; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: background 0.3s; margin-top: 10px; }
    .btn-submit:hover { background: #ff5252; }
    .btn-submit:disabled { background: #ccc; cursor: not-allowed; }
    .tour-info-item { margin: 15px 0; padding: 10px 0; border-bottom: 1px solid #eee; }
    .tour-info-item strong { color: #2c3e50; width: 120px; display: inline-block; }
    .total-price { font-size: 24px; color: #ff6b6b; font-weight: bold; text-align: center; margin-top: 20px; padding-top: 20px; border-top: 2px solid #eee; }
    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .date-note { font-size: 12px; color: #666; margin-top: 5px; }
    @media (max-width: 768px) {
        .booking-container { grid-template-columns: 1fr; }
    }
</style>

<div class="booking-page">
    <div class="container">
        <?php if($error_tour): ?>
            <div style='padding: 100px; text-align: center;'>
                <h2>Không tìm thấy tour!</h2>
                <a href='tours.php' class='btn-detail' style='display:inline-block; margin-top:20px; text-decoration:none;'>Chọn tour khác</a>
            </div>
        <?php else: ?>
        <div class="booking-container">
            <div class="booking-form">
                <h3><i class="fas fa-ticket-alt"></i> Thông tin đặt tour</h3>
                
                <?php if($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if(!$message || $message_type != 'success'): ?>
                <form method="POST" action="booking.php?tour_id=<?php echo $tour_id; ?>" id="bookingForm">
                    <div class="form-group">
                        <label>Họ tên <span class="required">*</span></label>
                        <input type="text" name="fullname" required placeholder="Nguyễn Văn A" value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" required placeholder="example@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Số điện thoại <span class="required">*</span></label>
                        <input type="tel" name="phone" required placeholder="0901234567" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Số lượng khách <span class="required">*</span></label>
                        <input type="number" name="people_count" required min="1" max="20" value="<?php echo isset($_POST['people_count']) ? (int)$_POST['people_count'] : 1; ?>" id="people_count" onchange="updateTotal()">
                    </div>
                    
                    <div class="form-group">
                        <label>Ngày khởi hành <span class="required">*</span></label>
                        <input type="date" name="departure_date" required 
                               min="<?php echo $min_date; ?>" 
                               max="<?php echo $max_date; ?>"
                               value="<?php echo isset($_POST['departure_date']) ? htmlspecialchars($_POST['departure_date']) : ''; ?>"
                               id="departure_date">
                        <div class="date-note">
                            <i class="fas fa-info-circle"></i> Ngày khởi hành sớm nhất: <?php echo date('d/m/Y', strtotime('+1 day')); ?> | Muộn nhất: <?php echo date('d/m/Y', strtotime('+180 days')); ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Ghi chú</label>
                        <textarea name="note" rows="3" placeholder="Yêu cầu đặc biệt (nếu có)..."><?php echo isset($_POST['note']) ? htmlspecialchars($_POST['note']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check-circle"></i> Xác nhận đặt tour
                    </button>
                </form>
                <?php else: ?>
                    <a href="index.php" class="btn-submit" style="display: block; text-align: center; text-decoration: none; background: #28a745;">
                        <i class="fas fa-home"></i> Về trang chủ
                    </a>
                    <a href="my-bookings.php" class="btn-submit" style="display: block; text-align: center; text-decoration: none; margin-top: 10px;">
                        <i class="fas fa-list"></i> Tra cứu đơn hàng
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="tour-summary">
                <h3><i class="fas fa-bus"></i> Thông tin tour</h3>
                <div class="tour-info-item">
                    <strong>Tên tour:</strong> <?php echo htmlspecialchars($tour['name']); ?>
                </div>
                <div class="tour-info-item">
                    <strong>Thời gian:</strong> <?php echo htmlspecialchars($tour['duration']); ?>
                </div>
                <div class="tour-info-item">
                    <strong>Điểm khởi hành:</strong> <?php echo htmlspecialchars($tour['departure_location']); ?>
                </div>
                <div class="tour-info-item">
                    <strong>Giá / người:</strong> 
                    <?php if($tour['discount_price']): ?>
                        <span style="text-decoration: line-through; color: #999;"><?php echo number_format($tour['price']); ?>đ</span>
                        <strong style="color: #ff6b6b;"> <?php echo number_format($tour['discount_price']); ?>đ</strong>
                    <?php else: ?>
                        <strong style="color: #ff6b6b;"><?php echo number_format($tour['price']); ?>đ</strong>
                    <?php endif; ?>
                </div>
                <div class="tour-info-item">
                    <strong>Lịch trình:</strong><br>
                    <?php echo nl2br(htmlspecialchars($tour['schedule'])); ?>
                </div>
                <div class="tour-info-item">
                    <strong>Bao gồm:</strong> <?php echo htmlspecialchars($tour['included']); ?>
                </div>
                <?php if($tour['excluded']): ?>
                <div class="tour-info-item">
                    <strong>Không bao gồm:</strong> <?php echo htmlspecialchars($tour['excluded']); ?>
                </div>
                <?php endif; ?>
                
                <div class="total-price" id="total_price_display">
                    Tổng tiền: <span id="total_amount"><?php echo number_format($tour['discount_price'] ? $tour['discount_price'] : $tour['price']); ?>đ</span>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function updateTotal() {
    let price = <?php echo $tour ? ($tour['discount_price'] ? $tour['discount_price'] : $tour['price']) : 0; ?>;
    let people = document.getElementById('people_count').value;
    let total = price * people;
    document.getElementById('total_amount').innerText = total.toLocaleString('vi-VN') + 'đ';
}

// Validate ngày trước khi submit
document.getElementById('bookingForm')?.addEventListener('submit', function(e) {
    let dateInput = document.getElementById('departure_date');
    let selectedDate = dateInput.value;
    let today = new Date();
    today.setHours(0, 0, 0, 0);
    let minDate = new Date();
    minDate.setDate(minDate.getDate() + 1);
    minDate.setHours(0, 0, 0, 0);
    
    if(!selectedDate) {
        alert('Vui lòng chọn ngày khởi hành!');
        e.preventDefault();
        return false;
    }
    
    let selected = new Date(selectedDate);
    selected.setHours(0, 0, 0, 0);
    
    if(selected < minDate) {
        alert('Ngày khởi hành phải từ ngày mai trở đi!');
        e.preventDefault();
        return false;
    }
    
    return true;
});
</script>

<?php require_once BASE_PATH . 'frontend/includes/footer.php'; ?>
