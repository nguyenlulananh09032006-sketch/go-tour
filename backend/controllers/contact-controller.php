<?php
// backend/controllers/contact-controller.php

$contact_message = '';
$contact_success = false;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if($name && $email && $phone && $service) {
        $contact_success = true;
        $contact_message = 'Rất cảm ơn bạn đã quan tâm đến dịch vụ, đội ngũ của chúng tôi sẽ liên lạc với bạn sớm nhất.';
    } else {
        $contact_message = 'Vui lòng điền đầy đủ các trường bắt buộc để chúng tôi tư vấn cho bạn.';
    }
}
?>
