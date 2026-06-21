<?php
// tours.php - Danh sách Tour du lịch (Entry Point)
// Kết nối cấu hình cơ sở dữ liệu và session
require_once __DIR__ . '/backend/config/config.php';

// Gọi Controller xử lý truy vấn dữ liệu tour (Backend)
require_once BASE_PATH . 'backend/controllers/tours-controller.php';

// Tải View hiển thị danh sách tour (Frontend)
require_once BASE_PATH . 'frontend/views/tours-view.php';
?>