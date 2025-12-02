<p><?=$totalPosts?> posts have been submitted to the UOG Student Forum Database.</p>
<?php foreach ($posts as $post): ?>
    <blockquote>
        <p>
            <a href="user_viewpost.php?id=<?= $post['postid'] ?>" style="text-decoration: none; color: #0066cc;">
                <strong><?= htmlspecialchars($post['postquestion'], ENT_QUOTES, 'UTF-8') ?></strong>
            </a>
        </p>
        <footer>
            by <a href="mailto:<?= htmlspecialchars($post['useremail'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?>
            </a> 
            in <?= htmlspecialchars($post['modulecode'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($post['modulename'], ENT_QUOTES, 'UTF-8') ?>
            >> <?= htmlspecialchars(date('j M Y', strtotime($post['postdate'])), ENT_QUOTES, 'UTF-8') ?>
        </footer>
    </blockquote>
<?php endforeach; ?>
