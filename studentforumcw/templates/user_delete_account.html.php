<div class="container">
    <h1>Delete Account</h1>
    
    <div class="danger-box">
        <h2>Are you sure?</h2>
        <p><strong>This action cannot be undone.</strong></p>
        <ul>
            <li>Your account will be permanently deleted</li>
            <li>All your posts will be removed from the forum</li>
            <li>Your emails will be deleted</li>
            <li>You will not be able to recover this account</li>
        </ul>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="password">Enter your password to confirm deletion:</label>
                <input type="password" id="password" name="password" required placeholder="Your password">
            </div>
            
            <div class="button-group">
                <button type="submit" name="confirm_delete" class="btn btn-danger">Yes, Delete My Account</button>
                <a href="user_profile.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<style>
.danger-box {
    background: #1a1f3a;
    border: 2px solid #ff4757;
    padding: 2rem;
    margin: 2rem 0;
    border-radius: 8px;
}

.danger-box h2 {
    color: #ff4757;
    margin-top: 0;
}

.danger-box ul {
    color: #c8ccd3;
    margin: 1rem 0;
    padding-left: 2rem;
}

.danger-box li {
    margin-bottom: 0.7rem;
}

.form-group {
    margin: 1.5rem 0;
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
    border: 1.5px solid #ff4757;
    color: #e8eaed;
    border-radius: 6px;
    font-size: 15px;
    transition: all 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #ff6b7a;
    box-shadow: 0 0 8px rgba(255, 71, 87, 0.3);
}

.button-group {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.btn-secondary {
    background: #6c7391;
    color: white;
    text-decoration: none;
    padding: 0.9rem 1.8rem;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
}

.btn-secondary:hover {
    background: #5a6179;
}
</style>
