<div class="action-bar">
    <h2>Messages from Users</h2>
</div>

<?php if (empty($messages)): ?>
    <section class="detail-card compact-card">
        <p>No messages have been sent yet.</p>
    </section>
<?php else: ?>
    <?php foreach ($messages as $message): ?>
        <article class="detail-card compact-card">
            <h3><?= htmlspecialchars($message['subject'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="muted">
                From
                <a href="mailto:<?= htmlspecialchars($message['senderemail'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($message['sendername'], ENT_QUOTES, 'UTF-8') ?>
                </a>
                on <?= htmlspecialchars($message['createdat'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <div class="review-copy">
                <?= nl2br(htmlspecialchars($message['messagebody'], ENT_QUOTES, 'UTF-8')) ?>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
