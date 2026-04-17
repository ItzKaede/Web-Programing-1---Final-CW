<section class="section-intro">
    <p class="eyebrow">All Reviews</p>
    <h2 class="section-title">Complete coursework review catalogue.</h2>
    <p class="section-copy"><?= (int) $totalJokes ?> review<?= ((int) $totalJokes === 1) ? '' : 's' ?> available.</p>
</section>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Main List</p>
        <h3>All Submitted Reviews</h3>
    </div>
    <?php
    $emptyMessage = 'No reviews have been added yet.';
    $detailFrom = 'all';
    $detailExtraParams = [];
    include __DIR__ . '/public_review_cards.html.php';
    ?>
</section>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Suggested</p>
        <h3>Recommended from Activity</h3>
    </div>
    <?php
    $reviews = $recommendedReviews;
    $emptyMessage = 'Browse titles to activate personalized recommendation rows.';
    $detailFrom = 'all';
    $detailExtraParams = [];
    include __DIR__ . '/public_review_cards.html.php';
    ?>
</section>
