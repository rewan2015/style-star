<?php
session_start();
require('db_connection.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
</head>
<body>
    <?php include 'navbar.php'; ?>

  <h1>مرحبًا، <?php echo $_SESSION['user_name']; ?>!</h1>
  <a href="logout.php">تسجيل الخروج</a>
</body>
</html>
