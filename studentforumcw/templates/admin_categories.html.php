<div style="max-width: 1000px; margin: 0 auto;">
    <h2>Categories Management</h2>
    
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

    <!-- Module Management Section -->
    <div style="display: inline-block; width: 48%; vertical-align: top; margin-right: 2%;">
        <h3>Module Management</h3>
        
        <div style="border: 1px solid #ccc; padding: 1em; margin-bottom: 1em; border-radius: 5px;">
            <h4>Add New Module</h4>
            <form action="" method="post">
                <div style="margin-bottom: 1em;">
                    <label for="modulecode">Module Code:</label>
                    <input type="text" id="modulecode" name="modulecode" required style="width: 100%; padding: 0.5em; box-sizing: border-box;">
                </div>
                <div style="margin-bottom: 1em;">
                    <label for="modulename">Module Name:</label>
                    <input type="text" id="modulename" name="modulename" required style="width: 100%; padding: 0.5em; box-sizing: border-box;">
                </div>
                <input type="submit" name="add_module" value="Add Module" style="padding: 0.5em 1em; background-color: #006600; color: white; border: none; border-radius: 3px; cursor: pointer;">
            </form>
        </div>

        <h4>Existing Modules</h4>
        <div style="border: 1px solid #ccc; padding: 1em; border-radius: 5px; max-height: 400px; overflow-y: auto;">
            <?php if (empty($modules)): ?>
                <p>No modules found.</p>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr style="background-color: #f5f5f5;">
                        <th style="border: 1px solid #ddd; padding: 0.5em; text-align: left;">Module Code</th>
                        <th style="border: 1px solid #ddd; padding: 0.5em; text-align: left;">Module Name</th>
                        <th style="border: 1px solid #ddd; padding: 0.5em; text-align: center; width: 80px;">Action</th>
                    </tr>
                    <?php foreach ($modules as $module): ?>
                        <tr>
                            <td style="border: 1px solid #ddd; padding: 0.5em;">
                                <?= htmlspecialchars($module['modulecode'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td style="border: 1px solid #ddd; padding: 0.5em;">
                                <?= htmlspecialchars($module['modulename'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td style="border: 1px solid #ddd; padding: 0.5em; text-align: center;">
                                <a href="admin_module_edit.php?moduleid=<?= $module['moduleid'] ?>" style="padding: 0.3em 0.6em; background-color: #0066cc; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em; text-decoration: none; display: inline-block; margin-right: 0.3em;">Edit</a>
                                <form action="" method="post" style="display: inline;">
                                    <input type="hidden" name="moduleid" value="<?= $module['moduleid'] ?>">
                                    <input type="submit" name="delete_module" value="Delete" style="padding: 0.3em 0.6em; background-color: #cc0000; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- User Management Section -->
    <div style="display: inline-block; width: 48%; vertical-align: top;">
        <h3>User Management</h3>
        
        <h4>All Users</h4>
        <div style="border: 1px solid #ccc; padding: 1em; border-radius: 5px; max-height: 400px; overflow-y: auto;">
            <?php if (empty($users)): ?>
                <p>No users found.</p>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr style="background-color: #f5f5f5;">
                        <th style="border: 1px solid #ddd; padding: 0.5em; text-align: left;">Username</th>
                        <th style="border: 1px solid #ddd; padding: 0.5em; text-align: left;">Email</th>
                        <th style="border: 1px solid #ddd; padding: 0.5em; text-align: center; width: 80px;">Action</th>
                    </tr>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td style="border: 1px solid #ddd; padding: 0.5em;">
                                <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td style="border: 1px solid #ddd; padding: 0.5em;">
                                <?= htmlspecialchars($user['useremail'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td style="border: 1px solid #ddd; padding: 0.5em; text-align: center;">
                                <form action="" method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user and all their posts?');">
                                    <input type="hidden" name="userid" value="<?= $user['userid'] ?>">
                                    <input type="submit" name="delete_user" value="Delete" style="padding: 0.3em 0.6em; background-color: #cc0000; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
