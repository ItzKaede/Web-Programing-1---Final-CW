<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $reviews     = listReviews($pdo);
    $totalJokes  = totalJokes($pdo); // total reviews
    $title       = 'Admin - Film Reviews';

    ob_start();
    include '../template/jokes.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the admin review list is unavailable right now.';
}

include '../template/admin_layout.html.php';
?>

<!-- NOTE: Admin list uses edit/delete controls. -->
