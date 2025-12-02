<div class="container">
    <h1>My Profile</h1>
    
    <?php if ($message): ?>
        <div class="alert alert-success"><?=htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if ($user): ?>
        <!-- Profile Information -->
        <div class="profile-section">
            <h2>Account Information</h2>
            <form method="post">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['useremail']); ?>" required>
                </div>
                
                <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
        
        <!-- Change Password Section -->
        <div class="profile-section">
            <h2>Change Password</h2>
            <form method="post">
                <div class="form-group">
                    <label for="current_password">Current Password:</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" name="update_password" class="btn btn-primary">Change Password</button>
            </form>
        </div>
        
        <!-- Delete Account Section -->
        <div class="profile-section danger">
            <h2>Delete Account</h2>
            <p>Warning: This action cannot be undone. All your posts will be deleted.</p>
            <a href="user_delete_account.php" class="btn btn-danger">Delete My Account</a>
        </div>
    <?php else: ?>
        <p class="alert alert-error">Unable to load profile information.</p>
    <?php endif; ?>
</div>

<style>
.profile-section {
    background: #1a1f3a;
    border: 2px solid #00d4ff;
    padding: 2rem;
    margin: 2rem 0;
    border-radius: 8px;
}

.profile-section.danger {
    border-color: #ff4757;
}

.profile-section h2 {
    color: #00d4ff;
    margin-top: 0;
    margin-bottom: 1.5rem;
}

.profile-section.danger h2 {
    color: #ff4757;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.6rem;
    color: #b8bcc4;
    font-weight: 600;
    letter-spacing: 0.2px;
}

.form-group input {
    width: 100%;
    padding: 0.9rem 1rem;
    background: #0d0f1d;
    border: 1.5px solid #576097a2;
    color: #e8eaed;
    border-radius: 6px;
    font-size: 15px;
    transition: all 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #00d4ff;
    box-shadow: 0 0 8px rgba(35, 210, 245, 0.3);
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
}
</style>
