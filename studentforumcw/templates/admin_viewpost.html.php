<div style="max-width: 800px; margin: 0 auto;">
    <h2><?= htmlspecialchars($post['postquestion'], ENT_QUOTES, 'UTF-8') ?></h2>
    
    <div style="margin: 1em 0; padding: 0.5em; background-color: #110b29ff; border-left: 3px solid #0066cc;">
        <strong><?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?></strong>
        <br>
        <small>
            Module: <?= htmlspecialchars($post['modulecode'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($post['modulename'], ENT_QUOTES, 'UTF-8') ?> | 
            Posted: <?= htmlspecialchars(date('j M Y H:i', strtotime($post['postdate'])), ENT_QUOTES, 'UTF-8') ?>
            <br>
            Email: <a href="mailto:<?= htmlspecialchars($post['useremail'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($post['useremail'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        </small>
    </div>

    <?php if (!empty($post['postimage'])): ?>
        <div style="margin: 1.5em 0;">
            <img src="../images/<?= htmlspecialchars($post['postimage'], ENT_QUOTES, 'UTF-8') ?>"
                 alt="Post image" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px;">
        </div>
    <?php endif; ?>

    <div style="margin: 1.5em 0; line-height: 1.6;">
        <h3>Question Details:</h3>
        <p><?= nl2br(htmlspecialchars($post['postcontent'], ENT_QUOTES, 'UTF-8')) ?></p>
    </div>

    <div style="margin-top: 2em; padding-top: 1em; border-top: 1px solid #ccc;">
        <a href="admin_home.php" style="padding: 0.5em 1em; background-color: #0066cc; color: white; text-decoration: none; border-radius: 3px;">
            &larr; Back to All Posts
        </a>
    </div>
</div>
