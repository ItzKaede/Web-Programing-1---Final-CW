<?php
include 'Include/auth.php';
requireAdminLogin('admin/login.php');
header('location: admin/addjoke.php');
exit();
?>
