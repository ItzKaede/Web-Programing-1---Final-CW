<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $message = null;

    if (isset($_GET['added'])) {
        $message = 'Film added successfully.';
    } elseif (isset($_GET['updated'])) {
        $message = 'Film updated successfully.';
    } elseif (isset($_GET['deleted'])) {
        $message = 'Film deleted successfully.';
    }

    $films = listFilmDirectory($pdo);
    $title = 'Manage Films';

    ob_start();
    include '../template/films.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the film management page is unavailable right now.';
}

include '../template/admin_layout.html.php';
?>
