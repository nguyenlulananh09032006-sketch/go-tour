<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gotour');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('Kết nối thất bại: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Ensure HTTP headers use UTF-8 to avoid charset issues
if (!headers_sent()) {
    header('Content-Type: text/html; charset=utf-8');
}

define('BASE_URL', 'http://localhost/go-tour/');
// Vì file nằm trong backend/config/ nên dirname(dirname(__DIR__)) sẽ trả về thư mục gốc
define('BASE_PATH', dirname(dirname(__DIR__)) . '/');
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>
