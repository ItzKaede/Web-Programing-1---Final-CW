<?php
function startAppSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('gw_coursework_app');
        session_start();
    }
}

function startAdminSession() {
    startAppSession();
}

function isAdminLoggedIn() {
    startAppSession();

    return !empty($_SESSION['admin_user']);
}

function currentAdminUser() {
    startAppSession();

    return $_SESSION['admin_user'] ?? null;
}

function isPublicUserLoggedIn() {
    startAppSession();

    return !empty($_SESSION['public_user']);
}

function currentPublicUser() {
    startAppSession();

    return $_SESSION['public_user'] ?? null;
}

function isAnyUserLoggedIn() {
    return isAdminLoggedIn() || isPublicUserLoggedIn();
}

function loginAdmin($pdo, $email, $password) {
    startAppSession();

    $email = filter_var(trim((string) $email), FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || trim((string) $password) === '') {
        return false;
    }

    $statement = $pdo->prepare(
        'SELECT id, email, displayname, passwordhash
         FROM adminuser
         WHERE email = :email'
    );
    $statement->execute([':email' => $email]);
    $adminUser = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$adminUser || !password_verify($password, $adminUser['passwordhash'])) {
        return false;
    }

    session_regenerate_id(true);
    unset($_SESSION['public_user']);
    $_SESSION['admin_user'] = [
        'id' => (int) $adminUser['id'],
        'email' => $adminUser['email'],
        'displayname' => $adminUser['displayname'],
    ];

    return true;
}

function loginPublicUser($pdo, $email, $password) {
    startAppSession();

    $email = filter_var(trim((string) $email), FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || trim((string) $password) === '') {
        return false;
    }

    $adminAccount = $pdo->prepare(
        'SELECT id
         FROM adminuser
         WHERE email = :email'
    );
    $adminAccount->execute([':email' => $email]);

    if ($adminAccount->fetch(PDO::FETCH_ASSOC)) {
        return false;
    }

    $statement = $pdo->prepare(
        'SELECT id, name, email, passwordhash
         FROM reviewer
         WHERE email = :email'
    );
    $statement->execute([':email' => $email]);
    $publicUser = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$publicUser || empty($publicUser['passwordhash']) || !password_verify($password, $publicUser['passwordhash'])) {
        return false;
    }

    session_regenerate_id(true);
    unset($_SESSION['admin_user']);
    $_SESSION['public_user'] = [
        'id' => (int) $publicUser['id'],
        'name' => $publicUser['name'],
        'email' => $publicUser['email'],
    ];

    return true;
}

function loginByEmailRole($pdo, $email, $password) {
    if (loginAdmin($pdo, $email, $password)) {
        return 'admin';
    }

    if (loginPublicUser($pdo, $email, $password)) {
        return 'public';
    }

    return null;
}

function requireAdminLogin($loginPath = 'login.php') {
    startAppSession();

    if (empty($_SESSION['admin_user'])) {
        header('location: ' . $loginPath);
        exit();
    }
}

function requirePublicLogin($loginPath = 'index.php') {
    startAppSession();

    if (empty($_SESSION['public_user'])) {
        header('location: ' . $loginPath);
        exit();
    }
}

function requireAnyLogin($loginPath = 'index.php') {
    startAppSession();

    if (empty($_SESSION['admin_user']) && empty($_SESSION['public_user'])) {
        header('location: ' . $loginPath);
        exit();
    }
}

function logoutCurrentUser() {
    startAppSession();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parameters = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 3600,
            $parameters['path'],
            $parameters['domain'],
            $parameters['secure'],
            $parameters['httponly']
        );
    }

    session_destroy();
}

function logoutAdmin() {
    logoutCurrentUser();
}
