<?php
session_start();
require_once 'models/User.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $captcha_answer = $_POST['captcha'];
    
    // التحقق من CAPTCHA
    $correct_answer = isset($_POST['security-answer']) ? $_POST['security-answer'] : 0;
    
    if ($captcha_answer != $correct_answer) {
        header('Location: login.php?error=Invalid security answer');
        exit();
    }
    
    $user = new User();
    $user_data = $user->login($username, $password);
    
    if ($user_data) {
        // تخزين بيانات المستخدم في الجلسة
        $_SESSION['user_id'] = $user_data['id'];
        $_SESSION['username'] = $user_data['username'];
        $_SESSION['user_type'] = $user_data['user_type'];
        $_SESSION['logged_in'] = true;
        
        // توجيه بناءً على نوع المستخدم
        if ($user_data['user_type'] == 'admin') {
            header('Location: admin/dashboard.php');
        } else {
            header('Location: client/dashboard.php');
        }
        exit();
    } else {
        header('Location: login.php?error=Invalid username or password');
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}
?>