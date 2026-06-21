<?php
// backend/controllers/login-controller.php

// Nếu đã đăng nhập thì điều hướng ngay
if(isset($_SESSION['user_id'])) {
    if($_SESSION['user_role'] == 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: index.php');
    }
    exit();
}

$error = '';

// Xử lý khi submit Form Đăng nhập
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_role'] = $user['role'];
            
            // Kiểm tra redirect_to parameter
            $redirect_to = isset($_GET['redirect_to']) ? $_GET['redirect_to'] : null;
            
            if($user['role'] == 'admin') {
                header('Location: admin/index.php');
            } elseif($redirect_to) {
                header('Location: ' . $redirect_to);
            } else {
                header('Location: index.php');
            }
            exit();
        } else {
            $error = 'Mật khẩu không đúng!';
        }
    } else {
        $error = 'Email không tồn tại!';
    }
}
?>
