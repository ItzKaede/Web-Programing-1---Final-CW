<?php
include '../Include/auth.php';
startAdminSession();

if (isAdminLoggedIn()) {
    header('location: jokes.php');
    exit();
}

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $title = 'Admin Login';
    $error = null;
    $message = isset($_GET['loggedout']) ? 'You have been logged out.' : null;
    $formData = [
        'email' => trim((string) ($_POST['email'] ?? '')),
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';

        if (loginAdmin($pdo, $formData['email'], $password)) {
            header('location: jokes.php');
            exit();
        }

        $error = 'Invalid email or password.';
    }

    ob_start();
    include '../template/login.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the login page is unavailable right now.';
}

include '../template/admin_layout.html.php';
?>
