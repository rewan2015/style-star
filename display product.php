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

$conn = new mysqli("localhost", "root", "", "style_star");
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id";
$result = $conn->query($sql);

echo "<h2>قائمة المنتجات:</h2>";
while($row = $result->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc; margin:10px; padding:10px'>";
    echo "<h3>" . $row["name"] . "</h3>";
    echo "<p>" . $row["description"] . "</p>";
    echo "<p>السعر: " . $row["price"] . " جنيه</p>";
    echo "<p>القسم: " . $row["category_name"] . "</p>";
    echo "<img src='" . $row["image"] . "' width='100'><br>";
    echo "</div>";
}

$conn->close();
?>
