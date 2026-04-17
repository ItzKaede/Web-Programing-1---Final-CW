<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $messages = listAdminMessages($pdo);
    $title = 'Admin Messages';

    ob_start();
    include '../template/messages.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the admin messages page is unavailable right now.';
}

include '../template/admin_layout.html.php';
?>
