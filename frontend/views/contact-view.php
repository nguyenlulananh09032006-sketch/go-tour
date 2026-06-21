<?php
// frontend/views/contact-view.php
$page_title = 'Liên hệ tư vấn';
require_once BASE_PATH . 'frontend/includes/header.php';
?>

<main id="main-content" role="main">
    <div class="contact-page" style="padding: 120px 0 60px;">
        <div class="container">
            <div class="section-header">
                <h2>Liên hệ tư vấn</h2>
                <p>Đội ngũ GO Tour sẵn sàng tư vấn hành trình, báo giá và hỗ trợ đặt tour theo đúng nhu cầu của bạn.</p>
            </div>
            <div class="contact-grid">
                <div class="contact-card">
                    <h3>Thông tin liên hệ</h3>
                    <p><strong>Hotline:</strong> 1900 1234</p>
                    <p><strong>Email:</strong> info@gotour.com</p>
                    <p><strong>Địa chỉ:</strong> Quy Nhơn, Bình Định</p>
                    <p><strong>Giờ làm việc:</strong> 8:00 - 18:00 (Thứ 2 - Thứ 7)</p>
                </div>
                <div class="contact-card contact-form">
                    <h3>Gửi yêu cầu ngay</h3>
                    <?php if($contact_success): ?>
                        <div class="thank-you-card">
                            <h4>Rất cảm ơn bạn đã quan tâm đến dịch vụ</h4>
                            <p>Đội ngũ của chúng tôi sẽ liên lạc với bạn sớm nhất.</p>
                            <a href="tours.php" class="btn-primary" style="display:inline-block;margin-top:16px;">Quay lại trang Tour</a>
                        </div>
                    <?php else: ?>
                        <?php if($contact_message): ?>
                            <div class="alert alert-error">
                                <?php echo htmlspecialchars($contact_message, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>
                        <form action="" method="post">
                            <div class="form-group">
                                <label>Họ tên</label>
                                <input type="text" name="name" placeholder="Nguyễn Văn A" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" placeholder="example@email.com" required>
                            </div>
                            <div class="form-group">
                                <label>Số điện thoại</label>
                                <input type="tel" name="phone" placeholder="0901234567" required>
                            </div>
                            <div class="form-group">
                                <label>Nhu cầu</label>
                                <select name="service" required>
                                    <option value="">Chọn loại tư vấn</option>
                                    <option value="tour-gia-dinh">Tour gia đình</option>
                                    <option value="tour-doan">Tour đoàn</option>
                                    <option value="tour-khach-le">Tour khách lẻ</option>
                                    <option value="combo">Combo du lịch</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <textarea name="message" rows="4" placeholder="Bạn cần hỗ trợ gì thêm?"></textarea>
                            </div>
                            <button type="submit" class="btn-primary">Gửi yêu cầu</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once BASE_PATH . 'frontend/includes/footer.php'; ?>
