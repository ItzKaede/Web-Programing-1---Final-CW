<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $reviewId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($reviewId === false) {
        throw new InvalidArgumentException('Missing review id.');
    }

    $adminUser = currentAdminUser();
    $adminReviewer = getOrCreateReviewerForAdmin($pdo, $adminUser);
    $adminReviewerId = (int) ($adminReviewer['id'] ?? 0);
    $review = getReview($pdo, $reviewId);

    if (!$review) {
        throw new InvalidArgumentException('Review not found.');
    }

    $isOwnReview = (int) $review['reviewerid'] === $adminReviewerId;
    $deleteReason = trim((string) ($_POST['deletereason'] ?? ''));

    if (!$isOwnReview) {
        if ($deleteReason === '') {
            throw new InvalidArgumentException('A delete reason is required when removing a public user review.');
        }

        insertModerationNotice(
            $pdo,
            (int) $review['reviewerid'],
            (int) $review['filmid'],
            $deleteReason,
            $adminUser['email'] ?? 'admin@coursework.local'
        );
    }

    deleteReviewAndImage($pdo, $reviewId, __DIR__ . '/../images');

    header('location: jokes.php');
    exit();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Unable to delete the review right now.';
}

include '../template/admin_layout.html.php';

// NOTE: Admin delete action removes a film review.
?>
