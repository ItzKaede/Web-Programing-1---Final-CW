<?php
include 'Include/auth.php';
requirePublicLogin('index.php');

try {
    include 'Include/DatabaseConnection.php';
    include 'Include/databasefunction.php';

    $title = 'Movies - Film Review Coursework';
    $activeNav = 'movies';
    $films = array_values(array_filter(listFilmsWithPosters($pdo), static function ($film) {
        return normaliseFilmType($film['filmtype'] ?? null) === 'movie';
    }));

    ob_start();
    include 'template/movies.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the movie list is unavailable right now.';
}

include 'template/layout.html.php';
?>
