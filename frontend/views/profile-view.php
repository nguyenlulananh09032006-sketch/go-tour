<?php
// frontend/views/profile-view.php
$page_title = 'Hồ sơ cá nhân';
require_once BASE_PATH . 'frontend/includes/header.php';
?>

<style>
    .profile-page { padding: 100px 0 50px; background: #f8f9fa; min-height: 100vh; }
    .profile-container { max-width: 800px; margin: 0 auto; background: white; border-radius: 15px; padding: 30px; }
    .profile-header { text-align: center; margin-bottom: 30px; }
    .profile-header h2 { color: #2c3e50; }
    .nav-tabs { display: flex; gap: 5px; margin-bottom: 30px; border-bottom: 1px solid #ddd; flex-wrap: wrap; }
    .nav-tabs a { padding: 10px 15px; text-decoration: none; color: #666; font-size: 14px; white-space: nowrap; }
    .nav-tabs a.active { color: #ff6b6b; border-bottom: 2px solid #ff6b6b; margin-bottom: -1px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
    .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
    .btn-save { background: #ff6b6b; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
    .alert { padding: 12px; border-radius: 5px; margin-bottom: 20px; }
    .alert-success { background: #d4edda; color: #155724; }
    .alert-error { background: #f8d7da; color: #721c24; }
</style>

<div class="profile-page">
    <div class="container">
        <div class="profile-container">
            <div class="profile-header">
                <h2><i class="fas fa-user-circle"></i> Hồ sơ cá nhân</h2>
            </div>
            
            <?php if($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <div class="nav-tabs">
                <a href="?tab=info" class="<?php echo !isset($_GET['tab']) || $_GET['tab'] == 'info' ? 'active' : ''; ?>"><i class="fas fa-info-circle"></i> Thông tin</a>
                <a href="?tab=password" class="<?php echo isset($_GET['tab']) && $_GET['tab'] == 'password' ? 'active' : ''; ?>"><i class="fas fa-lock"></i> Đổi mật khẩu</a>
                <a href="my-bookings.php"><i class="fas fa-ticket-alt"></i> Đơn tour</a>
                <a href="my-tickets.php"><i class="fas fa-tickets-alt"></i> Vé</a>
                <a href="my-favorites.php"><i class="fas fa-heart"></i> Yêu thích</a>
            </div>
            
            <?php if(!isset($_GET['tab']) || $_GET['tab'] == 'info'): ?>
            <form method="POST">
                <div class="form-group">
                    <label>Họ tên</label>
                    <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background: #f8f9fa;">
                </div>
                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>
                <button type="submit" name="update_profile" class="btn-save">Cập nhật</button>
            </form>
            <?php endif; ?>
            
            <?php if(isset($_GET['tab']) && $_GET['tab'] == 'password'): ?>
            <form method="POST">
                <div class="form-group">
                    <label>Mật khẩu cũ</label>
                    <input type="password" name="old_password" required>
                </div>
                <div class="form-group">
                    <label>Mật khẩu mới</label>
                    <input type="password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label>Xác nhận mật khẩu mới</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" name="change_password" class="btn-save">Đổi mật khẩu</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . 'frontend/includes/footer.php'; ?>
