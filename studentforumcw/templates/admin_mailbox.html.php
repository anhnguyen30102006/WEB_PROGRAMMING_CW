<div style="max-width: 900px; margin: 0 auto;">
    <h2>Email Mailbox</h2>
    
    <?php if (empty($emails)): ?>
        <p style="padding: 1em; color: #666;">No emails in your mailbox.</p>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse; margin-top: 1em;">
            <thead>
                <tr style="background-color: #f0f0f0; border-bottom: 2px solid #333;">
                    <th style="padding: 0.7em; text-align: left; border: 1px solid #ddd;">From</th>
                    <th style="padding: 0.7em; text-align: left; border: 1px solid #ddd;">Subject</th>
                    <th style="padding: 0.7em; text-align: left; border: 1px solid #ddd;">Email</th>
                    <th style="padding: 0.7em; text-align: left; border: 1px solid #ddd;">Date</th>
                    <th style="padding: 0.7em; text-align: center; border: 1px solid #ddd;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emails as $email): ?>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 0.7em; border: 1px solid #ddd;">
                            <?= htmlspecialchars($email['username'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td style="padding: 0.7em; border: 1px solid #ddd;">
                            <?= htmlspecialchars($email['emailtitle'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td style="padding: 0.7em; border: 1px solid #ddd;">
                            <a href="mailto:<?= htmlspecialchars($email['useremail'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($email['useremail'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </td>
                        <td style="padding: 0.7em; border: 1px solid #ddd;">
                            <?= htmlspecialchars($email['emaildate'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td style="padding: 0.7em; text-align: center; border: 1px solid #ddd;">
                            <a href="admin_mailbox_view.php?emailid=<?= $email['emailid'] ?>" style="color: #0066cc; text-decoration: none;">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
