<?php
// logout.php - Đăng xuất (Pure Backend Logic)
require_once __DIR__ . '/backend/config/config.php';

session_destroy();
header('Location: ' . BASE_URL);
exit();
?>