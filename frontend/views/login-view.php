<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - GO Tour</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-box {
            background: white;
            border-radius: 15px;
            padding: 40px;
            width: 400px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .login-box h2 { margin-bottom: 20px; color: #2c3e50; }
        .login-box h2 i { color: #ff6b6b; margin-right: 10px; }
        .info {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        input:focus { outline: none; border-color: #ff6b6b; }
        button {
            width: 100%;
            padding: 12px;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover { background: #ff5252; }
        .register-link { margin-top: 20px; }
        .register-link a { color: #ff6b6b; text-decoration: none; }
        .back-link { margin-top: 15px; }
        .back-link a { color: #999; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2><i class="fas fa-user"></i> Đăng nhập</h2>
        <?php 
        $redirect_to = isset($_GET['redirect_to']) ? $_GET['redirect_to'] : '';
        if(strpos($redirect_to, 'booking') !== false || strpos($redirect_to, 'ticket') !== false):
        ?>
        <div class="info">
            <i class="fas fa-lock"></i> Bạn cần đăng nhập để đặt tour hoặc vé
        </div>
        <?php endif; ?>
        <div class="info">
            📧 admin@gotour.com / admin123<br>
            📧 user@gotour.com / user123
        </div>
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <button type="submit">Đăng nhập</button>
        </form>
        <div class="register-link">
            Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
        </div>
        <div class="back-link">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Về trang chủ</a>
        </div>
    </div>
</body>
</html>
