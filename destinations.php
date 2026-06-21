<?php
// destinations.php - Địa điểm du lịch (Entry Point)
// Kết nối cấu hình cơ sở dữ liệu và session
require_once __DIR__ . '/backend/config/config.php';

// Gọi Controller xử lý dữ liệu lọc và truy vấn địa điểm (Backend)
require_once BASE_PATH . 'backend/controllers/destinations-controller.php';

// Tải View để hiển thị danh sách địa điểm (Frontend)
require_once BASE_PATH . 'frontend/views/destinations-view.php';
?>