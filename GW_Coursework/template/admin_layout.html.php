<?php
include_once __DIR__ . '/../Include/auth.php';
startAdminSession();
$adminUser = currentAdminUser();
$isAdminAuthenticated = !empty($adminUser);
$cssVersion = (string) (@filemtime(__DIR__ . '/../jokes.css') ?: time());
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Admin - Film Review Hub', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../jokes.css?v=<?= htmlspecialchars($cssVersion, ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="site-shell admin-shell">
    <header class="site-header">
        <div class="shell-width">
            <a class="brand-mark" href="jokes.php">Admin Panel</a>
            <p class="brand-copy">Manage reviews, users, films, permissions, and messages.</p>
        </div>
    </header>

    <nav class="site-nav">
        <div class="shell-width nav-frame">
            <ul class="nav-main">
                <?php if ($isAdminAuthenticated): ?>
                    <li><a href="jokes.php">Reviews</a></li>
                    <li><a href="addjoke.php">Add Review</a></li>
                    <li><a href="users.php">Users</a></li>
                    <li><a href="films.php">Films</a></li>
                    <li><a href="permissions.php">Permissions</a></li>
                    <li><a href="messages.php">Messages</a></li>
                    <li><a href="../profile.php">Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Admin Login</a></li>
                <?php endif; ?>
                <li><a href="../index.php">Public Home</a></li>
            </ul>
        </div>
    </nav>

    <main class="content-shell">
        <div class="shell-width">
            <?php if ($isAdminAuthenticated): ?>
                <p class="session-status">
                    Signed in as
                    <strong><?= htmlspecialchars($adminUser['displayname'], ENT_QUOTES, 'UTF-8') ?></strong>
                    (<?= htmlspecialchars($adminUser['email'], ENT_QUOTES, 'UTF-8') ?>)
                </p>
            <?php endif; ?>
            <?= $output ?? '' ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="shell-width footer-frame">
            <p>&copy; 2026 Film Review Coursework</p>
        </div>
    </footer>
</body>
</html>
