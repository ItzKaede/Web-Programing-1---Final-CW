<?php
include 'Include/auth.php';
requireAnyLogin('index.php');

try {
    include 'Include/DatabaseConnection.php';
    include 'Include/databasefunction.php';

    $reviewId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($reviewId === false) {
        throw new InvalidArgumentException('Missing review id.');
    }

    $review = getReviewDetails($pdo, $reviewId);
    if (!$review) {
        throw new RuntimeException('Review not found.');
    }

    $fromContext = strtolower(trim((string) ($_GET['from'] ?? 'movies')));
    $filmId = (int) ($review['filmid'] ?? 0);
    $backOptions = [
        'admin' => ['path' => 'admin/jokes.php', 'label' => 'Back to admin reviews'],
        'home' => ['path' => 'home.php', 'label' => 'Back to home'],
        'movies' => ['path' => 'movies.php', 'label' => 'Back to movies'],
        'movie' => ['path' => $filmId > 0 ? 'movie.php?id=' . $filmId : 'movies.php', 'label' => 'Back to movie page'],
    ];
    $activeBack = $backOptions[$fromContext] ?? $backOptions['movies'];

    $title = 'Review Details';
    $backPath = $activeBack['path'];
    $backLabel = $activeBack['label'];
    $activeNav = ($fromContext === 'home') ? 'home' : (($fromContext === 'movies' || $fromContext === 'movie') ? 'movies' : '');

    ob_start();
    include 'template/review_detail.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the review details are unavailable right now.';
}

include 'template/layout.html.php';
?>
