<section class="section-intro">
    <p class="eyebrow">Movie</p>
    <h2 class="section-title"><?= htmlspecialchars($film['filmname'], ENT_QUOTES, 'UTF-8') ?></h2>
    <p class="section-copy">
        <?= htmlspecialchars(trim((string) ($film['synopsis'] ?? '')) !== '' ? excerptText($film['synopsis'], 260) : 'No synopsis added yet.', ENT_QUOTES, 'UTF-8') ?>
    </p>
    <p class="section-copy"><a href="movies.php">Back to movies</a></p>
</section>

<?php if (!empty($successMessage)): ?>
    <p class="success"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="errors">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Reviews</p>
        <h3><?= count($movieReviews) ?> review<?= count($movieReviews) === 1 ? '' : 's' ?></h3>
    </div>

    <?php if (empty($movieReviews)): ?>
        <p>No reviews for this movie yet.</p>
    <?php else: ?>
        <?php foreach ($movieReviews as $review): ?>
            <article class="detail-card compact-card">
                <div class="inline-actions">
                    <p class="eyebrow">
                        <?= htmlspecialchars($review['reviewer_name'], ENT_QUOTES, 'UTF-8') ?>
                        <?php if ((int) ($review['is_admin_review'] ?? 0) === 1): ?>
                            <span class="meta-chip">Admin Review</span>
                        <?php endif; ?>
                    </p>
                </div>

                <p class="muted">Rating: <?= (int) $review['rating'] ?>/5 • <?= htmlspecialchars($review['reviewdate'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><?= nl2br(htmlspecialchars($review['reviewtext'], ENT_QUOTES, 'UTF-8')) ?></p>

                <?php if (!empty($review['image'])): ?>
                    <div class="review-poster">
                        <img src="images/<?= htmlspecialchars($review['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Review image" width="120" height="180">
                    </div>
                <?php endif; ?>

                <?php if ((int) $review['reviewerid'] === (int) $publicReviewerId): ?>
                    <details>
                        <summary>Edit your review</summary>
                        <form class="stack-form" action="movie.php" method="post">
                            <input type="hidden" name="action" value="edit_review">
                            <input type="hidden" name="filmid" value="<?= (int) $film['id'] ?>">
                            <input type="hidden" name="reviewid" value="<?= (int) $review['id'] ?>">

                            <label for="reviewtext_<?= (int) $review['id'] ?>">Review text:</label>
                            <textarea name="reviewtext" id="reviewtext_<?= (int) $review['id'] ?>" rows="4" required><?= htmlspecialchars($review['reviewtext'], ENT_QUOTES, 'UTF-8') ?></textarea>

                            <label for="rating_<?= (int) $review['id'] ?>">Rating:</label>
                            <select name="rating" id="rating_<?= (int) $review['id'] ?>" required>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?= $i ?>" <?= ((int) $review['rating'] === $i) ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>

                            <input type="submit" value="Save changes">
                        </form>
                    </details>

                    <form class="inline-form" action="movie.php" method="post" onsubmit="return confirm('Delete your review?');">
                        <input type="hidden" name="action" value="delete_review">
                        <input type="hidden" name="filmid" value="<?= (int) $film['id'] ?>">
                        <input type="hidden" name="reviewid" value="<?= (int) $review['id'] ?>">
                        <input type="submit" value="Delete your review">
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<section class="form-panel">
    <div class="panel-header">
        <p class="eyebrow">Add Review</p>
        <h3>Write your review for this movie</h3>
    </div>

    <form class="stack-form" action="movie.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_review">
        <input type="hidden" name="filmid" value="<?= (int) $film['id'] ?>">

        <label for="reviewtext">Review text:</label>
        <textarea name="reviewtext" id="reviewtext" rows="5" required><?= htmlspecialchars($addFormData['reviewtext'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <label for="rating">Rating:</label>
        <select name="rating" id="rating" required>
            <option value="">-- Choose rating --</option>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>" <?= ((string) ($addFormData['rating'] ?? '') === (string) $i) ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label for="image">Optional image:</label>
        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.gif,.webp">

        <input type="submit" value="Submit review">
    </form>
</section>
