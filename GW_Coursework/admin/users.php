<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $message = null;

    if (isset($_GET['added'])) {
        $message = 'User added successfully.';
    } elseif (isset($_GET['updated'])) {
        $message = 'User updated successfully.';
    } elseif (isset($_GET['deleted'])) {
        $message = 'User deleted successfully.';
    }

    $reviewers = listReviewerDirectory($pdo);
    $title = 'Manage Users';

    ob_start();
    include '../template/users.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the user management page is unavailable right now.';
}

include '../template/admin_layout.html.php';
?>
