<section class="section-intro">
    <p class="eyebrow">Movies</p>
    <h2 class="section-title">Available movies</h2>
    <p class="section-copy">Click a movie poster to view all reviews and submit your own review at the bottom of that page.</p>
</section>

<?php if (empty($films)): ?>
    <section class="detail-card compact-card">
        <p>No movies are available yet.</p>
    </section>
<?php else: ?>
    <div class="review-grid">
        <?php foreach ($films as $film): ?>
            <article class="review-card">
                <a class="review-poster" href="movie.php?id=<?= (int) $film['id'] ?>">
                    <?php if (!empty($film['poster_image'])): ?>
                        <img src="images/<?= htmlspecialchars($film['poster_image'], ENT_QUOTES, 'UTF-8') ?>" alt="Poster for <?= htmlspecialchars($film['filmname'], ENT_QUOTES, 'UTF-8') ?>" width="120" height="180">
                    <?php else: ?>
                        <div class="review-fallback"><?= htmlspecialchars(strtoupper(substr(trim((string) $film['filmname']), 0, 1)) ?: 'F', ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                </a>

                <div class="review-body">
                    <h3><a href="movie.php?id=<?= (int) $film['id'] ?>"><?= htmlspecialchars($film['filmname'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                    <p class="muted"><?= (int) $film['review_count'] ?> review<?= (int) $film['review_count'] === 1 ? '' : 's' ?></p>
                    <p class="muted"><?= htmlspecialchars(trim((string) ($film['runtime'] ?? '')) !== '' ? $film['runtime'] : 'Runtime not set', ENT_QUOTES, 'UTF-8') ?></p>
                    <a class="button-link button-secondary" href="movie.php?id=<?= (int) $film['id'] ?>">View reviews</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
