<article class="detail-card detail-hero">
    <div class="detail-media">
        <p><a href="<?= htmlspecialchars($backPath, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($backLabel, ENT_QUOTES, 'UTF-8') ?></a></p>

        <?php if (!empty($review['image'])): ?>
            <img
                class="review-image-large"
                src="images/<?= htmlspecialchars($review['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="Review image for <?= htmlspecialchars($review['filmname'], ENT_QUOTES, 'UTF-8') ?>"
                width="160"
                height="240"
            >
        <?php else: ?>
            <div class="review-fallback detail-fallback">
                <?= htmlspecialchars(strtoupper(substr(trim((string) $review['filmname']), 0, 1)) ?: 'F', ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="detail-copy">
        <p class="eyebrow">
            <?= htmlspecialchars(filmTypeLabel($review['filmtype'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
            <?php if ((int) ($review['is_admin_review'] ?? 0) === 1): ?>
                <span class="meta-chip">Admin Review</span>
            <?php endif; ?>
        </p>
        <h2><?= htmlspecialchars($review['filmname'], ENT_QUOTES, 'UTF-8') ?></h2>

        <div class="hero-stats detail-stats">
            <article class="stat-chip">
                <strong><?= (int) $review['rating'] ?>/5</strong>
                <span>Rating</span>
            </article>
            <article class="stat-chip">
                <strong><?= htmlspecialchars(trim((string) ($review['runtime'] ?? '')) !== '' ? $review['runtime'] : 'N/A', ENT_QUOTES, 'UTF-8') ?></strong>
                <span>Runtime</span>
            </article>
            <article class="stat-chip">
                <strong><?= htmlspecialchars($review['reviewdate'], ENT_QUOTES, 'UTF-8') ?></strong>
                <span>Review date</span>
            </article>
        </div>

        <div class="title-facts">
            <p><strong>Synopsis:</strong> <?= nl2br(htmlspecialchars(trim((string) ($review['synopsis'] ?? '')) !== '' ? $review['synopsis'] : 'No synopsis yet.', ENT_QUOTES, 'UTF-8')) ?></p>
            <p><strong>Award Wins:</strong> <?= htmlspecialchars(trim((string) ($review['awardwins'] ?? '')) !== '' ? $review['awardwins'] : 'Not listed', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Top 10 History:</strong> <?= htmlspecialchars(trim((string) ($review['top10history'] ?? '')) !== '' ? $review['top10history'] : 'No rank history yet', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Key Cast:</strong> <?= htmlspecialchars(trim((string) ($review['keycast'] ?? '')) !== '' ? $review['keycast'] : 'Cast details not added', ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <p class="muted">
            Reviewed by
            <?php if (!empty($review['reviewer_email'])): ?>
                <a href="mailto:<?= htmlspecialchars($review['reviewer_email'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($review['reviewer_name'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php else: ?>
                <?= htmlspecialchars($review['reviewer_name'], ENT_QUOTES, 'UTF-8') ?>
            <?php endif; ?>
        </p>

        <div class="review-copy">
            <?= nl2br(htmlspecialchars($review['reviewtext'], ENT_QUOTES, 'UTF-8')) ?>
        </div>
    </div>
</article>
