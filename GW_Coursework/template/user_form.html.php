<section class="form-panel">
    <div class="panel-header">
        <p class="eyebrow">User Management</p>
        <h2><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h2>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <p class="notice">Users need an email and password to access the public review pages.</p>

    <form class="stack-form" action="" method="post">
        <?php if (!empty($reviewer) && !empty($reviewer['id'])): ?>
            <input type="hidden" name="reviewerid" value="<?= (int) $reviewer['id'] ?>">
        <?php endif; ?>

        <label for="name">User Name:</label>
        <input
            type="text"
            name="name"
            id="name"
            maxlength="255"
            value="<?= htmlspecialchars($formData['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label for="email">User Email:</label>
        <input
            type="email"
            name="email"
            id="email"
            maxlength="255"
            value="<?= htmlspecialchars($formData['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label for="password">Password<?= !empty($reviewer) ? ' (leave blank to keep current password)' : '' ?>:</label>
        <input
            type="password"
            name="password"
            id="password"
            minlength="6"
            maxlength="255"
            <?= empty($reviewer) ? 'required' : '' ?>
        >

        <label for="confirm_password">Confirm Password:</label>
        <input
            type="password"
            name="confirm_password"
            id="confirm_password"
            minlength="6"
            maxlength="255"
            <?= empty($reviewer) ? 'required' : '' ?>
        >

        <input type="submit" value="<?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?>">
    </form>

    <p><a href="users.php">Back to users</a></p>
</section>
