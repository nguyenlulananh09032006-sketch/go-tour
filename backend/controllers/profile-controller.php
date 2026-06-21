<?php
// backend/controllers/profile-controller.php

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

$message = '';
$message_type = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update_profile'])) {
        $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $update = "UPDATE users SET fullname = '$fullname', phone = '$phone' WHERE id = $user_id";
        if(mysqli_query($conn, $update)) {
            $_SESSION['user_name'] = $fullname;
            $message = 'Cập nhật thành công!';
            $message_type = 'success';
            $user['fullname'] = $fullname;
            $user['phone'] = $phone;
        } else {
            $message = 'Cập nhật thất bại!';
            $message_type = 'error';
        }
    }
    
    if(isset($_POST['change_password'])) {
        $old = $_POST['old_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];
        
        if(!password_verify($old, $user['password'])) {
            $message = 'Mật khẩu cũ không đúng!';
            $message_type = 'error';
        } elseif($new != $confirm) {
            $message = 'Mật khẩu mới không khớp!';
            $message_type = 'error';
        } elseif(strlen($new) < 6) {
            $message = 'Mật khẩu phải có ít nhất 6 ký tự!';
            $message_type = 'error';
        } else {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $update = "UPDATE users SET password = '$hashed' WHERE id = $user_id";
            if(mysqli_query($conn, $update)) {
                $message = 'Đổi mật khẩu thành công!';
                $message_type = 'success';
            } else {
                $message = 'Đổi mật khẩu thất bại!';
                $message_type = 'error';
            }
        }
    }
}
?>
