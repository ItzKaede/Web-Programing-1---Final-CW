<?php
include_once __DIR__ . '/../Include/auth.php';
startAppSession();
$activeNav = trim((string) ($activeNav ?? ''));
$publicUser = currentPublicUser();
$adminUser = currentAdminUser();
$cssVersion = (string) (@filemtime(__DIR__ . '/../jokes.css') ?: time());
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Film Review Hub', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="jokes.css?v=<?= htmlspecialchars($cssVersion, ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="site-shell public-shell">
    <header class="site-header">
        <div class="shell-width">
            <a class="brand-mark" href="<?= !empty($publicUser) ? 'home.php' : 'index.php' ?>">Film Review Coursework</a>
            <p class="brand-copy">Coursework portal for movies, reviews, and admin requests.</p>
        </div>
    </header>

    <nav class="site-nav">
        <div class="shell-width nav-frame">
            <ul class="nav-main">
                <?php if (!empty($publicUser)): ?>
                    <li><a class="<?= $activeNav === 'home' ? 'is-active' : '' ?>" href="home.php">Home</a></li>
                    <li><a class="<?= $activeNav === 'movies' ? 'is-active' : '' ?>" href="movies.php">Movies</a></li>
                    <li><a class="<?= $activeNav === 'requests' ? 'is-active' : '' ?>" href="contactadmin.php">Requests</a></li>
                    <li><a class="<?= $activeNav === 'profile' ? 'is-active' : '' ?>" href="profile.php">Profile</a></li>
                <?php elseif (!empty($adminUser)): ?>
                    <li><a href="admin/jokes.php">Admin Dashboard</a></li>
                    <li><a class="<?= $activeNav === 'profile' ? 'is-active' : '' ?>" href="profile.php">Profile</a></li>
                <?php else: ?>
                    <li><a class="is-active" href="index.php">Login</a></li>
                <?php endif; ?>
            </ul>

            <ul class="nav-main nav-secondary">
                <?php if (!empty($publicUser) || !empty($adminUser)): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php endif; ?>
                <?php if (empty($publicUser) && empty($adminUser)): ?>
                    <li><a href="admin/login.php">Admin Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="content-shell">
        <div class="shell-width">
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
