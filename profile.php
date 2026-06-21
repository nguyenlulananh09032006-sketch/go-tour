<?php
// profile.php - Hồ sơ cá nhân (Entry Point)
// Kết nối cấu hình cơ sở dữ liệu và session
require_once __DIR__ . '/backend/config/config.php';

// Gọi Controller xử lý truy vấn thông tin cá nhân và thay đổi mật khẩu (Backend)
require_once BASE_PATH . 'backend/controllers/profile-controller.php';

// Tải View hiển thị thông tin hồ sơ (Frontend)
require_once BASE_PATH . 'frontend/views/profile-view.php';
?>