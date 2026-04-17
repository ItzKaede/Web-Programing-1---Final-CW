<?php
include '../Include/auth.php';
requireAdminLogin();

try {
    include '../Include/DatabaseConnection.php';
    include '../Include/databasefunction.php';

    $selectedReviewerId = '';
    $permissionCode = '';
    $description = '';
    $message = null;
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $selectedReviewerId = $_POST['reviewerid'] ?? '';
        $permissionCode = strtolower(trim($_POST['permissioncode'] ?? ''));
        $description = trim($_POST['description'] ?? '');

        try {
            assignPermissionToReviewer($pdo, $selectedReviewerId, $permissionCode, $description);

            $message = 'Permission saved for the selected user.';
            $selectedReviewerId = '';
            $permissionCode = '';
            $description = '';
        } catch (InvalidArgumentException $e) {
            $errors[] = $e->getMessage();
        } catch (Throwable $e) {
            logException($e);
            $errors[] = 'Unable to save the permission right now.';
        }
    }

    $reviewers = listReviewers($pdo);
    $permissions = listPermissions($pdo);
    $reviewerPermissions = listReviewerPermissions($pdo);
    $title = 'Manage User Permissions';

    ob_start();
    include '../template/permissions.html.php';
    $output = ob_get_clean();
} catch (Throwable $e) {
    logException($e);
    $title = 'An error has occurred';
    $output = 'Sorry, the permissions page is unavailable right now.';
}

include '../template/admin_layout.html.php';

// NOTE: Admin permission page lets staff assign existing or new permissions to reviewers.
?>
