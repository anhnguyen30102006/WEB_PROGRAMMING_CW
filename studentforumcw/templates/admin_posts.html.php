<p><?=$totalPosts?> Posts have been submitted to the UoG Student Forum Database.</p>
<?php foreach ($posts as $post): ?>
    <blockquote>
        <p>
            <a href="admin_viewpost.php?id=<?= $post['postid'] ?>" style="text-decoration: none; color: #0066cc;">
                <strong><?= htmlspecialchars($post['postquestion'], ENT_QUOTES, 'UTF-8') ?></strong>
            </a>
        </p>
        (by <a href="mailto:<?= htmlspecialchars($post['useremail'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?></a>)
        <footer>Module: <?= htmlspecialchars($post['modulecode'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($post['modulename'], ENT_QUOTES, 'UTF-8') ?>
        >> <?= htmlspecialchars(date('j M Y', strtotime($post['postdate'])), ENT_QUOTES, 'UTF-8') ?></footer>

        <form action="admin_deletepost.php" method="post" style="margin-top: 0.5em;">
            <input type="hidden" name="postid" value="<?= $post['postid'] ?>">
            <input type="submit" value="Delete" style="padding: 0.3em 0.8em; background-color: #cc0000; color: white; border: none; border-radius: 3px; cursor: pointer;">
        </form>
    </blockquote>
<?php endforeach; ?>