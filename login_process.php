<?php
session_start();
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name FROM users WHERE email=? AND password=? LIMIT 1");
    $stmt->bind_param("ss", $email, $password); // افترضي إن الباسورد غير مشفر الآن
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: dashboard.php");
        exit();
    } else {
        echo "بيانات الدخول غير صحيحة";
    }
}
?>
