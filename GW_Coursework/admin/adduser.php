<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $title = 'Add User';
    $heading = 'Add User';
    $submitLabel = 'Add User';
    $errors = [];
    $reviewer = null;
    $formData = normaliseReviewerData($_POST);

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $errors = validateReviewerData($pdo, $formData, null, true);

        if (!$errors) {
            insertReviewer($pdo, $formData['name'], $formData['email'], $formData['password']);

            header('location: users.php?added=1');
            exit();
        }
    }

    ob_start();
    include '../template/user_form.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the add user page is unavailable right now.';
}

include '../template/admin_layout.html.php';
?>
