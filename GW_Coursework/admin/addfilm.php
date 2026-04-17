<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $title = 'Add Film';
    $heading = 'Add Film';
    $submitLabel = 'Add Film';
    $errors = [];
    $film = null;
    $formData = normaliseFilmData($_POST);

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $errors = validateFilmData($pdo, $formData);

        if (!$errors) {
            insertFilm($pdo, $formData);

            header('location: films.php?added=1');
            exit();
        }
    }

    ob_start();
    include '../template/film_form.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the add film page is unavailable right now.';
}

include '../template/admin_layout.html.php';
?>
