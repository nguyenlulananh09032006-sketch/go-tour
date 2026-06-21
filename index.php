<?php
// index.php - Trang chủ (Entry Point)
// Kết nối cấu hình cơ sở dữ liệu và session
require_once __DIR__ . '/backend/config/config.php';

// Gọi Controller xử lý truy vấn dữ liệu (Backend)
require_once BASE_PATH . 'backend/controllers/index-controller.php';

// Tải View để hiển thị giao diện HTML (Frontend)
require_once BASE_PATH . 'frontend/views/index-view.php';
?>