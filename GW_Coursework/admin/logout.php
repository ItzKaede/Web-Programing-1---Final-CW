<?php
include '../Include/auth.php';
logoutCurrentUser();

header('location: ../index.php?loggedout=1');
exit();
?>
