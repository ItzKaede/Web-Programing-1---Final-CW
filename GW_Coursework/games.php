<?php
include 'Include/auth.php';
requirePublicLogin('index.php');
header('location: movies.php');
exit();
?>
