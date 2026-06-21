<?php
// contact.php - Liên hệ tư vấn (Entry Point)
// Kết nối cấu hình cơ sở dữ liệu và session
require_once __DIR__ . '/backend/config/config.php';

// Gọi Controller xử lý dữ liệu gửi liên hệ (Backend)
require_once BASE_PATH . 'backend/controllers/contact-controller.php';

// Tải View để hiển thị trang liên hệ (Frontend)
require_once BASE_PATH . 'frontend/views/contact-view.php';
?>
