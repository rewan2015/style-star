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
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "style_star");
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// جلب بيانات المنتجات من السلة
$sql = "SELECT 
            cart_items.id,
            products.name,
            products.image,
            products.price,
            cart_items.quantity
        FROM cart_items 
        JOIN products ON cart_items.product_id = products.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>سلة المشتريات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body dir="rtl">
    <?php include 'navbar.php'; ?>
<div class="container my-5">
    <h2 class="text-center mb-4">🛒 سلة المشتريات</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>الصورة</th>
                    <th>المنتج</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php $subtotal = $row['price'] * $row['quantity']; ?>
                    <?php $total += $subtotal; ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($row['image']) ?>" width="70"></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= number_format($row['price'], 2) ?> ج.م</td>
                        <td><?= $row['quantity'] ?></td>
                        <td><?= number_format($subtotal, 2) ?> ج.م</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr class="table-secondary">
                    <td colspan="4"><strong>الإجمالي الكلي</strong></td>
                    <td><strong><?= number_format($total, 2) ?> ج.م</strong></td>
                </tr>
            </tfoot>
        </table>
    <?php else: ?>
        <div class="alert alert-info text-center">السلة فارغة حالياً.</div>
    <?php endif; ?>
</div>
</body>
</html>

<?php $conn->close(); ?>
