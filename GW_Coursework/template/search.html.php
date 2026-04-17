<section class="section-intro">
    <p class="eyebrow">Search</p>
    <h2 class="section-title">Find reviews fast across titles, cast, synopsis, and notes.</h2>
</section>

<section class="form-panel compact-panel">
    <form class="stack-form" action="search.php" method="get">
        <label for="q">Search titles:</label>
        <input
            type="search"
            id="q"
            name="q"
            value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Try title name, cast, or keyword"
        >
        <input type="submit" value="Search">
    </form>
</section>

<?php if ($hasSearch): ?>
    <section class="catalogue-section">
        <div class="panel-header">
            <p class="eyebrow">Results</p>
            <h3><?= count($reviews) ?> match<?= count($reviews) === 1 ? '' : 'es' ?> for "<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"</h3>
        </div>
        <?php
        $emptyMessage = 'No matching titles were found.';
        $detailFrom = 'search';
        $detailExtraParams = ['q' => $searchQuery];
        include __DIR__ . '/public_review_cards.html.php';
        ?>
    </section>
<?php else: ?>
    <section class="catalogue-section">
        <div class="panel-header">
            <p class="eyebrow">Try These</p>
            <h3>Popular Right Now</h3>
        </div>
        <?php
        $reviews = $suggestedReviews;
        $emptyMessage = 'No titles available yet.';
        $detailFrom = 'search';
        $detailExtraParams = [];
        include __DIR__ . '/public_review_cards.html.php';
        ?>
    </section>
<?php endif; ?>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Recommended</p>
        <h3>Updated from Your Recent Activity</h3>
    </div>
    <?php
    $reviews = $recommendedReviews;
    $emptyMessage = 'Recommendations will appear after you browse titles.';
    $detailFrom = 'search';
    $detailExtraParams = ['q' => $searchQuery];
    include __DIR__ . '/public_review_cards.html.php';
    ?>
</section>
