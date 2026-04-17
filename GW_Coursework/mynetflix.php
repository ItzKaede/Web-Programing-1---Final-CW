<?php
include 'Include/auth.php';
requirePublicLogin('index.php');
header('location: home.php');
exit();
?>
