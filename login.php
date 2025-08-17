<?php
require('db_connection.php');

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

$conn = new mysqli("localhost", "root", "", "style_star");
if ($conn->connect_error) {
    die("❌ الاتصال فشل: " . $conn->connect_error);
}

// التحقق من وجود بيانات POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "📥 تم استقبال بيانات POST<br>";

    $email = trim($_POST["email"] ?? '');
    $password = trim($_POST["password"] ?? '');

    // تحقق من صحة البيانات
    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows === 1){
            echo "✅ المستخدم موجود<br>";
            $stmt->bind_result($id, $username, $hashed_password, $role);
            $stmt->fetch();

            if(password_verify($password, $hashed_password)){
                echo "🔐 كلمة المرور صحيحة<br>";

                $_SESSION["user_id"] = $id;
                $_SESSION["username"] = $username;
                $_SESSION["role"] = $role;

                // التوجيه حسب الدور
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
        $stmt->close();
    } else {
        echo "❗يرجى إدخال البريد الإلكتروني وكلمة المرور.";
    }
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <h2>تسجيل الدخول</h2>
    <form action="login.php" method="POST">
        <label>البريد الإلكتروني:</label>
        <input type="email" name="email" required><br><br>

        <label>كلمة المرور:</label>
        <input type="password" name="password" required><br><br>

        <button type="submit">تسجيل الدخول</button>
    </form>
</body>
</html>
