<div style="max-width: 600px; margin: 0 auto;">
    <h2>Send Email to Administrator</h2>
    
    <?php if ($message): ?>
        <div style="padding: 1em; border: 1px solid green; background-color: lightgreen; color: green; margin-bottom: 1em;">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div style="padding: 1em; border: 1px solid red; background-color: lightyellow; color: red; margin-bottom: 1em;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    
    <form action="" method="post">
        <div style="margin-bottom: 1em;">
            <label for="emailtitle">Email Subject/Title:</label>
            <input type="text" id="emailtitle" name="emailtitle" required style="width: 100%; padding: 0.5em; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 1em;">
            <label for="emailcontent">Email Content:</label>
            <textarea name="emailcontent" rows="8" cols="40" required style="width: 100%; padding: 0.5em; box-sizing: border-box;"></textarea>
        </div>

        <input type="submit" name="send_email" value="Send Email" style="padding: 0.7em 1.5em; background-color: #0066cc; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 1em;">
    </form>
</div>
