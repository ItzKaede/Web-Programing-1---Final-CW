<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $filmId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($filmId === false) {
        throw new InvalidArgumentException('Missing film id.');
    }

    deleteFilmAndReviews($pdo, $filmId, __DIR__ . '/../images');

    header('location: films.php?deleted=1');
    exit();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Unable to delete the film right now.';
}

include '../template/admin_layout.html.php';
?>
