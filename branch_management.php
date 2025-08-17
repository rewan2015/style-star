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

// إعداد الاتصال بقاعدة البيانات
$host = "localhost";
$user = "root";
$password = ""; // اكتب هنا الباسورد إن كان لديك
$database = "style_star";

$conn = new mysqli($host, $user, $password, $database);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// التعامل مع الإضافة
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_branch'])) {
    $name = $_POST['branch_name'];
    $city = $_POST['city'];
    $governorate = $_POST['governorate'];

    $stmt = $conn->prepare("INSERT INTO branches (branch_name, city, governorate) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $city, $governorate);
    $stmt->execute();
    $stmt->close();
    header("Location: branch_management.php");
    exit;
}

// التعامل مع الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM branches WHERE id=$id");
    header("Location: branch_management.php");
    exit;
}

// جلب البيانات
$result = $conn->query("SELECT * FROM branches");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة الفروع</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            padding: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #333;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        form input {
            padding: 5px;
            margin: 5px;
        }

        button {
            padding: 5px 10px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <h2>إضافة فرع جديد</h2>
    <form method="post">
        <input type="text" name="branch_name" placeholder="اسم الفرع" required>
        <input type="text" name="city" placeholder="المدينة" required>
        <input type="text" name="governorate" placeholder="المحافظة" required>
        <button type="submit" name="add_branch">إضافة</button>
    </form>

    <h2>قائمة الفروع</h2>
    <table>
        <tr>
            <th>الرقم</th>
            <th>اسم الفرع</th>
            <th>المدينة</th>
            <th>المحافظة</th>
            <th>الإجراءات</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['branch_name'] ?></td>
            <td><?= $row['city'] ?></td>
            <td><?= $row['governorate'] ?></td>
            <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑 حذف</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
