<?php
$host = "localhost";         // اسم السيرفر
$user = "root";              // اسم المستخدم
$password = "";              // كلمة السر (افتراضيًا فاضي في XAMPP)
$database = "style_star";    // اسم قاعدة البيانات الخاصة بك

// الاتصال بقاعدة البيانات
$conn = new mysqli($host, $user, $password, $database);

// التحقق من نجاح الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// لضمان دعم UTF-8
$conn->set_charset("utf8");
?>
