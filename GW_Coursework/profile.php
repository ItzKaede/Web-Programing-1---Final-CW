<?php
include 'Include/auth.php';
requireAnyLogin('index.php');

try {
    include 'Include/DatabaseConnection.php';
    include 'Include/databasefunction.php';

    $adminUser = currentAdminUser();
    $publicUser = currentPublicUser();
    $isAdmin = !empty($adminUser);

    if ($isAdmin) {
        $title = 'Profile - Admin';
        $activeNav = 'profile';
        $profileName = $adminUser['displayname'];
        $profileEmail = $adminUser['email'];
        $profileRole = 'Administrator';
        $profileStats = [
            ['label' => 'Admin reviews', 'value' => countReviewsForReviewer($pdo, (int) getOrCreateReviewerForAdmin($pdo, $adminUser)['id'])],
            ['label' => 'Movies', 'value' => countFilms($pdo, 'movie')],
        ];
    } else {
        $title = 'Profile';
        $activeNav = 'profile';
        $profileName = $publicUser['name'];
        $profileEmail = $publicUser['email'];
        $profileRole = 'Public User';
        $profileStats = [
            ['label' => 'My reviews', 'value' => countReviewsForReviewer($pdo, (int) $publicUser['id'])],
            ['label' => 'Movies', 'value' => countFilms($pdo, 'movie')],
        ];
    }

    ob_start();
    include 'template/profile.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the profile page is unavailable right now.';
}

include 'template/layout.html.php';
?>
