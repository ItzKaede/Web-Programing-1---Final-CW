<?php
include 'Include/auth.php';
requirePublicLogin('index.php');

try {
    include 'Include/DatabaseConnection.php';
    include 'Include/databasefunction.php';

    $publicUser = currentPublicUser();
    $title = 'Home - Film Review Coursework';
    $activeNav = 'home';

    $filmCount = countFilms($pdo, 'movie');
    $reviewCount = (int) totalJokes($pdo);
    $myReviewCount = countReviewsForReviewer($pdo, (int) $publicUser['id']);
    $films = array_values(array_filter(listFilmsWithPosters($pdo), static function ($film) {
        return normaliseFilmType($film['filmtype'] ?? null) === 'movie';
    }));
    $recentFilms = array_slice($films, 0, 8);
    $moderationNotices = listModerationNoticesForReviewer($pdo, (int) $publicUser['id']);

    ob_start();
    include 'template/home_dashboard.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the homepage is unavailable right now.';
}

include 'template/layout.html.php';
?>
