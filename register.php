<?php
// register.php - Đăng ký (Entry Point)
// Kết nối cấu hình cơ sở dữ liệu và session
require_once __DIR__ . '/backend/config/config.php';

// Gọi Controller xử lý nghiệp vụ đăng ký (Backend)
require_once BASE_PATH . 'backend/controllers/register-controller.php';

// Tải View hiển thị Form đăng ký (Frontend)
require_once BASE_PATH . 'frontend/views/register-view.php';
?>