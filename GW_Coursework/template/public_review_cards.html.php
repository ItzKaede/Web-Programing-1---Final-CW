<?php $imagePrefix = $imagePrefix ?? 'images/'; ?>
<?php $detailFrom = trim((string) ($detailFrom ?? 'home')); ?>
<?php $detailExtraParams = (isset($detailExtraParams) && is_array($detailExtraParams)) ? $detailExtraParams : []; ?>

<?php if (empty($reviews)): ?>
    <section class="detail-card compact-card">
        <p><?= htmlspecialchars($emptyMessage ?? 'No titles to show yet.', ENT_QUOTES, 'UTF-8') ?></p>
    </section>
<?php else: ?>
    <div class="review-grid" data-review-grid>
        <?php foreach ($reviews as $index => $review): ?>
            <?php
            $reviewId = (int) $review['id'];
            $fallbackLetter = strtoupper(substr(trim((string) $review['filmname']), 0, 1));
            $filmTypeLabelText = filmTypeLabel($review['filmtype'] ?? '');
            $runtime = trim((string) ($review['runtime'] ?? ''));
            $synopsis = trim((string) ($review['synopsis'] ?? ''));
            $awardWins = trim((string) ($review['awardwins'] ?? ''));
            $top10History = trim((string) ($review['top10history'] ?? ''));
            $keyCast = trim((string) ($review['keycast'] ?? ''));
            $isContinueWatching = isReviewInHubList('continue_watching', $reviewId);
            $isMyList = isReviewInHubList('my_list', $reviewId);
            $isRemindMe = isReviewInHubList('remind_me', $reviewId);

            $detailLinkParameters = array_merge(['id' => $reviewId], $detailFrom !== '' ? ['from' => $detailFrom] : [], $detailExtraParams);
            $detailUrl = 'review.php?' . http_build_query($detailLinkParameters);
            ?>
            <article class="review-card<?= $index === 0 ? ' is-selected' : '' ?>" data-review-card tabindex="0">
                <div class="review-poster">
                    <?php if (!empty($review['image'])): ?>
                        <img
                            src="<?= htmlspecialchars($imagePrefix, ENT_QUOTES, 'UTF-8') . htmlspecialchars($review['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="Poster for <?= htmlspecialchars($review['filmname'], ENT_QUOTES, 'UTF-8') ?>"
                            width="120"
                            height="180"
                        >
                    <?php else: ?>
                        <div class="review-fallback"><?= htmlspecialchars($fallbackLetter !== '' ? $fallbackLetter : 'F', ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <span class="rating-pill">Rating <?= (int) $review['rating'] ?>/5</span>
                </div>

                <div class="review-body">
                    <div class="title-row">
                        <p class="eyebrow"><?= htmlspecialchars($filmTypeLabelText, ENT_QUOTES, 'UTF-8') ?></p>
                        <span class="meta-chip"><?= htmlspecialchars($runtime !== '' ? $runtime : 'Runtime TBA', ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <h3><?= htmlspecialchars($review['filmname'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="muted">
                        Reviewed on <?= htmlspecialchars($review['reviewdate'], ENT_QUOTES, 'UTF-8') ?>
                        by
                        <?php if (!empty($review['reviewer_email'])): ?>
                            <a href="mailto:<?= htmlspecialchars($review['reviewer_email'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($review['reviewer_name'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        <?php else: ?>
                            <?= htmlspecialchars($review['reviewer_name'], ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    </p>

                    <div class="title-facts">
                        <p><strong>Synopsis:</strong> <?= nl2br(htmlspecialchars($synopsis !== '' ? excerptText($synopsis, 210) : 'No synopsis yet.', ENT_QUOTES, 'UTF-8')) ?></p>
                        <p><strong>Award Wins:</strong> <?= htmlspecialchars($awardWins !== '' ? $awardWins : 'Not listed', ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Top 10 History:</strong> <?= htmlspecialchars($top10History !== '' ? $top10History : 'No rank history yet', ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Key Cast:</strong> <?= htmlspecialchars($keyCast !== '' ? $keyCast : 'Cast details not added', ENT_QUOTES, 'UTF-8') ?></p>
                    </div>

                    <p class="review-excerpt"><?= nl2br(htmlspecialchars(excerptText($review['reviewtext']), ENT_QUOTES, 'UTF-8')) ?></p>

                    <div class="inline-actions">
                        <a class="button-link button-secondary" href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>">View Details</a>

                        <form class="inline-form" action="" method="post">
                            <input type="hidden" name="hub_list" value="continue_watching">
                            <input type="hidden" name="hub_enabled" value="<?= $isContinueWatching ? '0' : '1' ?>">
                            <input type="hidden" name="review_id" value="<?= $reviewId ?>">
                            <input type="submit" value="<?= $isContinueWatching ? 'Remove Continue' : 'Continue Watching' ?>">
                        </form>

                        <form class="inline-form" action="" method="post">
                            <input type="hidden" name="hub_list" value="my_list">
                            <input type="hidden" name="hub_enabled" value="<?= $isMyList ? '0' : '1' ?>">
                            <input type="hidden" name="review_id" value="<?= $reviewId ?>">
                            <input type="submit" value="<?= $isMyList ? 'Remove My List' : 'Add My List' ?>">
                        </form>

                        <form class="inline-form" action="" method="post">
                            <input type="hidden" name="hub_list" value="remind_me">
                            <input type="hidden" name="hub_enabled" value="<?= $isRemindMe ? '0' : '1' ?>">
                            <input type="hidden" name="review_id" value="<?= $reviewId ?>">
                            <input type="submit" value="<?= $isRemindMe ? 'Remove Reminder' : 'Remind Me' ?>">
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
