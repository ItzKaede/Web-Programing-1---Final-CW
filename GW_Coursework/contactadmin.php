<?php
include 'Include/auth.php';
requirePublicLogin('index.php');

try {
    include 'Include/DatabaseConnection.php';
    include 'Include/databasefunction.php';

    $publicUser = currentPublicUser();
    $title = 'Requests - Contact Admin';
    $activeNav = 'requests';
    $successMessage = isset($_GET['sent']) ? 'Your message has been sent to the admin.' : null;
    $errors = [];
    $formData = normaliseAdminMessageData($_POST);
    $formData['sendername'] = $publicUser['name'] ?? $formData['sendername'];
    $formData['senderemail'] = $publicUser['email'] ?? $formData['senderemail'];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $errors = validateAdminMessageData($formData);

        if (!$errors) {
            try {
                insertAdminMessage(
                    $pdo,
                    $formData['sendername'],
                    $formData['senderemail'],
                    $formData['subject'],
                    $formData['messagebody']
                );

                header('location: contactadmin.php?sent=1');
                exit();
            } catch (Throwable $e) {
                logException($e);
                $errors[] = 'Unable to send your message right now.';
            }
        }
    }

    ob_start();
    include 'template/contactadmin.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the admin message page is unavailable right now.';
}

include 'template/layout.html.php';
?>
