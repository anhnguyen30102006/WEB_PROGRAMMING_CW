<div style="max-width: 800px; margin: 0 auto;">
    <h2>Email Details</h2>
    
    <div style="margin-top: 2em; padding: 1.5em; border: 1px solid #ddd; border-radius: 5px; background-color: #412f55ff;">
        <div style="margin-bottom: 1.5em;">
            <strong>From:</strong> 
            <span><?= htmlspecialchars($email['username'], ENT_QUOTES, 'UTF-8') ?></span>
            <br>
            <strong>Email:</strong> 
            <a href="mailto:<?= htmlspecialchars($email['useremail'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($email['useremail'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        </div>
        
        <div style="margin-bottom: 1.5em;">
            <strong>Subject:</strong> 
            <span><?= htmlspecialchars($email['emailtitle'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        
        <div style="margin-bottom: 1.5em;">
            <strong>Date:</strong> 
            <span><?= htmlspecialchars($email['emaildate'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        
        <hr style="margin: 1.5em 0; border: none; border-top: 1px solid #ddd;">
        
        <div style="margin-bottom: 1.5em;">
            <strong>Message:</strong>
            <div style="margin-top: 0.7em; padding: 1em; background-color:#16101dff ; border: 1px solid #ddd; border-radius: 3px; white-space: pre-wrap; word-wrap: break-word;">
                <?= htmlspecialchars($email['emailcontent'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>
    </div>
    
    <div style="margin-top: 2em; text-align: center;">
        <a href="admin_mailbox.php" style="padding: 0.7em 1.5em; background-color: #666; color: white; text-decoration: none; border-radius: 3px; display: inline-block;">Back to Mailbox</a>
    </div>
</div>
