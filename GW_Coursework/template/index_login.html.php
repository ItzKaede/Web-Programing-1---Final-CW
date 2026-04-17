<section class="form-panel login-panel">
    <div class="panel-header">
        <p class="eyebrow">Coursework Access</p>
        <h2>Login</h2>
        <p class="section-copy">Sign in with your email and password. Admin and public users share the same login page.</p>
    </div>

    <?php if (!empty($message)): ?>
        <p class="success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="errors">
            <ul>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            </ul>
        </div>
    <?php endif; ?>

    <p class="notice">
        Default admin login:
        <strong>admin@coursework.local</strong>
        /
        <strong>Admin123!</strong>
    </p>

    <p class="notice">
        Public users are created in the admin Users section.
        Existing users without a password were seeded with <strong>User123!</strong>.
    </p>

    <form class="stack-form" action="" method="post">
        <label for="email">Email:</label>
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
