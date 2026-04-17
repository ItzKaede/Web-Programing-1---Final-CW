<?php
include 'Include/auth.php';
requirePublicLogin('index.php');

try {
    include 'Include/DatabaseConnection.php';
    include 'Include/databasefunction.php';

    $publicUser = currentPublicUser();
    $publicReviewerId = (int) ($publicUser['id'] ?? 0);

    $filmId = filter_var($_GET['id'] ?? $_POST['filmid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($filmId === false) {
        throw new InvalidArgumentException('Missing movie id.');
    }

    $film = getFilmCatalogueEntry($pdo, $filmId);
    if (!$film) {
        throw new RuntimeException('Movie not found.');
    }

    $errors = [];
    $successMessage = null;
    $action = trim((string) ($_POST['action'] ?? ''));
    $addFormData = [
        'reviewtext' => trim((string) ($_POST['reviewtext'] ?? '')),
        'rating' => trim((string) ($_POST['rating'] ?? '')),
    ];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        if ($action === 'add_review') {
            $createPayload = [
                'reviewtext' => $addFormData['reviewtext'],
                'rating' => $addFormData['rating'],
                'reviewerid' => $publicReviewerId,
                'filmid' => $filmId,
            ];

            $errors = validateCreateReviewData($pdo, $createPayload);

            if (!$errors) {
                try {
                    $imageFileName = uploadReviewImage($_FILES['image'] ?? [], __DIR__ . '/images');
                    insertReview(
                        $pdo,
                        $addFormData['reviewtext'],
                        $addFormData['rating'],
                        $imageFileName,
                        $publicReviewerId,
                        $filmId,
                        false
                    );

                    header('location: movie.php?id=' . $filmId . '&saved=1');
                    exit();
                } catch (RuntimeException $e) {
                    $errors[] = $e->getMessage();
                }
            }
        } elseif ($action === 'edit_review') {
            $reviewId = filter_var($_POST['reviewid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $editPayload = normaliseEditReviewData($_POST);
            $review = $reviewId ? getReview($pdo, $reviewId) : null;

            if (!$review || (int) $review['reviewerid'] !== $publicReviewerId || (int) $review['filmid'] !== (int) $filmId) {
                $errors[] = 'You can only edit your own review.';
            } else {
                $errors = array_merge($errors, validateEditReviewData($editPayload));

                if (!$errors) {
                    updateReview($pdo, $reviewId, $editPayload['reviewtext'], $editPayload['rating']);
                    header('location: movie.php?id=' . $filmId . '&updated=1');
                    exit();
                }
            }
        } elseif ($action === 'delete_review') {
            $reviewId = filter_var($_POST['reviewid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $review = $reviewId ? getReview($pdo, $reviewId) : null;

            if (!$review || (int) $review['reviewerid'] !== $publicReviewerId || (int) $review['filmid'] !== (int) $filmId) {
                $errors[] = 'You can only delete your own review.';
            } else {
                deleteReviewAndImage($pdo, $reviewId, __DIR__ . '/images');
                header('location: movie.php?id=' . $filmId . '&deleted=1');
                exit();
            }
        }
    }

    if (isset($_GET['saved'])) {
        $successMessage = 'Your review has been added.';
    } elseif (isset($_GET['updated'])) {
        $successMessage = 'Your review has been updated.';
    } elseif (isset($_GET['deleted'])) {
        $successMessage = 'Your review has been deleted.';
    }

    $movieReviews = listReviewsForFilm($pdo, $filmId);
    $title = 'Movie Reviews - ' . $film['filmname'];
    $activeNav = 'movies';

    ob_start();
    include 'template/movie_detail.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, this movie page is unavailable right now.';
}

include 'template/layout.html.php';
?>
