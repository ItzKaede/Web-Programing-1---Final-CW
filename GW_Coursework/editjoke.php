<?php
include 'Include/auth.php';
requireAdminLogin('admin/login.php');

$reviewId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$redirect = 'admin/editjoke.php';

if ($reviewId !== false && $reviewId !== null) {
    $redirect .= '?id=' . (int) $reviewId;
}

header('location: ' . $redirect);
exit();
?>
