<?php
require('db_connection.php');

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "⏳ بدأت الجلسة<br>";

session_start();
$conn = new mysqli("localhost", "root", "", "style_star");

if ($conn->connect_error) {
    die("❌ الاتصال فشل: " . $conn->connect_error);
}
echo "✅ الاتصال بقاعدة البيانات نجح<br>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "📥 تم استقبال POST<br>";

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows == 1){
        echo "✅ المستخدم موجود<br>";

        $stmt->bind_result($id, $username, $hashed_password, $role);
        $stmt->fetch();

        if(password_verify($password, $hashed_password)){
            echo "🔐 كلمة السر صحيحة<br>";

            $_SESSION["user_id"] = $id;
            $_SESSION["username"] = $username;
            $_SESSION["role"] = $role;

            // Redirect based on role
            echo "🎯 تحويل حسب الدور: $role<br>";
            if($role == 'admin'){
                header("Location: admin_dashboard.php");
            } elseif($role == 'seller'){
                header("Location: seller_dashboard.php");
            } elseif($role == 'customer'){
                header("Location: customer_dashboard.php");
            } else {
                echo "⚠️ دور غير معروف.";
            }
            exit();
        } else {
            echo "❌ كلمة المرور غير صحيحة.";
        }
    } else {
        echo "❌ البريد الإلكتروني غير مسجل.";
    }
} else {
    echo "📄 لم يتم إرسال POST";
}
$host = "localhost";
$db = "style_star";
$user = "root";
$pass = "";

// الاتصال بقاعدة البيانات
$conn = new mysqli($host, $user, $pass, $db);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// استقبال البيانات من الفورم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? 0;
    $user_id = $_POST['user_id'] ?? 0;
    $payment_method = $_POST['payment_method'] ?? '';
    $amount = $_POST['amount'] ?? 0;
    $status = $_POST['status'] ?? 'pending';

    // تحقق من أن الطلب غير مكرر
    $check_sql = "SELECT * FROM payments WHERE order_id = ? AND user_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "تم تسجيل الدفع مسبقًا.";
    } else {
        // إدخال البيانات
        $sql = "INSERT INTO payments (order_id, user_id, payment_method, amount, status) 
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $order_id, $user_id, $payment_method, $amount, $status);

        if ($stmt->execute()) {
            echo "تم تسجيل عملية الدفع بنجاح.";
        } else {
            echo "خطأ: " . $stmt->error;
        }
    }
    echo "الملف شغال ولكن الطلب مش POST.";


    $stmt->close();
}

$conn->close();
?>
