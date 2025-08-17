<?php
session_start();
require('db_connection.php');
session_destroy();
header("Location: login.php");
exit();
?>
