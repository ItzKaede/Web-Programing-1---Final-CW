<section class="section-intro">
    <p class="eyebrow">Request</p>
    <h2 class="section-title">Send a request to admin</h2>
    <p class="section-copy">Use this form for moderation questions or account/movie requests.</p>
</section>

<section class="form-panel">
    <?php if (!empty($successMessage)): ?>
        <p class="success"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="stack-form" action="" method="post">
        <label for="sendername">Your Name:</label>
        <input
            type="text"
            name="sendername"
            id="sendername"
            maxlength="255"
            value="<?= htmlspecialchars($formData['sendername'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            readonly
            required
        >

        <label for="senderemail">Your Email:</label>
        <input
            type="email"
            name="senderemail"
            id="senderemail"
            maxlength="255"
            value="<?= htmlspecialchars($formData['senderemail'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            readonly
            required
        >

        <label for="subject">Subject:</label>
        <input
            type="text"
            name="subject"
            id="subject"
            maxlength="255"
            value="<?= htmlspecialchars($formData['subject'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label for="messagebody">Message:</label>
        <textarea name="messagebody" id="messagebody" rows="6" required><?= htmlspecialchars($formData['messagebody'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <input type="submit" value="Send request">
    </form>
</section>
