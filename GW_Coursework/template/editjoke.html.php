<section class="form-panel">
    <div class="panel-header">
        <p class="eyebrow">Edit Review</p>
        <h2>Refine the spotlight entry</h2>
        <p class="section-copy">Update the review copy and rating while keeping the current visual attached to the film.</p>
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

    <p class="notice">Constructive reviews only. The text "negative comment" is not allowed.</p>

    <form class="stack-form" action="" method="post">
        <input type="hidden" name="reviewid" value="<?= (int) $review['id']; ?>">

        <label for="reviewtext">Edit review text:</label>
        <textarea name="reviewtext" id="reviewtext" rows="4" cols="40" required><?= htmlspecialchars($formData['reviewtext'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <label for="rating">Edit rating (1-5):</label>
        <select name="rating" id="rating" required>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>" <?= ((string) ($formData['rating'] ?? '') === (string) $i) ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <?php if (!empty($review['image'])): ?>
            <p class="current-image">
                Current image:
                <img src="<?= htmlspecialchars($imageBasePath . $review['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Current review image">
            </p>
        <?php endif; ?>

        <input type="submit" name="submit" value="Save Review">
    </form>
</section>

<!-- NOTE: Edit form now updates review text and numeric rating. -->
