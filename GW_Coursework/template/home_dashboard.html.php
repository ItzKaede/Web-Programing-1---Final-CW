<section class="section-intro">
    <p class="eyebrow">Dashboard</p>
    <h2 class="section-title">Welcome, <?= htmlspecialchars($publicUser['name'], ENT_QUOTES, 'UTF-8') ?>.</h2>
    <p class="section-copy">Use this page to quickly view coursework stats and open the movie catalogue.</p>
</section>

<section class="catalogue-section">
    <div class="hero-stats">
        <article class="stat-chip">
            <strong><?= (int) $filmCount ?></strong>
            <span>Movies</span>
        </article>
        <article class="stat-chip">
            <strong><?= (int) $reviewCount ?></strong>
            <span>Total Reviews</span>
        </article>
        <article class="stat-chip">
            <strong><?= (int) $myReviewCount ?></strong>
            <span>My Reviews</span>
        </article>
    </div>
</section>

<?php if (!empty($moderationNotices)): ?>
    <section class="catalogue-section">
        <div class="panel-header">
            <p class="eyebrow">Admin Notices</p>
            <h3>Review Moderation Messages</h3>
        </div>
        <?php foreach ($moderationNotices as $notice): ?>
            <article class="detail-card compact-card">
                <p class="muted">
                    <?= htmlspecialchars($notice['filmname'] ?: 'General', ENT_QUOTES, 'UTF-8') ?>
                    • <?= htmlspecialchars($notice['createdat'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p><?= nl2br(htmlspecialchars($notice['reason'], ENT_QUOTES, 'UTF-8')) ?></p>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Movie List</p>
        <h3>Available Movies</h3>
        <p class="section-copy"><a href="movies.php">Open full movie list</a></p>
    </div>

    <?php if (empty($recentFilms)): ?>
        <p>No movies are available yet.</p>
    <?php else: ?>
        <div class="review-grid">
            <?php foreach ($recentFilms as $film): ?>
                <article class="review-card">
                    <div class="review-poster">
                        <?php if (!empty($film['poster_image'])): ?>
                            <img src="images/<?= htmlspecialchars($film['poster_image'], ENT_QUOTES, 'UTF-8') ?>" alt="Poster for <?= htmlspecialchars($film['filmname'], ENT_QUOTES, 'UTF-8') ?>" width="120" height="180">
                        <?php else: ?>
                            <div class="review-fallback"><?= htmlspecialchars(strtoupper(substr(trim((string) $film['filmname']), 0, 1)) ?: 'F', ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="review-body">
                        <h3><?= htmlspecialchars($film['filmname'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="muted"><?= (int) $film['review_count'] ?> review<?= (int) $film['review_count'] === 1 ? '' : 's' ?></p>
                        <a class="button-link button-secondary" href="movie.php?id=<?= (int) $film['id'] ?>">Open Movie</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
