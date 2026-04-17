<?php
include 'Include/auth.php';
requireAdminLogin('admin/login.php');
header('location: admin/jokes.php');
exit();
?>
