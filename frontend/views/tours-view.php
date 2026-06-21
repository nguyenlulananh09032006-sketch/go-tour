<?php
// frontend/views/tours-view.php
$page_title = 'Tour du lịch';
require_once BASE_PATH . 'frontend/includes/header.php';
?>

<main id="main-content" role="main">
<div class="hot-tours" style="padding-top: 30px; padding-bottom: 60px;">
    <div class="container">
        <div class="hero-small">
            <div class="container">
                <h1 style="font-size:28px;color:#2c3e50;margin-bottom:8px;">Khám phá cùng GO Tour</h1>
                <p style="color:#555;max-width:800px;">Chúng tôi thiết kế hành trình linh hoạt, an toàn và nhiều trải nghiệm. Từ đồi cát vàng đến biển xanh, GO Tour giúp bạn lên kế hoạch trọn vẹn cho kỳ nghỉ hoàn hảo ở Quy Nhơn và Bình Định.</p>
                <div style="margin-top:16px;">
                    <a href="#promos" class="btn-primary">Xem khuyến mãi</a>
                    <a href="contact.php" class="btn-outline" style="margin-left:10px;">Liên hệ tư vấn</a>
                </div>
            </div>
        </div>
        <div class="section-header">
            <h2>Giới thiệu GO Tour</h2>
            <p>Chuyên tổ chức hành trình khám phá Quy Nhơn và Bình Định. Tour trọn gói, hướng dẫn viên chuyên nghiệp và dịch vụ chăm sóc tận tâm.</p>
        </div>

        <div style="background:white;border-radius:10px;padding:20px;margin-bottom:30px;box-shadow:0 5px 15px rgba(0,0,0,0.05);">
            <h3>Vì sao chọn GO Tour?</h3>
            <p style="color:#555;line-height:1.8;margin-bottom:20px;">GO Tour là đối tác đồng hành tin cậy for những hành trình khám phá Quy Nhơn - Bình Định. Chúng tôi thiết kế tour theo nhu cầu từng khách hàng, hỗ trợ từ A đến Z và đảm bảo trải nghiệm trọn vẹn cho cả gia đình, bạn bè và đoàn công ty.</p>
            <div class="features">
                <div class="feature-item fade-in">
                    <i class="fas fa-route"></i>
                    <div>
                        <h4>Hành trình đa dạng</h4>
                        <p>Thiết kế lịch trình phù hợp gia đình, đoàn, cặp đôi và khách lẻ.</p>
                    </div>
                </div>
                <div class="feature-item fade-in">
                    <i class="fas fa-percentage"></i>
                    <div>
                        <h4>Ưu đãi hấp dẫn</h4>
                        <p>Giảm giá theo mùa, ưu đãi combo và quà tặng đặc biệt.</p>
                    </div>
                </div>
                <div class="feature-item fade-in">
                    <i class="fas fa-user-tie"></i>
                    <div>
                        <h4>Hướng dẫn chuyên nghiệp</h4>
                        <p>Hướng dẫn viên địa phương giàu kinh nghiệm và thân thiện.</p>
                    </div>
                </div>
                <div class="feature-item fade-in">
                    <i class="fas fa-concierge-bell"></i>
                    <div>
                        <h4>Hỗ trợ trọn gói</h4>
                        <p>Bao gồm đặt vé, lưu trú, đưa đón và dịch vụ phát sinh.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="intro-panel">
            <h3>Cam kết dịch vụ chuyên nghiệp</h3>
            <p>GO Tour luôn đặt chất lượng và sự hài lòng của khách hàng lên hàng đầu. Mỗi tour đều được kiểm duyệt kỹ lưỡng, đảm bảo lịch trình rõ ràng, pháp lý đầy đủ và chuẩn bị phương án dự phòng trước mọi tình huống.</p>
            <div class="process-steps">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <div>
                        <h4>Tư vấn nhanh chóng</h4>
                        <p>Nhận yêu cầu, hiểu mong muốn và gợi ý ngay lịch trình phù hợp.</p>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <div>
                        <h4>Thiết kế hành trình</h4>
                        <p>Chuẩn bị lịch trình chi tiết, giá tốt và lựa chọn điểm đến phù hợp.</p>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <div>
                        <h4>Chăm sóc trọn gói</h4>
                        <p>Đảm bảo hỗ trợ 24/7, hướng dẫn viên tận tâm và dịch vụ chuyên nghiệp.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-header" id="promos" style="margin-top:10px;">
            <h2>Tour Khuyến mãi</h2>
            <p>Các tour đang có ưu đãi hoặc được gợi ý nổi bật.</p>
        </div>

        <?php if($promo_error): ?>
            <div role="alert" aria-live="polite" style="background:#fff0f0;padding:12px;border-radius:6px;border:1px solid #ffd6d6;color:#7a1a1a;margin-bottom:16px;">Lỗi truy vấn: <?php echo htmlspecialchars($promo_error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if($result_promo && mysqli_num_rows($result_promo) > 0): ?>
            <div class="tours-grid">
            <?php while($row = mysqli_fetch_assoc($result_promo)): ?>
                <div class="tour-card">
                    <div class="card-image">
                        <?php if($row['discount_price']): ?>
                            <div class="ribbon">Giảm</div>
                        <?php endif; ?>
                        <img src="<?php echo BASE_URL; ?>uploads/<?php echo $row['image']; ?>" loading="lazy" decoding="async" alt="<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>" onerror="this.src='https://via.placeholder.com/400x250?text=No+Image'">
                    </div>
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars(mb_strimwidth(strip_tags($row['schedule']), 0, 140, '...','UTF-8'), ENT_QUOTES, 'UTF-8'); ?></p>
                        <div class="location"><i class="far fa-clock"></i> <?php echo $row['duration']; ?> &nbsp; <i class="fas fa-map-marker-alt"></i> <?php echo $row['departure_location']; ?></div>
                        <div class="card-actions">
                            <div class="price-badge">
                                <?php if($row['discount_price']): ?>
                                    <?php echo number_format($row['discount_price']); ?>đ
                                <?php else: ?>
                                    <?php echo number_format($row['price']); ?>đ
                                <?php endif; ?>
                            </div>
                            <div style="flex:1"></div>
                            <div>
                                <a href="booking.php?tour_id=<?php echo $row['id']; ?>" class="btn-book" aria-label="Đặt tour <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>"><i class="fas fa-bus"></i> Đặt tour</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            </div>
            <div class="stats">
                <div class="stat">
                    <h3>+500</h3>
                    <p>Khách hàng hài lòng</p>
                </div>
                <div class="stat">
                    <h3>+120</h3>
                    <p>Tour đã tổ chức</p>
                </div>
                <div class="stat">
                    <h3>4.8/5</h3>
                    <p>Đánh giá trung bình</p>
                </div>
            </div>
            <div class="testimonials">
                <div class="testimonial">
                    <p>"Hành trình tuyệt vời, hướng dẫn viên nhiệt tình. Cảm ơn GO Tour!"</p>
                    <div class="meta">— Nguyễn A, 2025</div>
                </div>
                <div class="testimonial">
                    <p>"Dịch vụ chuyên nghiệp, giá hợp lý. Sẽ đặt tiếp lần sau."</p>
                    <div class="meta">— Trần B, 2024</div>
                </div>
                <div class="testimonial">
                    <p>"Combo tiết kiệm, trải nghiệm trọn vẹn cho gia đình."</p>
                    <div class="meta">— Lê C, 2023</div>
                </div>
            </div>
        <?php else: ?>
            <div style="background:white;padding:20px;border-radius:8px;box-shadow:0 5px 12px rgba(0,0,0,0.04);">
                <p>Hiện không có khuyến mãi. Vui lòng quay lại sau hoặc liên hệ với chúng tôi để được tư vấn.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</main>

<?php require_once BASE_PATH . 'frontend/includes/footer.php'; ?>
