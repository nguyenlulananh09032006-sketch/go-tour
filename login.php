<?php
// login.php - Đăng nhập (Entry Point)
// Kết nối cấu hình cơ sở dữ liệu và session
require_once __DIR__ . '/backend/config/config.php';

// Gọi Controller xử lý nghiệp vụ đăng nhập (Backend)
require_once BASE_PATH . 'backend/controllers/login-controller.php';

// Tải View hiển thị Form đăng nhập (Frontend)
require_once BASE_PATH . 'frontend/views/login-view.php';
?>