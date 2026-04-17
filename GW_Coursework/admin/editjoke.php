<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $title = 'Edit Film Review';
    $errors = [];
    $imageBasePath = '../images/';
    $adminReviewer = getOrCreateReviewerForAdmin($pdo, currentAdminUser());
    $adminReviewerId = (int) ($adminReviewer['id'] ?? 0);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $reviewId = filter_var($_POST['reviewid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($reviewId === false) {
            throw new InvalidArgumentException('Missing review id.');
        }

        $review = getReview($pdo, $reviewId);
        if (!$review) {
            throw new Exception('Review not found.');
        }

        if ((int) $review['reviewerid'] !== $adminReviewerId) {
            throw new RuntimeException('You can only edit your own reviews.');
        }

        $formData = normaliseEditReviewData($_POST);
        $errors = validateEditReviewData($formData);

        if (!$errors) {
            updateReview($pdo, $reviewId, $formData['reviewtext'], $formData['rating']);

            header('location: jokes.php');
            exit();
        }
    } else {
        $reviewId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($reviewId === false) {
            throw new InvalidArgumentException('Missing review id.');
        }

        $review = getReview($pdo, $reviewId);
        if (!$review) {
            throw new Exception('Review not found.');
        }

        if ((int) $review['reviewerid'] !== $adminReviewerId) {
            throw new RuntimeException('You can only edit your own reviews.');
        }

        $formData = normaliseEditReviewData($review);
    }

    ob_start();
    include '../template/editjoke.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the edit review page is unavailable right now.';
}

include '../template/admin_layout.html.php';

// NOTE: Admin edit flow updates review text and rating.
?>
