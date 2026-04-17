<section class="section-intro">
    <p class="eyebrow"><?= htmlspecialchars($categoryLabel, ENT_QUOTES, 'UTF-8') ?></p>
    <h2 class="section-title"><?= htmlspecialchars($categoryLabel, ENT_QUOTES, 'UTF-8') ?> Collection</h2>
    <p class="section-copy"><?= htmlspecialchars($categoryCopy, ENT_QUOTES, 'UTF-8') ?></p>
</section>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Featured in <?= htmlspecialchars($categoryLabel, ENT_QUOTES, 'UTF-8') ?></p>
        <h3>Expanded Title Cards</h3>
        <p class="section-copy">Each card includes synopsis, runtime, award wins, Top 10 history, and key cast.</p>
    </div>
    <?php
    $emptyMessage = 'No titles are available in this category yet.';
    $detailFrom = strtolower((string) $activeNav);
    $detailExtraParams = [];
    include __DIR__ . '/public_review_cards.html.php';
    ?>
</section>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Recommended Next</p>
        <h3>Based on What You Browse</h3>
    </div>
    <?php
    $reviews = $recommendedReviews;
    $emptyMessage = 'Recommendations will appear as your behavior profile grows.';
    $detailFrom = strtolower((string) $activeNav);
    $detailExtraParams = [];
    include __DIR__ . '/public_review_cards.html.php';
    ?>
</section>
