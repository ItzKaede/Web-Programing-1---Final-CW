<div class="action-bar">
    <h2>Manage Users</h2>
    <a class="button-link" href="adduser.php">Add User</a>
</div>

<p class="notice">Deleting a user will also delete any reviews linked to that user.</p>

<?php if (!empty($message)): ?>
    <p class="success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<?php if (empty($reviewers)): ?>
    <section class="detail-card compact-card">
        <p>No users have been added yet.</p>
        <p><a href="adduser.php">Add the first user</a></p>
    </section>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Reviews</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reviewers as $reviewer): ?>
                <tr>
                    <td><?= htmlspecialchars($reviewer['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($reviewer['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $reviewer['review_count'] ?></td>
                    <td class="actions-cell">
                        <div class="inline-actions">
                            <a href="edituser.php?id=<?= (int) $reviewer['id'] ?>">Edit</a>
                            <form class="inline-form" action="deleteuser.php" method="post" onsubmit="return confirm('Delete this user and any linked reviews?');">
                                <input type="hidden" name="id" value="<?= (int) $reviewer['id'] ?>">
                                <input type="submit" value="Delete">
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
