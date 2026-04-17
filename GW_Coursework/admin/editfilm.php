<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $title = 'Edit Film';
    $heading = 'Edit Film';
    $submitLabel = 'Save Film';
    $errors = [];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $filmId = filter_var($_POST['filmid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($filmId === false) {
            throw new InvalidArgumentException('Missing film id.');
        }

        $film = getFilm($pdo, $filmId);

        if (!$film) {
            throw new Exception('Film not found.');
        }

        $formData = normaliseFilmData($_POST);
        $errors = validateFilmData($pdo, $formData, $filmId);

        if (!$errors) {
            updateFilm($pdo, $filmId, $formData);

            header('location: films.php?updated=1');
            exit();
        }
    } else {
        $filmId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($filmId === false) {
            throw new InvalidArgumentException('Missing film id.');
        }

        $film = getFilm($pdo, $filmId);

        if (!$film) {
            throw new Exception('Film not found.');
        }

        $formData = normaliseFilmData($film);
    }

    ob_start();
    include '../template/film_form.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the edit film page is unavailable right now.';
}

include '../template/admin_layout.html.php';
?>
