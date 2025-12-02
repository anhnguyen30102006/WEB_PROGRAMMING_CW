<div style="max-width: 600px; margin: 0 auto;">
    <h2>Add a New Question</h2>
    
    <form action="" method="post" enctype="multipart/form-data">
        <div style="margin-bottom: 1em;">
            <label for="postquestion">Question Title:</label>
            <textarea name="postquestion" rows="3" cols="40" required style="width: 100%; padding: 0.5em; box-sizing: border-box;"></textarea>
        </div>

        <div style="margin-bottom: 1em;">
            <label for="postcontent">Question Description/Content:</label>
            <textarea name="postcontent" rows="6" cols="40" style="width: 100%; padding: 0.5em; box-sizing: border-box;"></textarea>
        </div>
        
        <div style="margin-bottom: 1em;">
            <label for="modules">Module:</label>
                <select name="modules" required style="width: 100%; padding: 0.5em; box-sizing: border-box;">
                    <option value="">Select a module</option>
                    <?php foreach ($modules as $module): ?>
                        <option value="<?= htmlspecialchars($module['moduleid'], ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars(($module['modulecode'] ?? '') . ' - ' . $module['modulename'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
        </div>

        <div style="margin-bottom: 1em;">
            <label for="postimage">Optional image/screenshot:</label>
            <input type="file" name="postimage" accept="image/*" style="width: 100%; padding: 0.5em; box-sizing: border-box;">
        </div>

        <input type="submit" name="submit" value="Add Question" style="padding: 0.7em 1.5em; background-color: #0066cc; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 1em;">
    </form>
</div>
