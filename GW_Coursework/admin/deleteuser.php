<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $reviewerId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($reviewerId === false) {
        throw new InvalidArgumentException('Missing user id.');
    }

    deleteReviewerAndReviews($pdo, $reviewerId, __DIR__ . '/../images');

    header('location: users.php?deleted=1');
    exit();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Unable to delete the user right now.';
}

include '../template/admin_layout.html.php';
?>
