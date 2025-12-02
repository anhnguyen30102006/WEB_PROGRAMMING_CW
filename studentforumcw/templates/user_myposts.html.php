<p><?=$totalPosts?> posts you have submitted.</p>

<?php if (empty($posts)): ?>
    <p style="text-align: center; color: #666; padding: 2em;">You haven't posted any questions yet. <a href="user_addpost.php">Add one now</a></p>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <blockquote>
            <p>
                <a href="user_viewpost.php?id=<?= $post['postid'] ?>" style="text-decoration: none; color: #0066cc;">
                    <strong><?= htmlspecialchars($post['postquestion'], ENT_QUOTES, 'UTF-8') ?></strong>
                </a>
            </p>
            <footer>
                Module: <?= htmlspecialchars($post['modulename'], ENT_QUOTES, 'UTF-8') ?> 
                on <?= htmlspecialchars(date('j M Y', strtotime($post['postdate'])), ENT_QUOTES, 'UTF-8') ?>
            </footer>
            
            <div style="margin-top: 0.5em;">
                <a href="user_editpost.php?postid=<?= $post['postid'] ?>" style="padding: 0.3em 0.8em; background-color: #0066cc; color: white; text-decoration: none; border-radius: 3px; margin-right: 0.5em;">Edit</a>
                
                <form action="user_deletepost.php" method="post" style="display: inline;">
                    <input type="hidden" name="postid" value="<?= $post['postid'] ?>">
                    <input type="submit" value="Delete" style="padding: 0.3em 0.8em; background-color: #cc0000; color: white; border: none; border-radius: 3px; cursor: pointer;">
                </form>
            </div>
        </blockquote>
    <?php endforeach; ?>
<?php endif; ?>
