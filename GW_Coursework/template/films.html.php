<div class="action-bar">
    <h2>Manage Films</h2>
    <a class="button-link" href="addfilm.php">Add Film</a>
</div>

<p class="notice">Deleting a film will also delete any reviews linked to that film.</p>

<?php if (!empty($message)): ?>
    <p class="success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<?php if (empty($films)): ?>
    <section class="detail-card compact-card">
        <p>No films have been added yet.</p>
        <p><a href="addfilm.php">Add the first film</a></p>
    </section>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Film</th>
                <th>Type</th>
                <th>Runtime</th>
                <th>Reviews</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($films as $film): ?>
                <tr>
                    <td><?= htmlspecialchars($film['filmname'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(filmTypeLabel($film['filmtype'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(trim((string) ($film['runtime'] ?? '')) !== '' ? $film['runtime'] : 'TBA', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $film['review_count'] ?></td>
                    <td class="actions-cell">
                        <div class="inline-actions">
                            <a href="editfilm.php?id=<?= (int) $film['id'] ?>">Edit</a>
                            <form class="inline-form" action="deletefilm.php" method="post" onsubmit="return confirm('Delete this film and any linked reviews?');">
                                <input type="hidden" name="id" value="<?= (int) $film['id'] ?>">
                                <input type="submit" value="Delete">
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
