<?php
require('db_connection.php');

session_start();

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "style_star");
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// التحقق من الطلب
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id         = $_POST['order_id'] ?? '';
    $customer_name    = $_POST['customer_name'] ?? '';
    $notification_msg = $_POST['notification_msg'] ?? '';

    $stmt = $conn->prepare("INSERT INTO riyadh_notifications (order_id, customer_name, notification_msg, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $order_id, $customer_name, $notification_msg);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>✅ تم إرسال الإشعار بنجاح.</p>";
    } else {
        echo "<p style='color:red;'>❌ حدث خطأ: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>
