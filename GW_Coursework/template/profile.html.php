<section class="section-intro">
    <p class="eyebrow">Profile</p>
    <h2 class="section-title"><?= htmlspecialchars($profileName, ENT_QUOTES, 'UTF-8') ?></h2>
    <p class="section-copy"><?= htmlspecialchars($profileRole, ENT_QUOTES, 'UTF-8') ?> • <?= htmlspecialchars($profileEmail, ENT_QUOTES, 'UTF-8') ?></p>
</section>

<section class="catalogue-section">
    <div class="hero-stats">
        <?php foreach ($profileStats as $stat): ?>
            <article class="stat-chip">
                <strong><?= (int) $stat['value'] ?></strong>
                <span><?= htmlspecialchars($stat['label'], ENT_QUOTES, 'UTF-8') ?></span>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="form-panel">
    <form class="inline-form" action="logout.php" method="post">
        <input type="submit" value="Logout">
    </form>
</section>
