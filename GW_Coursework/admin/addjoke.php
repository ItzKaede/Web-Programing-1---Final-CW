<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $title = 'Add a Film Review';
    $errors = [];
    $adminUser = currentAdminUser();
    $adminReviewer = getOrCreateReviewerForAdmin($pdo, $adminUser);
    $formData = normaliseCreateReviewData($_POST);
    $formData['reviewerid'] = (string) $adminReviewer['id'];
    $reviewers = [$adminReviewer];
    $allowReviewerSelection = false;
    $films = listFilms($pdo);
    $setupHelpMessage = 'Add at least one film before creating a review.';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formData['reviewerid'] = (string) $adminReviewer['id'];
        $errors = validateCreateReviewData($pdo, $formData);

        if (!$errors) {
            try {
                $imageFileName = uploadReviewImage($_FILES['image'] ?? [], __DIR__ . '/../images');

                insertReview(
                    $pdo,
                    $formData['reviewtext'],
                    $formData['rating'],
                    $imageFileName,
                    $formData['reviewerid'],
                    $formData['filmid'],
                    true
                );

                header('location: jokes.php');
                exit();
            } catch (RuntimeException $e) {
                $errors[] = $e->getMessage();
            } catch (Throwable $e) {
                logException($e);
                $errors[] = 'Unable to save the review right now.';
            }
        }
    }

    ob_start();
    include '../template/addjoke.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the add review page is unavailable right now.';
}

include '../template/admin_layout.html.php';

// NOTE: Admin add form handler writes uploads to the shared images folder.
?>
