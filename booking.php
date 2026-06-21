<?php
// booking.php - Đặt tour du lịch (Entry Point)
// Kết nối cấu hình cơ sở dữ liệu và session
require_once __DIR__ . '/backend/config/config.php';

// Gọi Controller xử lý nghiệp vụ đặt tour (Backend)
require_once BASE_PATH . 'backend/controllers/booking-controller.php';

// Tải View hiển thị thông tin đặt tour (Frontend)
require_once BASE_PATH . 'frontend/views/booking-view.php';
?>