<?php $adminUser = currentAdminUser(); ?>
<?php $adminEmail = strtolower(trim((string) ($adminUser['email'] ?? ''))); ?>

<section class="section-intro">
    <p class="eyebrow">Admin Reviews</p>
    <h2 class="section-title">Moderate public reviews and manage your own reviews.</h2>
    <p class="section-copy"><?= (int) $totalJokes ?> review<?= ((int) $totalJokes === 1) ? '' : 's' ?> total.</p>
</section>

<?php if (empty($reviews)): ?>
    <section class="detail-card compact-card">
        <p>No reviews have been added yet.</p>
    </section>
<?php else: ?>
    <?php foreach ($reviews as $review): ?>
        <?php
        $isOwnReview = strtolower(trim((string) ($review['reviewer_email'] ?? ''))) === $adminEmail;
        $fallbackLetter = strtoupper(substr(trim((string) $review['filmname']), 0, 1));
        ?>
        <article class="detail-card compact-card">
            <div class="inline-actions">
                <h3><?= htmlspecialchars($review['filmname'], ENT_QUOTES, 'UTF-8') ?></h3>
                <span class="meta-chip"><?= $isOwnReview ? 'Your review' : 'Public user review' ?></span>
            </div>

            <p class="muted">
                By <?= htmlspecialchars($review['reviewer_name'], ENT_QUOTES, 'UTF-8') ?>
                • Rating <?= (int) $review['rating'] ?>/5
                • <?= htmlspecialchars($review['reviewdate'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <?php if (!empty($review['image'])): ?>
                <div class="review-poster">
                    <img src="../images/<?= htmlspecialchars($review['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Review image" width="120" height="180">
                </div>
            <?php else: ?>
                <div class="review-poster">
                    <div class="review-fallback"><?= htmlspecialchars($fallbackLetter !== '' ? $fallbackLetter : 'F', ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            <?php endif; ?>

            <p><?= nl2br(htmlspecialchars($review['reviewtext'], ENT_QUOTES, 'UTF-8')) ?></p>

            <div class="inline-actions">
                <a class="button-link button-secondary" href="../review.php?id=<?= (int) $review['id'] ?>&amp;from=admin">View</a>

                <?php if ($isOwnReview): ?>
                    <a class="button-link button-secondary" href="editjoke.php?id=<?= (int) $review['id'] ?>">Edit</a>
                    <form class="inline-form" action="deletejoke.php" method="post" onsubmit="return confirm('Delete your review?');">
                        <input type="hidden" name="id" value="<?= (int) $review['id'] ?>">
                        <input type="submit" value="Delete">
                    </form>
                <?php else: ?>
                    <form class="stack-form" action="deletejoke.php" method="post" onsubmit="return confirm('Delete this public review and send the reason to the user?');">
                        <input type="hidden" name="id" value="<?= (int) $review['id'] ?>">
                        <label for="deletereason_<?= (int) $review['id'] ?>">Delete reason (required):</label>
                        <textarea name="deletereason" id="deletereason_<?= (int) $review['id'] ?>" rows="3" required></textarea>
                        <input type="submit" value="Delete + Send Reason">
                    </form>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
