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
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT e.id, e.name, e.email, e.phone, e.role
        FROM employees e
        JOIN branches b ON e.branch_id = b.id
        WHERE b.name = 'Riyadh' AND e.role IN ('Manager', 'Admin')";

$result = $conn->query($sql);
?>
<h2>موظفو إدارة فرع الرياض</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>الاسم</th>
        <th>الوظيفة</th>
        <th>البريد الإلكتروني</th>
        <th>رقم الهاتف</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row["name"]) ?></td>
        <td><?= htmlspecialchars($row["role"]) ?></td>
        <td><?= htmlspecialchars($row["email"]) ?></td>
        <td><?= htmlspecialchars($row["phone"]) ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<?php $conn->close(); ?>
