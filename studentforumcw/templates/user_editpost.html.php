<div style="max-width: 600px; margin: 0 auto;">
    <h2>Edit Your Post</h2>
    
    <form action="" method="post" >
        <input type="hidden" name="postid" value="<?= $post['postid'] ?>">
        
        <div style="margin-bottom: 1em;">
            <label for="postquestion">Question Title:</label>
            <textarea name="postquestion" rows="3" cols="40" required style="width: 100%; padding: 0.5em; box-sizing: border-box;"><?=$post['postquestion'] ?></textarea>
        </div>

        <div style="margin-bottom: 1em;">
            <label for="postcontent">Question Description/Content:</label>
            <textarea name="postcontent" rows="6" cols="40" style="width: 100%; padding: 0.5em; box-sizing: border-box;"><?= $post['postcontent'] ?></textarea>
        </div>
        
        <input type="submit" name="submit" value="Save" style="padding: 0.7em 1.5em; background-color: #0066cc; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 1em;">
        <a href="user_myposts.php" style="padding: 0.7em 1.5em; background-color: #666; color: white; text-decoration: none; border-radius: 3px;">Cancel</a>
    </form>
</div>