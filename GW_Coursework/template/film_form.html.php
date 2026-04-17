<section class="form-panel">
    <div class="panel-header">
        <p class="eyebrow">Film Catalogue</p>
        <h2><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h2>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <p class="notice">Films now include metadata used for expanded title information on the public experience.</p>

    <form class="stack-form" action="" method="post">
        <?php if (!empty($film) && !empty($film['id'])): ?>
            <input type="hidden" name="filmid" value="<?= (int) $film['id'] ?>">
        <?php endif; ?>

        <label for="filmname">Film Name:</label>
        <input
            type="text"
            name="filmname"
            id="filmname"
            maxlength="255"
            value="<?= htmlspecialchars($formData['filmname'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label for="filmtype">Title Type:</label>
        <select name="filmtype" id="filmtype" required>
            <?php foreach (['show' => 'Show', 'movie' => 'Movie', 'game' => 'Game'] as $typeValue => $typeLabel): ?>
                <option value="<?= htmlspecialchars($typeValue, ENT_QUOTES, 'UTF-8') ?>" <?= (($formData['filmtype'] ?? 'movie') === $typeValue) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="runtime">Runtime:</label>
        <input
            type="text"
            name="runtime"
            id="runtime"
            maxlength="50"
            value="<?= htmlspecialchars($formData['runtime'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            placeholder="e.g. 2h 06m"
        >

        <label for="synopsis">Synopsis:</label>
        <textarea name="synopsis" id="synopsis" rows="4" maxlength="3000" placeholder="Short overview shown on expanded cards"><?= htmlspecialchars($formData['synopsis'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <label for="awardwins">Award Wins:</label>
        <input
            type="text"
            name="awardwins"
            id="awardwins"
            maxlength="255"
            value="<?= htmlspecialchars($formData['awardwins'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            placeholder="e.g. 3 Oscars, 1 Golden Globe"
        >

        <label for="top10history">Top 10 History:</label>
        <input
            type="text"
            name="top10history"
            id="top10history"
            maxlength="255"
            value="<?= htmlspecialchars($formData['top10history'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            placeholder="e.g. Top 10 for 5 weeks"
        >

        <label for="keycast">Key Cast:</label>
        <input
            type="text"
            name="keycast"
            id="keycast"
            maxlength="255"
            value="<?= htmlspecialchars($formData['keycast'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            placeholder="e.g. Actor A, Actor B"
        >

        <input type="submit" value="<?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?>">
    </form>

    <p><a href="films.php">Back to films</a></p>
</section>
