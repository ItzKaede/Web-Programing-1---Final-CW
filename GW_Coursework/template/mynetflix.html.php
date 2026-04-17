<section class="section-intro">
    <p class="eyebrow">My Hub</p>
    <h2 class="section-title">Personal space for your saved review activity.</h2>
    <p class="section-copy">Track Continue Watching, My List, and Remind Me in one place.</p>
</section>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Continue Watching</p>
        <h3>Recently Viewed</h3>
    </div>
    <?php
    $reviews = $continueWatchingReviews;
    $emptyMessage = 'Open a review detail page to add items here.';
    $detailFrom = 'myhub';
    $detailExtraParams = [];
    include __DIR__ . '/public_review_cards.html.php';
    ?>
</section>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">My List</p>
        <h3>Saved Reviews</h3>
    </div>
    <?php
    $reviews = $myListReviews;
    $emptyMessage = 'Use "Add My List" on any review card.';
    $detailFrom = 'myhub';
    $detailExtraParams = [];
    include __DIR__ . '/public_review_cards.html.php';
    ?>
</section>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Remind Me</p>
        <h3>Watch Later</h3>
    </div>
    <?php
    $reviews = $remindMeReviews;
    $emptyMessage = 'Use "Remind Me" on review cards to track later.';
    $detailFrom = 'myhub';
    $detailExtraParams = [];
    include __DIR__ . '/public_review_cards.html.php';
    ?>
</section>

<section class="catalogue-section">
    <div class="panel-header">
        <p class="eyebrow">Suggestions</p>
        <h3>Recommended for You</h3>
    </div>
    <?php
    $reviews = $recommendedReviews;
    $emptyMessage = 'Browse more reviews to improve suggestions.';
    $detailFrom = 'myhub';
    $detailExtraParams = [];
    include __DIR__ . '/public_review_cards.html.php';
    ?>
</section>
