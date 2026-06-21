<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GO Tour - <?php echo $page_title ?? 'Du lịch Quy Nhơn'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=3">
</head>
<body>
    <a class="skip-link" href="#main-content" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">Bỏ qua tới nội dung</a>
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="<?php echo BASE_URL; ?>" aria-label="Về trang chủ GO Tour">
                    <i class="fas fa-map-marked-alt"></i> GO Tour
                </a>
            </div>
            <nav class="navbar" role="navigation" aria-label="Main navigation">
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>">Trang chủ</a></li>
                    <li><a href="<?php echo BASE_URL; ?>destinations.php">Địa điểm</a></li>
                    <li><a href="<?php echo BASE_URL; ?>tours.php">Tour</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle"><i class="fas fa-user-circle"></i> Tài khoản</a>
                        <ul class="dropdown-menu">
                            <li><a href="<?php echo BASE_URL; ?>profile.php"><i class="fas fa-id-card"></i> Hồ sơ cá nhân</a></li>
                            <li><a href="<?php echo BASE_URL; ?>my-bookings.php"><i class="fas fa-bus"></i> Lịch sử tour</a></li>
                            <li><a href="<?php echo BASE_URL; ?>my-tickets.php"><i class="fas fa-map-marked-alt"></i> Lịch sử vé</a></li>
                            <li><a href="<?php echo BASE_URL; ?>my-favorites.php"><i class="fas fa-heart"></i> Yêu thích</a></li>
                            <?php if($_SESSION['user_role'] == 'admin'): ?>
                            <li><a href="<?php echo BASE_URL; ?>admin/"><i class="fas fa-cog"></i> Quản trị</a></li>
                            <?php endif; ?>
                            <li class="divider"></li>
                            <li><a href="<?php echo BASE_URL; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="auth-buttons">
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo BASE_URL; ?>login.php" class="btn-login">Đăng nhập</a>
                    <a href="<?php echo BASE_URL; ?>register.php" class="btn-register">Đăng ký</a>
                <?php endif; ?>
            </div>
            <div class="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>
