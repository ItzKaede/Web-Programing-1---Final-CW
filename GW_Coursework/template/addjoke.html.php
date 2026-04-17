<?php $formContext = $formContext ?? 'standalone'; ?>
<?php $allowReviewerSelection = isset($allowReviewerSelection) ? (bool) $allowReviewerSelection : true; ?>
<?php $missingReviewSetup = empty($reviewers) || empty($films); ?>

<?php if ($formContext !== 'embedded'): ?>
    <section class="form-panel">
        <div class="panel-header">
            <p class="eyebrow">Review Submission</p>
            <h2>Add a new film review</h2>
            <p class="section-copy">Capture the title, score, reviewer, and optional still in one polished form.</p>
        </div>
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

<p class="notice">Constructive reviews only. The text "negative comment" is not allowed.</p>

<?php if ($missingReviewSetup): ?>
    <p class="notice"><?= htmlspecialchars($setupHelpMessage ?? 'Add at least one user and one film before creating a review.', ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form class="stack-form" action="" method="post" enctype="multipart/form-data">
    <label for="reviewtext">Write your review:</label>
    <textarea name="reviewtext" id="reviewtext" rows="4" cols="40" <?= $missingReviewSetup ? 'disabled' : '' ?> required><?= htmlspecialchars($formData['reviewtext'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

    <label for="rating">Rating (1-5):</label>
    <select name="rating" id="rating" <?= $missingReviewSetup ? 'disabled' : '' ?> required>
        <option value="">-- Choose rating --</option>
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <option value="<?= $i ?>" <?= ((string) ($formData['rating'] ?? '') === (string) $i) ? 'selected' : '' ?>><?= $i ?></option>
        <?php endfor; ?>
    </select>

    <?php if ($allowReviewerSelection): ?>
        <label for="reviewerid">Select Reviewer:</label>
        <select name="reviewerid" id="reviewerid" <?= empty($reviewers) ? 'disabled' : '' ?> required>
            <option value=""><?= empty($reviewers) ? '-- No users available --' : '-- Choose reviewer --' ?></option>
            <?php foreach ($reviewers as $reviewer): ?>
                <option value="<?= (int) $reviewer['id']; ?>" <?= ((string) ($formData['reviewerid'] ?? '') === (string) $reviewer['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($reviewer['name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php else: ?>
        <label>Reviewer:</label>
        <p class="notice">
            <?= htmlspecialchars($reviewers[0]['name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>
            (<?= htmlspecialchars($reviewers[0]['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>)
        </p>
        <input type="hidden" name="reviewerid" value="<?= htmlspecialchars((string) ($formData['reviewerid'] ?? ($reviewers[0]['id'] ?? '')), ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <label for="filmid">Select Film:</label>
    <select name="filmid" id="filmid" <?= empty($films) ? 'disabled' : '' ?> required>
        <option value=""><?= empty($films) ? '-- No films available --' : '-- Choose film --' ?></option>
        <?php foreach ($films as $film): ?>
            <option value="<?= (int) $film['id']; ?>" <?= ((string) ($formData['filmid'] ?? '') === (string) $film['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($film['filmname'], ENT_QUOTES, 'UTF-8'); ?> (<?= htmlspecialchars(strtolower(filmTypeLabel($film['filmtype'] ?? '')), ENT_QUOTES, 'UTF-8') ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label for="image">Upload Image:</label>
    <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.gif,.webp" <?= $missingReviewSetup ? 'disabled' : '' ?>>
    <input type="submit" name="submit" value="Add Review" <?= $missingReviewSetup ? 'disabled' : '' ?>>
</form>

<?php if ($formContext !== 'embedded'): ?>
    </section>
<?php endif; ?>

<!-- NOTE: Add form now collects review text, rating, reviewer, and film. -->
