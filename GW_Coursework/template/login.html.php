<section class="form-panel login-panel">
    <div class="panel-header">
        <p class="eyebrow">Admin Access</p>
        <h2>Admin login</h2>
        <p class="section-copy">Use your administrator credentials to manage movies, reviews, users, and requests.</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="errors">
            <ul>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <p class="success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p class="notice">
        Seeded admin account:
        <strong>admin@coursework.local</strong>
        /
        <strong>Admin123!</strong>
    </p>

    <form class="stack-form" action="" method="post">
        <label for="email">Admin Email:</label>
        <input
            type="email"
            name="email"
            id="email"
            value="<?= htmlspecialchars($formData['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <input type="submit" value="Login">
    </form>
</section>
