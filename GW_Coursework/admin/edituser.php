<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $title = 'Edit User';
    $heading = 'Edit User';
    $submitLabel = 'Save User';
    $errors = [];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $reviewerId = filter_var($_POST['reviewerid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($reviewerId === false) {
            throw new InvalidArgumentException('Missing user id.');
        }

        $reviewer = getReviewer($pdo, $reviewerId);

        if (!$reviewer) {
            throw new Exception('User not found.');
        }

        if (isAdminLinkedReviewer($pdo, $reviewerId)) {
            throw new InvalidArgumentException('The local admin user is managed separately and cannot be edited here.');
        }

        $formData = normaliseReviewerData($_POST);
        $errors = validateReviewerData($pdo, $formData, $reviewerId, false);

        if (!$errors) {
            updateReviewer($pdo, $reviewerId, $formData['name'], $formData['email'], $formData['password']);

            header('location: users.php?updated=1');
            exit();
        }
    } else {
        $reviewerId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($reviewerId === false) {
            throw new InvalidArgumentException('Missing user id.');
        }

        $reviewer = getReviewer($pdo, $reviewerId);

        if (!$reviewer) {
            throw new Exception('User not found.');
        }

        if (isAdminLinkedReviewer($pdo, $reviewerId)) {
            throw new InvalidArgumentException('The local admin user is managed separately and cannot be edited here.');
        }

        $formData = normaliseReviewerData($reviewer);
        $formData['password'] = '';
        $formData['confirm_password'] = '';
    }

    ob_start();
    include '../template/user_form.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the edit user page is unavailable right now.';
}

include '../template/admin_layout.html.php';
?>
