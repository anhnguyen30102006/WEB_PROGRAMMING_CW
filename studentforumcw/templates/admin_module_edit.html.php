<div class="container">
    <h1>Edit Module</h1>
    
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if ($module): ?>
        <form method="post" class="form-box">
            <div class="form-group">
                <label for="modulecode">Module Code:</label>
                <input type="text" id="modulecode" name="modulecode" value="<?php echo htmlspecialchars($module['modulecode']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="modulename">Module Name:</label>
                <input type="text" id="modulename" name="modulename" value="<?php echo htmlspecialchars($module['modulename']); ?>" required>
            </div>
            
            <div class="button-group">
                <button type="submit" name="update_module" class="btn btn-primary">Update Module</button>
                <a href="admin_categories.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    <?php else: ?>
        <p class="alert alert-error">Unable to load module information.</p>
        <a href="admin_categories.php" class="btn btn-secondary">Back to Categories</a>
    <?php endif; ?>
</div>

<style>
.form-box {
    background: #1a1f3a;
    border: 2px solid #00d4ff;
    padding: 2rem;
    margin: 1.5rem 0;
    border-radius: 8px;
    max-width: 600px;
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
    width: 90%;
    padding: 0.9rem 1rem;
    background: #0d0f1d;
    border: 1.5px solid #2a2f4a;
    color: #e8eaed;
    border-radius: 6px;
    font-size: 15px;
    box-sizing: border-box;
    transition: all 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #00d4ff;
    box-shadow: 0 0 8px rgba(0, 212, 255, 0.3);
}

.button-group {
    display: flex;
    gap: 2rem;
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
    flex: 1;
    text-align: center;
}

.btn-secondary:hover {
    background: #5a6179;
}
</style>
