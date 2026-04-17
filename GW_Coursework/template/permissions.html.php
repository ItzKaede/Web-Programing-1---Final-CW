<section class="action-bar">
    <h2>Assign Permission to a User</h2>
</section>

<section class="form-panel">
    <p class="notice">
        Default user permissions are assigned automatically:
        <strong>add_review</strong>,
        <strong>edit_review</strong>,
        <strong>delete_review</strong>,
        <strong>add_image</strong>,
        and
        <strong>rate_review</strong>.
    </p>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <p class="success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (empty($reviewers)): ?>
        <p>No users were found in the reviewer table yet. Add a reviewer first, then you can assign permissions here.</p>
    <?php else: ?>
        <form class="stack-form" action="" method="post">
            <label for="reviewerid">User:</label>
            <select name="reviewerid" id="reviewerid" required>
                <option value="">-- Choose user --</option>
                <?php foreach ($reviewers as $reviewer): ?>
                    <option value="<?= (int) $reviewer['id'] ?>" <?= ((string) $selectedReviewerId === (string) $reviewer['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($reviewer['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="permissioncode">Permission:</label>
            <input
                type="text"
                name="permissioncode"
                id="permissioncode"
                value="<?= htmlspecialchars($permissionCode, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Example: manage_permissions"
                pattern="[A-Za-z0-9_]+"
                required
            >

            <label for="description">Description:</label>
            <input
                type="text"
                name="description"
                id="description"
                value="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Optional description for this permission"
            >

            <input type="submit" value="Save Permission">
        </form>
    <?php endif; ?>
</section>

<section class="detail-card compact-card">
    <h2>Current User Permissions</h2>

    <?php if (empty($reviewerPermissions)): ?>
        <p>No users are available to show yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Permissions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reviewerPermissions as $reviewer): ?>
                    <tr>
                        <td><?= htmlspecialchars($reviewer['name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($reviewer['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($reviewer['permissions'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<section class="detail-card compact-card">
    <h2>Available Permissions</h2>

    <?php if (empty($permissions)): ?>
        <p>No permissions exist yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Permission</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($permissions as $permission): ?>
                    <tr>
                        <td><?= htmlspecialchars($permission['permissioncode'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($permission['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<!-- NOTE: Permission management uses reviewer records as the app's users. -->
