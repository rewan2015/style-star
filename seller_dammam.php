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



// إعدادات الاتصال بقاعدة البيانات
$host = 'localhost';
$dbname = 'style_star';
$username = 'root'; // غيرها حسب إعداداتك
$password = '';     // غيرها حسب إعداداتك

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// التحقق من إرسال بيانات الدخول
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? '';
    $pass = $_POST["password"] ?? '';

    $stmt = $pdo->prepare("
        SELECT users.*, branches.city 
        FROM users 
        JOIN branches ON users.branch_id = branches.id
        WHERE users.email = ? AND users.password = ? AND users.role = 'seller' AND branches.city = 'الدمام'
        LIMIT 1
    ");
    $stmt->execute([$email, $pass]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_role"] = $user["role"];
        $_SESSION["branch"] = $user["city"];

        echo "مرحبًا بك يا " . htmlspecialchars($user["name"]) . " (بائع فرع الدمام)";
        // هنا ممكن توجّه المستخدم لصفحة لوحة التحكم:
        // header("Location: dashboard_seller.php");
        // exit;
    } else {
        echo "بيانات الدخول غير صحيحة أو المستخدم ليس بائعًا في فرع الدمام.";
    }
}
?>

<!-- نموذج تسجيل الدخول -->
<form method="post">
    <label>البريد الإلكتروني:</label>
    <input type="email" name="email" required><br>

    <label>كلمة المرور:</label>
    <input type="password" name="password" required><br>

    <button type="submit">تسجيل الدخول</button>
</form>
