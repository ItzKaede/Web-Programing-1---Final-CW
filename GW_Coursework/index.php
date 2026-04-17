<?php
include 'Include/auth.php';
startAppSession();

if (isAdminLoggedIn()) {
    header('location: admin/jokes.php');
    exit();
}

if (isPublicUserLoggedIn()) {
    header('location: home.php');
    exit();
}

try {
    include 'Include/DatabaseConnection.php';
    include 'Include/databasefunction.php';

    $title = 'Login - Film Review Coursework';
    $activeNav = '';
    $error = null;
    $message = isset($_GET['loggedout']) ? 'You have been logged out.' : null;
    $formData = [
        'email' => trim((string) ($_POST['email'] ?? '')),
    ];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $password = (string) ($_POST['password'] ?? '');
        $role = loginByEmailRole($pdo, $formData['email'], $password);

        if ($role === 'admin') {
            header('location: admin/jokes.php');
            exit();
        }

        if ($role === 'public') {
            header('location: home.php');
            exit();
        }

        $error = 'Invalid email or password.';
    }

    ob_start();
    include 'template/index_login.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the login page is unavailable right now.';
}

include 'template/layout.html.php';
?>
